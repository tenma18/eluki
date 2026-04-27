<?php
require_once 'config.php';
if (isLoggedIn()) {
    header('Location: profile.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        header('Location: profile.php');
        exit;
    } else {
        $error = 'Неверное имя пользователя/email или пароль';
    }
}

$page_title = 'Вход';
include 'header.php';
?>

<h2 class="section-title">⟡ Вход в хранилище ⟡</h2>
<div class="form-card">
    <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label for="login">Имя пользователя или Email:</label>
            <input type="text" id="login" name="login" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="submit-btn">Войти ⛧</button>
    </form>
    <p style="margin-top:20px">Нет аккаунта? <a href="register.php" style="color:#b8860b">Регистрация</a></p>
</div>

<?php include 'footer.php'; ?>