<?php
define('MYSITE', true);
include '../db/dbconnect.php';

$title = 'Our Services';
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
        --transition: all 0.3s ease;
    }
    
    .hero-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 4rem 0;
        margin-bottom: 3rem;
        border-radius: 0 0 20px 20px;
    }
    
    .hero-content {
        max-width: 800px;
        margin: 0 auto;
        text-align: center;
    }
    
    .hero-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    
    .hero-subtitle {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        opacity: 0.9;
    }
    
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        margin: 2rem 0;
    }
    
    .category-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        transition: var(--transition);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .category-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }
    
    .category-image {
        height: 200px;
        width: 100%;
        object-fit: cover;
    }
    
    .category-content {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .category-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: var(--dark-text);
    }
    
    .category-link {
        color: inherit;
        text-decoration: none;
        display: block;
        height: 100%;
    }
    
    .category-link:hover {
        text-decoration: none;
        color: inherit;
    }
    
    .cta-button {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.5rem 1.5rem;
        border-radius: 50px;
        font-weight: 500;
        transition: var(--transition);
        display: inline-block;
        margin-top: 1rem;
    }
    
    .cta-button:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }
    
    .section-title {
        text-align: center;
        margin-bottom: 3rem;
        font-weight: 700;
        color: var(--dark-text);
        position: relative;
        padding-bottom: 1rem;
    }
    
    .section-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: var(--primary-color);
        border-radius: 2px;
    }
    
    @media (max-width: 768px) {
        .category-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-subtitle {
            font-size: 1rem;
        }
    }
</style>

<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Premium Services at Your Doorstep</h1>
                <p class="hero-subtitle">Discover our wide range of professional services tailored to meet your needs</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="container">
        <h2 class="section-title">Our Service Categories</h2>
        
        <div class="category-grid">
            <?php 
            $sql = "SELECT * FROM `category`";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $category_id = $row['category_id'];
                    $category_name = $row['category_name'];
            ?>
            <a href="serviceshow.php?category_id=<?php echo $category_id; ?>" class="category-link">
                <div class="category-card">
                    <img src="../img/<?php echo $category_id; ?>.jpg" class="category-image" alt="<?php echo $category_name; ?>">
                    <div class="category-content">
                        <h3 class="category-title"><?php echo $category_name; ?></h3>
                        <span class="cta-button">Explore Services</span>
                    </div>
                </div>
            </a>
            <?php 
                }
            } else {
                echo '<div class="alert alert-warning text-center w-100">No categories available at the moment.</div>';
            }
            ?>
        </div>
    </section>

    <?php
    include '../includes/footer.php';
    include 'includes/navfooter.php';
    ?>