@props([
    'user' => null,
    'item' => null,
    'slug0' => null,
])

@php
    $userModel = $user instanceof \Modules\User\Models\User
        ? $user
        : ($item instanceof \Modules\User\Models\User ? $item : null);

    if (! $userModel && $item instanceof \Modules\User\Models\Profile) {
        $candidateUser = $item->user;
        if ($candidateUser instanceof \Modules\User\Models\User) {
            $userModel = $candidateUser;
        }
    }

    if (! $userModel && is_string($slug0) && $slug0 !== '') {
        $userModel = \Modules\User\Models\User::query()
            ->with('profile')
            ->find($slug0);
    }

    $profileModel = $userModel?->profile;
    // Il profilo è pubblico, ma email e indirizzo sono dati personali: li vede solo il titolare (GDPR).
    $isOwner = $userModel !== null && auth()->id() === $userModel->getKey();
    $displayName = trim((string) ($userModel?->name ?? ''));
    if ($displayName === '') {
        $displayName = trim((string) (($userModel?->first_name ?? $profileModel?->first_name ?? '').' '.($userModel?->last_name ?? $profileModel?->last_name ?? '')));
    }
    if ($displayName === '') {
        $displayName = (string) __('pub_theme::profile.messages.anonymous_user.label');
    }

    $bio = trim((string) ($profileModel?->bio ?? ''));
    $email = $isOwner ? trim((string) ($userModel?->email ?? $profileModel?->email ?? '')) : '';
    $locale = trim((string) ($profileModel?->locale ?? $userModel?->lang ?? app()->getLocale()));
    $memberSince = $userModel?->created_at?->translatedFormat('F Y');
    $avatarUrl = $profileModel?->getAvatarUrl() ?? ($userModel?->profile_photo_url ?? null);
    $eventsUrl = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl('/events');
    $location = $isOwner ? trim((string) ($profileModel?->address ?? '')) : '';
@endphp

<section class="border-b border-line bg-bg text-ink">

    <div class="container-site py-14 md:py-16">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1.6fr)_minmax(320px,1fr)] lg:items-start">
            <div class="space-y-6">
                <div class="badge border border-line text-ink">
                    {{ __('pub_theme::profile.badges.public_profile.label') }}
                </div>

                <div class="flex items-start gap-5">
                    <div class="h-24 w-24 shrink-0 overflow-hidden rounded-[var(--radius-card)] bg-brand">
                        @if(is_string($avatarUrl) && $avatarUrl !== '')
                            <img src="{{ $avatarUrl }}" alt="" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center font-display text-3xl font-bold text-on-brand">
                                {{ \Illuminate\Support\Str::of($displayName)->trim()->substr(0, 1)->upper() }}
                            </div>
                        @endif
                    </div>

                    <div class="space-y-3">
                        <h1 class="font-display text-4xl font-bold tracking-[-0.03em] text-ink sm:text-5xl">
                            {{ $displayName }}
                        </h1>

                        <p class="max-w-2xl text-lg leading-8 text-muted">
                            {{ $bio !== '' ? $bio : __('pub_theme::profile.messages.short_bio_fallback.label') }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a
                        href="{{ $eventsUrl }}"
                        class="btn-primary"
                    >
                        {{ __('pub_theme::profile.actions.browse_events.label') }}
                    </a>

                    @if($isOwner)
                        <a
                            href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl('/profile/edit') }}"
                            class="btn-secondary"
                        >
                            <x-heroicon-o-pencil-square class="h-4 w-4" aria-hidden="true" />
                            {{ __('meetup::profile_edit.link') }}
                        </a>
                    @endif

                </div>
            </div>

            <aside class="card p-6">
                <h2 class="font-display text-lg font-semibold text-ink">
                    {{ __('pub_theme::profile.sections.profile_details.label') }}
                </h2>

                <dl class="mt-6 space-y-5">
                    @if($memberSince)
                        <div>
                            <dt class="text-sm font-semibold text-muted">
                                {{ __('pub_theme::profile.fields.member_since.label') }}
                            </dt>
                            <dd class="mt-1 text-base font-medium text-ink">
                                {{ $memberSince }}
                            </dd>
                        </div>
                    @endif

                    @if($email !== '')
                        <div>
                            <dt class="text-sm font-semibold text-muted">
                                {{ __('pub_theme::profile.fields.email.label') }}
                            </dt>
                            <dd class="mt-1 break-all text-base font-medium text-ink">
                                {{ $email }}
                            </dd>
                        </div>
                    @endif

                    @if($locale !== '')
                        <div>
                            <dt class="text-sm font-semibold text-muted">
                                {{ __('pub_theme::profile.fields.locale.label') }}
                            </dt>
                            <dd class="mt-1 text-base font-medium text-ink">
                                {{ strtoupper($locale) }}
                            </dd>
                        </div>
                    @endif

                    @if($location !== '')
                        <div>
                            <dt class="text-sm font-semibold text-muted">
                                {{ __('pub_theme::profile.fields.location.label') }}
                            </dt>
                            <dd class="mt-1 whitespace-pre-line text-base font-medium text-ink">
                                {{ $location }}
                            </dd>
                        </div>
                    @endif
                </dl>
            </aside>
        </div>
    </div>
</section>
