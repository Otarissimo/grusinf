<?php
$host = 'db';
$db   = 'poc_db';
$user = 'poc_user';
$pass = 'poc_pass';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>
