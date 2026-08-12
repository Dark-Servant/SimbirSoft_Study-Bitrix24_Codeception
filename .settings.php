<?
$masterSettings = require_once __DIR__ . '/../bitrix/.settings.php';
$masterSettings = [
                    'routing' => [
                        'value' => [
                            'config' => ['web.php'], // Можно добавить другие файлы: 'api.php', 'admin.php'
                        ],
                        'readonly' => true, // Защищает настройки от изменений
                    ],
                ]
                + $masterSettings;

return $masterSettings;