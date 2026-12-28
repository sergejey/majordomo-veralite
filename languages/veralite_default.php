<?php

$dictionary = array(
	'VERALITE_CONNECTION_STATUS' => 'connection status:',
	'VERALITE_API_URL' => 'API URL',
	'VERALITE_REFRESH_NETWORK' => 'Refresh network',
	'VERALITE_ONLINE' => 'ONLINE',
	'VERALITE_OFFLINE' => 'OFFLINE',
	'VERALITE_LOG_API_REQUEST' => 'Veralite API request: %s',
	'VERALITE_LOG_CONNECT_FAIL' => 'Cannot connect to Veralite API',
	'VERALITE_LOG_RUNNING' => 'running %s',
	'VERALITE_LOG_POLLING' => 'Polling Veralite...',
	'VERALITE_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
