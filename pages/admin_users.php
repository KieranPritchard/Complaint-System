<?php 

    // Connects to the database
    include __DIR__ . "/../includes/db.php";

    // Stores the users
    $users = "";

    // Query to get all of the users
    $get_users = "SELECT * FROM users";

    // Prepares the statment
    if ($stmt = $conn->prepare($get_users)) {
        // Executes the statement
        if ($stmt->execute()){
            // Gets the results
            $users = $stmt->get_result();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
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
                    <a class="btn btn-outline-danger" href="/complaint_system/actions/logout.php">Log Out</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold text-dark">User Management Admin Panel</h2>
                <p class="text-muted">Manage system users, update roles, or delete accounts.</p>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4">ID</th>
                                <th scope="col">Username</th>
                                <th scope="col" style="min-width: 220px;">Role</th>
                                <th scope="col" class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary"><?= htmlspecialchars($user['id']); ?></td>
                                    <td><?= htmlspecialchars($user['username']); ?></td>
                                    
                                    <td>
                                        <form action="/complaint_system/includes/update_user.php" method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                                            <select name="role" class="form-select form-select-sm">
                                                <option value="user" <?= $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                        </form>
                                    </td>

                                    <td class="text-end pe-4">
                                        <form action="/complaint_system/includes/delete_user.php" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this user?');">
                                            <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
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