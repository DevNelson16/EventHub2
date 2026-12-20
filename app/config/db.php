<?php

declare(strict_types=1);

function getConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host    = 'localhost';
        $dbname  = 'eventhub_db';
        $user    = 'root';       
        $pass    = '';           
        $charset = 'utf8mb4';

        $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            error_log('Erro de ligação à BD: ' . $e->getMessage());
            die('Ocorreu um erro ao ligar à base de dados. Tente novamente mais tarde.');
        }
    }

    return $pdo;
}