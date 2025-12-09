<?php
require_once 'config.php';
require_once 'functions.php';

// Require login
requireLogin();

$user_id = getCurrentUserId();
$username = getCurrentUsername();

// Get contact ID
$contact_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch contact
$sql = "SELECT * FROM contacts WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $contact_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$contact = mysqli_fetch_assoc($result);

if (!$contact) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Contact - Contact Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Contact Management System</h1>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($username); ?>!</span>
                <a href="logout.php" class="btn btn-secondary btn-small">Logout</a>
            </div>
        </div>
        
        <div class="nav">
            <a href="index.php">My Contacts</a>
            <a href="add_contact.php">Add Contact</a>
        </div>
        
        <div class="content">
            <h2>Contact Details</h2>
            
            <div style="background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($contact['first_name'] . ' ' . $contact['last_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($contact['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($contact['phone']); ?></p>
                <p><strong>Company:</strong> <?php echo htmlspecialchars($contact['company']); ?></p>
                <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($contact['address'])); ?></p>
                <p><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($contact['notes'])); ?></p>
                <p><strong>Created:</strong> <?php echo date('F j, Y, g:i a', strtotime($contact['created_at'])); ?></p>
                <p><strong>Last Updated:</strong> <?php echo date('F j, Y, g:i a', strtotime($contact['updated_at'])); ?></p>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <a href="edit_contact.php?id=<?php echo $contact['id']; ?>" class="btn btn-warning">Edit Contact</a>
                <a href="delete_contact.php?id=<?php echo $contact['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this contact?')">Delete Contact</a>
                <a href="index.php" class="btn btn-secondary">Back to Contacts</a>
            </div>
        </div>
    </div>
</body>
</html>
