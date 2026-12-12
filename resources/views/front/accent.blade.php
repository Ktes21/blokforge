<section class="cb-accent">
    <blockquote class="cb-accent__quote">{{ $data['text'] ?? '' }}</blockquote>
    @if(!empty($data['author']))<p class="cb-accent__author">{{ $data['author'] }}</p>@endif
</section>
