<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    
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
        <h2 class="mb-4 fw-semibold text-secondary">Dashboard Overview</h2>
        
        <!-- Total users card -->
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title text-muted mb-2 small fw-bold text-uppercase tracking-wide">Pending Complaints</h5>
                        
                        <?php 
                            // Connects to the database
                            include __DIR__ . "/../includes/db.php";

                            // Query to get users
                            $pending_query = "SELECT * FROM complaints WHERE status='pending'";

                            // Gets the results
                            $pending_results = mysqli_query($conn, $pending_query);

                            // Gets the number of users
                            $result = mysqli_num_rows($pending_results);

                            $conn->close();
                        ?>

                        <h2 class="display-5 fw-bold text-primary mb-0"><?php echo $result ?></h2>
                    </div>
                </div>
            </div>
            
            <!-- Total books card -->
            <div class="col-12 col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title text-muted mb-2 small fw-bold text-uppercase tracking-wide">In Progress Complaints</h5>

                        <?php 
                            // Connects to the database
                            include __DIR__ . "/../includes/db.php";

                            // Query to get users
                            $pending_query = "SELECT * FROM complaints WHERE status='in-progress'";

                            // Gets the results
                            $pending_results = mysqli_query($conn, $pending_query);

                            // Gets the number of users
                            $pending = mysqli_num_rows($pending_results);

                            $conn->close();
                        ?>

                        <h2 class="display-5 fw-bold text-success mb-0"><?php echo $pending ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title text-muted mb-2 small fw-bold text-uppercase tracking-wide">Resolved Complaints</h5>
                        
                        <?php 
                            // Connects to the database
                            include __DIR__ . "/../includes/db.php";

                            // Query to get users
                            $pending_query = "SELECT * FROM complaints WHERE status='resolved'";

                            // Gets the results
                            $pending_results = mysqli_query($conn, $pending_query);

                            // Gets the number of users
                            $resolved = mysqli_num_rows($pending_results);

                            $conn->close();
                        ?>
                        
                        <h2 class="display-5 fw-bold text-warning mb-0"><?php echo $resolved ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>