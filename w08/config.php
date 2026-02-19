<?php

$host = "localhost";
$user = "root";
$password = "root";
$dbname = "conference_db";

$conn = mysqli_connect($host,$user,$password,$dbname);

if(!$conn){
    die("Connect failed");
}

?>
