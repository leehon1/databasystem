<?php
require_once __DIR__ . '/../includes/functions.php';

$term = currentTerm();
$pdo = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int) $_POST['student_id'];
    $finalStatus = $_POST['final_status'];
    $registeredBy = trim($_POST['registered_by'] ?? '') ?: null;
    $existing = getEnrollmentRecord('registrar', $studentId, $term);

    if ($existing) {
        $stmt = $pdo->prepare('UPDATE registrar SET final_status=?, registered_by=?, date_registered=NOW() WHERE registrar_id=?');
        $stmt->execute([$finalStatus, $registeredBy, $existing['registrar_id']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO registrar (student_id, term, registered_by, date_registered, final_status) VALUES (?, ?, ?, NOW(), ?)');
        $stmt->execute([$studentId, $term, $registeredBy, $finalStatus]);
    }

    flash('success', 'Registrar record saved.');
    redirect(APP_ROOT . 'enrollment/registrar.php');
}

$pageTitle = 'Registrar';
require_once __DIR__ . '/../includes/header.php';

$students = getAllStudents();
$stmt = $pdo->prepare('SELECT r.*, s.student_number, s.first_name, s.last_name, s.program FROM registrar r JOIN student s ON r.student_id = s.student_id WHERE r.term = ? ORDER BY r.date_registered DESC');
$stmt->execute([$term]);
$records = $stmt->fetchAll();
$selectedStudent = (int) ($_GET['student_id'] ?? 0);
$existingRecord = $selectedStudent ? getEnrollmentRecord('registrar', $selectedStudent, $term) : null;

function canEnroll(array $enrollment): bool
{
    return ($enrollment['evaluation']['status'] ?? '') === 'Approved'
        && ($enrollment['accounting']['payment_status'] ?? '') === 'Fully Paid'
        && ($enrollment['clearance']['overall_status'] ?? '') === 'Cleared';
}
?>

<div class="page-header">
    <div>
        <h1>Registrar</h1>
        <p>Step 4: Final enrollment confirmation for <?= e($term) ?></p>
    </div>
</div>

<div class="card">
    <h2 class="card-title">Finalize Enrollment</h2>
    <form method="post">
        <div class="form-grid">
            <div class="form-group">
                <label for="student_id">Student *</label>
                <select id="student_id" name="student_id" required onchange="location.href='?student_id='+this.value">
                    <option value="">-- Select Student --</option>
                    <?php foreach ($students as $s):
                        $enr = getStudentEnrollmentStatus($s['student_id'], $term);
                        $eligible = canEnroll($enr);
                    ?>
                        <option value="<?= $s['student_id'] ?>" <?= $selectedStudent === (int)$s['student_id'] ? 'selected' : '' ?>>
                            <?= e($s['student_number'] . ' - ' . fullName($s)) ?><?= $eligible ? ' ✓' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($selectedStudent):
                $enrollment = getStudentEnrollmentStatus($selectedStudent, $term);
                $eligible = canEnroll($enrollment);
            ?>
            <div class="form-group full-width">
                <label>Prerequisites Check</label>
                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="badge <?= statusBadgeClass($enrollment['evaluation']['status'] ?? 'Pending') ?>">
                            Evaluation: <?= e($enrollment['evaluation']['status'] ?? 'Not Started') ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="badge <?= statusBadgeClass($enrollment['accounting']['payment_status'] ?? 'Unpaid') ?>">
                            Payment: <?= e($enrollment['accounting']['payment_status'] ?? 'Not Started') ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="badge <?= statusBadgeClass($enrollment['clearance']['overall_status'] ?? 'Pending') ?>">
                            Clearance: <?= e($enrollment['clearance']['overall_status'] ?? 'Not Started') ?>
                        </span>
                    </div>
                </div>
                <?php if (!$eligible): ?>
                    <p style="color: var(--danger); font-size: 13px; margin-top: 8px;">Student has not completed all prerequisites. Enrollment may be denied.</p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <div class="form-group">
                <label for="registered_by">Registered By</label>
                <input type="text" id="registered_by" name="registered_by" placeholder="Registrar staff name" value="<?= e($existingRecord['registered_by'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="final_status">Final Status *</label>
                <select id="final_status" name="final_status" required>
                    <?php foreach (['Pending', 'Officially Enrolled', 'Denied'] as $opt): ?>
                        <option value="<?= $opt ?>" <?= ($existingRecord['final_status'] ?? 'Pending') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Registration</button>
        </div>
    </form>
</div>

<div class="card">
    <h2 class="card-title">Registration Records — <?= e($term) ?></h2>
    <?php if (empty($records)): ?>
        <div class="empty-state"><p>No registration records for this term yet.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Program</th>
                        <th>Registered By</th>
                        <th>Date</th>
                        <th>Final Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $r): ?>
                    <tr>
                        <td>
                            <strong><?= e($r['student_number']) ?></strong><br>
                            <small><?= e(fullName($r)) ?></small>
                        </td>
                        <td><?= e($r['program']) ?></td>
                        <td><?= e($r['registered_by'] ?? '—') ?></td>
                        <td><?= e($r['date_registered'] ? date('M d, Y', strtotime($r['date_registered'])) : '—') ?></td>
                        <td><span class="badge <?= statusBadgeClass($r['final_status']) ?>"><?= e($r['final_status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
