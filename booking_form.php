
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
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

use App\Booking\FeeCalculator;

$courts = require __DIR__ . '/data/courts.php';

$errors = [];

$courtId = $_POST['court'] ?? ($_COOKIE['preferred_court'] ?? '');
$date = $_POST['date'] ?? '';
$startTime = $_POST['startTime'] ?? '';
$hoursInput = $_POST['hours'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate court
    if (!isset($courts[$courtId])) {
        $errors[] = "Please select a valid court.";
    }

    // Validate date
    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

    if (
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $date ||
        $dateObject < new DateTime('today')
    ) {
        $errors[] = "Please select a valid date that is not in the past.";
    }

    // Validate number of hours
    $hours = filter_var(
        $hoursInput,
        FILTER_VALIDATE_INT
    );

    if ($hours === false || $hours < 1 || $hours > 4) {
        $errors[] = "Booking hours must be between 1 and 4.";
    }

    // Validate start time
    if (!preg_match('/^\d{2}:00$/', $startTime)) {
        $errors[] = "Please select a valid full-hour start time.";
    }

    // Calculate booking fee
    if (empty($errors)) {

        try {

            $calculator = new FeeCalculator($courts);

            $fee = $calculator->calculateBookingFee(
                $courtId,
                $startTime,
                $hours
            );

            // Store booking in session cart
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            $_SESSION['cart'][] = [
                'courtId' => $courtId,
                'courtName' => $courts[$courtId]['name'],
                'date' => $date,
                'startTime' => $startTime,
                'hours' => $hours,
                'fee' => $fee
            ];

            // Save preferred court cookie
            setcookie('preferred_court', $courtId, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            header('Location: cart.php');
            exit;

        } catch (InvalidArgumentException $e) {

            $errors[] = $e->getMessage();

            error_log(
                date('Y-m-d H:i:s') . ' - ' .
                $e->getMessage() . PHP_EOL,
                3,
                __DIR__ . '/logs/app.log'
            );

        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <h2>Book a Court</h2>

    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">

            <strong>Please correct the following errors:</strong>

            <ul>
                <?php foreach ($errors as $error): ?>

                    <li>
                        <?= htmlspecialchars($error) ?>
                    </li>

                <?php endforeach; ?>
            </ul>

        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">

            <label class="form-label">Select Court</label>

            <select name="court" class="form-select" required>

                <option value="">Choose Court</option>

                <?php foreach ($courts as $court): ?>

                    <option
                        value="<?= htmlspecialchars($court['id']) ?>"
                        <?= $courtId === $court['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($court['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">Booking Date</label>

            <input
                type="date"
                name="date"
                class="form-control"
                min="<?= date('Y-m-d') ?>"
                value="<?= htmlspecialchars($date) ?>"
                required
            >

        </div>

        <div class="mb-3">

            <label class="form-label">Start Time</label>

            <input
                type="time"
                name="startTime"
                class="form-control"
                min="08:00"
                max="21:00"
                step="3600"
                value="<?= htmlspecialchars($startTime) ?>"
                required
            >

        </div>

        <div class="mb-3">

            <label class="form-label">Number of Hours</label>

            <input
                type="number"
                name="hours"
                class="form-control"
                min="1"
                max="4"
                value="<?= htmlspecialchars((string)$hoursInput) ?>"
                required
            >

        </div>

        <button type="submit" class="btn btn-primary">
            Submit Booking
        </button>

    </form>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
