<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'db_bong';

echo "Testing PDO... ";
try {
    $conn = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);
    echo "OK\n";
} catch (PDOException $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
}

echo "Testing MySQLi... ";
$link = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
if ($link) {
    echo "OK\n";
    mysqli_close($link);
} else {
    echo "FAILED: " . mysqli_connect_error() . "\n";
}

echo "Testing 127.0.0.1 PDO... ";
try {
    $conn2 = new PDO("mysql:host=127.0.0.1;dbname=$dbName", $dbUser, $dbPass);
    echo "OK\n";
} catch (PDOException $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
}
?>