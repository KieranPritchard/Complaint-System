<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="/library_system/pages/student_dashboard.php">Complaint System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/complaint_system/home.php">Home</a>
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

    <!-- Page content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-5 col-lg-4">
                <div class="d-flex align-items-center justify-content-center vh-100">
                    <!-- Form to request book -->
                    <form action="/complaint_system/includes/add_complaint.php" method="post" class="p-4 bg-white rounded shadow-sm" style="max-width: 400px; width: 100%">
                        <!-- Form title -->
                        <h3 class="mb-3">Place Complaint</h3>
                
                        <!-- Selection to get the complaint type -->
                        <div class="mb-3">
                            <select name="type" class="form-select">
                                <option value="harassment">harassment</option>
                                <option value="discrimination">discrimination</option>
                                <option value="pay disputes">pay disputes</option>
                                <option value="unsafe working conditions">unsafe working conditions</option>
                                <option value="unclear job descriptions">unclear job descriptions</option>
                                <option value="micromanagement">micromanagement</option>
                                <option value="lack of work-life balance">lack of work-life balance</option>
                            </select>
                        </div>

                        <!-- Text area for entering the complaint -->
                        <div class="mb-3">
                            <label for="complaint" class="form-label">Complaint</label>
                            <textarea class="form-control" name="complaint" rows="3" required></textarea>
                        </div>

                        <!-- Hidden input for the user id -->
                        <input type="hidden" name="user_id" value="<?= $_SESSION["id"] ?>">
                        <!-- Hidden input for the status -->
                        <input type="hidden" name="status" value="pending">
                        
                        <!-- Submit button for the requests -->
                        <button class="w-100 btn btn-primary" type="submit">Submit Request</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>