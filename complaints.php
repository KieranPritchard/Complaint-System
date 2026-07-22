<?php 
    // Starts a session
    session_start();

    // Checks if the users are not logged in
    if (!isset($_SESSION["loggedin"]) && !$_SESSION["loggedin"] !== true) {
        // Redirects the users to a login page
        header("location: /complaint_system/login.php");
    }

    // Checks if the userrole is admin, if not display user home page
    if ($_SESSION["role"] === "admin") {
        // Displays the admin page
        include __DIR__ . "/pages/admin_complaints.php";
    } else {
        // Display the normal user page here
        include __DIR__ . "/pages/user_complaints.php";
    }
?>