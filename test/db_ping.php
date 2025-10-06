<?php
require __DIR__ . '/../app/db.php';   // আপনার পাথ অনুযায়ী ঠিক করুন
$db = db();

// 1) বেসিক পিং
echo $db->query('SELECT 1')->fetchColumn() ? "DB OK\n" : "DB FAIL\n";

// 2) কোন ডাটাবেজে আছো
echo "Database: " . $db->query('SELECT DATABASE()')->fetchColumn() . "\n";

// 3) টেবিল লিস্ট (দেখে নাও টেবিল এসেছে কি না)
$tables = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
echo "Tables (" . count($tables) . "): " . implode(", ", $tables) . "\n";
