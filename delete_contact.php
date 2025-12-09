<?php
require_once 'config.php';
require_once 'functions.php';

// Require login
requireLogin();

$user_id = getCurrentUserId();

// Get contact ID
$contact_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Delete contact
$sql = "DELETE FROM contacts WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $contact_id, $user_id);
mysqli_stmt_execute($stmt);

// Redirect to contacts list
header('Location: index.php');
exit();
?>
