<?php
session_start();

require_once __DIR__ . '/functions.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $pdo;

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

   
    if ($username === '') {
        $errors[] = 'Username không được để trống.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    }

    if ($password !== $confirm) {
        $errors[] = 'Mật khẩu xác nhận không khớp.';
    }

   
    if (empty($errors)) {

        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        if ($stmt->fetch()) {
            $errors[] = 'Username đã tồn tại, hãy chọn tên khác.';
        }


        if ($email !== '') {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch()) {
                $errors[] = 'Email đã được sử dụng.';
            }
        }
    }


    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT); // băm mật khẩu

        $stmt = $pdo->prepare("
            INSERT INTO users (username, password, email)
            VALUES (:username, :password, :email)
        ");
        $stmt->execute([
            ':username' => $username,
            ':password' => $hashedPassword,
            ':email'    => $email !== '' ? $email : null,
        ]);


        redirect('login.php');
    }
}

require_once __DIR__ . '/header.php';
?>

<h2>Đăng ký tài khoản</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="register.php" class="mt-3">
    <div class="mb-3">
        <label for="username" class="form-label">Username *</label>
        <input type="text" name="username" id="username" class="form-control"
               value="<?php echo e($username); ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email (tùy chọn)</label>
        <input type="email" name="email" id="email" class="form-control"
               value="<?php echo e($email); ?>">
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Mật khẩu *</label>
        <input type="password" name="password" id="password"
               class="form-control" required minlength="6">
    </div>

    <div class="mb-3">
        <label for="confirm_password" class="form-label">Xác nhận mật khẩu *</label>
        <input type="password" name="confirm_password" id="confirm_password"
               class="form-control" required minlength="6">
    </div>

    <button type="submit" class="btn btn-primary">Đăng ký</button>
    <a href="login.php" class="btn btn-link">Đã có tài khoản? Đăng nhập</a>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
