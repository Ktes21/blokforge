<?php

namespace BlokForge\Blocks\Demo;

/**
 * Sample data for the demo stand and theme presets. Samples are JSON
 * decoded at runtime to keep this file compact; every sample satisfies
 * the required fields of its block definition.
 */
class DemoData
{
    public static function samples(): array
    {
        return json_decode(self::json(), true);
    }

    /** Theme presets for the demo stand: CSS variable overrides. */
    public static function themes(): array
    {
        return [
            'default' => [],
            'dark' => [
                '--cb-color-text' => '#f5f5f5',
                '--cb-color-muted' => '#bdbdbd',
                '--cb-color-accent' => '#f3d104',
                '--cb-color-surface' => '#1e1e1e',
                '--cb-color-surface-alt' => '#2a2a2a',
            ],
            'narrow' => [
                '--cb-container' => '700px',
                '--cb-radius' => '16px',
                '--cb-section-gap' => '24px',
            ],
        ];
    }

    private static function json(): string
    {
        return <<<'JSON'
{
    "intro": {
        "title": "Ознакомительный блок",
        "text": "Короткое описание, которое показывает ритм текста в базовой теме.",
        "image": "https://picsum.photos/seed/bf-intro/1400/600",
        "image_alt": "Демо-фото",
        "button": {
            "text": "Подробнее",
            "action": {
                "type": "link",
                "value": "#"
            }
        }
    },
    "text": {
        "body": "<p>Первый абзац простого текста на всю ширину.</p><h3>Подзаголовок</h3><p>Второй абзац со списком:</p><ul><li>Пункт один</li><li>Пункт два</li></ul>"
    },
    "contacts": {
        "title": "Контакты",
        "subtitle": "Мы на связи",
        "text": "Описание блока контактов.",
        "items": [
            {
                "icon": "address",
                "label": "Адрес",
                "value": "г. Гродно, ул. Примерная, 1"
            },
            {
                "icon": "phone",
                "label": "Телефон",
                "value": "+375 29 000-00-00"
            },
            {
                "icon": "phone",
                "label": "Телефон",
                "value": "+375 33 000-00-00"
            },
            {
                "icon": "email",
                "label": "Почта",
                "value": "hello@example.by"
            },
            {
                "icon": "clock",
                "label": "Время работы",
                "value": "Пн–Пт 9:00–18:00"
            }
        ],
        "socials": [
            {
                "icon": "telegram",
                "link": "#"
            },
            {
                "icon": "instagram",
                "link": "#"
            }
        ],
        "button": {
            "text": "Написать нам",
            "action": {
                "type": "form",
                "value": "lead"
            },
            "color": "#295eff"
        },
        "side_type": "photo",
        "image": "https://picsum.photos/seed/bf-contacts/1380/746",
        "image_alt": "Офис"
    },
    "bg_text": {
        "image": "https://picsum.photos/seed/bf-bg/1600/900",
        "overlay": "50",
        "title": "Текст с фоном",
        "subtitle": "Подзаголовок",
        "text": "Описание поверх затемнённого фото."
    },
    "bg_text_counter": {
        "image": "https://picsum.photos/seed/bf-bgc/1600/900",
        "overlay": "50",
        "title": "Текст с фоном и счётчики",
        "subtitle": "",
        "text": "Описание секции.",
        "items": [
            {
                "value": "12",
                "caption": "лет на рынке"
            },
            {
                "value": "350+",
                "caption": "проектов"
            },
            {
                "value": "40",
                "caption": "специалистов"
            }
        ]
    },
    "logos": {
        "items": [
            {
                "image": "https://picsum.photos/seed/bf-logo1/220/50",
                "alt": "Логотип 1",
                "link": ""
            },
            {
                "image": "https://picsum.photos/seed/bf-logo2/220/50",
                "alt": "Логотип 2",
                "link": ""
            }
        ]
    },
    "tiles": {
        "bg_color": "#f4f4f4",
        "title": "Плитки",
        "description": "Описание секции плиток.",
        "show_numbers": true,
        "items": [
            {
                "image": "https://picsum.photos/seed/bf-tile1/630/350",
                "title": "Первая плитка",
                "text": "Текст плитки."
            },
            {
                "image": "https://picsum.photos/seed/bf-tile2/630/350",
                "title": "Вторая плитка",
                "text": "Текст плитки."
            },
            {
                "title": "Плитка без фото",
                "text": "Только заголовок и текст."
            }
        ]
    },
    "accent": {
        "color": "#f3d104",
        "title": "Акцентный блок",
        "text": "Короткое акцентное описание."
    },
    "promo": {
        "bg_color": "#f4f4f4",
        "image": "https://picsum.photos/seed/bf-promo1/1358/522",
        "image_alt": "Промо 1",
        "image2": "https://picsum.photos/seed/bf-promo2/1358/522",
        "image2_alt": "Промо 2",
        "title": "Промо блок",
        "text": "Описание промо.",
        "buttons": [
            {
                "button": {
                    "text": "Первая кнопка",
                    "action": {
                        "type": "link",
                        "value": "#"
                    },
                    "color": "#295eff"
                }
            },
            {
                "button": {
                    "text": "Вторая кнопка",
                    "action": {
                        "type": "form",
                        "value": "lead"
                    },
                    "color": "#f04840"
                }
            }
        ]
    },
    "two_photos": {
        "items": [
            {
                "image": "https://picsum.photos/seed/bf-two1/1380/746",
                "caption": "Подпись первого фото"
            },
            {
                "image": "https://picsum.photos/seed/bf-two2/1380/746",
                "caption": "Подпись второго фото"
            }
        ]
    },
    "map": {
        "embed": "<iframe src=\"https://www.openstreetmap.org/export/embed.html?bbox=23.8,53.6,23.9,53.7\" loading=\"lazy\"></iframe>"
    },
    "title_desc": {
        "title": "Заголовок с описанием",
        "text": "Описание под заголовком по центру секции."
    },
    "services": {
        "title": "Услуги",
        "items": [
            {
                "bg_color": "#f4f4f4",
                "title": "Первая услуга",
                "image": "https://picsum.photos/seed/bf-srv1/600/422"
            },
            {
                "bg_color": "#ffffff",
                "title": "Вторая услуга",
                "image": "https://picsum.photos/seed/bf-srv2/600/422"
            }
        ]
    },
    "info_photo": {
        "image": "https://picsum.photos/seed/bf-info/2310/1068",
        "image_alt": "Инфо-фото",
        "title": "Инфо блок с фото",
        "text": "Описание инфо-блока.",
        "tags": [
            {
                "text": "Важно",
                "color": "#f04840"
            },
            {
                "text": "Срочно",
                "color": "#f3d104"
            }
        ]
    },
    "steps_new": {
        "title": "Шаги",
        "items": [
            {
                "title": "Шаг один",
                "text": "Описание шага."
            },
            {
                "title": "Шаг два",
                "text": "Описание шага."
            },
            {
                "title": "Шаг три",
                "text": "Описание шага."
            }
        ],
        "final_title": "Готово",
        "final_color": "#295eff"
    },
    "faq_new": {
        "title": "Вопросы и ответы",
        "items": [
            {
                "question": "Первый вопрос?",
                "answer": "Развёрнутый ответ на первый вопрос."
            },
            {
                "question": "Второй вопрос?",
                "answer": "Ответ на второй вопрос."
            }
        ]
    },
    "info_accent": {
        "bg_mode": "gradient",
        "bg_color": "#295eff",
        "bg_color2": "#7aa2ff",
        "image": "https://picsum.photos/seed/bf-ia/1144/616",
        "image_alt": "Иллюстрация",
        "title": "Инфо-акцент",
        "accent_text": "Акцентный текст со ссылкой",
        "accent_link": "#",
        "text": "Описание блока."
    },
    "full_photo": {
        "image": "https://picsum.photos/seed/bf-full/1600/500",
        "caption": "Подпись под фото на всю ширину"
    },
    "photo_text": {
        "image": "https://picsum.photos/seed/bf-pt/2310/1068",
        "image_alt": "Фото",
        "title": "Фото и текст",
        "text": "Описание рядом с большим фото.",
        "button": {
            "text": "Кнопка",
            "action": {
                "type": "link",
                "value": "#"
            }
        }
    },
    "photo_desc_row": {
        "title": "Фото с описаниями",
        "items": [
            {
                "image": "https://picsum.photos/seed/bf-pdr1/900/500",
                "title": "Карточка один",
                "text": "Описание карточки."
            },
            {
                "image": "https://picsum.photos/seed/bf-pdr2/900/500",
                "title": "Карточка два",
                "text": "Описание карточки."
            }
        ]
    },
    "color_slider": {
        "title": "Слайдер цветов",
        "show_colors": true,
        "items": [
            {
                "image": "https://picsum.photos/seed/bf-cs1/2266/700",
                "name": "Синий",
                "color": "#295eff"
            },
            {
                "image": "https://picsum.photos/seed/bf-cs2/2266/700",
                "name": "Красный",
                "color": "#f04840"
            }
        ]
    },
    "tabs": {
        "color_active": "#295eff",
        "color_inactive": "#f4f4f4",
        "title": "Вкладки",
        "items": [
            {
                "label": "Вкладка 1",
                "title": "Заголовок первой вкладки",
                "text": "Содержимое первой вкладки.",
                "image": "https://picsum.photos/seed/bf-tab1/2310/1068"
            },
            {
                "label": "Вкладка 2",
                "title": "Заголовок второй вкладки",
                "text": "Содержимое второй вкладки.",
                "image": "https://picsum.photos/seed/bf-tab2/2310/1068"
            }
        ]
    },
    "links_list": {
        "title": "Список ссылок",
        "items": [
            {
                "text": "Первая ссылка",
                "href": "#"
            },
            {
                "text": "Вторая ссылка",
                "href": "#"
            }
        ]
    },
    "links_accordion": {
        "title": "Аккордеон ссылок",
        "groups": [
            {
                "title": "Раздел один",
                "links": [
                    {
                        "text": "Ссылка",
                        "href": "#"
                    },
                    {
                        "text": "Ещё ссылка",
                        "href": "#"
                    }
                ]
            },
            {
                "title": "Раздел два",
                "links": [
                    {
                        "text": "Ссылка",
                        "href": "#"
                    }
                ]
            }
        ]
    },
    "reviews": {
        "title": "Отзывы",
        "items": [
            {
                "author": "Анна",
                "rating": "5",
                "text": "Отличная работа, всё в срок.",
                "photo": "https://picsum.photos/seed/bf-rev1/200/200",
                "date": "ноябрь 2026"
            },
            {
                "author": "Игорь",
                "rating": "4",
                "text": "Хороший результат.",
                "photo": "",
                "date": "октябрь 2026"
            }
        ]
    },
    "pricing": {
        "title": "Цены и тарифы",
        "accent_color": "#295eff",
        "items": [
            {
                "name": "Старт",
                "price": "100 BYN",
                "description": "Базовый тариф.",
                "features": "Пункт один\nПункт два",
                "button": {
                    "text": "Выбрать",
                    "action": {
                        "type": "form",
                        "value": "lead"
                    }
                },
                "featured": false
            },
            {
                "name": "Про",
                "price": "300 BYN",
                "description": "Расширенный тариф.",
                "features": "Всё из «Старт»\nПункт три",
                "button": {
                    "text": "Выбрать",
                    "action": {
                        "type": "form",
                        "value": "lead"
                    }
                },
                "featured": true
            }
        ]
    },
    "video": {
        "title": "Видео",
        "video_url": "https://www.youtube.com/embed/dQw4w9WgXcQ"
    },
    "cta_form": {
        "bg_image": "https://picsum.photos/seed/bf-cta/1600/500",
        "bg_image_alt": "Фон формы",
        "title": "Оставьте заявку",
        "text": "Перезвоним в течение рабочего дня.",
        "show_name": true,
        "show_phone": true,
        "show_email": false,
        "consent": true,
        "form": "lead",
        "button_text": "Отправить"
    },
    "gallery_slider": {
        "items": [
            {
                "image": "https://picsum.photos/seed/bf-gal1/1400/600",
                "link": "#"
            },
            {
                "image": "https://picsum.photos/seed/bf-gal2/1400/600",
                "link": ""
            }
        ]
    },
    "before_after": {
        "title": "До / После",
        "before": "https://picsum.photos/seed/bf-ba1/1380/900",
        "before_alt": "До",
        "before_text": "Состояние до начала работ.",
        "after": "https://picsum.photos/seed/bf-ba2/1380/900",
        "after_alt": "После",
        "after_text": "Результат после завершения."
    },
    "team": {
        "title": "Наша команда",
        "items": [
            {
                "photo": "https://picsum.photos/seed/bf-team1/450/560",
                "name": "Иван Иванов",
                "role": "Директор",
                "contacts": "ivan@example.by"
            },
            {
                "photo": "https://picsum.photos/seed/bf-team2/450/560",
                "name": "Мария Петрова",
                "role": "Менеджер",
                "contacts": "+375 29 000-00-00"
            }
        ]
    },
    "cases": {
        "title": "Кейсы",
        "items": [
            {
                "image": "https://picsum.photos/seed/bf-case1/900/600",
                "title": "Первый кейс",
                "link": "#"
            },
            {
                "image": "https://picsum.photos/seed/bf-case2/900/600",
                "title": "Второй кейс",
                "link": "#"
            }
        ]
    },
    "table": {
        "title": "Таблица",
        "columns": [
            {
                "title": "Колонка 1"
            },
            {
                "title": "Колонка 2"
            }
        ],
        "rows": [
            {
                "cells": "Ячейка 1 | Ячейка 2"
            },
            {
                "cells": "Ячейка 3 | Ячейка 4"
            }
        ]
    },
    "files": {
        "title": "Документы и прайсы",
        "items": [
            {
                "title": "Прайс-лист",
                "file": "/demo/price.pdf"
            },
            {
                "title": "Договор",
                "file": "/demo/contract.docx"
            }
        ]
    },
    "timeline": {
        "title": "История",
        "items": [
            {
                "date": "2015",
                "text": "Основание компании."
            },
            {
                "date": "2020",
                "text": "Открыли второй офис."
            },
            {
                "date": "2026",
                "text": "Запустили BlokForge."
            }
        ]
    }
}
JSON;
    }
}
