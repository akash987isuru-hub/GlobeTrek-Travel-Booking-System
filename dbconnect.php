<?php

$server = "localhost";
$user = "root";
$password = "";
$database = "globetrek_system_db";

$globe_conn = new mysqli($server, $user, $password, $database);

if ($globe_conn->connect_error) {
	die("System Connection Failed! Error: " . $globe_conn->connect_error);
}

//echo "Connected Successfully";

?>