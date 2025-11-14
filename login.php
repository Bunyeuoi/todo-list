<?php
session_start();

require_once __DIR__ . '/functions.php';


if (isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $pdo;

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Vui lòng nhập đầy đủ Username và Mật khẩu.';
    } else {
       
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

     
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];

            redirect('dashboard.php');
        } else {
            $errors[] = 'Sai username hoặc mật khẩu.';
        }
    }
}

require_once __DIR__ . '/header.php';
?>

<h2>Đăng nhập</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="login.php" class="mt-3">
    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" id="username" class="form-control"
               value="<?php echo e($username); ?>" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Mật khẩu</label>
        <input type="password" name="password" id="password" class="form-control"
               required>
    </div>

    <button type="submit" class="btn btn-primary">Đăng nhập</button>
    <a href="register.php" class="btn btn-link">Chưa có tài khoản? Đăng ký</a>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
