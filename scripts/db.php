<?php

$config = require __DIR__ . '/../config/database.php';

function db(): PDO
{
    static $pdo = null;
    global $config;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . $config['host']
             . ';dbname=' . $config['name']
             . ';charset=' . $config['charset'];

        $pdo = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    return $pdo;
}
