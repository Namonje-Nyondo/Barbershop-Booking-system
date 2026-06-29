<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbname = 'barbershop';
$mysqli = new mysqli($host, $user, $pass, $dbname, 3306);
if ($mysqli->connect_error) {
    echo "CONNECT ERROR: " . $mysqli->connect_error . "\n";
    exit(1);
}
$result = $mysqli->query('SHOW COLUMNS FROM payments');
if (!$result) {
    echo "SHOW COLUMNS ERROR: " . $mysqli->error . "\n";
    exit(1);
}
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row;
}
echo "COLUMNS:\n";
foreach ($columns as $col) {
    echo implode(' | ', [$col['Field'], $col['Type'], $col['Null'], $col['Key'], $col['Default'], $col['Extra']]) . "\n";
}

echo "\nRECENT PAYMENTS:\n";
$query = 'SELECT id, reference, transaction_id, status, response_code, response_description, created_at FROM payments ORDER BY id DESC LIMIT 10';
$result2 = $mysqli->query($query);
if (!$result2) {
    echo "SELECT ERROR: " . $mysqli->error . "\n";
    exit(1);
}
while ($row = $result2->fetch_assoc()) {
    echo implode(' | ', [
        $row['id'],
        $row['reference'],
        $row['transaction_id'] ?? 'NULL',
        $row['status'],
        $row['response_code'] ?? 'NULL',
        $row['response_description'] ?? 'NULL',
        $row['created_at'],
    ]) . "\n";
}
