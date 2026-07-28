<?php
require_once __DIR__ . '/../includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);
$student = getStudent($id);

if (!$student) {
    flash('error', 'Student not found.');
    redirect(APP_ROOT . 'students/index.php');
}

$pdo = getConnection();
$pdo->prepare('DELETE FROM accounting WHERE student_id = ?')->execute([$id]);
$pdo->prepare('DELETE FROM clearance WHERE student_id = ?')->execute([$id]);
$pdo->prepare('DELETE FROM evaluation WHERE student_id = ?')->execute([$id]);
$pdo->prepare('DELETE FROM registrar WHERE student_id = ?')->execute([$id]);
$pdo->prepare('DELETE FROM student WHERE student_id = ?')->execute([$id]);

flash('success', 'Student deleted successfully.');
redirect(APP_ROOT . 'students/index.php');
