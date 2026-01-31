<?php
require_once __DIR__ . "/../includes/header.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    
    if (empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        // Check user credentials
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Simple password check (plain text for simplicity)
            if ($password == $user['password']) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                
                // Redirect to home page
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Email not found.";
        }
        $stmt->close();
    }
}
?>

<div class="auth-form">
    <div class="card">
        <h2>Login</h2>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" required>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        
        <p style="margin-top: 15px;">Don't have an account? <a href="signup.php">Sign up here</a></p>
        
        <hr style="margin: 20px 0;">
        <p><strong>Admin Login:</strong><br>
        Email: admin@admin.com<br>
        Password: admin123</p>
    </div>
</div>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
