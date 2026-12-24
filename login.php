<?php
/*
 * Full Name: Tan Su Hao
 * Student Reg. Number: 18DIT25F1046
 * Class: DIT4B
 * Track & Group: SW4_G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/includes/config.php';

session_start();

$users = require __DIR__ . '/data/users.php';

$error = '';

// Initialise login attempts
if (!isset($_SESSION['failed_attempts'])) {
    $_SESSION['failed_attempts'] = 0;
}

if (!isset($_SESSION['lockout_until'])) {
    $_SESSION['lockout_until'] = 0;
}

// Check lockout time
$remainingTime = max(0, $_SESSION['lockout_until'] - time());

// Reset attempts after lockout expires
if ($remainingTime === 0 && $_SESSION['lockout_until'] > 0) {
    $_SESSION['failed_attempts'] = 0;
    $_SESSION['lockout_until'] = 0;
}

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($remainingTime > 0) {
        $error = 'Too many failed attempts. Please wait.';

    } else {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = null;

        // Find account using email
        foreach ($users as $account) {
            if ($account['email'] === $email) {
                $user = $account;
                break;
            }
        }

        // Verify password
        if ($user !== null && password_verify($password, $user['password'])) {

            // Reset failed attempts
            $_SESSION['failed_attempts'] = 0;
            $_SESSION['lockout_until'] = 0;

            // Regenerate session ID
            session_regenerate_id(true);

            // Save login information
            $_SESSION['logged_in'] = true;
            $_SESSION['email'] = $email;

            // Redirect to main page
            header('Location: index.php');
            exit;

        } else {

            // Increase failed attempts
            $_SESSION['failed_attempts']++;

            // Lock account for 5 minutes after 3 failures
            if ($_SESSION['failed_attempts'] >= 3) {
                $_SESSION['lockout_until'] = time() + 300;
            }

            // Generic error message
            $error = 'Invalid email or password.';
        }
    }
}

// Update countdown
$remainingTime = max(0, $_SESSION['lockout_until'] - time());

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-header text-center">
                    <h3>Login</h3>
                </div>

                <div class="card-body">

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($remainingTime > 0): ?>
                        <div class="alert alert-warning">
                            Please wait
                            <strong id="countdown">
                                <?= $remainingTime ?>
                            </strong>
                            seconds before trying again.
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Email</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                required
                                <?= $remainingTime > 0 ? 'disabled' : '' ?>
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter your password"
                                required
                                <?= $remainingTime > 0 ? 'disabled' : '' ?>
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                            <?= $remainingTime > 0 ? 'disabled' : '' ?>
                        >
                            Login
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php if ($remainingTime > 0): ?>
<script>
    let remaining = <?= $remainingTime ?>;

    const countdown = document.getElementById('countdown');

    const timer = setInterval(function () {

        remaining--;

        countdown.textContent = remaining;

        if (remaining <= 0) {
            clearInterval(timer);
            location.reload();
        }

    }, 1000);
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
