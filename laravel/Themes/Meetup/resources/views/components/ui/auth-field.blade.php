{{-- Campo di un form di autenticazione: etichetta, input Livewire, errore collegato con aria-describedby.
     Classi field* del design system (Themes/Meetup/docs/design-system.md): leggibile nei due temi. --}}
@props(['label', 'id', 'type' => 'text', 'autocomplete' => null, 'autofocus' => false])

@php $model = $attributes->wire('model')->value(); @endphp

<div>
    <label for="{{ $id }}" class="field-label">{{ $label }}</label>
    <input
        {{ $attributes->whereStartsWith('wire:model') }}
        id="{{ $id }}"
        name="{{ $id }}"
        type="{{ $type }}"
        @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if($autofocus) autofocus @endif
        required
        @error($model) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
        class="field @error($model) border-brand @enderror"
    />
    @error($model)
        <p id="{{ $id }}-error" class="field-error">{{ $message }}</p>
    @enderror
</div>
