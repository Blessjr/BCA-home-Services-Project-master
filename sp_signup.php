<?php
define('MYSITE', true);
include 'db/dbconnect.php';

$title = 'Become a Service Provider';
$css_directory = 'css/main.min.css';
$css_directory2 = 'css/main.min.css.map';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<?php
$showAlert = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sp_name = $_POST["sp_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $city_name = $_POST["sp_city"];
    $pincode = $_POST["pincode"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];

    $existsql = "SELECT * FROM `login` where username ='$username' ";
    $existresult = mysqli_query($conn, $existsql);
    $numexist = mysqli_num_rows($existresult);
    if ($numexist > 0) {
        $showError = "Username is already taken. Please choose a different one.";
    } else {
        if ($password == $cpassword) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            // insert into LOGIN TABLE only USERNAME & PASSWORD.
            $sql = "INSERT INTO `login` (`login_id` , `role_id`, `username`,`password`) VALUES ('', '2', '$username', '$hash')";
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
                // $sql2 = "INSERT INTO `sp` (`sp_id`, `login_id`, `sp_name`, `email`, `phone`, `city_id`, `pincode`) VALUES (NULL, '16', 'deepkorat', 'deepkorat213@gmail.com', '9687480417', '5', '341262')";
                $sql2 = "INSERT INTO `sp` (`sp_id`, `login_id`, `sp_name`, `email`, `phone`, `city_id`, `pincode`, `status`) VALUES ('', '$login_id', '$sp_name', '$email','$phone','$city_id', '$pincode', 'deactive')";
                $result2 = mysqli_query($conn, $sql2);
                if ($result2) {
                    $showAlert = "Your service provider account has been created successfully! It will be activated after verification.";
                }
            } else {
                $showError = "Something went wrong during registration. Please try again.";
            }
        } else {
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
        --accent-color: #ff6b6b;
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
    
    .provider-container {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    
    .provider-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 30px;
        text-align: center;
        position: relative;
    }
    
    .provider-header h2 {
        margin: 0;
        font-weight: 700;
        font-size: 2rem;
    }
    
    .provider-header p {
        margin: 10px 0 0;
        opacity: 0.9;
        font-size: 1.1rem;
    }
    
    .provider-icon {
        font-size: 2.5rem;
        margin-bottom: 15px;
        display: block;
    }
    
    .provider-body {
        padding: 35px;
    }
    
    .form-section {
        margin-bottom: 30px;
        padding: 25px;
        background: var(--light-bg);
        border-radius: var(--border-radius);
        border-left: 4px solid var(--primary-color);
    }
    
    .section-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-title i {
        font-size: 1.5rem;
    }
    
    .form-label {
        font-weight: 600;
        margin-bottom: 10px;
        color: #495057;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .required-marker {
        color: var(--accent-color);
    }
    
    .form-control {
        border-radius: 8px;
        padding: 14px 16px;
        border: 1px solid #ced4da;
        transition: var(--transition);
        font-size: 1rem;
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
        padding: 0 15px;
    }
    
    .custom-select {
        border-radius: 8px;
        padding: 14px 16px;
        height: calc(1.5em + 1.5rem);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border: none;
        border-radius: 50px;
        padding: 14px 35px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: var(--transition);
        box-shadow: 0 5px 15px rgba(78, 84, 200, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(78, 84, 200, 0.4);
        background: linear-gradient(135deg, var(--primary-dark) 0%, #3a3e9a 100%);
    }
    
    .btn-outline-secondary {
        border-radius: 50px;
        padding: 14px 30px;
        font-weight: 600;
        transition: var(--transition);
        border: 2px solid #6c757d;
    }
    
    .btn-outline-secondary:hover {
        background: #6c757d;
        color: white;
    }
    
    .password-feedback {
        font-size: 0.85rem;
        margin-top: 6px;
        color: #6c757d;
        padding-left: 5px;
    }
    
    .alert {
        border-radius: var(--border-radius);
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 15px 20px;
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border-left: 4px solid var(--success-color);
    }
    
    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
        border-left: 4px solid var(--danger-color);
    }
    
    .benefits-list {
        background: #e9f7ff;
        padding: 20px;
        border-radius: var(--border-radius);
        margin-bottom: 30px;
    }
    
    .benefits-list h5 {
        color: var(--primary-color);
        margin-bottom: 15px;
        font-weight: 600;
    }
    
    .benefits-list ul {
        padding-left: 20px;
        margin: 0;
    }
    
    .benefits-list li {
        margin-bottom: 8px;
        color: #495057;
    }
    
    @media (max-width: 768px) {
        .provider-container {
            margin: 0 15px;
        }
        
        .provider-body {
            padding: 20px;
        }
        
        .form-section {
            padding: 20px;
        }
    }
</style>

<body>

<div class="provider-container">
    <div class="provider-header">
        <i class="fas fa-tools provider-icon"></i>
        <h2>Join as a Service Provider</h2>
        <p>Grow your business by connecting with customers</p>
    </div>

    <div class="provider-body">
        <?php
        if ($showAlert) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-check-circle"></i> Success! </strong> ' . $showAlert . '
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>';
        }
        if ($showError) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-exclamation-circle"></i> Error! </strong> ' . $showError . '
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>';
        }
        ?>

        <div class="benefits-list">
            <h5><i class="fas fa-star"></i> Benefits of joining our platform:</h5>
            <ul>
                <li>Reach thousands of potential customers</li>
                <li>Manage your appointments efficiently</li>
                <li>Build your reputation with customer reviews</li>
                <li>Grow your business with our marketing support</li>
            </ul>
        </div>

        <form class="needs-validation" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" novalidate>
            <!-- Business Information Section -->
            <div class="form-section">
                <h4 class="section-title"><i class="fas fa-building"></i> Business Information</h4>
                <div class="form-group">
                    <label for="sp_name" class="form-label">
                        <span>Business/Provider Name</span>
                        <span class="required-marker">*</span>
                    </label>
                    <input type="text" pattern=".{3,}" class="form-control" id="sp_name" name="sp_name" placeholder="Enter your business or professional name" required>
                    <div class="invalid-feedback">Please enter at least 3 characters for your business name.</div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="email" class="form-label">
                            <span>Email Address</span>
                            <span class="required-marker">*</span>
                        </label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="business@example.com" required>
                        <div class="invalid-feedback">Please provide a valid email address.</div>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="phone" class="form-label">
                            <span>Phone Number</span>
                            <span class="required-marker">*</span>
                        </label>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="e.g. 123-456-7890" pattern="^[0-9-+\s()]{10,}" required>
                        <div class="invalid-feedback">Please provide a valid phone number.</div>
                    </div>
                </div>
            </div>

            <!-- Location Information Section -->
            <div class="form-section">
                <h4 class="section-title"><i class="fas fa-map-marker-alt"></i> Location Information</h4>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="sp_city" class="form-label">
                            <span>City</span>
                            <span class="required-marker">*</span>
                        </label>
                        <select id="sp_city" class="custom-select" name="sp_city" required>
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
                        <label for="pincode" class="form-label">
                            <span>Postal Code</span>
                            <span class="required-marker">*</span>
                        </label>
                        <input type="text" class="form-control" name="pincode" pattern="\d{6}" id="pincode" placeholder="6-digit code" required>
                        <div class="invalid-feedback">Please provide a valid 6-digit postal code.</div>
                    </div>
                </div>
            </div>

            <!-- Account Information Section -->
            <div class="form-section">
                <h4 class="section-title"><i class="fas fa-user-lock"></i> Account Information</h4>
                <div class="form-group">
                    <label for="username" class="form-label">
                        <span>Username</span>
                        <span class="required-marker">*</span>
                    </label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">@</span>
                        </div>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Choose a username" pattern="(?=.*[a-z]).{4,}" required>
                        <div class="invalid-feedback">Please choose a valid username (minimum 4 characters).</div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="password" class="form-label">
                            <span>Password</span>
                            <span class="required-marker">*</span>
                        </label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Create a strong password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required>
                        <small class="password-feedback">Must include uppercase, lowercase, number, and be at least 8 characters.</small>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="cpassword" class="form-label">
                            <span>Confirm Password</span>
                            <span class="required-marker">*</span>
                        </label>
                        <input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Confirm your password" required>
                        <div class="invalid-feedback">Passwords must match.</div>
                    </div>
                </div>
            </div>

            <div class="form-group mt-4 text-center">
                <button type="submit" class="btn btn-primary mr-3"><i class="fas fa-user-plus"></i> Register as Provider</button>
                <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-times"></i> Cancel</a>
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