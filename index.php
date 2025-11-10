<?php
session_start();
// Check if user is logged in, otherwise redirect to login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: pages/login.php');
    exit;
}
?>

<!-- Head -->
<?php include 'layout/head.php'; ?>

<!--  navbar & sidebar-->
<?php include 'layout/wrapper_start.php'; ?>

<!-- Header -->
<?php include 'layout/header.php'; ?>

<!-- Main content -->
<?php include 'pages/dashboard.php'; ?>

<!-- footer & script -->
<?php include 'layout/wrapper_end.php'; ?>