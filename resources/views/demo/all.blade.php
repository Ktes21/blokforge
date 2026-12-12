<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>BlokForge — демо «все блоки» ({{ $theme }})</title>
<link rel="stylesheet" href="{{ asset('vendor/blokforge/front/constructor.css') }}">
<style>
    body { margin: 0; @if($theme === 'dark') background: #141414; @endif }
    @foreach(($themes[$theme] ?? []) as $var => $val) :root { {{ $var }}: {{ $val }}; } @endforeach
    .bf-demo-bar { max-width: var(--cb-container); margin: 0 auto; padding: 20px; font-family: sans-serif; display: flex; gap: 12px; align-items: center; }
    .bf-demo-bar a { font-weight: 700; }
    .bf-demo-key { max-width: var(--cb-container); margin: 40px auto 10px; font-family: monospace; font-size: 13px; opacity: .6; }
</style>
</head>
<body>
<div class="bf-demo-bar">
    <strong>BlokForge demo</strong>
    @foreach(array_keys($themes) as $t)
        <a href="?theme={{ $t }}">{{ $t }}</a>
    @endforeach
</div>
@foreach($blocks as $key => $html)
    <div class="bf-demo-key">{{ $key }}</div>
    {!! $html !!}
@endforeach
</body>
</html>
