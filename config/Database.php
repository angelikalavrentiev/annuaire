<?php

class Database{

    private static ?\PDO $instance = null;

    public static function getInstance() :\PDO {
        if (self::$instance === null) {
            
            $host = 'localhost';
            $db   = 'annuaire';
            $user   = 'root';   
            $pass   = 'root';
            $charset = 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";  
            
            try {
                self::$instance = new \PDO($dsn, $user, $pass);
            } catch (\PDOException $e) {
                throw new \PDOException($e->getMessage(), (int)$e->getCode());
            }
        }   
        return self::$instance;         
    }         
}