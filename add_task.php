<?php
session_start();

require_once __DIR__ . '/functions.php';
requireLogin();

global $pdo;

$title = '';
$description = '';
$due_date = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $due_date    = trim($_POST['due_date'] ?? '');

    if ($title === '') {
        $errors[] = 'Tiêu đề công việc không được để trống.';
    }


    if ($due_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $due_date)) {
        $errors[] = 'Định dạng ngày hết hạn không hợp lệ (YYYY-MM-DD).';
    }

    if (empty($errors)) {
        
        $stmt = $pdo->prepare("
            INSERT INTO tasks (user_id, title, description, due_date, status)
            VALUES (:user_id, :title, :description, :due_date, 'pending')
        ");

        $stmt->execute([
            ':user_id'     => $_SESSION['user_id'],
            ':title'       => $title,
            ':description' => $description !== '' ? $description : null,
            ':due_date'    => $due_date !== '' ? $due_date : null,
        ]);

        redirect('dashboard.php');
    }
}

require_once __DIR__ . '/header.php';
?>

<h2>Thêm công việc mới</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="add_task.php" class="mt-3">
    <div class="mb-3">
        <label for="title" class="form-label">Tiêu đề *</label>
        <input type="text" name="title" id="title" class="form-control"
               value="<?php echo e($title); ?>" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Mô tả (tùy chọn)</label>
        <textarea name="description" id="description" rows="4"
                  class="form-control"><?php echo e($description); ?></textarea>
    </div>

    <div class="mb-3">
        <label for="due_date" class="form-label">Ngày hết hạn (YYYY-MM-DD, tùy chọn)</label>
        <input type="date" name="due_date" id="due_date" class="form-control"
               value="<?php echo e($due_date); ?>">
    </div>

    <button type="submit" class="btn btn-primary">Lưu</button>
    <a href="dashboard.php" class="btn btn-secondary">Hủy</a>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
