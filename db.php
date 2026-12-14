<?php
declare(strict_types=1);

function verbindeDatenbank(): PDO
{
    $pfad = __DIR__ . DIRECTORY_SEPARATOR . 'scouting.db';
    $pdo = new PDO('sqlite:' . $pfad);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    return $pdo;
}