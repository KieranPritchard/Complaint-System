<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-8 col-md-5 col-lg-4">
            
            <form action="/complaint_system/includes/process_login.php" method="POST" class="p-4 bg-white rounded shadow-sm">
                <h3 class="mb-3">Sign In</h3>

                <div class="mb-3">
                    <label for="username" class="form-label small fw-medium">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label small fw-medium">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <button type="submit" name="login_submit" class="btn btn-primary w-100 mb-3">Login</button>

                <div class="text-center">
                    <span class="small text-muted">Don't have an account? </span>
                    <a href="register.php" class="text-decoration-none small">Register</a>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>