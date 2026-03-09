<?php
/**
 * Database connection handler
 */

class Database {
    private $host;
    private $port;
    private $user;
    private $password;
    private $connection;

    public function __construct($config) {
        $this->host = $config['host'];
        $this->port = $config['port'];
        $this->user = $config['user'];
        $this->password = $config['password'];
    }

    public function connect() {
        try {
            // Simulated connection
            $this->connection = "Connected to {$this->host}:{$this->port}";
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function query($sql) {
        if (!$this->connection) {
            throw new Exception("Database not connected");
        }
        return "Executing: " . $sql;
    }

    public function disconnect() {
        $this->connection = null;
    }
}
