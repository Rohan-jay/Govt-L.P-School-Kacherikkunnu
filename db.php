<?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=school_website;charset=utf8",
        "root",
        "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("DB connection failed");
}