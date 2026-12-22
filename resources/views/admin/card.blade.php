{{-- One editor card: content form + live preview. Variables: $card, $typeDef, $forms, $uid. --}}
<article class="cb-admin-card @if(!($card['is_active'] ?? true)) cb-admin-card--inactive @endif @if(!empty($card['readonly'])) cb-admin-card--readonly @endif"
    data-uid="{{ $uid }}" data-type="{{ $card['type'] }}" @if(!empty($card['id'])) data-id="{{ $card['id'] }}" @endif>
    <header class="cb-admin-card__head">
        <span class="cb-admin-card__drag" title="Перетащить для изменения порядка" draggable="true">⋮⋮</span>
        <h3 class="cb-admin-card__title">{{ $card['title'] }}</h3>
        <span class="cb-admin-card__type">{{ $card['type'] }}</span>
        @if(!empty($card['readonly']))<span class="cb-admin-card__badge">Только чтение — данные новее пакета</span>@endif
        <span class="cb-admin-card__spacer"></span>
        <label class="cb-admin-card__active" title="Показывать блок на сайте">
            <input type="checkbox" class="cb-admin-card__active-input" @checked($card['is_active'] ?? true) @if(!empty($card['readonly'])) disabled @endif> Активен
        </label>
        <button type="button" class="cb-admin-btn cb-admin-btn--ghost cb-admin-btn--small cb-admin-card__up" title="Выше">↑</button>
        <button type="button" class="cb-admin-btn cb-admin-btn--ghost cb-admin-btn--small cb-admin-card__down" title="Ниже">↓</button>
        <button type="button" class="cb-admin-btn cb-admin-btn--ghost cb-admin-btn--small cb-admin-card__duplicate" title="Дублировать">⧉</button>
        <button type="button" class="cb-admin-btn cb-admin-btn--ghost cb-admin-btn--small cb-admin-card__collapse" title="Свернуть">—</button>
        <button type="button" class="cb-admin-btn cb-admin-btn--danger cb-admin-btn--small cb-admin-card__delete" title="Удалить блок">✕</button>
    </header>
    <div class="cb-admin-card__body">
        <div class="cb-admin-card__form">
            @include('blokforge::admin.fields', ['fields' => $typeDef['fields'], 'values' => $card['data'] ?? [], 'prefix' => 'blocks['.$uid.'][data]', 'forms' => $forms, 'readonly' => $card['readonly'] ?? false, 'slots' => $typeDef['slots'] ?? []])
        </div>
        <div class="cb-admin-card__preview">
            <div class="cb-admin-preview">
                <div class="cb-admin-preview__toolbar"><span>Живой предпросмотр</span><button type="button" class="cb-admin-btn cb-admin-btn--ghost cb-admin-btn--small cb-admin-preview__refresh">Обновить</button></div>
                <div class="cb-admin-preview__viewport"><div class="cb-admin-preview__inner"><p class="cb-admin-preview__loading">Загрузка предпросмотра…</p></div></div>
            </div>
        </div>
    </div>
</article>
