<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=bkm_construction', 'root', '');
$stmt = $pdo->query('DESCRIBE sessions');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . ' | ' . $row['Type'] . ' | ' . $row['Null'] . ' | ' . $row['Key'] . PHP_EOL;
}
