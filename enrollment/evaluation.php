<?php
require_once __DIR__ . '/../includes/functions.php';

$term = currentTerm();
$pdo = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int) $_POST['student_id'];
    $status = $_POST['status'];
    $evaluatedBy = trim($_POST['evaluated_by'] ?? '') ?: null;
    $existing = getEnrollmentRecord('evaluation', $studentId, $term);

    if ($existing) {
        $stmt = $pdo->prepare('UPDATE evaluation SET status=?, evaluated_by=?, evaluation_date=NOW() WHERE evaluation_id=?');
        $stmt->execute([$status, $evaluatedBy, $existing['evaluation_id']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO evaluation (student_id, term, evaluated_by, evaluation_date, status) VALUES (?, ?, ?, NOW(), ?)');
        $stmt->execute([$studentId, $term, $evaluatedBy, $status]);
    }

    flash('success', 'Evaluation record saved.');
    redirect(APP_ROOT . 'enrollment/evaluation.php');
}

$pageTitle = 'Evaluation';
require_once __DIR__ . '/../includes/header.php';

$students = getAllStudents();
$records = [];
$stmt = $pdo->prepare('SELECT e.*, s.student_number, s.first_name, s.last_name, s.program FROM evaluation e JOIN student s ON e.student_id = s.student_id WHERE e.term = ? ORDER BY e.evaluation_date DESC');
$stmt->execute([$term]);
$evaluations = $stmt->fetchAll();
$evalMap = [];
foreach ($evaluations as $ev) {
    $evalMap[$ev['student_id']] = $ev;
}

$selectedStudent = (int) ($_GET['student_id'] ?? 0);
?>

<div class="page-header">
    <div>
        <h1>Evaluation</h1>
        <p>Step 1: Academic evaluation and approval for <?= e($term) ?></p>
    </div>
</div>

<div class="card">
    <h2 class="card-title">Process Evaluation</h2>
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
                <label for="evaluated_by">Evaluated By</label>
                <input type="text" id="evaluated_by" name="evaluated_by" placeholder="Faculty / Adviser name">
            </div>
            <div class="form-group">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="For Revision">For Revision</option>
                </select>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Evaluation</button>
        </div>
    </form>
</div>

<div class="card">
    <h2 class="card-title">Evaluation Records — <?= e($term) ?></h2>
    <?php if (empty($evaluations)): ?>
        <div class="empty-state"><p>No evaluation records for this term yet.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Program</th>
                        <th>Evaluated By</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($evaluations as $ev): ?>
                    <tr>
                        <td>
                            <strong><?= e($ev['student_number']) ?></strong><br>
                            <small><?= e(fullName($ev)) ?></small>
                        </td>
                        <td><?= e($ev['program']) ?></td>
                        <td><?= e($ev['evaluated_by'] ?? '—') ?></td>
                        <td><?= e($ev['evaluation_date'] ? date('M d, Y', strtotime($ev['evaluation_date'])) : '—') ?></td>
                        <td><span class="badge <?= statusBadgeClass($ev['status']) ?>"><?= e($ev['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
