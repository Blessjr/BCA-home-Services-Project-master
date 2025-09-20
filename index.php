<?php
define('MYSITE', true);
include 'db/dbconnect.php';

$title = 'Main';
$css_directory = 'css/main.min.css';
$css_directory2 = 'css/main.min.css.map';
include 'includes/header.php';
include 'includes/navbar.php';

?>

<style>
    :root {
        --primary-color: #0A2647;
        --secondary-color: #2C74B3;
        --accent-color: #6C63FF;
        --light-color: #f8f9fa;
        --dark-color: #212529;
        --transition: all 0.3s ease;
        --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        --card-shadow-hover: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    .hero-section {
        position: relative;
        margin-bottom: 4rem;
        overflow: hidden;
        border-radius: 0 0 12px 12px;
    }
    
    .hero-section img {
        width: 100%;
        height: auto;
        display: block;
    }
    
    .hero-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(10, 38, 71, 0.9) 0%, transparent 100%);
        padding: 3rem 2rem 2rem;
        color: white;
    }
    
    .hero-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .hero-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 600px;
    }
    
    .services-section {
        padding: 2rem 0 4rem;
    }
    
    .section-title {
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
    }
    
    .section-title h2 {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }
    
    .section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--accent-color);
        margin: 0.5rem auto;
        border-radius: 2px;
    }
    
    .section-title p {
        color: #6c757d;
        font-size: 1.1rem;
        max-width: 700px;
        margin: 0 auto;
    }
    
    .service-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        transition: var(--transition);
        box-shadow: var(--card-shadow);
        height: 100%;
        margin-bottom: 1.5rem;
    }
    
    .service-card:hover {
        box-shadow: var(--card-shadow-hover);
        transform: translateY(-8px);
        background-color: var(--primary-color);
        color: white;
    }
    
    .service-card:hover .card-title {
        color: white;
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
        text-align: center;
    }
    
    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--primary-color);
        transition: var(--transition);
    }
    
    .service-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
    }
    
    @media (max-width: 992px) {
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-subtitle {
            font-size: 1rem;
        }
        
        .service-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
        }
    }
    
    @media (max-width: 768px) {
        .hero-title {
            font-size: 1.75rem;
        }
        
        .hero-overlay {
            padding: 2rem 1.5rem 1.5rem;
        }
        
        .section-title h2 {
            font-size: 1.8rem;
        }
        
        .service-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin: 0 auto;
        }
    }
    
    @media (max-width: 576px) {
        .hero-title {
            font-size: 1.5rem;
        }
        
        .section-title h2 {
            font-size: 1.5rem;
        }
    }
</style>

<body>
    <!-- === Hero Section Start === -->
    <section class="hero-section">
        <img src="img/purpule.png" class="img-fluid" alt="Professional Services">
        <div class="hero-overlay">
            <h1 class="hero-title">Premium Services at Your Doorstep</h1>
            <p class="hero-subtitle">Discover the best professionals for all your home service needs</p>
        </div>
    </section>
    <!-- === Hero Section End === -->

    <!-- === Services Section Start === -->
    <section class="services-section">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>Browse our wide range of professional services tailored to meet your needs</p>
            </div>
            
            <div class="service-grid">
                <?php
                // category view code. Data get from category table
                $sql = "SELECT * FROM `category`";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $category_id = $row['category_id'];
                        $category_name = $row['category_name'];
                        echo '
                        <a href="serviceshow.php?category_id='. $category_id .'" class="text-reset text-decoration-none">
                            <div class="service-card">
                                <div class="card-img-container">
                                    <img src="img/'.$category_id.'.jpg" alt="'.htmlspecialchars($category_name).'"> 
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title">' . htmlspecialchars($category_name) . '</h5>
                                </div>
                            </div>
                        </a>
                        ';
                    }
                } else {
                    echo '<div class="col-12 text-center"><p>No categories available at the moment.</p></div>';
                }
                ?>
            </div>
        </div>
    </section>
    <!-- === Services Section End === -->

    <?php
    include 'includes/footer.php';
    include 'includes/navfooter.php';
    ?>