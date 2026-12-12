<section class="cb-title-desc cb-title-desc--{{ $data['align'] ?? 'center' }}">
    @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
    @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
</section>
