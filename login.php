<?php include 'includes/header.php'; ?>
<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (login($email, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid email or Password';
    }
}
?>
<section class="login">
    <div class="login-form">
        <form action="" method="POST">
            <div class="login-header">
                <h2>E-Link</h2>
                <p>Sign in</p>
            </div>
            <?php if ($error): ?>
                <p class="login-error"><?= $error ?></p>
            <?php endif ?>
            <div class="login-field">
                <label for="email">Email</label>
                <input type="text" id="email" placeholder="Enter email" name="email">
            </div>
            <div class="login-field">
                <label for="password">Password</label>
                <input type="password" id="password" placeholder="Enter password" name="password">
            </div>
            <div class="login-field">
                <button type="submit">Login</button>
            </div>
            <div class="login-footer">
                <p>Don't have an account?</p><a href="register.php">Sign up</a>
            </div>
        </form>
    </div>
</section>
<?php include 'includes/footer.php'; ?>