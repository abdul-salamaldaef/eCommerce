<?php

ob_start();
session_start();
$pageTitle = 'Login';
include 'init.php';

$FormErrors = [];

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // تسجيل الدخول
    if (isset($_POST['login'])) {
        $user = $_POST['username'];
        $pass = $_POST['password'];

        $stmt = $con->prepare("SELECT UserID , Username, Password FROM users WHERE Username = ?");
        $stmt->execute([$user]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $count = $stmt->rowCount();

        if ($count > 0 ) {
            $_SESSION['user'] = $row['Username'];
            $_SESSION['uid'] = $row['UserID'];
            header('Location: profile.php');
            exit();
        } else {
            $FormErrors[] = "Invalid username or password.";
        }
    }

    // التسجيل
    if (isset($_POST['signup'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $confirm_password = trim($_POST['confirm_password']);

        if (strlen($username) < 4) {
            $FormErrors[] = "Username must be at least 4 characters long.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $FormErrors[] = "Invalid email address.";
        }
        if (strlen($password) < 6) {
            $FormErrors[] = "Password must be at least 6 characters long.";
        }
        if ($password !== $confirm_password) {
            $FormErrors[] = "Passwords do not match.";
        }

        if (empty($FormErrors)) {
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);
            $check = checkItem("Username", "users", $username);
            if($check == 1 ) { 
                $FormErrors[] = "This is Exist User";
            }
            else
            {
                $stmt = $con->prepare("INSERT INTO users (Username, Password, Email, RegStatus, CreateDate) VALUES (?, ?, ?, ?, NOW())");
                $stmt->execute([$username, $hashedPass, $email, 0]);
                $sucssesMsg = "Your account has been created successfully!";
            }

        }
    }
}
?>

<div class="container login-page">
    <h1>
        <span class="selected" data-class="login">Login</span> |
        <span data-class="signup">Sign Up</span>
    </h1>

    <!-- Login Form -->
    <form class="login active" method="POST" action="">
        <div class="input-container">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-container">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" name="login">Login</button>
    </form>

    <!-- Sign Up Form -->
    <form class="signup" method="POST" action="">
        <div class="input-container">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-container">
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="input-container">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <div class="input-container">
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        </div>
        <button type="submit" name="signup">Sign Up</button>
    </form>

    <!-- عرض الأخطاء -->
    <div class ="mt-2">
        <?php
        if (!empty($FormErrors)) {
            foreach ($FormErrors as $error) {
                echo '<div class="alert alert-danger">' . htmlspecialchars($error) . '</div>';
            }
        }
        if(isset($sucssesMsg)) {
            echo "<div class='alert alert-success'>" . htmlspecialchars($sucssesMsg) . "</div>";
        }
        ?>
    </div>
</div>

<?php include $tpl . 'footer.php';ob_end_flush();
 ?>
