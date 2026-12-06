<?php
$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'httponly' => true,
    'secure' => $isHttps,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/config.php';
$loginError = '';
$data = connectToDatabase();

if (!$data) {
    $loginError = 'Login is temporarily unavailable. Please try again later.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $submittedPassword = $_POST['password'] ?? '';

    if (!is_string($username) || !is_string($submittedPassword) ||
        $username === '' || strlen($username) > 10 ||
        $submittedPassword === '' || strlen($submittedPassword) > 4096) {
        $loginError = 'Incorrect username or password.';
    } else {
        $stmt = mysqli_prepare(
            $data,
            'SELECT id, password, usertype FROM account WHERE username = ? LIMIT 1'
        );

        if (!$stmt) {
            error_log('Login statement preparation failed: ' . mysqli_error($data));
            $loginError = 'Login is temporarily unavailable. Please try again later.';
        } else {
            mysqli_stmt_bind_param($stmt, 's', $username);
            if (!mysqli_stmt_execute($stmt) ||
                !mysqli_stmt_bind_result($stmt, $userId, $passwordHash, $userType)) {
                error_log('Login query failed: ' . mysqli_stmt_error($stmt));
                $loginError = 'Login is temporarily unavailable. Please try again later.';
            } elseif (mysqli_stmt_fetch($stmt) === true &&
                password_verify($submittedPassword, $passwordHash) &&
                in_array($userType, ['user', 'admin'], true)) {
                mysqli_stmt_close($stmt);
                mysqli_close($data);
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $userId;
                $_SESSION['user_type'] = $userType;
                header('Location: index.php', true, 303);
                exit;
            } else {
                $loginError = 'Incorrect username or password.';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

if ($data) {
    mysqli_close($data);
}
?>



    <!DOCTYPE html>
    <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg,rgb(9, 7, 64),rgb(234, 234, 48));
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            color: #fff;
        }

        .login-container {
            background: rgba(28, 175, 243, 0.81);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
            font-weight: bold;
        }

        .form-control {
            background: rgba(99, 81, 160, 0.59);
            border: none;
            border-radius: 5px;
            color: #fff;
            padding: 12px;
        }

        .form-control:focus {
            background: rgba(231, 231, 235, 0.7);
            border: 1px solid #fff;
            box-shadow: none;
        }

        .btn-primary {
            background-color:rgb(6, 56, 76);
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color:rgb(34, 135, 244);
        }

        .error-message {
            color:rgb(232, 25, 25);
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            color:rgba(4, 38, 86, 0.31);
            font-size: 0.9em;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Login to Your Account</h2>
        <?php if ($loginError !== ""): ?>
            <p class="error-message" role="alert"><?php echo htmlspecialchars($loginError, ENT_QUOTES, "UTF-8"); ?></p>
        <?php endif; ?>
        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" maxlength="10" autocomplete="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" maxlength="4096" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        <p class="footer-text">© 2025 The Cafe Corner. All rights reserved.</p>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
