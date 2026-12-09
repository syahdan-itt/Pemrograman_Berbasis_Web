<?php

/**
 * Database connection configuration
 * Adjusting according to my database settings. The database name is "webdailyjournal", username is "pbw", and password is "12345678".
 */
$host = "localhost";
$username = "pbw";
$password = "12345678";
$database = "webdailyjournal";

$connection = new mysqli($host, $username, $password, $database);

if($connection->connect_error)
    die("Connection failed: " . $connection->connect_error);
?>