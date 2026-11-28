<?php

session_start();

require_once "config/database.php";

// Authentication
if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;

}

// Fetch users
$stmt = $conn->prepare(
    "SELECT id, name, email, created_at
     FROM users
     ORDER BY id DESC"
);

$stmt->execute();

$users = $stmt->fetchAll();

require_once "includes/header.php";

?>

<div class="container">

    <div class="dashboard-header">

        <div>

            <h2>Dashboard</h2>

            <p>
                Welcome,
                <?= htmlspecialchars($_SESSION['name']) ?>!
            </p>

        </div>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>

    </div>

    <div class="table-card">

        <h3 style="margin-bottom:20px;">
            Registered Users
        </h3>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Created At</th>
                </tr>

            </thead>

            <tbody>

                <?php if (count($users) > 0): ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($user['id']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['created_at']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">No users found.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once "includes/footer.php"; ?>