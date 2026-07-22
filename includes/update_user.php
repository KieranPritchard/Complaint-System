<?php 
    // Checks if a post request was send
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Brings in the database
        include __DIR__ . "/db.php";

        // Stores the variables
        $id = $_POST["user_id"];
        $role = $_POST["role"];

        // Stores the query to be used
        $query = "UPDATE users SET role=(?) WHERE id=(?)";

        // Prepares the statment
        if ($stmt = $conn->prepare($query)) {
            // Binds the parameters
            $stmt->bind_param("si", $role, $id);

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