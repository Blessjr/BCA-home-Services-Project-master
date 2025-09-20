<?php
define('MYSITE', true);
include '../db/dbconnect.php';

$title = 'Services';
$css_directory = '../css/main.min.css';
$css_directory2 = '../css/main.min.css.map';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<style>
    :root {
        --primary-color: #4e54c8;
        --primary-dark: #3a3e9a;
        --secondary-color: #8f94fb;
        --light-bg: #f8f9fa;
        --dark-text: #212529;
        --success-color: #28a745;
        --transition: all 0.3s ease;
    }
    
    .hero-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 3rem 0;
        margin-bottom: 2rem;
    }
    
    .service-filter {
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
        position: sticky;
        top: 80px;
        z-index: 100;
    }
    
    .filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.8rem;
    }
    
    .filter-btn {
        background: var(--light-bg);
        border: 1px solid #dee2e6;
        border-radius: 50px;
        padding: 0.5rem 1.2rem;
        font-size: 0.9rem;
        transition: var(--transition);
        color: var(--dark-text);
    }
    
    .filter-btn:hover, .filter-btn.active {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateY(-2px);
    }
    
    .service-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        transition: var(--transition);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
        display: flex;
        flex-direction: column;
    }
    
    @media (min-width: 768px) {
        .service-card {
            flex-direction: row;
        }
    }
    
    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }
    
    .service-content {
        padding: 1.5rem;
        flex: 1;
    }
    
    .service-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    @media (min-width: 768px) {
        .service-image {
            width: 200px;
            height: auto;
        }
    }
    
    .service-badge {
        background: var(--success-color);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 50px;
        font-size: 0.8rem;
        display: inline-block;
        margin-bottom: 0.8rem;
    }
    
    .service-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--dark-text);
    }
    
    .service-provider {
        font-size: 0.95rem;
        color: #6c757d;
        margin-bottom: 0.8rem;
    }
    
    .service-price {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }
    
    .service-description {
        color: #6c757d;
        margin-bottom: 1.5rem;
        line-height: 1.5;
    }
    
    .add-to-cart-btn {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 50px;
        font-weight: 500;
        transition: var(--transition);
        display: inline-block;
    }
    
    .add-to-cart-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        color: white;
    }
    
    .cart-sidebar {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 100px;
    }
    
    .view-cart-btn {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 50px;
        font-weight: 500;
        transition: var(--transition);
        display: block;
        width: 100%;
        text-align: center;
    }
    
    .view-cart-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        color: white;
    }
    
    .rating {
        color: #ffc107;
        margin-bottom: 0.8rem;
    }
    
    .divider {
        height: 1px;
        background: #e9ecef;
        margin: 1.5rem 0;
    }
    
    .no-services {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }
    
    .no-services-icon {
        font-size: 3rem;
        color: #dee2e6;
        margin-bottom: 1rem;
    }
</style>

<body>
    <?php
    // Fetch category name from index.php
    if (isset($_GET['category_id'])) {
        $category_id = $_GET['category_id'];
        $sql = "SELECT * FROM `category` WHERE category_id = $category_id";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $category_id = $row['category_id'];
                $category_name = $row['category_name'];
            }
        }
    } else {
        // If anyone directly enters URL then redirect
        echo "<script>
        window.location.href='customer_index.php';
        </script>";
    }
    ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 font-weight-bold"><?php echo $category_name ?></h1>
            <p class="lead">Browse and book professional services tailored to your needs</p>
        </div>
    </section>

    <!-- Service Filter Section -->
    <section class="container">
        <div class="service-filter">
            <h5 class="mb-3">Filter Services</h5>
            <div class="filter-buttons">
                <?php
                // Fetch service names
                $sql = "SELECT * FROM `service` WHERE category_id = $category_id";
                $result = mysqli_query($conn, $sql);
                $numexist = mysqli_num_rows($result);
                if ($numexist > 0) {
                    if ($result) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $service_id = $row['service_id'];
                            $service_name = $row['service_name'];
                ?>
                            <a href="serviceshow.php?serviceid=<?php echo $service_id ?>" class="filter-btn"><?php echo $service_name ?></a>
                <?php
                        }
                    }
                } else {
                    echo '
                    <div class="alert alert-warning w-100" role="alert">
                        No services available under ' . $category_name . '
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="container">
        <div class="row">
            <!-- Services List -->
            <div class="col-lg-8">
                <?php
                // Fetch service provider gigs
                $price = false;
                $fetchspgig = "SELECT sp_service.*, service.service_name AS service_title, service.category_id, service.service_availibility AS availability, 'No description available' AS description FROM `sp_service` INNER JOIN `service` ON sp_service.service_id = service.service_id WHERE service.category_id = $category_id";
                $gigresult = mysqli_query($conn, $fetchspgig);
                
                if ($gigresult && mysqli_num_rows($gigresult) > 0) {
                    while ($gigrow = mysqli_fetch_assoc($gigresult)) {
                        $service_title = $gigrow['service_title'];
                        $category_id = $gigrow['category_id'];
                        $sp_id = $gigrow['sp_id'];
                        $price = $gigrow['price'];
                        $description = $gigrow['description'];
                        $availability = ($gigrow['availability'] == 1) ? "Yes" : "No";

                        $spname = "SELECT * FROM `sp` WHERE sp_id = $sp_id";
                        $spname_result = mysqli_query($conn, $spname);
                        if ($spname_result) {
                            while ($sprow = mysqli_fetch_assoc($spname_result)) {
                                $sp_name = $sprow['sp_name'];
                            }
                        } else {
                            echo "Error fetching service provider: " . mysqli_error($conn);
                        }
                        
                        $service_id = $gigrow['service_id'];
                        $servicename = "SELECT * FROM `service` WHERE service_id = $service_id";
                        $servicename_result = mysqli_query($conn, $servicename);
                        if ($servicename_result) {
                            while ($servicerow = mysqli_fetch_assoc($servicename_result)) {
                                $service_name = $servicerow['service_name'];
                            }
                        } else {
                            echo "Error fetching service: " . mysqli_error($conn);
                        }
                ?>
                        <form action="manage_cart.php" method="post">
                            <div class="service-card">
                                <img src="../img/<?php echo $category_id ?>.jpg" class="service-image" alt="<?php echo $service_title ?>">
                                <div class="service-content">
                                    <span class="service-badge">Available</span>
                                    <h3 class="service-title"><?php echo $service_title; ?></h3>
                                    <p class="service-provider">By: <?php echo $sp_name; ?></p>
                                    <div class="rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                        <span class="ml-1">4.4</span>
                                    </div>
                                    <p class="service-price">Starts at XAF <?php echo $price ?>/-</p>
                                    <p class="service-description"><?php echo $description ?></p>
                                    
                                    <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                                        <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                                    </button>
                                    
                                    <!-- Hidden fields -->
                                    <input type="hidden" name="category_id" value="<?php echo $category_id ?>">
                                    <input type="hidden" name="service_id" value="<?php echo $service_id ?>">
                                    <input type="hidden" name="service_name" value="<?php echo $service_name ?>">
                                    <input type="hidden" name="service_title" value="<?php echo $service_title ?>">
                                    <input type="hidden" name="price" value="<?php echo $price ?>">
                                    <input type="hidden" name="sp_name" value="<?php echo $sp_name; ?>">
                                    <input type="hidden" name="sp_id" value="<?php echo $sp_id; ?>">
                                </div>
                            </div>
                        </form>
                <?php
                    }
                } else {
                    echo '<div class="no-services">
                            <div class="no-services-icon">
                                <i class="fas fa-concierge-bell"></i>
                            </div>
                            <h3>No Services Available</h3>
                            <p>There are currently no services available in this category.</p>
                          </div>';
                }
                ?>
            </div>
            
            <!-- Cart Sidebar -->
            <div class="col-lg-4">
                <div class="cart-sidebar">
                    <h5 class="mb-3">Your Cart</h5>
                    
                    <?php
                    // Alert OR Error Message:
                    if (isset($_SESSION['status'])) {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success! </strong> ' . $_SESSION['status'] . '
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                                </div>';
                        unset($_SESSION['status']);
                    } elseif (isset($_SESSION['statusfail'])) {
                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Oops! </strong> ' . $_SESSION['statusfail'] . '
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                                </div>';
                        unset($_SESSION['statusfail']);
                    }
                    ?>
                    
                    <div class="divider"></div>
                    
                    <a href="mycart.php" class="view-cart-btn">
                        <i class="fas fa-shopping-cart mr-2"></i>View Cart
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Highlight current filter button
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const serviceId = urlParams.get('serviceid');
            
            if (serviceId) {
                const filterButtons = document.querySelectorAll('.filter-btn');
                filterButtons.forEach(button => {
                    if (button.href.includes('serviceid=' + serviceId)) {
                        button.classList.add('active');
                    }
                });
            }
        });
    </script>

    <?php
    include '../includes/footer.php';
    ?>