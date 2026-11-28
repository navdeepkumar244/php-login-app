<?php

session_start();

require_once "config/database.php";

$errors = [];

$name = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Name validation
    if ($name === '') {

        $errors['name'] = "Name is required.";

    } elseif (strlen($name) > 100) {

        $errors['name'] = "Name cannot exceed 100 characters.";

    }

    // Email validation
    if ($email === '') {

        $errors['email'] = "Email is required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors['email'] = "Enter a valid email address.";

    }

    // Password validation
    if ($password === '') {

        $errors['password'] = "Password is required.";

    } elseif (strlen($password) < 8) {

        $errors['password'] = "Password must be at least 8 characters.";

    }

    // Duplicate email check
    if (!isset($errors['email'])) {

        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);

        if ($stmt->fetch()) {

            $errors['email'] = "Email already registered.";

        }
    }

    // Save user
    if (empty($errors)) {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $email,
                $hashedPassword
            ]);

            $_SESSION['success'] =
                "Registration successful. Please login.";

            header("Location: login.php");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $errors['email'] = "Email already registered.";
            } else {
                error_log($e->getMessage());
                $errors['general'] = "Registration failed. Try again.";
            }

        }
    }
}

require_once "includes/header.php";

?>

<div class="auth-card">

    <h2>Create Account</h2>

    <p class="subtitle">Register to get started</p>

    <?php if (isset($errors['general'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($errors['general']) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">

            <label>Full Name</label>

            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($name) ?>"
                class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                placeholder="Enter your name"
            >

            <?php if (isset($errors['name'])): ?>
                <span class="error-message">
                    <?= htmlspecialchars($errors['name']) ?>
                </span>
            <?php endif; ?>

        </div>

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
                placeholder="Minimum 8 characters"
            >

            <?php if (isset($errors['password'])): ?>
                <span class="error-message">
                    <?= htmlspecialchars($errors['password']) ?>
                </span>
            <?php endif; ?>

        </div>

        <button type="submit" class="btn">
            Register
        </button>

    </form>

    <p class="auth-link">
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

<?php require_once "includes/footer.php"; ?>