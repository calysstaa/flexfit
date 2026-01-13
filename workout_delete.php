<?php
session_start();

if (isset($_GET['index']) && isset($_SESSION['schedule'][$_GET['index']])) {
    unset($_SESSION['schedule'][$_GET['index']]);
    // reset index array biar rapi
    $_SESSION['schedule'] = array_values($_SESSION['schedule']);
}

header("Location: dashboard.php");
exit;
