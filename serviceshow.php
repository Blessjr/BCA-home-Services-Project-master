<?php
define('MYSITE', true);
include 'db/dbconnect.php';

$title = 'Services Catalog';
$css_directory = 'css/main.min.css';
$css_directory2 = 'css/main.min.css.map';
include 'includes/header.php';
include 'includes/navbar.php';

// Check if category_id is provided and valid
$category_id = null;
$category_name = "Our Services";
$services = [];
$error_message = "";

if (isset($_GET['category_id']) && is_numeric($_GET['category_id'])) {
    $category_id = mysqli_real_escape_string($conn, $_GET['category_id']);
    
    // Fetch category name
    $category_query = "SELECT category_name FROM category WHERE category_id = '$category_id'";
    $category_result = mysqli_query($conn, $category_query);
    
    if ($category_result && mysqli_num_rows($category_result) > 0) {
        $category_row = mysqli_fetch_assoc($category_result);
        $category_name = $category_row['category_name'];
    } else {
        $error_message = "Invalid category selected.";
    }
    
    // Fetch services for the selected category with random ratings
    if (!$error_message) {
        $sql = "SELECT * FROM service WHERE category_id = '$category_id'";
        $result = mysqli_query($conn, $sql);
        
        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // Generate random rating between 3.0 and 5.0 for demonstration
                    $row['rating'] = number_format(rand(30, 50) / 10, 1);
                    $row['review_count'] = rand(5, 150);
                    $services[] = $row;
                }
            } else {
                $error_message = "No services found in this category.";
            }
        } else {
            $error_message = "Error retrieving services. Please try again later.";
            error_log("MySQL Error: " . mysqli_error($conn));
        }
    }
} else {
    $error_message = "No category selected.";
}
?>

<style>
    :root {
        --primary-color: #0A2647;
        --secondary-color: #2C74B3;
        --accent-color: #6C63FF;
        --light-color: #f8f9fa;
        --dark-color: #212529;
        --success-color: #28a745;
        --warning-color: #ffc107;
        --danger-color: #dc3545;
        --transition: all 0.3s ease;
        --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        --card-shadow-hover: 0 12px 30px rgba(0, 0, 0, 0.15);
        --star-color: #FFD700;
        --star-empty: #e4e5e9;
    }
    
    .page-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 3rem 0;
        margin-bottom: 2rem;
    }
    
    .breadcrumb-nav {
        padding: 0 15px;
        margin-bottom: 1.5rem;
    }
    
    .breadcrumb {
        background: transparent;
        padding: 0;
        margin-bottom: 0;
    }
    
    .breadcrumb-item a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: var(--transition);
    }
    
    .breadcrumb-item a:hover {
        color: white;
    }
    
    .breadcrumb-item.active {
        color: white;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.5);
    }
    
    .page-title {
        text-align: center;
        padding: 0 15px;
    }
    
    .page-title h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .page-title p {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .services-section {
        padding: 2rem 0 4rem;
    }
    
    .services-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    .service-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        transition: var(--transition);
        box-shadow: var(--card-shadow);
        background: white;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .service-card:hover {
        box-shadow: var(--card-shadow-hover);
        transform: translateY(-8px);
    }
    
    .card-img-container {
        overflow: hidden;
        position: relative;
        height: 200px;
    }
    
    .service-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }
    
    .service-card:hover img {
        transform: scale(1.05);
    }
    
    .card-body {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: var(--primary-color);
    }
    
    .card-text {
        color: #6c757d;
        margin-bottom: 1rem;
        line-height: 1.6;
        flex-grow: 1;
    }
    
    .rating-container {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        gap: 0.5rem;
    }
    
    .stars {
        display: flex;
        gap: 2px;
    }
    
    .star {
        color: var(--star-empty);
        font-size: 14px;
        position: relative;
    }
    
    .star.filled {
        color: var(--star-color);
    }
    
    .star.half:before {
        content: '★';
        position: absolute;
        left: 0;
        width: 50%;
        overflow: hidden;
        color: var(--star-color);
    }
    
    .rating-value {
        font-weight: 600;
        color: var(--dark-color);
        font-size: 0.9rem;
    }
    
    .review-count {
        color: #6c757d;
        font-size: 0.85rem;
    }
    
    .service-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
    }
    
    .service-price {
        font-weight: 700;
        color: var(--primary-color);
        font-size: 1.2rem;
    }
    
    .btn-primary {
        background-color: var(--accent-color);
        border-color: var(--accent-color);
        padding: 0.5rem 1.5rem;
        border-radius: 6px;
        font-weight: 500;
        transition: var(--transition);
    }
    
    .btn-primary:hover {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        transform: translateY(-2px);
    }
    
    .error-state {
        text-align: center;
        padding: 3rem 1rem;
        background: white;
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        margin: 2rem 0;
    }
    
    .error-icon {
        font-size: 4rem;
        color: var(--danger-color);
        margin-bottom: 1.5rem;
    }
    
    .error-state h3 {
        color: var(--dark-color);
        margin-bottom: 1rem;
    }
    
    .error-state p {
        color: #6c757d;
        margin-bottom: 2rem;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .back-to-categories {
        display: inline-flex;
        align-items: center;
        color: var(--accent-color);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
    }
    
    .back-to-categories:hover {
        color: var(--primary-color);
        transform: translateX(-5px);
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
    }
    
    .empty-icon {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 1.5rem;
    }
    
    .empty-state h3 {
        color: var(--dark-color);
        margin-bottom: 1rem;
    }
    
    .empty-state p {
        color: #6c757d;
        margin-bottom: 2rem;
    }
    
    .cart-notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: var(--success-color);
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 10px;
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.5s ease;
    }
    
    .cart-notification.show {
        transform: translateY(0);
        opacity: 1;
    }
    
    @media (max-width: 992px) {
        .page-title h1 {
            font-size: 2.2rem;
        }
        
        .services-container {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 2rem 0;
        }
        
        .page-title h1 {
            font-size: 1.8rem;
        }
        
        .page-title p {
            font-size: 1rem;
        }
        
        .services-container {
            grid-template-columns: 1fr;
            max-width: 500px;
            margin: 0 auto 2rem;
        }
    }
    
    @media (max-width: 576px) {
        .page-title h1 {
            font-size: 1.6rem;
        }
        
        .service-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .btn-primary {
            width: 100%;
        }
        
        .rating-container {
            flex-wrap: wrap;
        }
    }
</style>

<body>
    <!-- === Page Header Start === -->
    <header class="page-header">
        <div class="container">
            <div class="breadcrumb-nav">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($category_name); ?></li>
                    </ol>
                </nav>
            </div>
            
            <div class="page-title">
                <h1><?php echo htmlspecialchars($category_name); ?></h1>
                <p>Browse our professional services and find the perfect solution for your needs</p>
            </div>
        </div>
    </header>
    <!-- === Page Header End === -->

    <!-- === Services Section Start === -->
    <section class="services-section">
        <div class="container">
            <?php if (!empty($error_message)): ?>
                <div class="error-state">
                    <div class="error-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h3>Something went wrong</h3>
                    <p><?php echo $error_message; ?></p>
                    <a href="index.php" class="btn btn-primary">Back to Categories</a>
                </div>
            <?php elseif (empty($services)): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>No services available</h3>
                    <p>There are currently no services listed in this category. Please check back later.</p>
                    <a href="index.php" class="back-to-categories">
                        <i class="fas fa-arrow-left me-2"></i> Back to all categories
                    </a>
                </div>
            <?php else: ?>
                <div class="services-container">
                    <?php foreach ($services as $service): 
                        $rating = $service['rating'];
                        $review_count = $service['review_count'];
                    ?>
                        <div class="service-card">
                            <div class="card-img-container">
                                <img src="img/<?php echo $service['category_id'] ?? 'default'; ?>.jpg" alt="<?php echo htmlspecialchars($service['service_name']); ?>">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($service['service_name']); ?></h5>
                                
                                <!-- Star Rating -->
                                <div class="rating-container">
                                    <div class="stars">
                                        <?php
                                        // Generate star rating display
                                        $full_stars = floor($rating);
                                        $has_half_star = ($rating - $full_stars) >= 0.5;
                                        $empty_stars = 5 - $full_stars - ($has_half_star ? 1 : 0);
                                        
                                        // Full stars
                                        for ($i = 0; $i < $full_stars; $i++) {
                                            echo '<span class="star filled">★</span>';
                                        }
                                        
                                        // Half star
                                        if ($has_half_star) {
                                            echo '<span class="star half">★</span>';
                                        }
                                        
                                        // Empty stars
                                        for ($i = 0; $i < $empty_stars; $i++) {
                                            echo '<span class="star">★</span>';
                                        }
                                        ?>
                                    </div>
                                    <span class="rating-value"><?php echo $rating; ?></span>
                                    <span class="review-count">(<?php echo $review_count; ?> reviews)</span>
                                </div>
                                
                                <p class="card-text"><?php echo htmlspecialchars($service['service_description'] ?? 'Professional service delivered with expertise and care.'); ?></p>
                                <div class="service-meta">
                                    <div class="service-price">XAF<?php echo number_format($service['service_price'] ?? 0, 2); ?></div>
                                    <a href="login.php?service_id=<?php echo $service['service_id']; ?>" class="btn btn-primary">Book Now</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- === Services Section End === -->

    <!-- Cart Notification -->
    <div class="cart-notification" id="cartNotification">
        <i class="fas fa-check-circle"></i>
        <span>Item added to cart successfully!</span>
    </div>

    <?php
    include 'includes/footer.php';
    include 'includes/navfooter.php';
    ?>

    <script>
        // Show notification if item was added to cart
        <?php if (isset($_SESSION['status'])): ?>
            document.addEventListener('DOMContentLoaded', function() {
                const notification = document.getElementById('cartNotification');
                notification.classList.add('show');
                
                setTimeout(function() {
                    notification.classList.remove('show');
                }, 3000);
            });
        <?php endif; ?>
    </script>
</body>
</html>