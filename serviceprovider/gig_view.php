<?php
include '../db/dbconnect.php';
$title = 'View Gig';
include 'assets/include/sp_header.php';
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <div class="row ">
        <div class="col-lg-5">
            <h5 class="mb-0"><strong>View service Gig</strong></h5>
            <span class="text-secondary">Workspace<i class="fa fa-angle-right"></i> View service Gig</span>
        </div>
        <div class="col-md-auto col-lg-7">
            <!-- error area -->
            <!-- Message section -->
            <?php
            //Alert OR Error Message:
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
                        <strong>Error! </strong> ' . $_SESSION['statusfail'] . '
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        </div>';
                unset($_SESSION['statusfail']);
            }
            ?>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-sm-12">
            <!-- create service -->
            <!--Datatable-->
            <div class="mt-1 mb-3 p-3 button-container bg-white border shadow-sm">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Sno.</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Service</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Availibility</th>
                                <th>Operation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sp_id = $_SESSION['sp_id'];
                            // Modified query to join tables and get all data in one query
                            $sql = "SELECT ss.*, s.service_name, c.category_name 
                                    FROM `sp_service` ss 
                                    INNER JOIN `service` s ON ss.service_id = s.service_id 
                                    INNER JOIN `category` c ON s.category_id = c.category_id 
                                    WHERE ss.sp_id = $sp_id";
                            $result = mysqli_query($conn, $sql);
                            
                            if ($result && mysqli_num_rows($result) > 0) {
                                $sno = 0;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $sno = $sno + 1;
                                    $service_title = isset($row['service_title']) ? $row['service_title'] : 'N/A';
                                    $service_id = isset($row['service_id']) ? $row['service_id'] : 0;
                                    $price = isset($row['price']) ? $row['price'] : '0';
                                    $description = isset($row['description']) ? $row['description'] : 'No description';
                                    $availibility = (isset($row['availability']) && $row['availability'] == 1) ? "Yes" : "No";
                                    $service_name = isset($row['service_name']) ? $row['service_name'] : 'N/A';
                                    $category = isset($row['category_name']) ? $row['category_name'] : 'N/A';

                                    echo '<tr>
                                        <td>' . $sno . '</td>
                                        <td>' . htmlspecialchars($service_title) . '</td>
                                        <td>' . htmlspecialchars($category) . '</td>
                                        <td>' . htmlspecialchars($service_name) . '</td>
                                        <td>' . htmlspecialchars($price) . '</td>
                                        <td>' . htmlspecialchars(substr($description, 0, 50)) . '...</td>
                                        <td>' . $availibility . '</td>
                                        <td>
                                        <a href="gig_delete.php?service_id=' . $service_id . '&sp_id=' . $sp_id . '&service_title=' . urlencode($service_title) . '"><button type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button></a>   
                                        </td>                                                
                                        </tr>';
                                }
                            } else {
                                echo '<tr><td colspan="8" class="text-center">No service gigs found</td></tr>';
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Sno.</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Service</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Availibility</th>
                                <th>Operation</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <!--/Datatable-->
        </div>
    </div>

    <?php
    include 'assets/include/sp_footer.php';
    ?>