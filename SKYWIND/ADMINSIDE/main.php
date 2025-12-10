<?php
session_start();
date_default_timezone_set('Asia/Manila'); // ADD THIS LINE

require_once 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    }

    if (empty($errors)) {
        $database = new Database();
        $db = $database->getConnection();

        if ($db === null) {
            $errors[] = "We are experiencing a temporary system error. Please try again.";
        } else {
            try {
                $query = "SELECT id, name, email, password FROM users WHERE email = :email";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':email', $email);
                $stmt->execute();

                if ($stmt->rowCount() == 1) {
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (password_verify($password, $user['password'])) {

                        // Store session data
                        $_SESSION['logged_in'] = true;
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['name'];
                        $_SESSION['user_email'] = $user['email'];
                        $_SESSION['login_time'] = time();

                        // Redirect to main.php
                        header("Location: home.php");
                        exit();
                    } else {
                        $errors[] = "Invalid email or password";
                    }
                } else {
                    $errors[] = "Invalid email or password";
                }
            } catch (PDOException $e) {
                error_log("Login PDO Error: " . $e->getMessage());
                $errors[] = "A critical database error occurred.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Skywind Admin</title>
    <link rel="stylesheet" href="main1.css">
</head>
<body>

    <img class="logo" src="logo.png">

    <div class="loginbox">
        <div class="login">
            <form class="loginform" method="POST">

                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="inputbox">
                    <label>E-mail:</label>
                    <input type="text" name="email" class="input"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                           required>
                </div>

                <div class="inputbox">
                    <label>Password:</label>
                    <input type="password" name="password" class="input" required>
                </div>

                <a class="signup" href="adminregister.php">Create an Account</a><br>

                <div class="button-row">
                    <button type="submit" class="loginbtn">Login</button>
                </div>

            </form>
        </div>
    </div>
</body>
</html>
