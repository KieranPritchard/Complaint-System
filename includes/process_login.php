<?php
    // Starts the session
    session_start();

    // Checks if the request was post
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Brings in the database connection
        include __DIR__ . "./db.php";

        // Stores the database query
        $login_query = "SELECT * FROM users WHERE username=(?)";

        // Prepares the statement
        if ($stmt = $conn->prepare($login_query)) {
            // Binds the username to the statement
            $stmt->bind_param("s", $_POST["username"]);

            // Executes the statement
            if ($stmt->execute()) {
                // Gets the result
                $result = $stmt->get_result();

                // Gets the row data
                $row = $result->fetch_assoc();

                // Checks if the row exists and the passwords match
                if ($row && password_verify($_POST["password"], $row["password"])) {
                    // Sets the session data
                    $_SESSION["id"] = $row["id"];
                    $_SESSION["username"] = $row["username"];
                    $_SESSION["role"] = $row["role"];
                    $_SESSION["loggedin"] = true;

                    header("location: /complaint_system/dashboard.php");
                    exit; // Best practice to exit after a header redirect
                } else {
                    header("location: /complaint_system/login.php");
                    exit; // Best practice to exit after a header redirect
                }
            }

            // Closes the statment
            $stmt->close();
        }

        // Closes the connection 
        $conn->close();
    }
?>