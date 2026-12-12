<section class="cb-cta-form" @if(!empty($data['bg_image'])) style="background-image:url('{{ $data['bg_image'] }}')" @endif>
    <div class="cb-cta-form__body">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
    </div>
    {{-- Inputs are chosen by the block toggles (show_name/show_phone/show_email,
         consent on by default); submission goes to the registry form in $data['form']. --}}
    <form class="cb-cta-form__form" data-blokforge-form="{{ $data['form'] ?? 'lead' }}">
        @if($data['show_name'] ?? true)<input type="text" name="name" placeholder="Имя">@endif
        @if($data['show_phone'] ?? true)<input type="tel" name="phone" placeholder="Телефон">@endif
        @if($data['show_email'] ?? false)<input type="email" name="email" placeholder="Почта">@endif
        @if($data['consent'] ?? true)<label class="cb-cta-form__consent"><input type="checkbox" name="consent" checked required> Согласен на обработку персональных данных</label>@endif
        <button type="submit" class="cb-btn">{{ $data['button_text'] ?? 'Отправить' }}</button>
    </form>
</section>
