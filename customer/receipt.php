<?php
// Start session to access transaction data
session_start();

// Check if transaction data exists
if (!isset($_SESSION['transaction_data'])) {
    // Redirect back to form if no transaction data
    header('Location: campay.php');
    exit();
}

// Get transaction data from session
$transaction = $_SESSION['transaction_data'];

// Clear the session data after retrieving it
unset($_SESSION['transaction_data']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Receipt</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Include jsPDF library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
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
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        header {
            background: var(--primary);
            color: white;
            padding: 25px;
            text-align: center;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .logo-icon {
            color: white;
            font-size: 32px;
        }

        h1 {
            font-size: 28px;
            font-weight: 600;
        }

        .subtitle {
            font-size: 16px;
            opacity: 0.9;
        }

        .content {
            padding: 30px;
        }

        .card {
            background: white;
            border-radius: 8px;
            border: 1px solid var(--border);
            padding: 20px;
            margin-bottom: 25px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }

        .card-title i {
            color: var(--primary);
        }

        .transaction-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .detail-item {
            margin-bottom: 15px;
        }

        .detail-label {
            font-weight: 500;
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 500;
        }

        .success-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-top: 5px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .items-table th {
            background: #f9fafb;
            text-align: left;
            padding: 12px 15px;
            font-weight: 600;
            border-bottom: 1px solid var(--border);
        }

        .items-table td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border);
        }

        .items-table tr:last-child td {
            border-bottom: none;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            font-weight: 600;
            background: #f9fafb;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: center;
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

        .btn-outline {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        @media (max-width: 768px) {
            .transaction-details {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }
        }

        /* Print styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                border-radius: 0;
            }

            .action-buttons {
                display: none;
            }

            header {
                color: black;
                background: white;
                padding: 20px 0;
            }

            .logo-icon {
                color: black;
            }
        }

        /* Loading indicator for PDF generation */
        .pdf-loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            flex-direction: column;
            gap: 20px;
        }

        .pdf-loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .pdf-loading-text {
            font-size: 18px;
            font-weight: 500;
            color: var(--dark);
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container" id="receipt">
        <header>
            <div class="logo">
                <i class="fas fa-money-bill-wave logo-icon"></i>
                <h1>Transaction Receipt</h1>
            </div>
            <p class="subtitle">Payment confirmation and transaction details</p>
        </header>

        <div class="content">
            <div class="card">
                <h2 class="card-title"><i class="fas fa-info-circle"></i> Transaction Summary</h2>

                <div class="transaction-details">
                    <div class="detail-item">
                        <div class="detail-label">Transaction ID</div>
                        <div class="detail-value"><?php echo $transaction['transaction_id']; ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Date & Time</div>
                        <div class="detail-value"><?php echo date('F j, Y, g:i a', strtotime($transaction['timestamp'])); ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Payment Method</div>
                        <div class="detail-value">Mobile Money (<?php echo $transaction['network']; ?>)</div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">
                            Completed
                            <div class="success-badge">
                                <i class="fas fa-check-circle"></i> Success
                            </div>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Sender Number</div>
                        <div class="detail-value"><?php echo $transaction['sender_phone']; ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Recipient Number</div>
                        <div class="detail-value"><?php echo $transaction['recipient_phone']; ?></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2 class="card-title"><i class="fas fa-receipt"></i> Payment Details</h2>

                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $transaction['description']; ?></td>
                            <td class="text-right"><?php echo $transaction['currency'] . ' ' . number_format($transaction['amount'], 2); ?></td>
                        </tr>
                        <tr>
                            <td class="text-right">Transaction Fee:</td>
                            <td class="text-right"><?php echo $transaction['currency'] . ' ' . $transaction['fee']; ?></td>
                        </tr>
                        <tr class="total-row">
                            <td class="text-right">Total Amount:</td>
                            <td class="text-right"><?php echo $transaction['currency'] . ' ' . $transaction['total']; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="action-buttons">
                <button class="btn" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Receipt
                </button>
                <button class="btn btn-outline" onclick="downloadPDF()">
                    <i class="fas fa-download"></i> Download PDF
                </button>
            </div>
        </div>
    </div>

    <script>
        // Initialize jsPDF
        const { jsPDF } = window.jspdf;

        // Function to generate and download PDF
        function downloadPDF() {
            // Show loading indicator
            const loadingDiv = document.createElement('div');
            loadingDiv.className = 'pdf-loading';
            loadingDiv.innerHTML = `
                <div class="pdf-loading-spinner"></div>
                <div class="pdf-loading-text">Generating PDF...</div>
            `;
            document.body.appendChild(loadingDiv);

            // Use html2canvas to capture the receipt as an image
            html2canvas(document.getElementById('receipt'), {
                scale: 2, // Higher quality
                useCORS: true,
                logging: false
            }).then(canvas => {
                // Create PDF
                const imgData = canvas.toDataURL('image/jpeg', 1.0);
                const pdf = new jsPDF('p', 'mm', 'a4');
                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = pdf.internal.pageSize.getHeight();
                const imgWidth = canvas.width;
                const imgHeight = canvas.height;
                const ratio = Math.min(pdfWidth / imgWidth, pdfHeight / imgHeight);
                const imgX = (pdfWidth - imgWidth * ratio) / 2;
                const imgY = 10;

                pdf.addImage(imgData, 'JPEG', imgX, imgY, imgWidth * ratio, imgHeight * ratio);

                // Add receipt text for better accessibility
                pdf.setFontSize(10);
                pdf.setTextColor(100);
                pdf.text('Transaction Receipt - Campay Payment System', 14, 8);

                // Save the PDF
                pdf.save('transaction-receipt-' + new Date().toISOString().slice(0, 10) + '.pdf');

                // Remove loading indicator
                document.body.removeChild(loadingDiv);
            }).catch(error => {
                console.error('Error generating PDF:', error);
                alert('Error generating PDF. Please try again.');
                document.body.removeChild(loadingDiv);
            });
        }

        // Add event listener for DOMContentLoaded
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Receipt page loaded successfully');
        });
    </script>
</body>
</html>