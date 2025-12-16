<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Variables value from Docker Compose configuration
$host = 'db';
$user = 'user';
$password = 'password';
$database = 'ma_base';

$mysqli = mysqli_connect($host, $user, $password, $database);
