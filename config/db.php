<?php
// Les valeurs viennent des variables d'environnement (voir .env.example)
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: 'mysql',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'db' => getenv('DB_NAME') ?: 'nutrition',
        'user' => getenv('DB_USER') ?: 'amm',
        'pass' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ]
];
