{{-- Renders editor fields from a block definition schema.
     Variables: $fields (schema), $values (current form values), $prefix
     (input name prefix, e.g. blocks[uid][data]), $types (registry, for
     nothing here), $forms (form options for form_ref/action), $readonly. --}}
@foreach($fields as $field)
    @php
        $name = $field['name'];
        $value = $values[$name] ?? ($field['default'] ?? null);
        $inputName = $prefix.'['.$name.']';
        $required = !empty($field['required']);
        $disabled = !empty($readonly) ? 'disabled' : '';
        $type = $field['type'] ?? 'text';
    @endphp
    <div class="cb-admin-field cb-admin-field--{{ $type }}" data-field="{{ $name }}" data-field-type="{{ $type }}">
        <label class="cb-admin-field__label">
            {{ $field['label'] ?? $name }}
            @if($required)<span class="cb-admin-field__required" title="Обязательное поле">*</span>@endif
        </label>

        @if($type === 'text')
            <input type="text" class="cb-admin-input" name="{{ $inputName }}" value="{{ $value }}" {{ $disabled }} @if($required) required @endif>
        @elseif($type === 'textarea')
            <textarea class="cb-admin-input cb-admin-textarea" name="{{ $inputName }}" rows="3" {{ $disabled }} @if($required) required @endif>{{ $value }}</textarea>
        @elseif($type === 'wysiwyg')
            <textarea class="cb-admin-input cb-admin-wysiwyg" name="{{ $inputName }}" rows="6" {{ $disabled }} @if($required) required @endif>{{ $value }}</textarea>
            <p class="cb-admin-field__hint">Текст с разметкой: абзацы, подзаголовки, списки.</p>
        @elseif($type === 'select')
            <select class="cb-admin-input" name="{{ $inputName }}" {{ $disabled }}>
                @foreach($field['options'] ?? [] as $optValue => $optLabel)
                    <option value="{{ $optValue }}" @selected((string)$value === (string)$optValue)>{{ $optLabel }}</option>
                @endforeach
            </select>
        @elseif($type === 'link')
            <input type="url" class="cb-admin-input" name="{{ $inputName }}" value="{{ $value }}" placeholder="https://…" {{ $disabled }} @if($required) required @endif>
        @elseif($type === 'toggle')
            <label class="cb-admin-toggle">
                <input type="checkbox" class="cb-admin-toggle__input" name="{{ $inputName }}" value="1" @checked(!empty($value)) {{ $disabled }}>
                <span class="cb-admin-toggle__track"></span>
                <span class="cb-admin-toggle__text">{{ !empty($value) ? 'Включено' : 'Выключено' }}</span>
            </label>
        @elseif($type === 'color' || $type === 'color_alpha')
            <div class="cb-admin-color">
                <input type="color" class="cb-admin-color__picker" value="{{ $value ?: '#295eff' }}" {{ $disabled }} data-color-picker>
                <input type="text" class="cb-admin-input cb-admin-color__hex" name="{{ $inputName }}" value="{{ $value }}" placeholder="#295eff" {{ $disabled }}>
            </div>
            @if($type === 'color_alpha')<p class="cb-admin-field__hint">Прозрачность — в hex с альфой: #RRGGBBAA.</p>@endif
        @elseif($type === 'image' || $type === 'file')
            @php($slot = ($slots[(($slotPrefix ?? '').$name)] ?? null))
            <div class="cb-admin-media" data-media-field="{{ $name }}" data-slot="{{ $slot ? json_encode($slot) : '' }}">
                <input type="hidden" name="{{ $inputName }}" value="{{ $value }}" class="cb-admin-media__value" {{ $disabled }}>
                <div class="cb-admin-media__preview">
                    @if($type === 'image' && !empty($value))
                        <img src="{{ $value }}" alt="">
                    @elseif($type === 'file' && !empty($value))
                        <span class="cb-admin-media__file">{{ basename($value) }}</span>
                    @else
                        <span class="cb-admin-media__empty">Файл не выбран</span>
                    @endif
                </div>
                <div class="cb-admin-media__actions">
                    <label class="cb-admin-btn cb-admin-btn--small">Выбрать файл
                        <input type="file" class="cb-admin-media__fileinput" hidden {{ $disabled }} accept="{{ $type === 'image' ? 'image/*' : '' }}">
                    </label>
                    <button type="button" class="cb-admin-btn cb-admin-btn--ghost cb-admin-btn--small cb-admin-media__remove">Убрать</button>
                </div>
                @if($slot)<p class="cb-admin-field__hint">Слот {{ $slot['width'] }}×{{ $slot['height'] }}, {{ $slot['fit'] }}. {{ $slot['hint'] ?? '' }}</p>@endif
                <p class="cb-admin-field__warning" hidden></p>
            </div>
        @elseif($type === 'form_ref')
            <select class="cb-admin-input" name="{{ $inputName }}" {{ $disabled }}>
                @foreach($forms as $formKey => $formTitle)
                    <option value="{{ $formKey }}" @selected((string)$value === (string)$formKey)>{{ $formTitle }}</option>
                @endforeach
            </select>
            <p class="cb-admin-field__hint">Форма из реестра пакета. Новые формы появляются здесь сами.</p>
        @elseif($type === 'action')
            @php
                $btn = is_array($value) ? $value : [];
                $btnText = $btn['text'] ?? '';
                $btnAction = $btn['action'] ?? [];
                $btnType = $btnAction['type'] ?? 'none';
                $btnValue = $btnAction['value'] ?? '';
                $btnColor = $btn['color'] ?? '';
            @endphp
            <div class="cb-admin-action">
                @if(empty($field['action_only']))
                    <input type="text" class="cb-admin-input" name="{{ $inputName }}[text]" value="{{ $btnText }}" placeholder="Текст кнопки" {{ $disabled }}>
                @else
                    <p class="cb-admin-field__hint">Текст кнопки — «{{ $field['fixed_text'] ?? 'Выбрать' }}», задаётся только действие.</p>
                @endif
                <select class="cb-admin-input cb-admin-action__type" name="{{ $inputName }}[action][type]" {{ $disabled }}>
                    <option value="none" @selected($btnType === 'none')>Без кнопки</option>
                    <option value="link" @selected($btnType === 'link')>Ссылка (URL вручную)</option>
                    <option value="page" @selected($btnType === 'page')>Страница проекта</option>
                    <option value="form" @selected($btnType === 'form')>Форма (модалка)</option>
                    <option value="tel" @selected($btnType === 'tel')>Телефон</option>
                    <option value="anchor" @selected($btnType === 'anchor')>Якорь на блок страницы</option>
                    <option value="file" @selected($btnType === 'file')>Скачать файл</option>
                </select>
                <span class="cb-admin-action__value" data-action-type="{{ $btnType }}">
                    @if($btnType === 'form')
                        <select class="cb-admin-input" name="{{ $inputName }}[action][value]" {{ $disabled }}>
                            @foreach($forms as $formKey => $formTitle)
                                <option value="{{ $formKey }}" @selected((string)$btnValue === (string)$formKey)>{{ $formTitle }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" class="cb-admin-input" name="{{ $inputName }}[action][value]" value="{{ $btnValue }}" placeholder="{{ $btnType === 'tel' ? '+375 …' : ($btnType === 'anchor' ? 'id блока' : 'Значение') }}" {{ $disabled }}>
                    @endif
                </span>
                @if(!empty($field['with_color']))
                    <div class="cb-admin-color">
                        <input type="color" class="cb-admin-color__picker" value="{{ $btnColor ?: '#295eff' }}" {{ $disabled }} data-color-picker>
                        <input type="text" class="cb-admin-input cb-admin-color__hex" name="{{ $inputName }}[color]" value="{{ $btnColor }}" placeholder="Цвет кнопки">
                    </div>
                @endif
            </div>
        @elseif($type === 'repeater')
            @php($rows = is_array($value) ? array_values($value) : [])
            <div class="cb-admin-repeater" data-repeater="{{ $name }}" data-max="{{ $field['max'] ?? '' }}">
                <div class="cb-admin-repeater__rows">
                    @foreach($rows as $i => $row)
                        <div class="cb-admin-repeater__row" data-row="{{ $i }}">
                            <div class="cb-admin-repeater__row-head">
                                <span class="cb-admin-repeater__row-title">#{{ $i + 1 }}</span>
                                <button type="button" class="cb-admin-btn cb-admin-btn--ghost cb-admin-btn--small cb-admin-repeater__remove">Удалить</button>
                            </div>
                            @include('blokforge::admin.fields', ['fields' => $field['fields'] ?? [], 'values' => $row, 'prefix' => $inputName.'['.$i.']', 'forms' => $forms, 'readonly' => $readonly ?? false, 'slots' => $slots, 'slotPrefix' => (($slotPrefix ?? '').$name.'.')])
                        </div>
                    @endforeach
                </div>
                <template class="cb-admin-repeater__template">
                    <div class="cb-admin-repeater__row" data-row="__INDEX__">
                        <div class="cb-admin-repeater__row-head">
                            <span class="cb-admin-repeater__row-title">#</span>
                            <button type="button" class="cb-admin-btn cb-admin-btn--ghost cb-admin-btn--small cb-admin-repeater__remove">Удалить</button>
                        </div>
                        @include('blokforge::admin.fields', ['fields' => $field['fields'] ?? [], 'values' => [], 'prefix' => $inputName.'[__INDEX__]', 'forms' => $forms, 'readonly' => $readonly ?? false, 'slots' => $slots, 'slotPrefix' => (($slotPrefix ?? '').$name.'.')])
                    </div>
                </template>
                <button type="button" class="cb-admin-btn cb-admin-btn--small cb-admin-repeater__add">+ Добавить</button>
                @if(!empty($field['max']))<p class="cb-admin-field__hint">Не больше {{ $field['max'] }}.</p>@endif
            </div>
        @else
            <input type="text" class="cb-admin-input" name="{{ $inputName }}" value="{{ is_scalar($value) ? $value : '' }}" {{ $disabled }}>
        @endif
    </div>
@endforeach
