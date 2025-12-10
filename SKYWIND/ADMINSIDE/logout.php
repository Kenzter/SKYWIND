<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

$_SESSION = array();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out...</title>
    <link rel="stylesheet" href="logout.css">
</head>
<body>
    <div class="loader">
        <img src="logo.png" alt="Loading...">
    </div>

    <script>
        setTimeout(function() {
            window.location.href = "main.php";
        }, 1500);
    </script>
</body>
</html>

<?php
exit();
?>