<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Конструктор — {{ $carrierLabel }} #{{ $model->getKey() }}</title>
<link rel="stylesheet" href="{{ asset('vendor/blokforge/front/constructor.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/blokforge/admin/constructor-admin.css') }}">
</head>
<body class="cb-admin-page">
<header class="cb-admin-topbar">
    <div class="cb-admin-topbar__left">
        <button type="button" class="cb-admin-btn cb-admin-btn--ghost" onclick="history.back()">← Назад</button>
        <h1 class="cb-admin-topbar__title">Конструктор: {{ $carrierLabel }} #{{ $model->getKey() }}</h1>
        <span class="cb-admin-topbar__version">BlokForge v{{ $packageVersion }}</span>
    </div>
    <div class="cb-admin-topbar__right">
        <span class="cb-admin-save-status" id="cb-save-status"></span>
        <button type="button" class="cb-admin-btn" id="cb-add-open">+ Добавить блок</button>
        <button type="button" class="cb-admin-btn cb-admin-btn--primary" id="cb-save">Сохранить</button>
    </div>
</header>

<main class="cb-admin-main">
    @if(!empty($unknown))
        <div class="cb-admin-notice">
            <strong>Блоки неизвестного типа (сохранены, не редактируются):</strong>
            @foreach($unknown as $u) <span class="cb-admin-notice__item">#{{ $u['id'] }} — {{ $u['type'] }}</span> @endforeach
            <p>Они останутся на странице и в данных как есть. Чтобы их редактировать, обновите пакет до версии, где этот тип есть.</p>
        </div>
    @endif

    <div class="cb-admin-list" id="cb-list">
        @foreach($cards as $i => $card)
            @include('blokforge::admin.card', ['card' => $card, 'typeDef' => $types[$card['type']], 'forms' => $forms, 'uid' => 'b'.$card['id']])
        @endforeach
    </div>

    <p class="cb-admin-empty" id="cb-empty" @if(count($cards) > 0) hidden @endif>Блоков пока нет. Нажмите «Добавить блок».</p>
</main>

{{-- Hidden templates for every block type (cloned by JS when adding). --}}
@foreach($types as $key => $typeDef)
    <template id="cb-tpl-{{ $key }}">
        @include('blokforge::admin.card', ['card' => ['id' => null, 'type' => $key, 'title' => $typeDef['title'], 'is_active' => true, 'data' => $typeDef['defaults'], 'readonly' => false], 'typeDef' => $typeDef, 'forms' => $forms, 'uid' => 'new-'.$key])
    </template>
@endforeach

{{-- Add-block modal --}}
<div class="cb-admin-modal" id="cb-modal" hidden>
    <div class="cb-admin-modal__backdrop" data-cb-modal-close></div>
    <div class="cb-admin-modal__panel">
        <div class="cb-admin-modal__head">
            <h2>Добавить блок</h2>
            <button type="button" class="cb-admin-btn cb-admin-btn--ghost" data-cb-modal-close>✕</button>
        </div>
        <input type="search" class="cb-admin-input cb-admin-modal__search" id="cb-modal-search" placeholder="Поиск блока…">
        <div class="cb-admin-modal__grid">
            @foreach($types as $key => $typeDef)
                <button type="button" class="cb-admin-modal__type" data-type="{{ $key }}" data-title="{{ mb_strtolower($typeDef['title'].' '.$typeDef['description']) }}">
                    <strong>{{ $typeDef['title'] }}</strong>
                    <span>{{ $typeDef['description'] }}</span>
                </button>
            @endforeach
        </div>
    </div>
</div>

<script>
    window.__cb = {
        previewWidth: {{ $previewWidth }},
        forms: @json($forms),
        csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        urls: {
            preview: "{{ route('blokforge.preview') }}",
            media: "{{ route('blokforge.media.store') }}",
            update: "{{ route('blokforge.editor.update', ['carrier' => $carrier, 'id' => $model->getKey()]) }}",
        },
    };
</script>
<script src="{{ asset('vendor/blokforge/admin/constructor-admin.js') }}"></script>
</body>
</html>
