<section class="cb-team">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-team__grid">
        @foreach($data['items'] ?? [] as $item)
            <article class="cb-team__card">
                @if(!empty($item['photo']))<img src="{{ $item['photo'] }}" alt="{{ $item['name'] ?? '' }}">@endif
                @if(!empty($item['name']))<h3>{{ $item['name'] }}</h3>@endif
                @if(!empty($item['role']))<p class="cb-team__role">{{ $item['role'] }}</p>@endif
                @if(!empty($item['contacts']))<p class="cb-team__contacts">{{ $item['contacts'] }}</p>@endif
            </article>
        @endforeach
    </div>
</section>
