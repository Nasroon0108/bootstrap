<?php
$host = "localhost";
$dbname = "contact_form_db";
$username = "root";
$password = "";

//create database connection
$conn = new mysqli($host,$dbname,$username,$password);

//check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD:"] == "POST"){
    
}
?>