<?php
$pageTitle = 'Enrollment Status';
require_once __DIR__ . '/../includes/header.php';

$term = currentTerm();
$pdo = getConnection();
$filterStudent = (int) ($_GET['student_id'] ?? 0);

$sql = 'SELECT s.* FROM student s';
$params = [];

if ($filterStudent) {
    $sql .= ' WHERE s.student_id = ?';
    $params[] = $filterStudent;
}

$sql .= ' ORDER BY s.last_name, s.first_name';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
$allStudents = getAllStudents();
?>

<div class="page-header">
    <div>
        <h1>Enrollment Status</h1>
        <p>Track complete enrollment progress for <?= e($term) ?></p>
    </div>
</div>

<div class="card">
    <form method="get" class="search-bar">
        <select name="student_id" onchange="this.form.submit()">
            <option value="">All Students</option>
            <?php foreach ($allStudents as $s): ?>
                <option value="<?= $s['student_id'] ?>" <?= $filterStudent === (int)$s['student_id'] ? 'selected' : '' ?>>
                    <?= e($s['student_number'] . ' - ' . fullName($s)) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($filterStudent): ?>
            <a href="<?= e($appRoot) ?>enrollment/status.php" class="btn btn-secondary">Show All</a>
        <?php endif; ?>
    </form>

    <?php if (empty($students)): ?>
        <div class="empty-state"><p>No students found.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Program</th>
                        <th>Evaluation</th>
                        <th>Accounting</th>
                        <th>Clearance</th>
                        <th>Registrar</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $s):
                        $enr = getStudentEnrollmentStatus($s['student_id'], $term);
                    ?>
                    <tr>
                        <td>
                            <strong><?= e($s['student_number']) ?></strong><br>
                            <small><?= e(fullName($s)) ?></small>
                        </td>
                        <td><?= e($s['program']) ?></td>
                        <td>
                            <span class="badge <?= statusBadgeClass($enr['evaluation']['status'] ?? 'Pending') ?>">
                                <?= e($enr['evaluation']['status'] ?? 'Not Started') ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?= statusBadgeClass($enr['accounting']['payment_status'] ?? 'Unpaid') ?>">
                                <?= e($enr['accounting']['payment_status'] ?? 'Not Started') ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?= statusBadgeClass($enr['clearance']['overall_status'] ?? 'Pending') ?>">
                                <?= e($enr['clearance']['overall_status'] ?? 'Not Started') ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?= statusBadgeClass($enr['registrar']['final_status'] ?? 'Pending') ?>">
                                <?= e($enr['registrar']['final_status'] ?? 'Not Started') ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= e($appRoot) ?>students/view.php?id=<?= $s['student_id'] ?>" class="btn btn-secondary btn-sm">Profile</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
