<?php
require 'session.php';
require 'db.php';

$error = '';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // CSRF validation
        if (
            !isset($_POST['csrf_token']) ||
            $_POST['csrf_token'] !== $_SESSION['csrf_token']
        ) {
            die('Invalid request');
        }

        $email = $_POST['email'];
        $password = $_POST['password'];

        // Check empty fields
        if (empty($email) || empty($password)) {
            $error = "Invalid email or password";
        } else {

            // Prepared statement
            $sql = "SELECT * FROM users WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {

                // Regenerate session ID
                session_regenerate_id(true);

                // Store only user ID
                $_SESSION['user_id'] = $user['id'];

                header('Location: dashboard.php');

                exit;

            } else {
                // Generic error message
                $error = "Invalid email or password";
            }
        }
    }

} catch (Exception $e) {
    $error = "Something went wrong.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

    <label>Email:</label><br>
    <input type="text" name="email"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>

<br>
<a href="signup.php">Go to Signup</a>

</body>
</html>
