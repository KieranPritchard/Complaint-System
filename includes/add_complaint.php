<?php 
    // Checks if the request is post
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Brings in the database connection
        include __DIR__ . "/db.php";

        // Stores the data from the request 
        $complaint_type = $_POST["type"];
        $complaint = trim($_POST["complaint"]);
        $user_id = $_POST["user_id"];
        $status = $_POST["status"];

        // Prepares the query
        $query = "INSERT INTO complaints (user_id, complaint_type, complaint, status) VALUES (?, ?, ?, ?)";

        // Prepares the statement
        if ($stmt = $conn->prepare($query)) {
            // Binds the parameters
            $stmt -> bind_param("isss", $user_id, $complaint_type, $complaint, $status);

            // Executes the statmeent
            if ($stmt -> execute()) {
                header("location: /complaint_system/home.php");
                exit; // Best practice to exit after a header redirect
            }

            // Closes the statement
            $stmt -> close();
        }
    }

    // Closes the db connection
    $conn -> close();
?>