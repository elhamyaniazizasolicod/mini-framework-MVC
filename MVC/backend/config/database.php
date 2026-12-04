<?php
declare(strict_types=1);
function getPDOConnection(): PDO {
    static $connection = null;

    if($connection instanceof PDO){
        return $connection;
    }
    $host = '127.0.0.1';
    $database = 'plateforme_de_cours';
    $username = 'root';
    $password = 'ADMINE2345';
    $charset = 'utf8mb4';

    $dsn = "mysql:host={$host};dbname={$database};charset={$charset}";

    $connection = new PDO($dsn,$username,$password,[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $connection;
}