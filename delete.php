<?php session_start(); ?>
<?php require_once 'includes/functions.php';?>
<?php
if(isset($_GET['id'])){
    deleteStudent($_GET['id']);
}
header("Location: students.php");
?>
<?php require_once 'includes/footer.php'; ?>