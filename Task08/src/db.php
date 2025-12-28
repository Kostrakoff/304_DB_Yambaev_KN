<?php
// src/db.php
declare(strict_types=1);

$pdo = new PDO('sqlite:' . __DIR__ . '/../data/clinic.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON;');