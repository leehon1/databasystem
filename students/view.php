<?php
$pageTitle = 'Student Profile';
require_once __DIR__ . '/../includes/header.php';

$id = (int) ($_GET['id'] ?? 0);
$student = getStudent($id);

if (!$student) {
    flash('error', 'Student not found.');
    redirect(APP_ROOT . 'students/index.php');
}

$term = currentTerm();
$enrollment = getStudentEnrollmentStatus($id, $term);
?>

<div class="page-header">
    <div>
        <h1><?= e(fullName($student)) ?></h1>
        <p><?= e($student['student_number']) ?> &middot; <?= e($student['program']) ?></p>
    </div>
    <div class="actions-cell">
        <a href="<?= e($appRoot) ?>students/edit.php?id=<?= $id ?>" class="btn btn-secondary">Edit</a>
        <a href="<?= e($appRoot) ?>enrollment/status.php?student_id=<?= $id ?>" class="btn btn-primary">Enrollment Status</a>
    </div>
</div>

<div class="card">
    <h2 class="card-title">Personal Information</h2>
    <div class="detail-grid">
        <div class="detail-item"><label>Student Number</label><span><?= e($student['student_number']) ?></span></div>
        <div class="detail-item"><label>Student Type</label><span><?= e($student['student_status']) ?></span></div>
        <div class="detail-item"><label>Birth Date</label><span><?= e($student['birth_date'] ?? '—') ?></span></div>
        <div class="detail-item"><label>Sex</label><span><?= e($student['sex'] ?? '—') ?></span></div>
        <div class="detail-item"><label>Contact</label><span><?= e($student['contact_number'] ?? '—') ?></span></div>
        <div class="detail-item"><label>Email</label><span><?= e($student['email'] ?? '—') ?></span></div>
        <div class="detail-item"><label>Program</label><span><?= e($student['program'] ?? '—') ?></span></div>
        <div class="detail-item"><label>Year Level</label><span><?= e($student['year_level']) ?></span></div>
        <div class="detail-item full-width" style="grid-column: 1/-1;"><label>Address</label><span><?= e($student['address'] ?? '—') ?></span></div>
    </div>
</div>

<div class="card">
    <h2 class="card-title">Enrollment Progress — <?= e($term) ?></h2>
    <div class="progress-track">
        <?php
        $steps = [
            ['label' => 'Evaluation', 'status' => $enrollment['evaluation']['status'] ?? 'Not Started', 'done' => ($enrollment['evaluation']['status'] ?? '') === 'Approved'],
            ['label' => 'Accounting', 'status' => $enrollment['accounting']['payment_status'] ?? 'Not Started', 'done' => ($enrollment['accounting']['payment_status'] ?? '') === 'Fully Paid'],
            ['label' => 'Clearance', 'status' => $enrollment['clearance']['overall_status'] ?? 'Not Started', 'done' => ($enrollment['clearance']['overall_status'] ?? '') === 'Cleared'],
            ['label' => 'Registrar', 'status' => $enrollment['registrar']['final_status'] ?? 'Not Started', 'done' => ($enrollment['registrar']['final_status'] ?? '') === 'Officially Enrolled'],
        ];
        foreach ($steps as $i => $step):
            $class = $step['done'] ? 'done' : ($step['status'] !== 'Not Started' ? 'active' : '');
        ?>
        <div class="progress-step <?= $class ?>">
            <div class="dot"><?= $step['done'] ? '&#10003;' : ($i + 1) ?></div>
            <span><?= e($step['label']) ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="actions-cell">
        <a href="<?= e($appRoot) ?>enrollment/evaluation.php?student_id=<?= $id ?>" class="btn btn-secondary btn-sm">Evaluation</a>
        <a href="<?= e($appRoot) ?>enrollment/accounting.php?student_id=<?= $id ?>" class="btn btn-secondary btn-sm">Accounting</a>
        <a href="<?= e($appRoot) ?>enrollment/clearance.php?student_id=<?= $id ?>" class="btn btn-secondary btn-sm">Clearance</a>
        <a href="<?= e($appRoot) ?>enrollment/registrar.php?student_id=<?= $id ?>" class="btn btn-secondary btn-sm">Registrar</a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
