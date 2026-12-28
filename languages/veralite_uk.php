<?php

$dictionary = array(
	'VERALITE_CONNECTION_STATUS' => 'статус підключення:',
	'VERALITE_API_URL' => 'URL API',
	'VERALITE_REFRESH_NETWORK' => 'Оновити мережу',
	'VERALITE_ONLINE' => 'У МЕРЕЖІ',
	'VERALITE_OFFLINE' => 'НЕ В МЕРЕЖІ',
	'VERALITE_LOG_API_REQUEST' => 'Запит до API Veralite: %s',
	'VERALITE_LOG_CONNECT_FAIL' => 'Не вдалося підключитися до API Veralite',
	'VERALITE_LOG_RUNNING' => 'запущено %s',
	'VERALITE_LOG_POLLING' => 'Опитування Veralite...',
	'VERALITE_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
