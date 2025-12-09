<?php
require_once 'config.php';
require_once 'functions.php';

// Require login
requireLogin();

$user_id = getCurrentUserId();
$username = getCurrentUsername();

// Handle search
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';

// Get contacts for current user
if (!empty($search)) {
    $sql = "SELECT * FROM contacts WHERE user_id = ? AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ? OR company LIKE ?) ORDER BY first_name ASC";
    $search_param = "%$search%";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isssss", $user_id, $search_param, $search_param, $search_param, $search_param, $search_param);
} else {
    $sql = "SELECT * FROM contacts WHERE user_id = ? ORDER BY first_name ASC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$contacts = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacts - Contact Management System</title>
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
            <div class="search-container">
                <form method="GET" action="" style="display: flex; gap: 10px; width: 100%;">
                    <input type="text" name="search" placeholder="Search contacts..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if (!empty($search)): ?>
                        <a href="index.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="add-contact-btn">
                <a href="add_contact.php" class="btn btn-success">+ Add New Contact</a>
            </div>
            
            <?php if (count($contacts) > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Company</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contacts as $contact): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($contact['first_name'] . ' ' . $contact['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                    <td><?php echo htmlspecialchars($contact['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($contact['company']); ?></td>
                                    <td class="actions">
                                        <a href="view_contact.php?id=<?php echo $contact['id']; ?>" class="btn btn-primary btn-small">View</a>
                                        <a href="edit_contact.php?id=<?php echo $contact['id']; ?>" class="btn btn-warning btn-small">Edit</a>
                                        <a href="delete_contact.php?id=<?php echo $contact['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Are you sure you want to delete this contact?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No contacts found</h3>
                    <p><?php echo !empty($search) ? 'Try a different search term' : 'Start by adding your first contact'; ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
