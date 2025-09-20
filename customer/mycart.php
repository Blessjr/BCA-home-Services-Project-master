<?php
define('MYSITE', true);

// Start session at the very beginning
session_start();

include '../db/dbconnect.php';

// Initialize variables
$full_name = $phone = $address = $pincode = $due_date = '';
$payment_errors = [];

// Improved phone validation function
function validatePhoneNumber($phone) {
    // Remove any non-digit characters except plus sign
    $cleaned_phone = preg_replace('/[^\+\d]/', '', $phone);

    // Check if it's a valid length (typically 9-15 digits including country code)
    if (strlen($cleaned_phone) < 9 || strlen($cleaned_phone) > 15) {
        return false;
    }

    // Check if it starts with a plus followed by digits, or just digits
    if (!preg_match('/^(\+\d{1,4})?\d{9,15}$/', $cleaned_phone)) {
        return false;
    }

    return true;
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order'])) {
    // Validate and sanitize inputs
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $pincode = trim($_POST['pincode']);
    $due_date = $_POST['due_date'];
    $pay_mode = $_POST['pay_mode'];
    $total = floatval($_POST['total']);

    // Basic validation
    if (empty($full_name)) $payment_errors[] = "Full name is required";
    if (empty($phone) || !validatePhoneNumber($phone)) $payment_errors[] = "Valid phone number is required (9-15 digits, with optional country code)";
    if (empty($address)) $payment_errors[] = "Address is required";
    if (empty($pincode) || !preg_match('/^\d{6}$/', $pincode)) $payment_errors[] = "Valid 6-digit pincode is required";

    $selected_datetime = new DateTime($due_date);
    $now = new DateTime();
    if ($selected_datetime <= $now) $payment_errors[] = "Please select a future date and time";

    // If no errors, process the order
    if (empty($payment_errors)) {
        // Generate a unique order ID
        $order_id = 'ORD' . time() . rand(100, 999);

        // Store order in database with pending status
        $user_id = $_SESSION['user_id'] ?? 0; // Assuming you have user authentication
        $order_status = 'pending';

        $stmt = $conn->prepare("INSERT INTO orders (order_id, user_id, full_name, phone, address, pincode, due_date, total_amount, payment_method, status) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        // Check if prepare was successful
        if ($stmt === false) {
            $payment_errors[] = "Failed to prepare statement: " . $conn->error;
        } else {
            $stmt->bind_param("sisssssdss", $order_id, $user_id, $full_name, $phone, $address, $pincode, $due_date, $total, $pay_mode, $order_status);

            if ($stmt->execute()) {
                // Store order items - check if cart exists first
                if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $item) {
                        $service_title = $item['service_title'];
                        $sp_name = $item['sp_name'];
                        $price = $item['price'];
                        $quantity = $item['quantity'];

                        $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, service_title, service_provider, price, quantity) 
                                                   VALUES (?, ?, ?, ?, ?)");
                        if ($item_stmt) {
                            $item_stmt->bind_param("sssdi", $order_id, $service_title, $sp_name, $price, $quantity);
                            $item_stmt->execute();
                            $item_stmt->close();
                        }
                    }
                }

                $stmt->close();

                // For Cash on Delivery, show success message
                $_SESSION['order_success'] = "Order placed successfully! Your order ID is: " . $order_id;
                unset($_SESSION['cart']);
                header("Location: order_success.php");
                exit();
            } else {
                $payment_errors[] = "Failed to create order. Please try again. Error: " . $stmt->error;
            }
        }
    }
}

$title = 'Main';
$css_directory = '../css/main.min.css';
$css_directory2 = '../css/main.min.css.map';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<body>

    <div class="container">
        <div class="row">
            <div class="col-lg-12 mt-4">
                <?php
                // Display payment errors if any
                if (!empty($payment_errors)) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Payment Error!</strong> ' . $payment_errors[0] . '
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>';
                }

                //Alert OR Error Message:
                if (isset($_SESSION['removesuccess'])) {
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success! </strong> ' . $_SESSION['removesuccess'] . '
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                    </div>';
                    unset($_SESSION['removesuccess']);
                } elseif (isset($_SESSION['removeunsuccess'])) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Oops! </strong> ' . $_SESSION['removeunsuccess'] . '
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                    </div>';
                    unset($_SESSION['removeunsuccess']);
                }
                ?>
                <div class="text-center border rounded bg-light my-4">
                    <h4>CART</h4>
                </div>
            </div>

            <?php
            if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            ?>

                <div class="container-fluid mt-5">
                    <div class="row align-self-center">
                        <div class="col-md-12">
                            <div class="card" style="border:none;">
                                <div class="card-body">
                                    <div class="col-sm-12 empty-cart-cls text-center">
                                        <img src="../img/EMPTY_CART.png" width="130" height="130" class="img-fluid mb-4 mr-3">
                                        <h3><strong>Your Cart is Empty</strong></h3>
                                        <h5 class="text-secondary">You will find a lot of interesting services on our "Service" page :)</h5>
                                        <a href="customer_index.php" class="btn btn-c1-1 cart-btn-transform m-3" data-abc="true">continue shopping</a>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            } else {
            ?>
                <div class="col-lg-9">
                    <table class="table">
                        <thead class="thead-light text-center">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Service</th>
                                <th scope="col">Service Provider</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Total</th>
                                <th scope="col">Operation</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <?php
                            foreach ($_SESSION['cart'] as $key => $value) {
                                $sr = $key + 1;
                            ?>
                                <tr>
                                    <th scope="row"><?php echo $sr; ?></th>
                                    <td><?php echo $value['service_title']; ?></td>
                                    <td><?php echo $value['sp_name']; ?></td>
                                    <td>
                                        <small>XAF:</small><?php echo $value['price']; ?>
                                        <input type="hidden" class="iprice" value="<?php echo $value['price']; ?>">
                                    </td>
                                    <!-- quantity -->
                                    <form action="manage_cart.php" method="post">
                                        <td><input type="number" pattern="[1-9]\d*" class="text-center iquantity" name="Mod_Quantity" onchange="this.form.submit();" value="<?php echo $value['quantity']; ?>"  min="1" step="1" oninput="validity.valid||(value='');"></td>
                                        <input type="hidden" name="service_title" value="<?php echo $value['service_title']; ?>">
                                    </form>
                                    <!-- line Total -->
                                    <td class="itotal"></td>
                                    <!-- remove button -->
                                    <td>
                                        <form action="manage_cart.php" method="post">
                                            <button class="btn btn-sm btn-outline-danger" name="remove_service">Remove</button>
                                            <input type="hidden" name="service_title" value="<?php echo $value['service_title']; ?>">
                                        </form>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="col-lg-3">
                    <div class="border bg-light rounded p-4">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <h4 style="margin: 0;">Grand Total:</h4>
                            <div>
                                <span style="font-weight: normal;">XAF:</span>
                                <span id="gtotal" style="font-size: 1.25rem; font-weight: bold;"></span>
                                <span style="font-weight: normal;"></span>
                            </div>
                        </div>

                        <?php
                        if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
                        ?>
                            <form action="" method="post" id="orderForm">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" class="form-control" name="full_name" id="fullname" value="<?php echo htmlspecialchars($full_name); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="tel" class="form-control" required pattern="^(\+?[0-9\s\-\(\)]{9,15})$" name="phone" value="<?php echo htmlspecialchars($phone); ?>" aria-describedby="phoneFeedback">
                                    <small class="form-text text-muted">Format: 677123456 or +237677123456</small>
                                </div>
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea name="address" id="address" cols="25" rows="3" required><?php echo htmlspecialchars($address); ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Pincode</label>
                                    <input type="text" class="form-control" pattern="\d{6}" name="pincode" id="pincode" value="<?php echo htmlspecialchars($pincode); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Service Date:-</label>
                                    <input type="datetime-local" class="form-control" name="due_date" id="due_date" value="<?php echo htmlspecialchars($due_date); ?>" required>
                                    <small class="text-secondary">which DATE & TIME you want a service</small>
                                    <div class="invalid-feedback">
                                       <p id="error-message"></p> 
                                    </div>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pay_mode" id="cashOnDelivery" value="COD" checked>
                                    <label class="form-check-label" for="cashOnDelivery">
                                        Cash On Delivery
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pay_mode" id="mobilePayment" value="Mobile">
                                    <label class="form-check-label" for="mobilePayment">
                                        Mobile Payment (MTN Mobile Money/Orange Money)
                                    </label>
                                </div>
                                <br>

                                <!-- Payment buttons -->
                                <div id="paymentButtons">
                                    <button type="submit" class="btn btn-primary btn-block" name="order" id="codButton">Make Order (Cash)</button>
                                </div>

                                <input type="hidden" id="total" name="total">

                            </form>
                        <?php
                        }
                        ?>

                        <!-- Mobile Payment Link -->
                        <a href="campay.php" class="btn btn-success btn-block mt-2" id="mobilePaymentLink" style="display: none;">
                            <i class="fas fa-mobile-alt"></i> Pay with Mobile Money
                        </a>

                    </div>
                </div>

        </div>
    </div>

<?php
            }
?>
<script>
    var gt = 0;
    var iprice = document.getElementsByClassName('iprice');
    var iquantity = document.getElementsByClassName('iquantity');
    var itotal = document.getElementsByClassName('itotal');
    var gtotal = document.getElementById('gtotal');

    function subTotal() {
        gt = 0;
        for (i = 0; i < iprice.length; i++) {
            itotal[i].innerText = (iprice[i].value) * (iquantity[i].value);
            gt = gt + (iprice[i].value) * (iquantity[i].value);
        }

        //print grand total
        gtotal.innerText = gt.toFixed(2);
        document.getElementById("total").value = gt.toFixed(2);
    }

    subTotal();
</script>

<!-- date time validation  -->
<script>
    const datetimeInput = document.getElementById("due_date");
    const errorMessage = document.getElementById("error-message");
    const codButton = document.getElementById("codButton");
    const mobilePaymentButton = document.getElementById("mobilePaymentButton");
    const cashOnDeliveryRadio = document.getElementById("cashOnDelivery");
    const mobilePaymentRadio = document.getElementById("mobilePayment");

    // Show/hide form and payment options based on selection
    cashOnDeliveryRadio.addEventListener('change', function() {
        if (this.checked) {
            document.getElementById('orderForm').style.display = 'block';
            document.getElementById('mobilePaymentLink').style.display = 'none';
        }
    });

    mobilePaymentRadio.addEventListener('change', function() {
        if (this.checked) {
            document.getElementById('orderForm').style.display = 'none';
            document.getElementById('mobilePaymentLink').style.display = 'block';
        }
    });

    // Date validation
    datetimeInput.addEventListener("change", function() {
        const selectedDate = new Date(this.value);
        const currentDate = new Date();

        if (selectedDate <= currentDate) {
            errorMessage.textContent = "Please select a future date and time.";
            this.setCustomValidity("Invalid date");
        } else {
            errorMessage.textContent = "";
            this.setCustomValidity("");
        }
    });

    // Form validation before submission
    document.getElementById("orderForm").addEventListener("submit", function(event) {
        const selectedDate = new Date(datetimeInput.value);
        const currentDate = new Date();

        if (selectedDate <= currentDate) {
            event.preventDefault();
            errorMessage.textContent = "Please select a future date and time.";
            datetimeInput.setCustomValidity("Invalid date");
        } else {
            datetimeInput.setCustomValidity("");
        }
    });
</script>

<?php
include 'includes/footer.php';
?>