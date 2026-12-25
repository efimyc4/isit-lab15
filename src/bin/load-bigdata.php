<?php
declare(strict_types=1);
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
require APP_PATH . '/autoload.php';
require APP_PATH . '/helpers.php';
App\Core\Database::connection()->exec(file_get_contents(BASE_PATH . '/sql/bigdata.sql'));
App\Core\Cache::flushApp();
echo "Загружено 250 000 учебных отметок, кеш очищен.\n";
