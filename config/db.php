


<?php
// try {
//     $pdo = new PDO(
//         "mysql:host=sql300.infinityfree.com;dbname=if0_41069294_newdb;charset=utf8mb4",
//         "if0_41069294",
//         "Mab25Y3xlOLs",
//         [
//             PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
//         ]
//     );
// } catch (PDOException $e) {
//     die("DB connection failed: " . $e->getMessage());
// }

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=school_website;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}