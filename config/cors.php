<?php

return [
    'paths' => ['api/*', 'storage/*'], // <-- ajoute storage/*
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'], // en dev tu peux mettre *, en prod ton domaine Flutter
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
