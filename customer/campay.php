<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session to store transaction data
session_start();

// Initialize variables
$amount = $recipient_phone = $sender_phone = $network = $description = $currency = '';
$response = [];
$status = '';

// Set environment to sandbox (not visible in form)
$environment = 'sandbox';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $amount = $_POST['amount'] ?? '';
    $recipient_phone = $_POST['recipient_phone'] ?? '';
    $sender_phone = $_POST['sender_phone'] ?? '';
    $network = $_POST['network'] ?? '';
    $description = $_POST['description'] ?? '';
    $currency = $_POST['currency'] ?? 'XAF';

    // Validate required fields
    if (!empty($amount) && !empty($recipient_phone) && !empty($sender_phone) && !empty($network)) {
        // Simulate API call to Campay
        $response = simulateCampayApiCall($amount, $recipient_phone, $sender_phone, $network, $description, $environment, $currency);

        // Set status based on response
        $status = $response['status'] ?? 'error';

        // If successful, redirect to receipt page
        if ($status === 'success') {
            // Store transaction data in session for receipt page
            $_SESSION['transaction_data'] = $response;

            // Redirect to receipt page
            header('Location: receipt.php');
            exit();
        }
    } else {
        $response = [
            'status' => 'error',
            'message' => 'Please fill all required fields'
        ];
        $status = 'error';
    }
}

/**
 * Simulate a Campay API call
 */
function simulateCampayApiCall($amount, $recipient_phone, $sender_phone, $network, $description, $environment, $currency) {
    // Simulate API processing time
    sleep(2);

    // Randomly determine success or failure for simulation (70% success rate)
    $isSuccess = rand(1, 100) > 30;

    if ($isSuccess) {
        $fee = $amount * 0.015; // 1.5% transaction fee
        $total = $amount + $fee;

        return [
            'status' => 'success',
            'message' => 'Transaction completed successfully',
            'transaction_id' => 'TRX-' . rand(100000, 999999),
            'amount' => $amount,
            'currency' => $currency,
            'recipient_phone' => $recipient_phone,
            'sender_phone' => $sender_phone,
            'network' => $network,
            'description' => $description,
            'environment' => $environment,
            'timestamp' => date('Y-m-d H:i:s'),
            'fee' => number_format($fee, 2),
            'total' => number_format($total, 2)
        ];
    } else {
        $errors = [
            ['error' => 'Insufficient balance', 'code' => 'INSUFFICIENT_FUNDS'],
            ['error' => 'Invalid phone number', 'code' => 'INVALID_PHONE'],
            ['error' => 'Network timeout', 'code' => 'NETWORK_ERROR'],
            ['error' => 'Transaction limit exceeded', 'code' => 'LIMIT_EXCEEDED']
        ];

        $error = $errors[array_rand($errors)];
        return [
            'status' => 'error',
            'message' => 'Transaction failed: ' . $error['error'],
            'code' => $error['code'],
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campay Payment Gateway</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #10b981;
            --dark: #1f2937;
            --light: #f9fafb;
            --gray: #9ca3af;
            --danger: #ef4444;
            --success: #10b981;
            --border: #e5e7eb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f3f4f6;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .logo-icon {
            color: var(--primary);
            font-size: 32px;
        }

        h1 {
            font-size: 28px;
            color: var(--primary);
            font-weight: 600;
        }

        .subtitle {
            color: var(--gray);
            font-size: 16px;
            max-width: 600px;
            margin: 0 auto;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 25px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .input-group {
            position: relative;
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .amount-input {
            font-size: 18px;
            font-weight: 500;
        }

        .currency-select {
            width: 80px;
            position: absolute;
            right: 1px;
            top: 1px;
            bottom: 1px;
            border-left: 1px solid var(--border);
            background: #f9fafb;
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .amount-wrapper {
            position: relative;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-block {
            width: 100%;
        }

        .btn i {
            font-size: 18px;
        }

        .transaction-status {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .status-error {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.2);
        }

        .hint {
            font-size: 14px;
            color: var(--gray);
            margin-top: 6px;
        }

        .loader {
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            display: inline-block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-money-bill-wave logo-icon"></i>
                <h1>Campay Payment Gateway</h1>
            </div>
            <p class="subtitle">Send money using mobile money. Fill in the details below to make a payment.</p>
        </header>

        <div class="card">
            <h2 class="card-title"><i class="fas fa-credit-card"></i> Transaction Details</h2>

            <?php if (!empty($response) && $status === 'error'): ?>
                <div class="transaction-status status-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $response['message']; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="sender_phone">Your Phone Number</label>
                    <div class="input-group">
                        <input type="tel" id="sender_phone" name="sender_phone" placeholder="e.g., 237XXXXXXXXX or +237XXXXXXXXX" value="<?php echo htmlspecialchars($sender_phone); ?>" required>
                        <i class="fas fa-mobile-alt input-icon"></i>
                    </div>
                    <p class="hint">Enter your phone number in international format</p>
                </div>

                <div class="form-group">
                    <label for="recipient_phone">Recipient Phone Number</label>
                    <div class="input-group">
                        <input type="tel" id="recipient_phone" name="recipient_phone" placeholder="e.g., 237XXXXXXXXX or +237XXXXXXXXX" value="<?php echo htmlspecialchars($recipient_phone); ?>" required>
                        <i class="fas fa-mobile-alt input-icon"></i>
                    </div>
                    <p class="hint">Enter recipient's phone number in international format</p>
                </div>

                <div class="form-group">
                    <label for="amount">Amount</label>
                    <div class="amount-wrapper">
                        <input type="number" id="amount" name="amount" class="amount-input" placeholder="0.00" min="0" step="0.01" value="<?php echo htmlspecialchars($amount); ?>" required>
                        <select class="currency-select" name="currency">
                            <option value="XAF" <?php echo $currency === 'XAF' ? 'selected' : ''; ?>>XAF</option>
                            <option value="USD" <?php echo $currency === 'USD' ? 'selected' : ''; ?>>USD</option>
                            <option value="EUR" <?php echo $currency === 'EUR' ? 'selected' : ''; ?>>EUR</option>
                            <option value="XOF" <?php echo $currency === 'XOF' ? 'selected' : ''; ?>>XOF</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="network">Mobile Network</label>
                    <select id="network" name="network" required>
                        <option value="">Select Network</option>
                        <option value="MTN" <?php echo $network === 'MTN' ? 'selected' : ''; ?>>MTN</option>
                        <option value="Orange" <?php echo $network === 'Orange' ? 'selected' : ''; ?>>Orange</option>
                        <option value="Airtel" <?php echo $network === 'Airtel' ? 'selected' : ''; ?>>Airtel</option>
                        <option value="Express Union" <?php echo $network === 'Express Union' ? 'selected' : ''; ?>>Express Union</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Payment For</label>
                    <select id="description" name="description">
                        <option value="">Select a description</option>
                        <option value="Web Development Service" <?php echo $description === 'Web Development Service' ? 'selected' : ''; ?>>Web Development Service</option>
                        <option value="Mobile App Development Service" <?php echo $description === 'Mobile App Development Service' ? 'selected' : ''; ?>>Mobile App Development Service</option>
                        <option value="Graphic Design Service" <?php echo $description === 'Graphic Design Service' ? 'selected' : ''; ?>>Graphic Design Service</option>
                        <option value="Digital Marketing Service" <?php echo $description === 'Digital Marketing Service' ? 'selected' : ''; ?>>Digital Marketing Service</option>
                        <option value="Consultation Service" <?php echo $description === 'Consultation Service' ? 'selected' : ''; ?>>Consultation Service</option>
                        <option value="Training Service" <?php echo $description === 'Training Service' ? 'selected' : ''; ?>>Training Service</option>
                        <option value="Maintenance Service" <?php echo $description === 'Maintenance Service' ? 'selected' : ''; ?>>Maintenance Service</option>
                        <option value="Hosting Service" <?php echo $description === 'Hosting Service' ? 'selected' : ''; ?>>Hosting Service</option>
                    </select>
                </div>

                <button type="submit" name="process_payment" class="btn btn-block">
                    <i class="fas fa-paper-plane"></i> Send Payment
                </button>
            </form>
        </div>

        <div class="card">
            <h3 class="card-title"><i class="fas fa-info-circle"></i> How It Works</h3>
            <ol style="padding-left: 20px; margin-bottom: 15px;">
                <li>Enter your phone number and recipient's phone number</li>
                <li>Specify the amount to send</li>
                <li>Select the mobile network</li>
                <li>Choose what the payment is for</li>
                <li>Click "Send Payment" to complete the transaction</li>
                <li>You'll be redirected to a receipt upon successful payment</li>
            </ol>

            <p class="hint">This is a simulation interface. No actual money will be transferred.</p>
        </div>
    </div>

    <script>
        // Add some JavaScript for better UX
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');

            form.addEventListener('submit', function() {
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<span class="loader"></span> Processing...';
                submitBtn.disabled = true;
            });
        });
    </script>
</body>
</html>