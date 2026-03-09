<?php
/**
 * Database connection handler
 */

class Database {
    private string $host;
    private int $port;
    private string $user;
    private string $password;
    private string $database;
    private string $charset;
    private string $timezone;
    private ?Logger $logger;
    private $connection = null;

    public function __construct(array $config, ?Logger $logger = null) {
        $this->validateConfig($config);
        $this->host     = $config['host'];
        $this->port     = (int) $config['port'];
        $this->user     = $config['user'];
        $this->password = $config['password'];
        $this->database = $config['database'] ?? '';
        $this->charset  = $config['charset']  ?? 'utf8mb4';
        $this->timezone = $config['timezone'] ?? '+00:00';
        $this->logger   = $logger;
    }

    private function validateConfig(array $config): void {
        foreach (['host', 'port', 'user', 'password'] as $key) {
            if (!array_key_exists($key, $config)) {
                throw new \InvalidArgumentException("Database config missing required key: '{$key}'");
            }
        }
    }

    public function isConnected(): bool {
        return $this->connection !== null;
    }

    public function connect(): bool {
        try {
            // Simulated connection
            $this->connection = "Connected to {$this->host}:{$this->port}";
            if ($this->logger !== null) {
                $this->logger->log(Logger::LOG_INFO, 'Database connected', [
                    'host'     => $this->host,
                    'port'     => $this->port,
                    'database' => $this->database,
                ]);
            }
            return true;
        } catch (\Exception $e) {
            if ($this->logger !== null) {
                $this->logger->log(Logger::LOG_ERROR, 'Database connection failed', [
                    'message' => $e->getMessage(),
                    'host'    => $this->host,
                ]);
            }
            return false;
        }
    }

    public function query(string $sql): string {
        if (!$this->isConnected()) {
            $msg = 'Query attempted on disconnected database';
            if ($this->logger !== null) {
                $this->logger->log(Logger::LOG_ERROR, $msg, ['sql' => $sql]);
            }
            throw new \RuntimeException($msg);
        }
        if ($this->logger !== null) {
            $this->logger->log(Logger::LOG_DEBUG, 'Executing query', ['sql' => $sql]);
        }
        return "Executing: " . $sql;
    }

    public function disconnect(): void {
        if ($this->isConnected() && $this->logger !== null) {
            $this->logger->log(Logger::LOG_INFO, 'Database disconnected');
        }
        $this->connection = null;
    }
}
