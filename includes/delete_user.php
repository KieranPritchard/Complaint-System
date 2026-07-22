<?php 
    // Checks if a post request was send
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Brings in the database
        include __DIR__ . "/db.php";

        // Stores the variables
        $id = $_POST["user_id"];

        // Stores the query to be used
        $query = "DELETE FROM users WHERE id=(?)";

        // Prepares the statment
        if ($stmt = $conn->prepare($query)) {
            // Binds the parameters
            $stmt->bind_param("i", $id);

            // Executes the statement
            if ($stmt->execute()) {
                header("location: /complaint_system/complaints.php");
                exit; // Best practice to exit after a header redirect
            }

            // Closes the statement
            $stmt->close();
        }

        // Closes the connection
        $conn ->close();
    }
?>