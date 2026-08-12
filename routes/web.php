<?php
/**
 * В файле /.htaccess
 * 
 * # RewriteRule ^(.*)$ /bitrix/urlrewrite.php [L]
 * # RewriteRule .* - [E=REMOTE_USER:%{HTTP:Authorization}]
 * RewriteCond %{REQUEST_FILENAME} !/bitrix/routing_index.php$
 * RewriteRule ^(.*)$ /bitrix/routing_index.php [L]
 */

use Bitrix\Main\Routing\RoutingConfigurator;

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

/**
 * Для классов с namespace из более, чем 2 части, например,
 * 
 *  Heroes\Dvorfs\Controllers\Tratata
 * 
 * будет ошибка
 * 
 *  There is no `Heroes\Dvorfs\Controllers\Tratata` class,
 *  module `heroes.dvorfs` is unavailable
 */
spl_autoload_register(static function (string $class): void {
    // Интересуют только классы без namespace и оканчивающиеся на controller
    if (str_contains($class, '\\') || !preg_match('/controller$/i', $class)) {
        return;
    }

    $realClass = 'Heroes\\Dvorfs\\Controllers\\' . substr($class, 0, -10);
    // Попытка загрузить реальный класс через остальные автозагрузчики
    if (!class_exists($realClass)) {
        return;
    }

    // Создаем псевдоним класса
    if (!class_exists($class, false)) {
        class_alias($realClass, $class);
    }
});

return static function(RoutingConfigurator $routes) {

    /**
     * Обычный static fn отключает проверку прав доступа
     *      $routes->any('/tratata', static fn() => require_once $_SERVER['DOCUMENT_ROOT'] . '/local/public/tratata/index.php');
     */

    $routes->any('/tratata', [TratataController::class, 'index']); 
    $routes->any('/tratata/simple', [TratataController::class, 'simple']);
    $routes->any('/tratata/test', [TratataController::class, 'test']);

};