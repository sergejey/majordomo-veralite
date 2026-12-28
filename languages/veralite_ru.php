<?php

$dictionary = array(
	'VERALITE_CONNECTION_STATUS' => 'статус подключения:',
	'VERALITE_API_URL' => 'URL API',
	'VERALITE_REFRESH_NETWORK' => 'Обновить сеть',
	'VERALITE_ONLINE' => 'В СЕТИ',
	'VERALITE_OFFLINE' => 'НЕ В СЕТИ',
	'VERALITE_LOG_API_REQUEST' => 'Запрос к API Veralite: %s',
	'VERALITE_LOG_CONNECT_FAIL' => 'Не удалось подключиться к API Veralite',
	'VERALITE_LOG_RUNNING' => 'запущен %s',
	'VERALITE_LOG_POLLING' => 'Опрос Veralite...',
	'VERALITE_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
