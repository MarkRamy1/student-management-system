<?php require_once "includes/header.php"; 
 require_once "includes/functions.php"; 
 $stats=calcStats();
 ?>
 <h2>Dashboard</h2>
 <div class="dashboard-container">
    <div class="stat-card" id="total-students">
    <h2><?= $stats['total']?></h2>
    <p>Total Students</p>
    </div>
 <div class="stat-card" id="average-score">
    <h2><?= $stats['average']?></h2>
    <p>Average Score</p>
 </div>
 <div class="stat-card" id="passed-students">
    <h2><?= $stats['pass']?></h2>
    <p>Total Passed</p>
 </div>
 <div class="stat-card" id="failed-students">
    <h2><?= $stats['fail']?></h2>
    <p>Total Failed</p>
 </div>
 </div>
<?php require_once 'includes/footer.php'; ?>