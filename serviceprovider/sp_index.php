<?php
define('MYSITE', true);
include '../db/dbconnect.php';
$title = 'Service Provider Dashboard';
include 'assets/include/sp_header.php';
$sp_id = $_SESSION['sp_id'];

// Initialize variables to avoid undefined variable errors
$num_status = 0;
$num_rejected = 0;
$complete_status = 0;
$service_gig = 0;
$total = 0;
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
    }
    
    .dashboard-container {
        padding: 20px;
    }
    
    .dashboard-header {
        margin-bottom: 30px;
    }
    
    .dashboard-header h5 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 10px;
    }
    
    .welcome-card {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border: none;
        border-radius: 12px;
        color: white;
        margin-bottom: 25px;
        box-shadow: var(--card-shadow);
        transition: var(--transition);
    }
    
    .welcome-card:hover {
        box-shadow: var(--card-shadow-hover);
        transform: translateY(-5px);
    }
    
    .welcome-card .media {
        padding: 25px;
    }
    
    .welcome-card .notify-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
    }
    
    .welcome-card .notify-icon i {
        font-size: 24px;
    }
    
    .welcome-card h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .welcome-card p {
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--card-shadow);
        transition: var(--transition);
        height: 100%;
    }
    
    .stat-card:hover {
        box-shadow: var(--card-shadow-hover);
        transform: translateY(-5px);
    }
    
    .stat-card .media {
        align-items: center;
    }
    
    .stat-card .notify-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--primary-color);
        color: white;
        margin-right: 15px;
    }
    
    .stat-card .notify-icon i {
        font-size: 20px;
    }
    
    .stat-card h3 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0;
    }
    
    .stat-card p {
        color: #6c757d;
        margin-bottom: 0;
        font-size: 0.9rem;
    }
    
    .income-card {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
    }
    
    .income-card .notify-icon {
        background: rgba(255, 255, 255, 0.2);
    }
    
    .income-card h3, .income-card p {
        color: white;
    }
    
    .income-card p {
        opacity: 0.9;
    }
    
    .service-stats-card {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 25px;
        box-shadow: var(--card-shadow);
        margin-bottom: 30px;
    }
    
    .service-stats-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .service-stats-header h6 {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0;
    }
    
    .service-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .service-item:last-child {
        border-bottom: none;
    }
    
    .service-name {
        font-weight: 500;
        color: var(--dark-color);
    }
    
    .service-count {
        font-weight: 600;
        color: var(--primary-color);
        background: var(--light-color);
        padding: 4px 12px;
        border-radius: 20px;
        min-width: 40px;
        text-align: center;
    }
    
    .no-orders {
        text-align: center;
        padding: 20px;
        color: #6c757d;
    }
    
    .no-orders i {
        font-size: 2rem;
        margin-bottom: 10px;
        color: #dee2e6;
    }
    
    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }
    }
    
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 15px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .welcome-card .media {
            padding: 20px;
        }
        
        .welcome-card h3 {
            font-size: 1.3rem;
        }
    }
    
    @media (max-width: 576px) {
        .dashboard-header h5 {
            font-size: 1.5rem;
        }
        
        .stat-card {
            padding: 15px;
        }
        
        .stat-card h3 {
            font-size: 1.5rem;
        }
        
        .service-stats-card {
            padding: 20px;
        }
    }
</style>

<!--Content right-->
<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h5><strong>Dashboard</strong></h5>
        </div>

        <!--Dashboard widget-->
        <div class="mt-1 mb-3 button-container">
            <!-- Welcome Card -->
            <div class="welcome-card">
                <a href="sp_view.php" style="text-decoration: none; color: inherit;">
                    <div class="media p-4">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fa fa-user text-white"></i>
                        </div>
                        <div class="media-body pl-2">
                            <h3 class="mt-0 mb-0">Welcome, <?php echo $_SESSION['sp_username'] ?></h3>
                            <p>Service Provider Dashboard</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <!-- Pending Orders -->
                <div class="stat-card">
                    <div class="media">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fa fa-clock"></i>
                        </div>
                        <div class="media-body">
                            <?php
                            $pendingorder = "SELECT COUNT(`status`) AS num_status FROM user_order where `status` = 'pending' AND sp_id = $sp_id";
                            $pendingresult = mysqli_query($conn, $pendingorder);
                            if ($pendingresult) {
                                $row = mysqli_fetch_assoc($pendingresult);
                                $num_status = $row['num_status'];
                            }
                            ?>
                            <h3 class="mt-0 mb-0"><?php echo $num_status ?></h3>
                            <p>Pending Orders</p>
                        </div>
                    </div>
                </div>

                <!-- Rejected Orders -->
                <div class="stat-card">
                    <div class="media">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fas fa-times"></i>
                        </div>
                        <div class="media-body">
                            <?php
                            $rejectedorder = "SELECT COUNT(`status`) AS num_rejected FROM user_order where `status` = 'rejected' AND sp_id = $sp_id";
                            $rejectedresult = mysqli_query($conn, $rejectedorder);
                            if ($rejectedresult) {
                                $row2 = mysqli_fetch_assoc($rejectedresult);
                                $num_rejected = $row2['num_rejected'];
                            }
                            ?>
                            <h3 class="mt-0 mb-0"><?php echo $num_rejected ?></h3>
                            <p>Rejected Orders</p>
                        </div>
                    </div>
                </div>

                <!-- Completed Orders -->
                <div class="stat-card">
                    <a href="sp_view.php" style="text-decoration: none; color: inherit;">
                        <div class="media">
                            <div class="align-self-center mr-3 rounded-circle notify-icon">
                                <i class="fa fa-check-circle"></i>
                            </div>
                            <div class="media-body">
                                <?php
                                $completeorder = "SELECT COUNT(`status`) AS num_status FROM user_order where `status` = 'completed' AND sp_id = $sp_id";
                                $completeresult = mysqli_query($conn, $completeorder);
                                if ($completeresult) {
                                    $row = mysqli_fetch_assoc($completeresult);
                                    $complete_status = $row['num_status'];
                                }
                                ?>
                                <h3 class="mt-0 mb-0"><?php echo $complete_status ?></h3>
                                <p>Completed Orders</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Service GIGs -->
                <div class="stat-card">
                    <div class="media">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fa fa-cogs"></i>
                        </div>
                        <div class="media-body">
                            <?php
                            $servicegig = "SELECT COUNT(service_title) AS servicegig FROM sp_service where sp_id = $sp_id";
                            $servicegigresult = mysqli_query($conn, $servicegig);
                            if ($servicegigresult) {
                                $servicegigrow = mysqli_fetch_assoc($servicegigresult);
                                $service_gig = $servicegigrow['servicegig'];
                            }
                            ?>
                            <h3 class="mt-0 mb-0"><?php echo $service_gig ?></h3>
                            <p>Total Service GIGs</p>
                        </div>
                    </div>
                </div>

                <!-- Total Income -->
                <div class="stat-card income-card">
                    <div class="media">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fa fa-tags"></i>
                        </div>
                        <div class="media-body">
                            <?php
                            $totalquery = "SELECT SUM(price) AS total_revenue FROM user_order where sp_id = $sp_id";
                            $totalresult = mysqli_query($conn, $totalquery);
                            if ($totalresult) {
                                $row4 = mysqli_fetch_assoc($totalresult);
                                $total = $row4['total_revenue'] ? $row4['total_revenue'] : 0;
                            }
                            ?>
                            <h3 class="mt-0 mb-0">XAF<?php echo number_format($total, 2); ?></h3>
                            <p>Total Income</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service Orders Stats -->
            <div class="service-stats-card">
                <div class="service-stats-header">
                    <h6>Service Orders Overview</h6>
                </div>
                
                <?php
                $serviceOrder = "SELECT service_id, count(service_id) AS num_order_services
                                FROM user_order
                                WHERE sp_id = $sp_id
                                GROUP BY service_id";
                $serviceOrdeRresult = mysqli_query($conn, $serviceOrder);
                
                if ($serviceOrdeRresult && mysqli_num_rows($serviceOrdeRresult) > 0) {
                    while ($countrow = mysqli_fetch_assoc($serviceOrdeRresult)) {
                        $countservice = $countrow['num_order_services'];
                        $service_id = $countrow['service_id'];

                        $namefetch = "SELECT * FROM service where service_id = $service_id";
                        $nameresult = mysqli_query($conn, $namefetch);
                        if ($nameresult && mysqli_num_rows($nameresult) > 0) {
                            $namerow = mysqli_fetch_assoc($nameresult);
                            $service_name = $namerow['service_name'];
                ?>
                            <div class="service-item">
                                <span class="service-name"><?php echo $service_name ?></span>
                                <span class="service-count"><?php echo $countservice ?></span>
                            </div>
                <?php
                        }
                    }
                } else {
                    echo '<div class="no-orders">
                            <i class="fas fa-clipboard-list"></i>
                            <p>No orders yet</p>
                          </div>';
                }
                ?>
            </div>
        </div>
        <!--/Dashboard widget-->

        <div class="row pl-0 mt-3">
        </div>
    </div>
</div>

<?php
include 'assets/include/sp_footer.php';
?>