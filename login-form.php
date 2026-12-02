<?php
session_start();

$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$num1 = random_int(1, 10);
$num2 = random_int(1, 10);

$_SESSION['captcha'] = $num1 + $num2;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>University Management - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f0f4f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            width: 400px;
            max-width: 95%;
        }
    </style>
</head>

<body>

<div class="login-card">

    <h3 class="text-center mb-2">University Management</h3>
    <p class="text-center text-muted mb-4">Secure Login</p>

    <?php if (!empty($_SESSION['login_error'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_SESSION['login_error'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['login_error']); ?>
    <?php endif; ?>

    <form action="login.php" method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <input type="text" id="username" name="username"
                   class="form-control" maxlength="100" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="captcha">
                Security Question:
                <?= $num1 ?> + <?= $num2 ?> = ?
            </label>

            <input type="number" id="captcha" name="captcha"
                   class="form-control"
                   placeholder="Enter your answer" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Login
        </button>

    </form>

</div>

</body>
</html>