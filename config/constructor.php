<?php

return [
    // Content carriers of the project: route slug => model class.
    // Editor URL: /{prefix}/{slug}/{id}/blocks. The slug is passed to the
    // BlocksSynced event so projects can react per carrier.
    'carriers' => [
        // 'page' => App\Models\Page::class,
        // 'article' => App\Models\Article::class,
    ],

    // Labels shown in the editor for each carrier slug.
    'carrier_labels' => [
        // 'page' => 'Страницы',
    ],

    // Block types allowed per carrier (null = all registered types).
    'allowed_blocks' => [
        // App\Models\Article::class => ['intro', 'text', 'faq_new'],
    ],

    'media' => [
        'disk' => 'public',
        'directory' => 'blocks',
        'max_size_kb' => 5120,
        'mimes' => ['jpg', 'jpeg', 'png', 'webp'],
    ],

    // Demo stand: when enabled, the package serves /blokforge-demo with
    // every block rendered from sample data, switchable between three
    // test themes (default, dark accent, narrow). For development only.
    'demo' => [
        'enabled' => false,
        'route' => 'blokforge-demo',
    ],

    'preview' => [
        'width' => 1200,
    ],

    'admin' => [
        'prefix' => 'admin/constructor',
        'middleware' => ['web', 'auth'],
    ],

    // E-mail that receives submissions of registry forms whose own
    // definition does not set a recipient.
    'forms_mail_to_setting' => 'site.email',

    /*
     * Forms registry — THE single place where forms are defined.
     * The package ships one base form ("lead"). A project developer adds
     * a definition here (or via FormsRegistry::register()) and the form
     * automatically appears in every "Form" select in the editor:
     * button actions and the cta_form block. Nothing else to wire up.
     */
    'forms' => [
        'lead' => [
            'title' => 'Заявка',
            'fields' => ['name', 'phone', 'comment', 'consent'],
            'handler' => 'mail', // mail | project handler class-string
            'success' => 'Спасибо! Мы свяжемся с вами в ближайшее время.',
        ],
    ],

    // Base theme defaults (level 1 theming). Projects override --cb-* in CSS.
    'theme' => [
        'font_family' => 'inherit',
        'color_text' => '#1e1e1e',
        'color_muted' => '#525252',
        'color_accent' => '#295eff',
        'color_danger' => '#f04840',
        'color_surface' => '#ffffff',
        'color_surface_alt' => '#f4f4f4',
        'radius' => '8px',
        'radius_lg' => '12px',
        'container' => '1400px',
        'section_gap' => '50px',
    ],
];
