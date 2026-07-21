<?php 
    // Starts the session
    session_start();

    // Brings in the database connection
    include __DIR__ . "../includes/db.php";

    // Stores the complaints
    $complaints = [];

    // Stores the query to get all of the querys
    $get_complaints = "SELECT * FROM complaints WHERE user_id=(?)";

    // Prepares the statement
    if ($stmt = $conn->prepare($get_complaints)) {
        // Binds the parameters 
        $stmt -> bind_param("i", $_SESSION["id"]);

        // Executes the statement
        if ($stmt->execute()) {
            // Gets the results
            $complaints = $stmt->get_result();
        }

        // Closes the statement and the connection
        $stmt->close();
        $conn->close();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Library Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/complaint_system/users.php">Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/complaint_system/complaints.php">Complaints</a>
                    </li>
                </ul>
                <div class="d-flex" role="search">
                    <a class="btn btn-outline-danger" href="../actions/logout.php">Log Out</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold text-dark">Complaints</h2>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4">ID</th>
                                <th scope="col">User ID</th>
                                <th scope="col">Complaint Type</th>
                                <th scope="col">Complaint</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($complaints as $complaint): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary"><?= htmlspecialchars($complaint['id']); ?></td>
                                    <td><?= htmlspecialchars($complaint['user_id']); ?></td>
                                    <td><?= htmlspecialchars($complaint['complaint_type']); ?></td>
                                    <td><?= htmlspecialchars($complaint['complaint']); ?></td>
                                    
                                    <td>
                                        <form action="../includes/process_user.php" method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="id" value="<?= $complaint['id']; ?>">
                                            <select name="role" class="form-select form-select-sm">
                                                <option value="pending" <?= $complaint['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="in-progress" <?= $complaint['status'] == 'in-progress' ? 'selected' : ''; ?>>In Progress</option>
                                                <option value="resolved" <?= $complaint['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                        </form>
                                    </td>

                                    <td><?= htmlspecialchars($complaint['created_at']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>