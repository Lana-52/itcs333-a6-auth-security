<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';

session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? null;

    if (!csrf_validate($token)) {
        $error = 'Invalid CSRF token';
    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Please fill in all fields';
        } else {

            if (user_create($username, $password)) {
                header('Location: login.php', true, 302);
                exit;
            } else {
                $error = 'Username already exists';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>
</head>
<body>

    <h1>Register</h1>

    <?php if ($error !== ''): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post" action="register.php">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars(csrf_token()); ?>">

        <label>
            Username
            <input name="username" required>
        </label>

        <br>

        <label>
            Password
            <input type="password" name="password" required>
        </label>

        <br>

        <button type="submit">Register</button>

    </form>

</body>
</html>
