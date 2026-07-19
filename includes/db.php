<?php 
    // Defines the login details
    $server_name = "localhost";
    $username = "root";
    $password = "";
    $database = "complaint_system";

    // Creates a new connection
    $conn = new mysqli($server_name, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>