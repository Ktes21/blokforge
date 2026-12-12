<section class="cb-before-after">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-before-after__pair">
        <figure>@if(!empty($data['before']))<img src="{{ $data['before'] }}" alt="">@endif<figcaption>{{ $data['before_label'] ?? 'До' }}</figcaption></figure>
        <figure>@if(!empty($data['after']))<img src="{{ $data['after'] }}" alt="">@endif<figcaption>{{ $data['after_label'] ?? 'После' }}</figcaption></figure>
    </div>
</section>
