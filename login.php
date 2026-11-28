<?php

session_start();

require_once "config/database.php";

$errors = [];
$email = "";

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Email validation
    if ($email === '') {

        $errors['email'] = "Email is required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors['email'] = "Enter a valid email address.";

    }

    // Password validation
    if ($password === '') {

        $errors['password'] = "Password is required.";

    }

    // Authenticate
    if (empty($errors)) {

        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if ($user && password_verify(
            $password,
            $user['password']
        )) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];

            header("Location: index.php");
            exit;

        } else {

            $errors['login'] = "Invalid email or password.";

        }
    }
}

require_once "includes/header.php";

?>

<div class="auth-card">

    <h2>Welcome Back!</h2>

    <p class="subtitle">Login to your account</p>

    <?php if ($success): ?>

        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
        </div>

    <?php endif; ?>

    <?php if (isset($errors['login'])): ?>

        <div class="alert alert-error">
            <?= htmlspecialchars($errors['login']) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="form-group">

            <label>Email Address</label>

            <input
                type="text"
                name="email"
                value="<?= htmlspecialchars($email) ?>"
                class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                placeholder="Enter your email"
            >

            <?php if (isset($errors['email'])): ?>

                <span class="error-message">
                    <?= htmlspecialchars($errors['email']) ?>
                </span>

            <?php endif; ?>

        </div>

        <div class="form-group">

            <label>Password</label>

            <input
                type="password"
                name="password"
                class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                placeholder="Enter your password"
            >

            <?php if (isset($errors['password'])): ?>

                <span class="error-message">
                    <?= htmlspecialchars($errors['password']) ?>
                </span>

            <?php endif; ?>

        </div>

        <button type="submit" class="btn">
            Login
        </button>

    </form>

    <p class="auth-link">
        Don't have an account?
        <a href="register.php">Register new</a>
    </p>

</div>

<?php require_once "includes/footer.php"; ?>