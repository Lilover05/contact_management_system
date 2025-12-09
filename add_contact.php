<?php
require_once 'config.php';
require_once 'functions.php';

// Require login
requireLogin();

$user_id = getCurrentUserId();
$username = getCurrentUsername();
$error = '';
$success = '';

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
        $sql = "INSERT INTO contacts (user_id, first_name, last_name, email, phone, address, company, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "isssssss", $user_id, $first_name, $last_name, $email, $phone, $address, $company, $notes);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Contact added successfully!';
            // Clear form
            $first_name = $last_name = $email = $phone = $address = $company = $notes = '';
        } else {
            $error = 'Failed to add contact. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Contact - Contact Management System</title>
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
            <h2>Add New Contact</h2>
            <?php if ($error): ?>
                <?php echo showError($error); ?>
            <?php endif; ?>
            <?php if ($success): ?>
                <?php echo showSuccess($success); ?>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" required value="<?php echo isset($first_name) ? htmlspecialchars($first_name) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" required value="<?php echo isset($last_name) ? htmlspecialchars($last_name) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="company">Company</label>
                    <input type="text" id="company" name="company" value="<?php echo isset($company) ? htmlspecialchars($company) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address"><?php echo isset($address) ? htmlspecialchars($address) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes"><?php echo isset($notes) ? htmlspecialchars($notes) : ''; ?></textarea>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-success">Add Contact</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
