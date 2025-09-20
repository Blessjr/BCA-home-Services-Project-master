<?php
define('MYSITE', true);
include 'db/dbconnect.php';

$title = 'Create Account';
$css_directory = 'css/main.min.css';
$css_directory2 = 'css/main.min.css.map';
include 'includes/header.php';  
include 'includes/navbar.php';
?>

<?php
$showAlert = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST["firstname"];
    $last_name = $_POST["lastname"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $city_name = $_POST["city"];
    $pincode = $_POST["pincode"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];

    $existsql = "SELECT * FROM `login` where username ='$username' ";
    $existresult = mysqli_query($conn, $existsql);
    $numexist = mysqli_num_rows($existresult);
    if ($numexist > 0) {
        $showError = "Username is already taken. Please choose another one.";
    }
    else { 
        if ($password == $cpassword ) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            // insert into LOGIN TABLE only USERNAME & PASSWORD.
            $sql = "INSERT INTO `login` (`login_id` , `role_id`, `username`,`password`) VALUES ('', '3', '$username', '$hash')";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                //fetch login id from login table.
                $fetch_loginid = "SELECT `login_id` FROM `login` where username ='$username'";
                $fetch_result = mysqli_query($conn, $fetch_loginid);
                $login_row = mysqli_fetch_assoc($fetch_result);
                $login_id = $login_row['login_id'];

                //fetch city is from city table.
                $fetch_cityid = "SELECT `city_id` FROM `city` where city_name ='$city_name'";
                $fetch_city_result = mysqli_query($conn, $fetch_cityid);
                $city_row = mysqli_fetch_assoc($fetch_city_result); 
                $city_id = $city_row['city_id'];
                $sql2 = "INSERT INTO `customer` (`customer_id`, `login_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `city_id`, `pincode`) VALUES ('', '$login_id', '$first_name', '$last_name','$email','$phone', '$address', '$city_id', '$pincode')";
                $result2 = mysqli_query($conn, $sql2);
                if ($result2) {
                    $showAlert = "Your account has been created successfully! You can now log in.";
                }
                } else {
                    $showError = "Something went wrong during registration. Please try again.";
                }

        } 
        else {
            $showError = "Passwords do not match!";
        }
    }
}               

?>

<style>
    :root {
        --primary-color: #4e54c8;
        --primary-dark: #3a3e9a;
        --secondary-color: #8f94fb;
        --light-bg: #f8f9fa;
        --dark-text: #212529;
        --success-color: #28a745;
        --danger-color: #dc3545;
        --border-radius: 12px;
        --transition: all 0.3s ease;
    }
    
    body {
        background: linear-gradient(135deg, #f5faff 0%, #87b0de 100%) !important;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 20px 0;
    }
    
    .signup-container {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    
    .signup-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 25px 30px;
        position: relative;
    }
    
    .signup-header h2 {
        margin: 0;
        font-weight: 700;
        font-size: 1.8rem;
    }
    
    .signup-header p {
        margin: 5px 0 0;
        opacity: 0.9;
    }
    
    .signup-body {
        padding: 30px;
    }
    
    .form-section {
        margin-bottom: 25px;
    }
    
    .section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e9ecef;
        position: relative;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 60px;
        height: 2px;
        background: var(--primary-color);
    }
    
    .form-label {
        font-weight: 500;
        margin-bottom: 8px;
        color: #495057;
    }
    
    .form-control {
        border-radius: 8px;
        padding: 12px 15px;
        border: 1px solid #ced4da;
        transition: var(--transition);
    }
    
    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(78, 84, 200, 0.25);
    }
    
    .input-group-text {
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 8px 0 0 8px;
    }
    
    .custom-select {
        border-radius: 8px;
        padding: 12px 15px;
        height: calc(1.5em + 0.75rem + 2px);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border: none;
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 600;
        transition: var(--transition);
        box-shadow: 0 4px 15px rgba(78, 84, 200, 0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(78, 84, 200, 0.4);
        background: linear-gradient(135deg, var(--primary-dark) 0%, #3a3e9a 100%);
    }
    
    .btn-outline-secondary {
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 600;
        transition: var(--transition);
    }
    
    .password-feedback {
        font-size: 0.8rem;
        margin-top: 5px;
        color: #6c757d;
    }
    
    .alert {
        border-radius: var(--border-radius);
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
    }
    
    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
    }
    
    @media (max-width: 768px) {
        .signup-container {
            margin: 0 15px;
        }
        
        .signup-body {
            padding: 20px;
        }
    }
</style>

<body>

<div class="signup-container">
    <div class="signup-header">
        <h2>Create Your Account</h2>
        <p>Join our community and access exclusive services</p>
    </div>

    <div class="signup-body">
        <?php
        if ($showAlert) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-check-circle"></i> Success! </strong> ' . $showAlert .'
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>';
        }
        if ($showError) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-exclamation-circle"></i> Error! </strong> ' . $showError .'
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>';
        }
        ?>

        <form class="needs-validation" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" novalidate>
            <!-- Personal Information Section -->
            <div class="form-section">
                <h4 class="section-title">Personal Information</h4>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="firstname" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Enter your first name" required>
                        <div class="invalid-feedback">Please provide your first name.</div>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="lastname" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Enter your last name" required>
                        <div class="invalid-feedback">Please provide your last name.</div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="spemail" name="email" placeholder="your.email@example.com" required>
                        <div class="invalid-feedback">Please provide a valid email address.</div>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="e.g. 123-456-7890" pattern="^[0-9-+\s()]{10,}" required>
                        <div class="invalid-feedback">Please provide a valid phone number.</div>
                    </div>
                </div>
            </div>

            <!-- Address Information Section -->
            <div class="form-section">
                <h4 class="section-title">Address Information</h4>
                <div class="form-group">
                    <label for="validationTextarea" class="form-label">Full Address</label>
                    <textarea class="form-control" id="validationTextarea" name="address" placeholder="Enter your complete address" rows="3" required></textarea>
                    <div class="invalid-feedback">Please enter your address.</div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="city" class="form-label">City</label>
                        <select id="city" class="custom-select" name="city" required>
                            <option value="">Select your city</option>
                            <?php
                            $sql = "SELECT * FROM `city`";
                            $result = mysqli_query($conn, $sql);
                            if ($result) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $city_name = $row['city_name'];
                                    echo '<option value="' . $city_name . '">' . $city_name . '</option>';
                                }
                            }
                            ?>
                        </select>
                        <div class="invalid-feedback">Please select your city.</div>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="pincode" class="form-label">Postal Code</label>
                        <input type="text" class="form-control" name="pincode" pattern="\d{6}" id="pincode" placeholder="6-digit code" required>
                        <div class="invalid-feedback">Please provide a valid 6-digit postal code.</div>
                    </div>
                </div>
            </div>

            <!-- Account Information Section -->
            <div class="form-section">
                <h4 class="section-title">Account Information</h4>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">@</span>
                            </div>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Choose a username" pattern="(?=.*[a-z]).{4,}" required>
                            <div class="invalid-feedback">Please choose a valid username (min. 4 characters).</div>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Create a strong password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required>
                        <small class="password-feedback">Must include uppercase, lowercase, number, and be at least 8 characters long.</small>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="cpassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Confirm your password" required>
                        <div class="invalid-feedback">Passwords must match.</div>
                    </div>
                </div>
            </div>

            <div class="form-group mt-4">
                <button type="submit" class="btn btn-primary mr-3">Create Account</button>
                <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    // Form validation script
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
        
        // Password confirmation validation
        var password = document.getElementById("password");
        var confirm_password = document.getElementById("cpassword");
        
        function validatePassword() {
            if(password.value != confirm_password.value) {
                confirm_password.setCustomValidity("Passwords don't match");
            } else {
                confirm_password.setCustomValidity('');
            }
        }
        
        password.onchange = validatePassword;
        confirm_password.onkeyup = validatePassword;
    })();
</script>

<?php
include 'includes/footer.php';
?>