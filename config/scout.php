<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Search Engine
    |--------------------------------------------------------------------------
    |
    | This option controls the search engine that will be used when searching
    | your models. You may choose to use the default "database" engine which
    | uses "whereLike" clauses, or you can use "meilisearch" for a more
    | robust search experience.
    |
    | Supported: "database", "meilisearch", "algolia"
    |
    */

    'driver' => env('SCOUT_DRIVER', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Search Index Prefix
    |--------------------------------------------------------------------------
    |
    | This option defines a prefix that will be applied to all index names.
    | This is useful when sharing an index with multiple applications.
    |
    */

    'prefix' => env('SCOUT_PREFIX', ''),

    /*
    |--------------------------------------------------------------------------
    | Search Index Suffix
    |--------------------------------------------------------------------------
    |
    | This option defines a suffix that will be applied to all index names.
    | This is useful when sharing an index with multiple applications.
    |
    */

    'suffix' => env('SCOUT_SUFFIX', ''),

    /*
    |--------------------------------------------------------------------------
    | Queueable Search Operations
    |--------------------------------------------------------------------------
    |
    | This option determines if search operations should be queued. When set
    | to true, all search operations will be queued and processed in the
    | background.
    |
    */

    'queue' => env('SCOUT_QUEUE', false),

    /*
    |--------------------------------------------------------------------------
    | Soft Delete Handling
    |--------------------------------------------------------------------------
    |
    | This option controls whether soft deleted models should be included in
    | the search index. When set to false, soft deleted models will not be
    | indexed.
    |
    */

    'soft_delete' => false,

    /*
    |--------------------------------------------------------------------------
    | Model Directory
    |--------------------------------------------------------------------------
    |
    | This option defines the directory where your searchable models are
    | located. This is used by the `scout:import` command.
    |
    */

    'models_dir' => 'app/Models',

    /*
    |--------------------------------------------------------------------------
    | Database Engine Options
    |--------------------------------------------------------------------------
    |
    | These options are used when the "database" engine is selected. They
    | control the "whereLike" queries that are performed.
    |
    */

    'database' => [
        'match' => 'full', // full, partial, start
    ],

    /*
    |--------------------------------------------------------------------------
    | Meilisearch Engine Options
    |--------------------------------------------------------------------------
    |
    | These options are used when the "meilisearch" engine is selected.
    |
    */

    'meilisearch' => [
        'host' => env('MEILISEARCH_HOST', 'http://localhost:7700'),
        'key' => env('MEILISEARCH_KEY'),
        'index_settings' => [
            'filterableAttributes' => ['category', 'status'],
            'sortableAttributes' => ['created_at', 'updated_at'],
            'searchableAttributes' => ['title', 'description', 'location', 'category'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Algolia Engine Options
    |--------------------------------------------------------------------------
    |
    | These options are used when the "algolia" engine is selected.
    |
    */

    'algolia' => [
        'id' => env('ALGOLIA_APP_ID'),
        'secret' => env('ALGOLIA_SECRET'),
    ],

];
