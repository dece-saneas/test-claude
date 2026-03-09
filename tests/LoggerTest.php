<?php
require_once __DIR__ . '/../Logger.php';

function assert_equal($actual, $expected, string $test): void {
    if ($actual !== $expected) {
        echo "FAIL: {$test}\n";
        echo "  Expected: " . var_export($expected, true) . "\n";
        echo "  Actual:   " . var_export($actual, true) . "\n";
    } else {
        echo "PASS: {$test}\n";
    }
}

function assert_true(bool $value, string $test): void {
    assert_equal($value, true, $test);
}

// --- Tests ---

// 1. New instance has no logs
$logger = new Logger();
assert_equal($logger->getLogs(), [], 'new logger has empty log array');

// 2. log() stores a single entry
$logger->log(Logger::LOG_INFO, 'hello');
$logs = $logger->getLogs();
assert_equal(count($logs), 1, 'one entry after one log() call');

// 3. Entry has required keys
$entry = $logs[0];
assert_true(array_key_exists('timestamp', $entry), 'entry has timestamp key');
assert_true(array_key_exists('level', $entry),     'entry has level key');
assert_true(array_key_exists('message', $entry),   'entry has message key');
assert_true(array_key_exists('context', $entry),   'entry has context key');

// 4. Level and message are stored correctly
assert_equal($entry['level'],   Logger::LOG_INFO, 'level is stored correctly');
assert_equal($entry['message'], 'hello',          'message is stored correctly');

// 5. Default context is empty array
assert_equal($entry['context'], [], 'default context is empty array');

// 6. Timestamp matches expected date format (Y-m-d H:i:s)
assert_true(
    (bool) preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $entry['timestamp']),
    'timestamp matches Y-m-d H:i:s format'
);

// 7. Context is stored when provided
$logger2 = new Logger();
$logger2->log(Logger::LOG_ERROR, 'fail', ['key' => 'value']);
$entry2 = $logger2->getLogs()[0];
assert_equal($entry2['context'], ['key' => 'value'], 'context is stored correctly');

// 8. Multiple calls accumulate entries
$logger3 = new Logger();
$logger3->log(Logger::LOG_INFO,    'first');
$logger3->log(Logger::LOG_WARNING, 'second');
$logger3->log(Logger::LOG_DEBUG,   'third');
assert_equal(count($logger3->getLogs()), 3, 'three entries after three log() calls');

// 9. Entries are in insertion order
$all = $logger3->getLogs();
assert_equal($all[0]['message'], 'first',  'first entry is correct');
assert_equal($all[1]['message'], 'second', 'second entry is correct');
assert_equal($all[2]['message'], 'third',  'third entry is correct');

// 10. All four log level constants are defined
assert_equal(Logger::LOG_ERROR,   'ERROR',   'LOG_ERROR constant');
assert_equal(Logger::LOG_WARNING, 'WARNING', 'LOG_WARNING constant');
assert_equal(Logger::LOG_INFO,    'INFO',    'LOG_INFO constant');
assert_equal(Logger::LOG_DEBUG,   'DEBUG',   'LOG_DEBUG constant');

// 11. clear() empties the log array
$logger3->clear();
assert_equal($logger3->getLogs(), [], 'clear() empties logs');

// 12. log() works normally after clear()
$logger3->log(Logger::LOG_DEBUG, 'after clear');
assert_equal(count($logger3->getLogs()), 1, 'log() works after clear()');
assert_equal($logger3->getLogs()[0]['message'], 'after clear', 'correct entry after clear()');
