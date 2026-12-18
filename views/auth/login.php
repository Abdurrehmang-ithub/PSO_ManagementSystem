<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
        }
        .card-header {
            background-color: #004d28; /* Dark Green */
            color: white;
            text-align: center;
            font-weight: bold;
            border-radius: 0;
        }
        .card {
            border: 1px solid #ccc; /* Thin border */
            border-radius: 0;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: #003366; /* Dark Blue */
            border-color: #003366;
            border-radius: 0;
        }
        .btn-primary:hover {
            background-color: #002244;
            border-color: #002244;
        }
        .form-control {
            border-radius: 0;
        }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="card">
        <div class="card-header py-3">
            <h4 class="mb-0"><i class="fas fa-gas-pump me-2"></i> <?php echo APP_NAME; ?></h4>
        </div>
        <div class="card-body p-4">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger rounded-0"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="<?php echo BASE_URL; ?>/login" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label fw-bold">Administrator Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-bold">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">LOGIN <i class="fas fa-sign-in-alt ms-1"></i></button>
            </form>
            <div class="mt-3 text-center text-muted small">
                <p>Default credentials: admin / admin123</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
