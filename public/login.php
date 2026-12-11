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

        $user = user_find($username);

        if ($user && password_verify($password, $user['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];

            header('Location: dashboard.php', true, 302);
            exit;

        } else {
            $error = 'Invalid username or password';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>

    <h1>Login</h1>

    <?php if ($error !== ''): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">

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

        <button type="submit">Login</button>

    </form>

</body>
</html>
