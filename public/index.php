<?php
require __DIR__ . '/../vendor/autoload.php';

ini_set('display_errors', '1'); ini_set('display_startup_errors', '1'); error_reporting(E_ALL);
$config = require __DIR__ . '/../app/config/config.php';

Flight::register('db', PDO::class, [$config['db_dsn']], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});
Flight::set('flight.views.path', $config['views_path']);
Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);
require __DIR__ . '/../app/config/routes.php';

Flight::start();