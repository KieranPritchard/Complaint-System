<?php 
    // Checks if the request was a post
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Brings in the database connection
        include __DIR__ . "/db.php";
    
        // Stores the variables
        $id = $_POST["id"];
        $status = $_POST["status"];

        // Creates the query to update the update the status
        $query = "UPDATE complaints SET status=(?) WHERE id=(?)";

        // Prepares the statement
        if ($stmt = $conn -> prepare($query)) {
            // Binds the parameters
            $stmt->bind_param("si", $status, $id);

            // Exeuctes the statment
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