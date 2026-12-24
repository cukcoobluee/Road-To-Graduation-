<?php

return [

    /*
    |----------------------------------------------------------------------
    | Mode Tailwind CSS
    |----------------------------------------------------------------------
    | true  -> pakai Tailwind CDN (langsung jalan, tanpa npm). Cocok untuk dev.
    | false -> pakai hasil build Vite (npm run build). Disarankan untuk produksi.
    */
    'tailwind_cdn' => env('TAILWIND_CDN', true),

];
