<?php
session_start();

if (!isset($_SESSION['schedule'])) {
    $_SESSION['schedule'] = [];
}

$_SESSION['schedule'][] = [
  "name" => $_POST['name'],
  "time" => $_POST['time'],
  "date" => date("Y-m-d")
];

header("Location: workout.php");
exit;
