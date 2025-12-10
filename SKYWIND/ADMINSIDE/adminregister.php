<?php
session_start();
date_default_timezone_set('Asia/Manila'); 
require_once 'db.php';

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);

    $database = new Database();
    $db = $database->getConnection();

    // Check if email already exists
    $check = $db->prepare("SELECT id FROM users WHERE email = :email");
    $check->bindParam(':email', $email);
    $check->execute();

    if ($check->rowCount() > 0) {
        $errors[] = "Email already registered.";
    } else {
        // Insert new user into database
        $query = "INSERT INTO users (name, email, password, address, contact) 
                  VALUES (:name, :email, :password, :address, :contact)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':contact', $contact);

        if ($stmt->execute()) {
            $success = "Successfully registered! Go to Login.";
        } else {
            $errors[] = "Registration failed.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<header>
    <title>Registration</title>
    <link rel="stylesheet" href="adminregister.css">
    <img class="logo" src="logo.png">
</header>
<body>
      <div class="loader">
    <img src="logo.png" alt="Loading Logo">
  </div>

    <div class="registerbox">
        <div class="register">
            <form class="registerform" method="POST" action="adminregister.php">
                <h1>REGISTER ADMIN ACCOUNT</h1><br>

                <!-- SUCCESS MESSAGE -->
                <?php if (!empty($success)): ?>
                    <p style="color:#CCFF00; font-size: 25px; font-weight:bold; text-align:center;">
                        <?= $success ?>
                    </p>
                <?php endif; ?>

                <!-- ERROR MESSAGES -->
                <?php if (!empty($errors)): ?>
                    <div style="color:#FF2C2C; font-weight:bold; font-size: 25px; text-align:center;">
                        <?php foreach ($errors as $error): ?>
                            <p><?= $error ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="registername">
                    <label>Name</label>
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>

                <div class="registeremail">
                    <label>E-mail</label>
                    <input type="text" name="email" placeholder="abcde@gmail.com" required>
                </div>

                <div class="registerpassword">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="*******" required>
                </div>

                <div class="registeraddress">
                    <label>Address</label>
                    <input type="text" name="address" placeholder="#st, brgy, city" required>
                </div>

                <div class="registercontact">
                    <label>Contact</label>
                    <input type="tel" name="contact" placeholder="09XXXXXXXXX"
                        maxlength="11" pattern="[0-9]{11}" required>
                </div>

                <div class="button-row">
                    <button type="submit" class="btn-register">Register</button>
                    <button type="button" class="btn-login" onclick="window.location.href='main.php'">
                        Login
                    </button>
                    <div class="loader">
                        <img src="logo.png" alt="Loading Logo">
                    </div>
                </div>
                    <div class="loader">
                        <img src="logo.png" alt="Loading Logo">
                    </div>
            </form>
        </div>
    </div>
</body>
</html>
