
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

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$courts = require __DIR__ . '/data/courts.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {

    $index = filter_input(INPUT_POST, 'remove', FILTER_VALIDATE_INT);

    if (
        $index !== false &&
        $index !== null &&
        isset($_SESSION['cart'][$index])
    ) {

        unset($_SESSION['cart'][$index]);

        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }

    header('Location: cart.php');
    exit;
}


$cart = $_SESSION['cart'] ?? [];


$totalFee = 0;

foreach ($cart as $booking) {
    $totalFee += (float) $booking['fee'];
}


require_once __DIR__ . '/includes/header.php';

?>

<div class="container mt-4">

    <h2 class="mb-4">My Booking Cart</h2>

    <?php if (empty($cart)): ?>

        <div class="alert alert-info">
            Your booking cart is empty.
        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Court</th>
                        <th>Booking Date</th>
                        <th>Start Time</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($cart as $index => $booking): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $courts[$booking['courtId']]['name'] ?? $booking['courtId'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $booking['bookingDate'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $booking['startTime'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= (int) $booking['hours'] ?> Hour(s)
                            </td>

                            <td>
                                RM <?= number_format(
                                    (float) $booking['fee'],
                                    2
                                ) ?>
                            </td>

                            <td>

                                <form method="POST" action="cart.php">

                                    <button
                                        type="submit"
                                        name="remove"
                                        value="<?= $index ?>"
                                        class="btn btn-danger btn-sm">

                                        Remove

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

                <tfoot>

                    <tr>
                        <th colspan="5" class="text-end">
                            Total Fee:
                        </th>

                        <th colspan="2">
                            RM <?= number_format($totalFee, 2) ?>
                        </th>
                    </tr>

                </tfoot>

            </table>

        </div>

    <?php endif; ?>


    <a href="booking_form.php" class="btn btn-primary">
        Add Another Booking
    </a>

</div>

<?php

require_once __DIR__ . '/includes/footer.php';

?>
