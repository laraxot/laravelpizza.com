<?php

declare(strict_types=1);

namespace Modules\Job\Http\Livewire;

use Illuminate\Contracts\Support\Renderable;
use Livewire\Component;
use Modules\Job\Events\PublicEvent;
use Modules\Xot\Actions\GetViewAction;

class Broad extends Component
{
    /**
     * Untyped to match HandlesEvents::$listeners.
     *
     * @var array<string, string>
     */
    protected $listeners = [
        'echo:public,PublicEvent' => 'notifyEvent',
    ];

    public function render(): Renderable
    {
        $view = app(GetViewAction::class)->execute();

        return view($view);
    }

    public function try(): void
    {
        session()->flash('message', 'try ['.now().']');
        // OrderShipped::dispatch();
        // event(new PublicEvent('test'));
        PublicEvent::dispatch();
    }

    /**
     * Ascolta `PublicEvent` sul canale pubblico e lo segnala con un messaggio flash. Prima terminava con `dd('fine')`,
     * che interrompeva la risposta Livewire: il messaggio non arrivava mai alla pagina.
     *
     * @see Modules/Xot/docs/no-debug-calls-in-app-code.md
     */
    public function notifyEvent(): void
    {
        session()->flash('message', 'notifyEvent ['.now().']');
    }
}
