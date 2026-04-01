<?php

$dbHost = "localhost";
$dbUser = "root";
$dbPass ="Admin123!!!";
$dbName = "api_uses";
$mysqli = new mysqli($dbHost,$dbUser,$dbPass,$dbName);


if($mysqli->connect_errno){
    $response = array(
        "error" => true,
        "message" => "database details is worng"
    );
    echo json_encode($response);
    die();
}
?>