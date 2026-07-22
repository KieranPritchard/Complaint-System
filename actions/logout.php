<?php 
    // Starts the session
    session_start();

    // Unsets the session
    session_unset();

    // Destroys the session
    session_destroy();

    // Moves them back to the login
    header("location: /complaint_system/login.php")
?>