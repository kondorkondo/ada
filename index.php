<?php
// Start session and check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Set page title
$pageTitle = "Dashboard";

// Include database configuration
require_once 'includes/config.php';
// Include header
require_once 'includes/header.php';
?>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Display success/error messages -->
        <?php include 'includes/alerts.php'; ?>

        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>150</h3>
                        <p>Total Students</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <a href="pages/students/" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>53<sup style="font-size: 20px">%</sup></h3>
                        <p>Fee Collection Rate</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <a href="pages/reports/" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>44</h3>
                        <p>Pending Invoices</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <a href="pages/invoices/" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>65</h3>
                        <p>SMS Balance</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-sms"></i>
                    </div>
                    <a href="pages/sms/" class="small-box-footer">Top Up <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
        <!-- /.row -->

        <!-- Main row -->
        <div class="row">
            <section class="col-lg-7 connectedSortable">
                <!-- Recent Payments Card -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Payments</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>John Doe</td>
                                    <td>150,000 TZS</td>
                                    <td>24 Feb 2024</td>
                                </tr>
                                <tr>
                                    <td>Jane Smith</td>
                                    <td>200,000 TZS</td>
                                    <td>23 Feb 2024</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.card -->
            </section>

            <section class="col-lg-5 connectedSortable">
                <!-- Quick Actions Card -->
                <div class="card bg-gradient-primary">
                    <div class="card-header">
                        <h3 class="card-title">Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <a href="pages/students/add.php" class="btn btn-app bg-success">
                            <i class="fas fa-user-plus"></i> Add Student
                        </a>
                        <a href="pages/payments/receive.php" class="btn btn-app bg-info">
                            <i class="fas fa-money-bill-wave"></i> Receive Payment
                        </a>
                        <a href="pages/invoices/generate.php" class="btn btn-app bg-warning">
                            <i class="fas fa-file-invoice-dollar"></i> Generate Invoice
                        </a>
                        <a href="pages/sms/buy.php" class="btn btn-app bg-danger">
                            <i class="fas fa-sms"></i> Buy SMS
                        </a>
                    </div>
                </div>
            </section>
        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</section>
<!-- /.content -->

<?php
// Include footer
require_once 'includes/footer.php';
?>