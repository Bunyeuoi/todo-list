<?php
session_start();

require_once __DIR__ . '/functions.php';
requireLogin(); // bắt buộc đăng nhập

global $pdo;

$userId = $_SESSION['user_id'];


$statusFilter = $_GET['status'] ?? '';
$statusFilter = in_array($statusFilter, ['pending', 'in_progress', 'completed'], true)
    ? $statusFilter
    : '';


$query  = "SELECT * FROM tasks WHERE user_id = :user_id";
$params = [':user_id' => $userId];

if ($statusFilter !== '') {
    $query .= " AND status = :status";
    $params[':status'] = $statusFilter;
}


$query .= " ORDER BY 
    CASE WHEN due_date IS NULL THEN 1 ELSE 0 END,
    due_date ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$tasks = $stmt->fetchAll();

require_once __DIR__ . '/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Dashboard</h2>
    <a href="add_task.php" class="btn btn-success">+ Thêm công việc</a>
</div>

<form method="get" class="row g-3 mb-3">
    <div class="col-auto">
        <label for="status" class="col-form-label">Lọc theo trạng thái:</label>
    </div>
    <div class="col-auto">
        <select name="status" id="status" class="form-select">
            <option value="">Tất cả</option>
            <?php foreach (getStatusOptions() as $key => $label): ?>
                <option value="<?php echo e($key); ?>"
                    <?php echo $statusFilter === $key ? 'selected' : ''; ?>>
                    <?php echo e($label); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Lọc</button>
        <a href="dashboard.php" class="btn btn-secondary">Xóa lọc</a>
    </div>
</form>

<?php if (empty($tasks)): ?>
    <div class="alert alert-info">
        Hiện chưa có công việc nào. Hãy tạo công việc mới.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
            <tr>
                <th>#</th>
                <th>Tiêu đề</th>
                <th>Ngày hết hạn</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($tasks as $index => $task): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo e($task['title']); ?></td>
                    <td>
                        <?php echo $task['due_date']
                            ? e($task['due_date'])
                            : '<span class="text-muted">Không</span>'; ?>
                    </td>
                    <td>
                        <?php
                        $statusOptions = getStatusOptions();
                        $label = $statusOptions[$task['status']] ?? $task['status'];

                        // chọn màu badge theo trạng thái
                        $badgeClass = 'secondary';
                        if ($task['status'] === 'completed') {
                            $badgeClass = 'success';
                        } elseif ($task['status'] === 'in_progress') {
                            $badgeClass = 'warning text-dark';
                        }
                        ?>
                        <span class="badge bg-<?php echo $badgeClass; ?>">
                            <?php echo e($label); ?>
                        </span>
                    </td>
                    <td><?php echo e($task['created_at']); ?></td>
                    <td>
                        <a href="edit_task.php?id=<?php echo (int)$task['id']; ?>"
                           class="btn btn-sm btn-primary">Sửa</a>

                        <form action="delete_task.php" method="post" class="d-inline"
                              onsubmit="return confirm('Bạn chắc chắn muốn xóa công việc này?');">
                            <input type="hidden" name="id"
                                   value="<?php echo (int)$task['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
