<section class="cb-cta-form">
    <div class="cb-cta-form__body">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
    </div>
    {{-- Form body is rendered by the forms registry handler for key $data['form']. --}}
    <div class="cb-cta-form__form" data-blokforge-form="{{ $data['form'] ?? 'lead' }}" data-blokforge-submit="{{ $data['button_text'] ?? 'Отправить' }}"></div>
</section>
