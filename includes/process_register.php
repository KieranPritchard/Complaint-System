<?php
    // Checks if a post request is send
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Brings in the database connection
        include __DIR__ . "/db.php";

        // Stores the variables from the form
        $username = trim($_POST["username"]);
        $password = trim($_POST["password"]);
        $confirm_password = trim($_POST["confirm-password"]);
        $role = "user";

        // Stores the query to check if the user already exists
        $information_query = "SELECT * FROM users WHERE username=(?)";

        // Prepares a statement=
        if ($info_stmt = $conn->prepare($information_query)) {
            // Binds the parameter
            $info_stmt->bind_param("s", $username);

            // Exeuctres the statement=
            $info_stmt->execute();

            $info_stmt->store_result();

            // Stores the result
            $rows = $info_stmt->num_rows();

            // Checks if the rows == 1
            if ($rows === 1) {
                // Closes the statement and returns to the previous page
                $info_stmt->close();

                header("location: /complaint_system/login.php");
                exit; // Best practice to exit after a header redirect
            }

            $info_stmt->close();

            // Checks if the two passwords match
            if ($password === $confirm_password) {
                // Hashes the password
                $password = password_hash($password, PASSWORD_DEFAULT);

                // Stores the insert query
                $insert_query = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";

                // Prepares a statement
                if ($insert_stmt = $conn->prepare($insert_query)) {
                    // Binds the parameters
                    $insert_stmt->bind_param("sss", $username, $password, $role);

                    // Executes the stmt
                    if ($insert_stmt->execute()){
                        // Closes the statement and returns to the previous page
                        $insert_stmt->close();

                        header("location: /complaint_system/login.php");
                        exit; // Best practice to exit after a header redirect
                    }
                }
            }
        }

        // Closes the connection
        $conn->close();
    }
?>