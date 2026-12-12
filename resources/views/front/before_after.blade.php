<section class="cb-before-after">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-before-after__pair">
        <figure>
            @if(!empty($data['before']))<img src="{{ $data['before'] }}" alt="{{ $data['before_alt'] ?? '' }}">@endif
            @if(!empty($data['before_text']))<figcaption>{{ $data['before_text'] }}</figcaption>@endif
        </figure>
        <figure>
            @if(!empty($data['after']))<img src="{{ $data['after'] }}" alt="{{ $data['after_alt'] ?? '' }}">@endif
            @if(!empty($data['after_text']))<figcaption>{{ $data['after_text'] }}</figcaption>@endif
        </figure>
    </div>
</section>
