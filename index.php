<?php
$pageTitle = 'Dashboard';
require_once 'includes/auth.php'; require_login();
$today = date('Y-m-d');
$totalStudents = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date=? AND status='Present'"); $stmt->execute([$today]); $present = (int)$stmt->fetchColumn();
$stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date=? AND status='Late'"); $stmt->execute([$today]); $late = (int)$stmt->fetchColumn();
$stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date=? AND status='Absent'"); $stmt->execute([$today]); $absent = (int)$stmt->fetchColumn();
$recorded = $present + $late + $absent;
$recent = $pdo->query("SELECT a.*, s.student_no, s.first_name, s.last_name FROM attendance a JOIN students s ON s.id=a.student_id ORDER BY a.attendance_date DESC, a.id DESC LIMIT 7")->fetchAll();
require 'includes/header.php';
?>
<div class="welcome-panel"><div><span class="eyebrow light">OVERVIEW</span><h1>Good day, <?= htmlspecialchars($_SESSION[''] ?? 'Admin') ?>!</h1><p>Here’s what’s happening with your attendance records today.</p></div><div class="welcome-date"><span>Today</span><b><?= date('F d, Y') ?></b></div></div>
<div class="stats-grid">
<div class="stat-card"><div class="stat-top"><span>Total Students</span><span class="stat-icon purple">♙</span></div><strong><?= $totalStudents ?></strong><small>Registered students</small></div>
<div class="stat-card"><div class="stat-top"><span>Present Today</span><span class="stat-icon green">✓</span></div><strong><?= $present ?></strong><small>Marked present</small></div>
<div class="stat-card"><div class="stat-top"><span>Late Today</span><span class="stat-icon orange">◷</span></div><strong><?= $late ?></strong><small>Marked late</small></div>
<div class="stat-card"><div class="stat-top"><span>Absent Today</span><span class="stat-icon red">×</span></div><strong><?= $absent ?></strong><small>Marked absent</small></div>
</div>
<div class="content-grid"><div class="panel"><div class="panel-heading"><div><h3>Recent attendance</h3><p>Latest attendance entries</p></div><a class="text-link" href="attendance.php">View attendance →</a></div>
<?php if (!$recent): ?><div class="empty-state">No attendance records yet. Start by adding students and marking attendance.</div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Student</th><th>Date</th><th>Time in</th><th>Status</th></tr></thead><tbody>
<?php foreach ($recent as $r): ?><tr><td><b><?= htmlspecialchars($r['first_name'].' '.$r['last_name']) ?></b><small class="sub-cell"><?= htmlspecialchars($r['student_no']) ?></small></td><td><?= date('M d, Y', strtotime($r['attendance_date'])) ?></td><td><?= $r['time_in'] ? date('h:i A', strtotime($r['time_in'])) : '—' ?></td><td><span class="pill <?= strtolower($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></div>
<div class="panel quick-panel"><div class="panel-heading"><div><h3>Quick actions</h3><p>Common tasks</p></div></div><a class="quick-action" href="students.php"><span class="quick-icon">＋</span><span><b>Add a student</b><small>Register a new student</small></span><strong>→</strong></a><a class="quick-action" href="attendance.php"><span class="quick-icon">✓</span><span><b>Mark attendance</b><small>Record today’s attendance</small></span><strong>→</strong></a><a class="quick-action" href="reports.php"><span class="quick-icon">▤</span><span><b>View reports</b><small>Check attendance history</small></span><strong>→</strong></a></div></div>
<?php require 'includes/footer.php'; ?>
