<?php

declare(strict_types=1);
/**
 * Handles the registration of a new user.
 *
 * This endpoint accepts a POST request with the following parameters:
 * - `name`: the name of the user
 * - `email`: the email address of the user
 * - `password`: the password for the user
 * - `c_password`: the confirmation password, must match the `password` field
 *
 * If the validation passes, a new user is created and a success response is returned with the user's name and an access token.
 * If the validation fails, an error response is returned with the validation errors.
 *
 * @param  Request  $request  The incoming request
 * @return JsonResponse The JSON response
 */

namespace Modules\User\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Http\Controllers\XotBaseController;

/**
 * @see Modules/User/docs/auth-security.md
 */
class RegisterController extends XotBaseController
{
    /**
     * Register api. Solo nome, email e password (hashata) arrivano al modello: niente `$request->all()`, che con il
     * `$fillable` di BaseUser permetterebbe di impostare `type`, `is_active` o `email_verified_at`.
     *
     * @see Modules/User/docs/auth-security.md
     */
    public function __invoke(Request $request): JsonResponse
    {
        $success = [];
        $messages = __('user::validation');
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255',
                // 'password' => 'required',
                'password' => ['required', PasswordRule::defaults()],
                'c_password' => 'required|same:password',
            ],
            $messages,
        );
        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors()->toArray());
        }

        /** @var array{name: string, email: string, password: string} $validated */
        $validated = $validator->validated();
        $user_class = XotData::make()->getUserClass();
        /** @var UserContract */
        $user = $user_class::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        $success['token'] = $user->createToken('MyApp')->accessToken;
        $success['name'] = $user->name ?? '';

        return $this->sendResponse('User register successfully.', $success);
    }
}
