<?php
$pageTitle = 'Students';
require_once __DIR__ . '/../includes/header.php';

$search = trim($_GET['search'] ?? '');
$students = getAllStudents($search);
?>

<div class="page-header">
    <div>
        <h1>Students</h1>
        <p>Manage student records and profiles</p>
    </div>
    <a href="<?= e($appRoot) ?>students/create.php" class="btn btn-primary">+ Add Student</a>
</div>

<div class="card">
    <form method="get" class="search-bar">
        <input type="text" name="search" placeholder="Search by name, number, or program..." value="<?= e($search) ?>">
        <button type="submit" class="btn btn-secondary">Search</button>
        <?php if ($search): ?>
            <a href="<?= e($appRoot) ?>students/index.php" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (empty($students)): ?>
        <div class="empty-state">
            <p><?= $search ? 'No students match your search.' : 'No students registered yet.' ?></p>
            <?php if (!$search): ?>
                <a href="<?= e($appRoot) ?>students/create.php" class="btn btn-primary">Add Student</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student No.</th>
                        <th>Name</th>
                        <th>Program</th>
                        <th>Year Level</th>
                        <th>Type</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><strong><?= e($s['student_number']) ?></strong></td>
                        <td><?= e(fullName($s)) ?></td>
                        <td><?= e($s['program']) ?></td>
                        <td><?= e($s['year_level']) ?></td>
                        <td><span class="badge badge-neutral"><?= e($s['student_status']) ?></span></td>
                        <td><?= e($s['contact_number']) ?></td>
                        <td class="actions-cell">
                            <a href="<?= e($appRoot) ?>students/view.php?id=<?= $s['student_id'] ?>" class="btn btn-secondary btn-sm">View</a>
                            <a href="<?= e($appRoot) ?>students/edit.php?id=<?= $s['student_id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                            <a href="<?= e($appRoot) ?>students/delete.php?id=<?= $s['student_id'] ?>" class="btn btn-danger btn-sm" data-confirm="Delete this student and all enrollment records?">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
