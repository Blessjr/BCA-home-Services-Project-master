<?php
define('MYSITE', true);
include '../db/dbconnect.php';

$title = 'Order Success';
$css_directory = '../css/main.min.css';
include 'includes/header.php';
include 'includes/navbar.php';

// Check if user has a successful order
if (!isset($_SESSION['order_success'])) {
    header("Location: customer_index.php");
    exit();
}

$order_message = $_SESSION['order_success'];
unset($_SESSION['order_success']);
?>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h4><i class="fas fa-check-circle"></i> Order Placed Successfully</h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                        </div>
                        <h5 class="card-title">Thank You for Your Order!</h5>
                        <p class="card-text"><?php echo $order_message; ?></p>
                        <p>We have sent a confirmation email with your order details.</p>

                        <div class="mt-4">
                            <a href="customer_index.php" class="btn btn-primary">
                                <i class="fas fa-home"></i> Continue Shopping
                            </a>
                            <a href="order_history.php" class="btn btn-outline-secondary">
                                <i class="fas fa-history"></i> View Order History
                            </a>
                        </div>
                    </div>
                    <div class="card-footer text-muted text-center">
                        Need help? <a href="contact.php">Contact our support team</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>