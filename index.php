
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

$courts = require_once __DIR__ . '/data/courts.php';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <h1 class="mb-4">CourtBook</h1>

    <h3>Available Courts</h3>

    <div class="row">

        <?php foreach ($courts as $court): ?>

            <div class="col-md-4 mb-3">

                <div class="card shadow-sm">

                    <div class="card-body">

                        <h5 class="card-title">
                            <?= htmlspecialchars($court['name']) ?>
                        </h5>

                        <p>
                            Court ID:
                            <?= htmlspecialchars($court['id']) ?>
                        </p>

                        <p>
                            Type:
                            <?= htmlspecialchars($court['type']) ?>
                        </p>

                        <p>
                            Normal Rate:
                            RM <?= number_format($court['normalRate'], 2) ?>
                        </p>

                        <p>
                            Peak Rate:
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
