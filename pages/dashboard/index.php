<?php
$pageTitle = "Dashboard";
require_once '../../includes/config.php';
require_once '../../includes/header.php';
?>

<!-- Your dashboard content here: Cards, Charts, etc. -->
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>150</h3>
        <p>Total Students</p>
      </div>
      <div class="icon">
        <i class="ion ion-bag"></i>
      </div>
      <a href="../students/index.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <!-- Add more cards... -->
</div>

<?php
require_once '../../includes/footer.php';
?>