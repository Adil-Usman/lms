<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'admin') die("Access Denied");

$id = (int)$_GET['id'];
$action = $_GET['action'];

if ($action === 'publish') {
    $status = 'published';
} elseif ($action === 'unpublish') {
    $status = 'draft';
} else {
    die("Invalid action");
}

$stmt = $conn->prepare("UPDATE courses SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();

header("Location: manage_courses.php");
