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

$preferredCourt = $_COOKIE['preferred_court'] ?? '';

if (!isset($courts[$preferredCourt])) {
    $preferredCourt = '';
}

require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$feeCalculator = new \App\Booking\FeeCalculator($courts);

?>

<?php

$errors = [
    'courtId' => '',
    'bookingDate' => '',
    'startTime' => '',
    'hours' => ''
];

$courtId = $preferredCourt;
$bookingDate = '';
$startTime = '';
$hours = '';

$bookingFee = null;
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courtId = trim((string) filter_input(INPUT_POST, 'courtId', FILTER_UNSAFE_RAW));

    $bookingDate = trim((string) filter_input(INPUT_POST, 'bookingDate', FILTER_UNSAFE_RAW));

    $startTime = trim((string) filter_input(INPUT_POST, 'startTime', FILTER_UNSAFE_RAW));

    $hoursInput = filter_input(INPUT_POST, 'hours', FILTER_VALIDATE_INT);

    if ($courtId === '' || !isset($courts[$courtId])) {
        $errors['courtId'] = 'Please select a valid court.';
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $bookingDate);

    if (
        $bookingDate === '' ||
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $bookingDate
    ) {
        $errors['bookingDate'] = 'Please enter a valid booking date.';
    } elseif ($bookingDate < date('Y-m-d')) {
        $errors['bookingDate'] = 'Booking date cannot be in the past.';
    }

    if (
        $startTime === '' ||
        !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/', $startTime)
    ) {
        $errors['startTime'] = 'Please enter a valid start time.';
    }

    $hours = $hoursInput;

    if ($hours === false || $hours === null || $hours < 1 || $hours > 4) {
        $errors['hours'] = 'Please select a duration between 1 and 4 hours.';
    }

    if (!array_filter($errors)) {

        try {

            $bookingFee = $feeCalculator->calculateBookingFee(
                $courtId,
                $startTime,
                $hours
            );

            $successMessage = 'Booking fee calculated successfully.';

            setcookie('preferred_court', $courtId, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            $_SESSION['cart'][] = [
                'courtId' => $courtId,
                'bookingDate' => $bookingDate,
                'startTime' => $startTime,
                'hours' => $hours,
                'fee' => $bookingFee
            ];

        } catch (InvalidArgumentException $e) {

            $errorMessage = 'Unable to calculate booking fee. Please check your booking details.';

            error_log(
                date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . PHP_EOL,
                3,
                APP_LOG
            );

            $errors['startTime'] = $errorMessage;
        }
    }
}

require_once __DIR__ . '/includes/header.php';

?>

<div class="container mt-4">

    <h2 class="mb-4">Court Booking Form</h2>

    <form action="booking_form.php" method="POST">

        <div class="mb-3">
            <label for="courtId" class="form-label">Select Court<span class="text-danger">*</span></label>

            <select name="courtId" id="courtId"
                class="form-select <?= $errors['courtId'] !== '' ? 'is-invalid' : '' ?>">

                <option value="">-- Select Court --</option>

                <?php foreach ($courts as $court): ?>
                    <option value="<?= htmlspecialchars($court['id']) ?>"
                        <?= ($courtId ?? '') === $court['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($court['name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <?php if ($errors['courtId'] !== ''): ?>
                <div class="text-danger small mt-1">
                    <?= htmlspecialchars($errors['courtId']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="bookingDate" class="form-label">Booking Date<span class="text-danger">*</span></label>

            <input type="date"
                name="bookingDate"
                id="bookingDate"
                class="form-control <?= $errors['bookingDate'] !== '' ? 'is-invalid' : '' ?>"
                value="<?= htmlspecialchars($bookingDate ?? '') ?>">

            <?php if ($errors['bookingDate'] !== ''): ?>
                <div class="text-danger small mt-1">
                    <?= htmlspecialchars($errors['bookingDate']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="startTime" class="form-label">Start Time<span class="text-danger">*</span></label>

            <input type="time"
                name="startTime"
                id="startTime"
                class="form-control <?= $errors['startTime'] !== '' ? 'is-invalid' : '' ?>"
                min="08:00"
                max="21:00"
                step="60"
                value="<?= htmlspecialchars($startTime ?? '') ?>">

            <?php if ($errors['startTime'] !== ''): ?>
                <div class="text-danger small mt-1">
                    <?= htmlspecialchars($errors['startTime']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="hours" class="form-label">Duration (Hours)<span class="text-danger">*</span></label>

            <select name="hours" id="hours"
                class="form-select <?= $errors['hours'] !== '' ? 'is-invalid' : '' ?>">

                <option value="">-- Select Duration --</option>

                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>"
                        <?= (string)($hours ?? '') === (string)$i ? 'selected' : '' ?>>
                        <?= $i ?> Hour<?= $i > 1 ? 's' : '' ?>
                    </option>
                <?php endfor; ?>

            </select>

            <?php if ($errors['hours'] !== ''): ?>
                <div class="text-danger small mt-1">
                    <?= htmlspecialchars($errors['hours']) ?>
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">
            submit
        </button>

        <?php if ($successMessage !== ''): ?>
            <div class="alert alert-success mt-3 shadow-sm">
                <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

    </form>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>