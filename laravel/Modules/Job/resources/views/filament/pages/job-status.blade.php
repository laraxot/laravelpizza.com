<?php

declare(strict_types=1);
?>
<x-filament-panels::page>
    {{-- Comandi delle code in due gruppi: manutenzione (grigi) e pulizia (rossi, chiedono conferma). Il comando artisan è nel tooltip. --}}
    <x-filament::section :description="__('job::job_status.commands_description')">
        <x-slot name="heading">{{ __('job::job_status.commands_heading') }}</x-slot>
        @foreach (['safe' => false, 'danger' => true] as $group => $danger)
            <p class="text-sm font-medium" style="margin: {{ $danger ? '1.25rem' : '0' }} 0 .5rem;">{{ __('job::job_status.groups.'.$group) }}</p>
            <div class="flex flex-wrap gap-2">
                @foreach (array_filter($acts, static fn (object $act): bool => $act->danger === $danger) as $act)
                    <x-filament::button
                        wire:click="artisan('{{ $act->name }}')"
                        :wire:confirm="$act->danger ? __('job::job_status.confirm') : null"
                        :color="$act->danger ? 'danger' : 'gray'"
                        :outlined="$act->danger"
                        :tooltip="$act->name"
                        size="sm"
                        wire:loading.attr="disabled"
                        wire:target="artisan('{{ $act->name }}')"
                    >
                        {{ $act->label }}
                    </x-filament::button>
                @endforeach
            </div>
        @endforeach
    </x-filament::section>

    @if ($out !== '')
        <x-filament::section>
            <x-slot name="heading">{{ __('job::job_status.output') }}</x-slot>
            <pre class="overflow-auto whitespace-pre-wrap text-xs">{{ $out }}</pre>
        </x-filament::section>
    @endif
</x-filament-panels::page>
