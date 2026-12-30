<?php
/*
$local = $_SERVER['HTTP_HOST'];

if ($local === 'localhost') {
    $con = new mysqli('localhost', 'root', '', 'viva');
} else {
    $con = new mysqli('108.179.192.85', '', '', '');
}

if (!$con) {
    die(mysqli_error($con));
}

*/

$server_name = 'localhost';
$username = 'root';
$password = '';
$dbname = 'viva';

try {
    $con = new PDO("mysql:host=$server_name;dbname=$dbname", $username, $password);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $con->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Houve um erro! <br>" . $e->getMessage();
}
