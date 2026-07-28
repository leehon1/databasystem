<?php
require_once __DIR__ . '/../includes/functions.php';

$term = currentTerm();
$pdo = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int) $_POST['student_id'];
    $totalFees = (float) $_POST['total_fees'];
    $amountPaid = (float) $_POST['amount_paid'];
    $paymentStatus = $amountPaid >= $totalFees && $totalFees > 0 ? 'Fully Paid' : 'Unpaid';
    $existing = getEnrollmentRecord('accounting', $studentId, $term);

    if ($existing) {
        $stmt = $pdo->prepare('UPDATE accounting SET total_fees=?, amount_paid=?, payment_status=?, last_payment_date=NOW() WHERE accounting_id=?');
        $stmt->execute([$totalFees, $amountPaid, $paymentStatus, $existing['accounting_id']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO accounting (student_id, term, total_fees, amount_paid, payment_status, last_payment_date) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$studentId, $term, $totalFees, $amountPaid, $paymentStatus]);
    }

    flash('success', 'Accounting record saved.');
    redirect(APP_ROOT . 'enrollment/accounting.php');
}

$pageTitle = 'Accounting';
require_once __DIR__ . '/../includes/header.php';

$students = getAllStudents();
$stmt = $pdo->prepare('SELECT a.*, s.student_number, s.first_name, s.last_name, s.program FROM accounting a JOIN student s ON a.student_id = s.student_id WHERE a.term = ? ORDER BY a.last_payment_date DESC');
$stmt->execute([$term]);
$records = $stmt->fetchAll();
$selectedStudent = (int) ($_GET['student_id'] ?? 0);
$existingRecord = $selectedStudent ? getEnrollmentRecord('accounting', $selectedStudent, $term) : null;
?>

<div class="page-header">
    <div>
        <h1>Accounting</h1>
        <p>Step 2: Fee assessment and payment for <?= e($term) ?></p>
    </div>
</div>

<div class="card">
    <h2 class="card-title">Record Payment</h2>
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
                <label for="total_fees">Total Fees (PHP) *</label>
                <input type="number" id="total_fees" name="total_fees" step="0.01" min="0" required value="<?= e($existingRecord['total_fees'] ?? '25000.00') ?>">
            </div>
            <div class="form-group">
                <label for="amount_paid">Amount Paid (PHP) *</label>
                <input type="number" id="amount_paid" name="amount_paid" step="0.01" min="0" required value="<?= e($existingRecord['amount_paid'] ?? '0.00') ?>">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Payment</button>
        </div>
    </form>
</div>

<div class="card">
    <h2 class="card-title">Payment Records — <?= e($term) ?></h2>
    <?php if (empty($records)): ?>
        <div class="empty-state"><p>No payment records for this term yet.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Program</th>
                        <th>Total Fees</th>
                        <th>Amount Paid</th>
                        <th>Balance</th>
                        <th>Last Payment</th>
                        <th>Status</th>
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
                        <td>₱<?= number_format((float)$r['total_fees'], 2) ?></td>
                        <td>₱<?= number_format((float)$r['amount_paid'], 2) ?></td>
                        <td>₱<?= number_format(max(0, (float)$r['total_fees'] - (float)$r['amount_paid']), 2) ?></td>
                        <td><?= e($r['last_payment_date'] ? date('M d, Y', strtotime($r['last_payment_date'])) : '—') ?></td>
                        <td><span class="badge <?= statusBadgeClass($r['payment_status']) ?>"><?= e($r['payment_status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
