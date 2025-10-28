<?php

class DataBase
{
    private static $instance = null;

    public static function getInstance()
    {
        $host = 'localhost';
        $port = '3306';
        $db = 'bd_video_php_mvc';
        $user = 'natanael';
        $pass = 'natanael1234';

        if (!self::$instance) {
            try {
                $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4)";
                self::$instance = new PDO($dsn, $user, $pass);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database conexion fallida: " . $e->getMessage());
            }
        }

    }
}