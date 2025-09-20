<?php
// define('MYSITE', true);
include '../db/dbconnect.php';
include 'assets/include/admin_header.php';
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
    
    .revenue-card {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
    }
    
    .revenue-card .notify-icon {
        background: rgba(255, 255, 255, 0.2);
    }
    
    .revenue-card h3, .revenue-card p {
        color: white;
    }
    
    .revenue-card p {
        opacity: 0.9;
    }
    
    .orders-card {
        background: linear-gradient(135deg, var(--success-color) 0%, #20c997 100%);
        color: white;
    }
    
    .orders-card .notify-icon {
        background: rgba(255, 255, 255, 0.2);
    }
    
    .orders-card h3, .orders-card p {
        color: white;
    }
    
    .orders-card p {
        opacity: 0.9;
    }
    
    .chart-container {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 25px;
        box-shadow: var(--card-shadow);
        margin-bottom: 30px;
    }
    
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .chart-header h6 {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0;
    }
    
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }
    
    .action-card {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--card-shadow);
        transition: var(--transition);
        text-align: center;
        text-decoration: none;
        color: inherit;
    }
    
    .action-card:hover {
        box-shadow: var(--card-shadow-hover);
        transform: translateY(-5px);
        color: inherit;
        text-decoration: none;
    }
    
    .action-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--light-color);
        color: var(--primary-color);
        margin: 0 auto 15px;
        font-size: 24px;
    }
    
    .action-card h6 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 5px;
    }
    
    .action-card p {
        color: #6c757d;
        margin-bottom: 0;
        font-size: 0.85rem;
    }
    
    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }
        
        .quick-actions {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }
    }
    
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 15px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .quick-actions {
            grid-template-columns: repeat(2, 1fr);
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
        
        .quick-actions {
            grid-template-columns: 1fr;
        }
        
        .chart-container {
            padding: 20px;
        }
    }
</style>

<!--Content right-->
<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h5><strong>Admin Dashboard</strong></h5>
        </div>

        <!--Dashboard widget-->
        <div class="mt-1 mb-3 button-container">
            <!-- Welcome Card -->
            <div class="welcome-card">
                <a href="sp_view.php" style="text-decoration: none; color: inherit;">
                    <div class="media p-4">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fa fa-user-shield text-white"></i>
                        </div>
                        <div class="media-body pl-2">
                            <h3 class="mt-0 mb-0">Welcome, <?php echo $_SESSION['admin_username'] ?></h3>
                            <p>Administrator Dashboard Overview</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="sp_view.php" class="action-card">
                    <div class="action-icon">
                        <i class="fa fa-male"></i>
                    </div>
                    <h6>Manage Providers</h6>
                    <p>View & manage service providers</p>
                </a>
                
                <a href="#" class="action-card">
                    <div class="action-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <h6>Manage Customers</h6>
                    <p>View & manage customers</p>
                </a>
                
                <a href="#" class="action-card">
                    <div class="action-icon">
                        <i class="fa fa-cog"></i>
                    </div>
                    <h6>System Settings</h6>
                    <p>Configure system settings</p>
                </a>
                
                <a href="#" class="action-card">
                    <div class="action-icon">
                        <i class="fa fa-chart-bar"></i>
                    </div>
                    <h6>Reports</h6>
                    <p>View detailed reports</p>
                </a>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <!-- Service Providers -->
                <div class="stat-card">
                    <a href="sp_view.php" style="text-decoration: none; color: inherit;">
                        <div class="media">
                            <div class="align-self-center mr-3 rounded-circle notify-icon">
                                <i class="fa fa-male"></i>
                            </div>
                            <div class="media-body">
                                <?php
                                $spquery = "SELECT COUNT(sp_id) AS num_sp FROM sp";
                                $spqueryresult = mysqli_query($conn, $spquery);
                                if ($spqueryresult) {
                                    while ($row = mysqli_fetch_assoc($spqueryresult)) {
                                        $num_sp = $row['num_sp'];
                                    }
                                ?>
                                    <h3 class="mt-0 mb-0"><?php echo $num_sp ?></h3>
                                <?php
                                }
                                ?>
                                <p>Service Providers</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Customers -->
                <div class="stat-card">
                    <div class="media">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="media-body">
                            <?php
                            $customerquery = "SELECT COUNT(customer_id) AS num_customer FROM customer";
                            $customerqueryresult = mysqli_query($conn, $customerquery);
                            if ($customerqueryresult) {
                                while ($row = mysqli_fetch_assoc($customerqueryresult)) {
                                    $num_customer = $row['num_customer'];
                                }
                            ?>
                                <h3 class="mt-0 mb-0"><?php echo $num_customer ?></h3>
                            <?php
                            }
                            ?>
                            <p>Total Customers</p>
                        </div>
                    </div>
                </div>

                <!-- Total Orders -->
                <div class="stat-card orders-card">
                    <div class="media">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="media-body">
                            <?php
                            $orderquery = "SELECT COUNT(order_id) AS num_orders FROM order_master";
                            $orderqueryresult = mysqli_query($conn, $orderquery);
                            if ($orderqueryresult) {
                                while ($row2 = mysqli_fetch_assoc($orderqueryresult)) {
                                    $num_orders = $row2['num_orders'];
                                }
                            }
                            ?>
                            <h3 class="mt-0 mb-0"><?php echo $num_orders ?></h3>
                            <p>Total Orders</p>
                        </div>
                    </div>
                </div>

                <!-- Service GIGs -->
                <div class="stat-card">
                    <div class="media">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fa fa-cogs"></i>
                        </div>
                        <div class="media-body">
                            <?php
                            $service_gig = 0;
                            $servicegig = "SELECT COUNT(service_title) AS servicegig FROM sp_service";
                            $servicegigresult = mysqli_query($conn, $servicegig);
                            if ($servicegigresult) {
                                while ($servicegigrow = mysqli_fetch_assoc($servicegigresult)) {
                                    $service_gig = $servicegigrow['servicegig'];
                                }
                            }
                            ?>
                            <h3 class="mt-0 mb-0"><?php echo $service_gig ?></h3>
                            <p>Service GIGs</p>
                        </div>
                    </div>
                </div>

                <!-- Repeat Customers -->
                <div class="stat-card">
                    <div class="media">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fa fa-group"></i>
                        </div>
                        <div class="media-body">
                            <?php
                            $repeatcustomer = "SELECT COUNT(*) AS num_repeat_customers
                                FROM (
                                  SELECT customer_id
                                  FROM order_master
                                  GROUP BY customer_id
                                  HAVING COUNT(DISTINCT order_date) > 1
                                ) AS repeat_customers";
                            $repeatcustomerresult = mysqli_query($conn, $repeatcustomer);
                            while ($row3 = mysqli_fetch_assoc($repeatcustomerresult)) {
                                $repeat_customer = $row3['num_repeat_customers'];
                            }
                            ?>
                            <h3 class="mt-0 mb-0"><?php echo $repeat_customer ?></h3>
                            <p>Repeat Customers</p>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue -->
                <div class="stat-card revenue-card">
                    <div class="media">
                        <div class="align-self-center mr-3 rounded-circle notify-icon">
                            <i class="fa fa-tags"></i>
                        </div>
                        <div class="media-body">
                            <?php
                            $total = "SELECT SUM(total) AS total_revenue FROM order_master;";
                            $totalresult = mysqli_query($conn, $total);
                            while ($row4 = mysqli_fetch_assoc($totalresult)) {
                                $total = $row4['total_revenue'];
                            }
                            ?>
                            <h3 class="mt-0 mb-0">XAF<?php echo number_format($total, 2); ?></h3>
                            <p>Total Revenue</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart Placeholder -->
            <div class="chart-container">
                <div class="chart-header">
                    <h6>Revenue Overview</h6>
                    <span class="text-muted">Last 30 Days</span>
                </div>
                <div style="height: 200px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; border-radius: 8px;">
                    <p class="text-muted">Revenue chart will be displayed here</p>
                </div>
            </div>
        </div>
        <!--/Dashboard widget-->
    </div>
</div>

<?php
include 'assets/include/admin_footer.php';
?>