<?php
$host = 'MySQL-8.0';
$username = 'root';
$password = '';
$dbname = 'test_db';
$port = 3306;

$conn = mysqli_connect($host, $username, $password, $dbname, $port);

if (!$conn) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}

$result = mysqli_query($conn, "SELECT * FROM users");

while ($user = mysqli_fetch_assoc($result)) {
    echo "ID: " . $user['id'] . " | Имя: " . $user['name'] . " | Город: " . $user['city'] . " | Возраст: " . $user['age'] . "<br>";
}

mysqli_close($conn);
