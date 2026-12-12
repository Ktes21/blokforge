<section class="cb-faq">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    @foreach($data['items'] ?? [] as $item)
        <details class="cb-faq__item"><summary>{{ $item['question'] ?? '' }}</summary><p>{{ $item['answer'] ?? '' }}</p></details>
    @endforeach
</section>
