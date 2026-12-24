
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

if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true
) {
    header('Location: login.php');
    exit;
}

$courts = require __DIR__ . '/data/courts.php';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <h1 class="mb-4">CourtBook</h1>

    <h3 class="mb-3">Available Courts</h3>

    <div class="row">

        <?php foreach ($courts as $court): ?>

            <div class="col-md-6 mb-3">

                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        <h5 class="card-title">
                            <?= htmlspecialchars($court['name']) ?>
                        </h5>

                        <p class="mb-2">
                            <strong>Court ID:</strong>
                            <?= htmlspecialchars($court['id']) ?>
                        </p>

                        <p class="mb-2">
                            <strong>Type:</strong>
                            <?= htmlspecialchars($court['type']) ?>
                        </p>

                        <p class="mb-2">
                            <strong>Normal Rate:</strong>
                            RM <?= number_format($court['normalRate'], 2) ?>
                        </p>

                        <p class="mb-0">
                            <strong>Peak Rate:</strong>
                            RM <?= number_format($court['peakRate'], 2) ?>
                        </p>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
