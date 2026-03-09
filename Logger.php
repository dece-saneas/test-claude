<?php
/**
 * Simple logging utility
 */

class Logger {
    const LOG_ERROR = 'ERROR';
    const LOG_WARNING = 'WARNING';
    const LOG_INFO = 'INFO';
    const LOG_DEBUG = 'DEBUG';

    private $logs = [];

    public function log($level, $message, $context = []) {
        $timestamp = date('Y-m-d H:i:s');
        $this->logs[] = [
            'timestamp' => $timestamp,
            'level' => $level,
            'message' => $message,
            'context' => $context,
        ];
    }

    public function getLogs() {
        return $this->logs;
    }

    public function clear() {
        $this->logs = [];
    }
}
