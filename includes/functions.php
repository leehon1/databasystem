<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

function currentTerm(): string
{
    $year = (int) date('Y');
    $month = (int) date('n');
    $semester = $month >= 6 && $month <= 10 ? '1st Sem' : ($month >= 11 || $month <= 3 ? '2nd Sem' : 'Summer');
    $academicYear = $month >= 6 ? $year . '-' . ($year + 1) : ($year - 1) . '-' . $year;
    return $academicYear . ' ' . $semester;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function fullName(array $student): string
{
    $parts = array_filter([
        $student['first_name'] ?? '',
        $student['middle_name'] ?? '',
        $student['last_name'] ?? '',
    ]);
    return implode(' ', $parts);
}

function getStudent(int $id): ?array
{
    $stmt = getConnection()->prepare('SELECT * FROM student WHERE student_id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getAllStudents(string $search = ''): array
{
    $sql = 'SELECT * FROM student';
    $params = [];

    if ($search !== '') {
        $sql .= ' WHERE student_number LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR program LIKE ?';
        $term = '%' . $search . '%';
        $params = [$term, $term, $term, $term];
    }

    $sql .= ' ORDER BY last_name, first_name';
    $stmt = getConnection()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getEnrollmentRecord(string $table, int $studentId, string $term): ?array
{
    $allowed = ['evaluation', 'accounting', 'clearance', 'registrar'];
    if (!in_array($table, $allowed, true)) {
        return null;
    }

    $stmt = getConnection()->prepare("SELECT * FROM {$table} WHERE student_id = ? AND term = ? LIMIT 1");
    $stmt->execute([$studentId, $term]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getStudentEnrollmentStatus(int $studentId, string $term): array
{
    return [
        'evaluation' => getEnrollmentRecord('evaluation', $studentId, $term),
        'accounting' => getEnrollmentRecord('accounting', $studentId, $term),
        'clearance' => getEnrollmentRecord('clearance', $studentId, $term),
        'registrar' => getEnrollmentRecord('registrar', $studentId, $term),
    ];
}

function updateClearanceOverall(int $clearanceId): void
{
    $pdo = getConnection();
    $stmt = $pdo->prepare('SELECT library_status, department_status, registrar_status FROM clearance WHERE clearance_id = ?');
    $stmt->execute([$clearanceId]);
    $row = $stmt->fetch();

    if (!$row) {
        return;
    }

    $statuses = [$row['library_status'], $row['department_status'], $row['registrar_status']];

    if (in_array('Blocked', $statuses, true)) {
        $overall = 'Blocked';
        $completed = null;
    } elseif ($statuses === ['Cleared', 'Cleared', 'Cleared']) {
        $overall = 'Cleared';
        $completed = date('Y-m-d H:i:s');
    } else {
        $overall = 'Pending';
        $completed = null;
    }

    $update = $pdo->prepare('UPDATE clearance SET overall_status = ?, date_completed = ? WHERE clearance_id = ?');
    $update->execute([$overall, $completed, $clearanceId]);
}

function getDashboardStats(): array
{
    $pdo = getConnection();
    $term = currentTerm();

    $stats = [
        'total_students' => (int) $pdo->query('SELECT COUNT(*) FROM student')->fetchColumn(),
        'pending_evaluation' => 0,
        'pending_payment' => 0,
        'pending_clearance' => 0,
        'officially_enrolled' => 0,
        'term' => $term,
    ];

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM evaluation WHERE term = ? AND status = 'Pending'");
    $stmt->execute([$term]);
    $stats['pending_evaluation'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM accounting WHERE term = ? AND payment_status = 'Unpaid'");
    $stmt->execute([$term]);
    $stats['pending_payment'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM clearance WHERE term = ? AND overall_status = 'Pending'");
    $stmt->execute([$term]);
    $stats['pending_clearance'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrar WHERE term = ? AND final_status = 'Officially Enrolled'");
    $stmt->execute([$term]);
    $stats['officially_enrolled'] = (int) $stmt->fetchColumn();

    return $stats;
}

function statusBadgeClass(string $status): string
{
    return match ($status) {
        'Approved', 'Fully Paid', 'Cleared', 'Officially Enrolled' => 'badge-success',
        'Pending', 'Unpaid' => 'badge-warning',
        'For Revision', 'Blocked', 'Denied' => 'badge-danger',
        default => 'badge-neutral',
    };
}
