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
require_once __DIR__ . '/includes/auth.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remove booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $removeIndex = filter_var(
        $_POST['removeIndex'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (
        $removeIndex !== false &&
        isset($_SESSION['cart'][$removeIndex])
    ) {
        unset($_SESSION['cart'][$removeIndex]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }

    header('Location: cart.php');
    exit;
}

$totalFee = 0;

foreach ($_SESSION['cart'] as $booking) {
    $totalFee += $booking['fee'];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <h2>My Booking Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>

        <div class="alert alert-info">
            Your cart is empty.
        </div>

    <?php else: ?>

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>Court</th>
                    <th>Date</th>
                    <th>Start Time</th>
                    <th>Hours</th>
                    <th>Subtotal</th>
                    <th>Discount</th>
                    <th>Final Fee</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($_SESSION['cart'] as $index => $booking): ?>

                    <?php
                    $finalFee = (float) $booking['fee'];

                    if ($booking['hours'] >= 3) {
                        $subtotal = round($finalFee / 0.90, 2);
                        $discount = round($subtotal * 0.10, 2);
                    } else {
                        $subtotal = $finalFee;
                        $discount = 0;
                    }
                    ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($booking['courtName']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking['date']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking['startTime']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string)$booking['hours']) ?>
                        </td>

                        <td>
                            RM <?= number_format($subtotal, 2) ?>
                        </td>

                        <td>
                            RM <?= number_format($discount, 2) ?>
                        </td>

                        <td>
                            RM <?= number_format($finalFee, 2) ?>
                        </td>

                        <td>
                            <form method="POST">
                                <input
                                    type="hidden"
                                    name="removeIndex"
                                    value="<?= $index ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                >
                                    Remove
                                </button>
                            </form>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <h4 class="text-end">
            Total Fee: RM <?= number_format($totalFee, 2) ?>
        </h4>

    <?php endif; ?>

    <a href="booking_form.php" class="btn btn-primary">
        Add Another Booking
    </a>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
