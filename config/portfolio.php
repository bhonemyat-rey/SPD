<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Technical Contact Defaults
    |--------------------------------------------------------------------------
    |
    | Editable public contact email, recipient email, CTA text, and form toggle
    | are managed in the Admin Dashboard (/admin/settings/contact) and stored
    | in the database. PORTFOLIO_CONTACT_EMAIL acts only as an optional fallback.
    |
    */
    'contact' => [
        'recipient_email' => env('PORTFOLIO_CONTACT_EMAIL'),
        'rate_limit_per_minute' => (int) env('PORTFOLIO_CONTACT_RATE_LIMIT', 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | Project Categories
    |--------------------------------------------------------------------------
    |
    | Default project classification categories used in the Admin project form
    | and public /projects filter bar.
    |
    */
    'categories' => [
        'Full-stack Applications',
        'Business Websites',
        'Management Systems',
        'Personal Projects',
        'Other Web Projects',
    ],

    /*
    |--------------------------------------------------------------------------
    | Media Storage Technical Settings
    |--------------------------------------------------------------------------
    |
    | Local development uses the 'public' disk (storage/app/public/).
    | Production on Railway uses the 's3' disk (Railway Storage Buckets) with
    | either secure proxy streaming ('proxy') or presigned S3 URLs ('signed').
    |
    */
    'media' => [
        'disk' => env('PORTFOLIO_MEDIA_DISK', 'public'),
        'serve_mode' => env('PORTFOLIO_MEDIA_SERVE_MODE', 'proxy'),
        'signed_url_ttl_minutes' => (int) env('PORTFOLIO_MEDIA_SIGNED_URL_TTL', 60),
        'max_upload_kb' => 5120,
    ],

    /*
    |--------------------------------------------------------------------------
    | Legacy One-Time Project Import Source
    |--------------------------------------------------------------------------
    |
    | Active projects are managed in the database via /admin/projects.
    | Optional legacy entries placed here can be imported idempotently via:
    |   php artisan portfolio:projects:import
    |
    */
    'projects' => [],
];
