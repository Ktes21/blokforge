<section class="cb-video">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    @if(!empty($data['video_url']))
        <div class="cb-video__frame"><iframe src="{{ $data['video_url'] }}" loading="lazy" allowfullscreen title="{{ $data['title'] ?? 'Видео' }}"></iframe></div>
    @endif
</section>
