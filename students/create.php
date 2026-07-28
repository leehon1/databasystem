<?php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getConnection();

    $stmt = $pdo->prepare('INSERT INTO student (student_number, first_name, middle_name, last_name, birth_date, sex, contact_number, email, address, program, year_level, student_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

    try {
        $stmt->execute([
            trim($_POST['student_number']),
            trim($_POST['first_name']),
            trim($_POST['middle_name'] ?? '') ?: null,
            trim($_POST['last_name']),
            $_POST['birth_date'] ?: null,
            $_POST['sex'] ?: null,
            trim($_POST['contact_number'] ?? '') ?: null,
            trim($_POST['email'] ?? '') ?: null,
            trim($_POST['address'] ?? '') ?: null,
            trim($_POST['program'] ?? '') ?: null,
            (int) $_POST['year_level'],
            $_POST['student_status'],
        ]);

        flash('success', 'Student registered successfully.');
        redirect(APP_ROOT . 'students/index.php');
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            flash('error', 'Student number already exists.');
        } else {
            flash('error', 'Failed to save student. Please try again.');
        }
    }
}

$pageTitle = 'Add Student';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Add Student</h1>
        <p>Register a new student in the system</p>
    </div>
    <a href="<?= e($appRoot) ?>students/index.php" class="btn btn-secondary">Back to List</a>
</div>

<div class="card">
    <form method="post">
        <div class="form-grid">
            <div class="form-group">
                <label for="student_number">Student Number *</label>
                <input type="text" id="student_number" name="student_number" required placeholder="e.g. 2024-00001" value="<?= e($_POST['student_number'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="student_status">Student Type *</label>
                <select id="student_status" name="student_status" required>
                    <?php foreach (['New', 'Old', 'Transferee', 'Irregular', 'Returnee'] as $type): ?>
                        <option value="<?= $type ?>" <?= ($_POST['student_status'] ?? 'New') === $type ? 'selected' : '' ?>><?= $type ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" name="first_name" required value="<?= e($_POST['first_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="middle_name">Middle Name</label>
                <input type="text" id="middle_name" name="middle_name" value="<?= e($_POST['middle_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="last_name">Last Name *</label>
                <input type="text" id="last_name" name="last_name" required value="<?= e($_POST['last_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="birth_date">Birth Date</label>
                <input type="date" id="birth_date" name="birth_date" value="<?= e($_POST['birth_date'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="sex">Sex</label>
                <select id="sex" name="sex">
                    <option value="">-- Select --</option>
                    <option value="Male" <?= ($_POST['sex'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= ($_POST['sex'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label for="contact_number">Contact Number</label>
                <input type="text" id="contact_number" name="contact_number" value="<?= e($_POST['contact_number'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="program">Program</label>
                <input type="text" id="program" name="program" placeholder="e.g. BS Computer Science" value="<?= e($_POST['program'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="year_level">Year Level *</label>
                <select id="year_level" name="year_level" required>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>" <?= (int)($_POST['year_level'] ?? 1) === $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group full-width">
                <label for="address">Address</label>
                <textarea id="address" name="address"><?= e($_POST['address'] ?? '') ?></textarea>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Student</button>
            <a href="<?= e($appRoot) ?>students/index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
