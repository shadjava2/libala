<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Largeur max (px) — redimensionnement conservant le ratio
    |--------------------------------------------------------------------------
    */
    'max_width' => (int) env('IMAGE_MAX_WIDTH', 1600),

    /*
    |--------------------------------------------------------------------------
    | Qualité de sortie (0–100)
    |--------------------------------------------------------------------------
    */
    'webp_quality' => (int) env('IMAGE_WEBP_QUALITY', 80),
    'jpeg_quality' => (int) env('IMAGE_JPEG_QUALITY', 85),

    /*
    |--------------------------------------------------------------------------
    | Cache HTTP (en secondes) — utile si tu sers via un contrôleur plus tard
    |--------------------------------------------------------------------------
    */
    'browser_cache_max_age' => (int) env('IMAGE_BROWSER_CACHE_MAX_AGE', 31536000),

];
