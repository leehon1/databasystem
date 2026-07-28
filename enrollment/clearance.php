<?php
require_once __DIR__ . '/../includes/functions.php';

$term = currentTerm();
$pdo = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int) $_POST['student_id'];
    $library = $_POST['library_status'];
    $department = $_POST['department_status'];
    $registrar = $_POST['registrar_status'];
    $existing = getEnrollmentRecord('clearance', $studentId, $term);

    if ($existing) {
        $stmt = $pdo->prepare('UPDATE clearance SET library_status=?, department_status=?, registrar_status=? WHERE clearance_id=?');
        $stmt->execute([$library, $department, $registrar, $existing['clearance_id']]);
        updateClearanceOverall($existing['clearance_id']);
    } else {
        $stmt = $pdo->prepare('INSERT INTO clearance (student_id, term, library_status, department_status, registrar_status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$studentId, $term, $library, $department, $registrar]);
        updateClearanceOverall((int) $pdo->lastInsertId());
    }

    flash('success', 'Clearance record saved.');
    redirect(APP_ROOT . 'enrollment/clearance.php');
}

$pageTitle = 'Clearance';
require_once __DIR__ . '/../includes/header.php';

$students = getAllStudents();
$stmt = $pdo->prepare('SELECT c.*, s.student_number, s.first_name, s.last_name, s.program FROM clearance c JOIN student s ON c.student_id = s.student_id WHERE c.term = ? ORDER BY c.clearance_id DESC');
$stmt->execute([$term]);
$records = $stmt->fetchAll();
$selectedStudent = (int) ($_GET['student_id'] ?? 0);
$existingRecord = $selectedStudent ? getEnrollmentRecord('clearance', $selectedStudent, $term) : null;
$statusOptions = ['Pending', 'Cleared', 'Blocked'];
?>

<div class="page-header">
    <div>
        <h1>Clearance</h1>
        <p>Step 3: Library, department, and registrar clearance for <?= e($term) ?></p>
    </div>
</div>

<div class="card">
    <h2 class="card-title">Update Clearance</h2>
    <form method="post">
        <div class="form-grid">
            <div class="form-group">
                <label for="student_id">Student *</label>
                <select id="student_id" name="student_id" required>
                    <option value="">-- Select Student --</option>
                    <?php foreach ($students as $s): ?>
                        <option value="<?= $s['student_id'] ?>" <?= $selectedStudent === (int)$s['student_id'] ? 'selected' : '' ?>>
                            <?= e($s['student_number'] . ' - ' . fullName($s)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="library_status">Library</label>
                <select id="library_status" name="library_status">
                    <?php foreach ($statusOptions as $opt): ?>
                        <option value="<?= $opt ?>" <?= ($existingRecord['library_status'] ?? 'Pending') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="department_status">Department</label>
                <select id="department_status" name="department_status">
                    <?php foreach ($statusOptions as $opt): ?>
                        <option value="<?= $opt ?>" <?= ($existingRecord['department_status'] ?? 'Pending') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="registrar_status">Registrar Office</label>
                <select id="registrar_status" name="registrar_status">
                    <?php foreach ($statusOptions as $opt): ?>
                        <option value="<?= $opt ?>" <?= ($existingRecord['registrar_status'] ?? 'Pending') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Clearance</button>
        </div>
    </form>
</div>

<div class="card">
    <h2 class="card-title">Clearance Records — <?= e($term) ?></h2>
    <?php if (empty($records)): ?>
        <div class="empty-state"><p>No clearance records for this term yet.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Library</th>
                        <th>Department</th>
                        <th>Registrar</th>
                        <th>Overall</th>
                        <th>Completed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $r): ?>
                    <tr>
                        <td>
                            <strong><?= e($r['student_number']) ?></strong><br>
                            <small><?= e(fullName($r)) ?></small>
                        </td>
                        <td><span class="badge <?= statusBadgeClass($r['library_status']) ?>"><?= e($r['library_status']) ?></span></td>
                        <td><span class="badge <?= statusBadgeClass($r['department_status']) ?>"><?= e($r['department_status']) ?></span></td>
                        <td><span class="badge <?= statusBadgeClass($r['registrar_status']) ?>"><?= e($r['registrar_status']) ?></span></td>
                        <td><span class="badge <?= statusBadgeClass($r['overall_status']) ?>"><?= e($r['overall_status']) ?></span></td>
                        <td><?= e($r['date_completed'] ? date('M d, Y', strtotime($r['date_completed'])) : '—') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
