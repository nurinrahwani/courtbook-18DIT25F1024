<?php
/*
 * Full Name: Nurin Rahwani binti Hasran
 * Student Reg. Number: 18DIT25F1024
 * Class: DIT4B
 * Track & Group: SW4_G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
*/

require_once __DIR__ . '/includes/config.php';

$users = require __DIR__ . '/data/users.php';

$error = '';
$remainingTime = 0;

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if (!isset($_SESSION['lockout_until'])) {
    $_SESSION['lockout_until'] = 0;
}

$remainingTime = max(
    0,
    $_SESSION['lockout_until'] - time()
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($remainingTime > 0) {

        $error = "Login blocked. Please wait.";

    } else {

        // Reset expired lockout
        if ($_SESSION['lockout_until'] > 0) {
            $_SESSION['login_attempts'] = 0;
            $_SESSION['lockout_until'] = 0;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $validEmail = filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        );

        $loginSuccess = false;

        if (
            $validEmail &&
            isset($users[$email]) &&
            password_verify(
                $password,
                $users[$email]['password']
            )
        ) {
            $loginSuccess = true;
        }

        if ($loginSuccess) {

            session_regenerate_id(true);

            $_SESSION['logged_in'] = true;
            $_SESSION['user_name'] = $users[$email]['name'];
            $_SESSION['user_email'] = $email;
            $_SESSION['last_activity'] = time();

            $_SESSION['login_attempts'] = 0;
            $_SESSION['lockout_until'] = 0;

            header('Location: index.php');
            exit;

        } else {

            $_SESSION['login_attempts']++;

            if ($_SESSION['login_attempts'] >= 3) {

                $_SESSION['lockout_until'] = time() + 300;

                $remainingTime = 300;

                $error = "Too many failed attempts. Login blocked for 5 minutes.";

            } else {

                $error = "Invalid email or password.";
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <h2>Login</h2>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'timeout'): ?>

    <div class="alert alert-warning">
        Your session has expired due to inactivity.
        Please login again.
    </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <?php if ($remainingTime > 0): ?>

        <div class="alert alert-warning">
            Remaining waiting time:
            <?= $remainingTime ?> seconds
        </div>

    <?php else: ?>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >

            </div>

            <button type="submit" class="btn btn-primary">
                Login
            </button>

        </form>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
