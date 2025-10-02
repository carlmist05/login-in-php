<?php
$hostName="localhost";
$dbuser="root";
$password="";
$dbName="Work application";
$connection=mysqli_connect($hostName,$dbuser,$password,$dbName);
if (!$connection) {
    die("Something went wrong");
}
?>