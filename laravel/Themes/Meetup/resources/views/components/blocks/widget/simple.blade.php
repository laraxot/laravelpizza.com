<div class="widget-simple">
    @if(isset($to) && $to)
        <a href="{{ $to }}" 
           class="{{ $class ?? 'btn btn-primary' }}"
           @if(isset($external) && $external) target="_blank" @endif>
            @if(isset($icon) && $icon)
                <i class="{{ $icon }}"></i>
            @endif
            {{ $label ?? __('pub_theme::common.actions.go.label') }}
        </a>
    @else
        <button class="{{ $class ?? 'btn btn-primary' }}" disabled>
            @if(isset($icon) && $icon)
                <i class="{{ $icon }}"></i>
            @endif
            {{ $label ?? __('pub_theme::common.actions.go.label') }}
        </button>
    @endif
</div>
