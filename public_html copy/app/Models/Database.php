<?php
namespace App\Models;

class Database
{
    private static $instance = null;
    private $pdo;

    private function __construct()
    {
        $config = $GLOBALS['config']['db'];
        $dsn = "mysql:host={$config['host']};dbname={$config['name']};charset={$config['charset']}";
        $this->pdo = new \PDO($dsn, $config['user'], $config['pass']);
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->pdo;
    }

    // Запрещаем клонирование
    private function __clone() {}
}