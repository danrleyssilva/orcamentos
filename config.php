<?php
/** Altere estes dados para os da sua instalação MySQL/MariaDB. */
const DB_HOST = '127.0.0.1';
const DB_NAME = 'orcamentos';
const DB_USER = 'root';
const DB_PASS = '';

function conexao(): PDO
{
    static $pdo;
    if (!$pdo) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }
    return $pdo;
}
