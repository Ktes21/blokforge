{{-- Renders a structured button action. $button = ['text' => ..., 'action' => ['type' => ..., 'value' => ...]] --}}
@php($action = $button['action'] ?? ['type' => 'none'])
@if(($button['text'] ?? '') !== '' && ($action['type'] ?? 'none') !== 'none')
    @switch($action['type'])
        @case('form')
            <button type="button" class="cb-btn" data-blokforge-form="{{ $action['value'] ?? '' }}">{{ $button['text'] }}</button>
            @break
        @case('tel')
            <a class="cb-btn" href="tel:{{ preg_replace('/[^+0-9]/', '', $action['value'] ?? '') }}">{{ $button['text'] }}</a>
            @break
        @case('file')
            <a class="cb-btn" href="{{ $action['value'] ?? '#' }}" download>{{ $button['text'] }}</a>
            @break
        @case('anchor')
            <a class="cb-btn" href="#{{ $action['value'] ?? '' }}">{{ $button['text'] }}</a>
            @break
        @default
            <a class="cb-btn" href="{{ $action['value'] ?? '#' }}">{{ $button['text'] }}</a>
    @endswitch
@endif
