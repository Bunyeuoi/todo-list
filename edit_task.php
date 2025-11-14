<?php
session_start();

require_once __DIR__ . '/functions.php';
requireLogin();

global $pdo;

$userId = $_SESSION['user_id'];
$errors = [];
$task   = null;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
}

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id AND user_id = :user_id LIMIT 1");
$stmt->execute([
    ':id'      => $id,
    ':user_id' => $userId,
]);
$task = $stmt->fetch();

if (!$task) {

    redirect('dashboard.php');
}

$title       = $task['title'];
$description = $task['description'];
$due_date    = $task['due_date'];
$status      = $task['status'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $due_date    = trim($_POST['due_date'] ?? '');
    $status      = trim($_POST['status'] ?? '');

    if ($title === '') {
        $errors[] = 'Tiêu đề không được để trống.';
    }

    if ($due_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $due_date)) {
        $errors[] = 'Định dạng ngày hết hạn không hợp lệ (YYYY-MM-DD).';
    }

    $statusOptions = array_keys(getStatusOptions());
    if (!in_array($status, $statusOptions, true)) {
        $errors[] = 'Trạng thái không hợp lệ.';
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            UPDATE tasks
            SET title = :title,
                description = :description,
                due_date = :due_date,
                status = :status
            WHERE id = :id AND user_id = :user_id
        ");

        $stmt->execute([
            ':title'       => $title,
            ':description' => $description !== '' ? $description : null,
            ':due_date'    => $due_date !== '' ? $due_date : null,
            ':status'      => $status,
            ':id'          => $id,
            ':user_id'     => $userId,
        ]);

        redirect('dashboard.php');
    }
}

require_once __DIR__ . '/header.php';
?>

<h2>Chỉnh sửa công việc</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="edit_task.php" class="mt-3">
    <input type="hidden" name="id" value="<?php echo (int)$id; ?>">

    <div class="mb-3">
        <label for="title" class="form-label">Tiêu đề *</label>
        <input type="text" name="title" id="title" class="form-control"
               value="<?php echo e($title); ?>" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
        <textarea name="description" id="description" rows="4"
                  class="form-control"><?php echo e($description); ?></textarea>
    </div>

    <div class="mb-3">
        <label for="due_date" class="form-label">Ngày hết hạn (YYYY-MM-DD, tùy chọn)</label>
        <input type="date" name="due_date" id="due_date" class="form-control"
               value="<?php echo e($due_date); ?>">
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Trạng thái</label>
        <select name="status" id="status" class="form-select">
            <?php foreach (getStatusOptions() as $key => $label): ?>
                <option value="<?php echo e($key); ?>"
                    <?php echo $status === $key ? 'selected' : ''; ?>>
                    <?php echo e($label); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="dashboard.php" class="btn btn-secondary">Hủy</a>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
