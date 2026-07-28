<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';

$stats = getDashboardStats();
$recentStudents = getAllStudents();
$recentStudents = array_slice($recentStudents, 0, 5);
?>

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>Overview of enrollment activities for <?= e($stats['term']) ?></p>
    </div>
    <a href="<?= e($appRoot) ?>students/create.php" class="btn btn-primary">+ Add Student</a>
</div>

<div class="stats-grid">
    <div class="stat-card primary">
        <div class="stat-label">Total Students</div>
        <div class="stat-value"><?= $stats['total_students'] ?></div>
    </div>
    <div class="stat-card warning">
        <div class="stat-label">Pending Evaluation</div>
        <div class="stat-value"><?= $stats['pending_evaluation'] ?></div>
    </div>
    <div class="stat-card warning">
        <div class="stat-label">Pending Payment</div>
        <div class="stat-value"><?= $stats['pending_payment'] ?></div>
    </div>
    <div class="stat-card warning">
        <div class="stat-label">Pending Clearance</div>
        <div class="stat-value"><?= $stats['pending_clearance'] ?></div>
    </div>
    <div class="stat-card success">
        <div class="stat-label">Officially Enrolled</div>
        <div class="stat-value"><?= $stats['officially_enrolled'] ?></div>
    </div>
</div>

<div class="card">
    <h2 class="card-title">Enrollment Workflow</h2>
    <div class="workflow-steps">
        <a href="<?= e($appRoot) ?>enrollment/evaluation.php" class="workflow-step">
            <div class="step-num">1</div>
            <h3>Evaluation</h3>
            <p>Academic review & approval</p>
        </a>
        <a href="<?= e($appRoot) ?>enrollment/accounting.php" class="workflow-step">
            <div class="step-num">2</div>
            <h3>Accounting</h3>
            <p>Fee assessment & payment</p>
        </a>
        <a href="<?= e($appRoot) ?>enrollment/clearance.php" class="workflow-step">
            <div class="step-num">3</div>
            <h3>Clearance</h3>
            <p>Library, dept. & registrar</p>
        </a>
        <a href="<?= e($appRoot) ?>enrollment/registrar.php" class="workflow-step">
            <div class="step-num">4</div>
            <h3>Registrar</h3>
            <p>Final enrollment status</p>
        </a>
    </div>
</div>

<div class="card">
    <div class="page-header" style="margin-bottom: 16px;">
        <h2 class="card-title" style="margin: 0;">Recent Students</h2>
        <a href="<?= e($appRoot) ?>students/index.php" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <?php if (empty($recentStudents)): ?>
        <div class="empty-state">
            <p>No students registered yet.</p>
            <a href="<?= e($appRoot) ?>students/create.php" class="btn btn-primary">Add First Student</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student No.</th>
                        <th>Name</th>
                        <th>Program</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentStudents as $s): ?>
                    <tr>
                        <td><?= e($s['student_number']) ?></td>
                        <td><?= e(fullName($s)) ?></td>
                        <td><?= e($s['program']) ?></td>
                        <td><?= e($s['year_level']) ?></td>
                        <td><span class="badge badge-neutral"><?= e($s['student_status']) ?></span></td>
                        <td class="actions-cell">
                            <a href="<?= e($appRoot) ?>students/view.php?id=<?= $s['student_id'] ?>" class="btn btn-secondary btn-sm">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
