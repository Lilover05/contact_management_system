<?php
require_once 'config.php';
require_once 'functions.php';

// Require login
requireLogin();

$user_id = getCurrentUserId();
$username = getCurrentUsername();
$error = '';
$success = '';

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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = sanitizeInput($_POST['first_name']);
    $last_name = sanitizeInput($_POST['last_name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    $company = sanitizeInput($_POST['company']);
    $notes = sanitizeInput($_POST['notes']);
    
    if (empty($first_name) || empty($last_name)) {
        $error = 'First name and last name are required';
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        $sql = "UPDATE contacts SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ?, company = ?, notes = ? WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssssssii", $first_name, $last_name, $email, $phone, $address, $company, $notes, $contact_id, $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Contact updated successfully!';
            // Refresh contact data
            $contact['first_name'] = $first_name;
            $contact['last_name'] = $last_name;
            $contact['email'] = $email;
            $contact['phone'] = $phone;
            $contact['address'] = $address;
            $contact['company'] = $company;
            $contact['notes'] = $notes;
        } else {
            $error = 'Failed to update contact. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contact - Contact Management System</title>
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
            <h2>Edit Contact</h2>
            <?php if ($error): ?>
                <?php echo showError($error); ?>
            <?php endif; ?>
            <?php if ($success): ?>
                <?php echo showSuccess($success); ?>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" required value="<?php echo htmlspecialchars($contact['first_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" required value="<?php echo htmlspecialchars($contact['last_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($contact['email']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($contact['phone']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="company">Company</label>
                    <input type="text" id="company" name="company" value="<?php echo htmlspecialchars($contact['company']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address"><?php echo htmlspecialchars($contact['address']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes"><?php echo htmlspecialchars($contact['notes']); ?></textarea>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-success">Update Contact</button>
                    <a href="view_contact.php?id=<?php echo $contact['id']; ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
