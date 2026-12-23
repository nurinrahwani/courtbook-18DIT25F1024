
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

$courts = require __DIR__ . '/data/courts.php';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <h2 class="text-center mb-4">CourtBook</h2>

    <div class="d-flex justify-content-between mb-3">

        <h4>Available Courts</h4>

        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>

        <?php else: ?>

            <a href="login.php" class="btn btn-primary">
                Login
            </a>

        <?php endif; ?>

    </div>

    <div class="row">

        <?php foreach ($courts as $court): ?>

            <div class="col-md-4 mb-3">

                <div class="card p-3 h-100">

                    <h5>
                        <?= htmlspecialchars($court['name']) ?>
                    </h5>

                    <p>
                        Type:
                        <?= htmlspecialchars($court['type']) ?>
                    </p>

                    <p>
                        Normal Rate: RM
                        <?= number_format($court['normalRate'], 2) ?>
                    </p>

                    <p>
                        Peak Rate: RM
                        <?= number_format($court['peakRate'], 2) ?>
                    </p>

                    <a href="booking_form.php" class="btn btn-primary">
                        Book Now
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
