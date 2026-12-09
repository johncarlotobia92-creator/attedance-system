<?php
$pageTitle='Attendance'; require_once 'includes/auth.php'; require_login();
$date=$_GET['date']??date('Y-m-d'); $message=''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $date=$_POST['attendance_date']??date('Y-m-d');
    $statuses=$_POST['status']??[];
    try {
        $pdo->beginTransaction();
        $up=$pdo->prepare("INSERT INTO attendance(student_id,attendance_date,status,time_in,remarks) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status), time_in=VALUES(time_in), remarks=VALUES(remarks)");
        foreach($statuses as $studentId=>$status) {
            if(!in_array($status,['Present','Late','Absent'],true)) continue;
            $time=($status==='Present'||$status==='Late') ? (($_POST['time_in'][$studentId]??'') ?: null) : null;
            $remarks=trim($_POST['remarks'][$studentId]??'');
            $up->execute([(int)$studentId,$date,$status,$time,$remarks]);
        }
        $pdo->commit(); $message='Attendance saved successfully.';
    } catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); $error='Unable to save attendance. Please try again.'; }
}
$st=$pdo->prepare("SELECT s.*,a.status,a.time_in,a.remarks FROM students s LEFT JOIN attendance a ON a.student_id=s.id AND a.attendance_date=? ORDER BY s.last_name,s.first_name"); $st->execute([$date]); $students=$st->fetchAll();
require 'includes/header.php';
?>
<div class="page-intro"><div><h1>Daily attendance</h1><p>Select a date, update each student's status, then save.</p></div><span class="date-label">◷ <?= date('F d, Y',strtotime($date)) ?></span></div>
<?php if($message): ?><div class="success-alert"><?= htmlspecialchars($message) ?></div><?php endif; ?><?php if($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="panel"><div class="panel-heading"><div><h3>Attendance sheet</h3><p>Choose Present, Late, or Absent for every student.</p></div><form method="get" class="date-form"><label for="date">Attendance date</label><input id="date" type="date" name="date" value="<?= htmlspecialchars($date) ?>"><button class="btn btn-dark" type="submit">Load date</button></form></div>
<?php if(!$students): ?><div class="empty-state">No students registered yet. Add students first in the Students page.</div><?php else: ?>
<form method="post"><input type="hidden" name="attendance_date" value="<?= htmlspecialchars($date) ?>"><div class="table-wrap"><table class="attendance-table"><thead><tr><th>Student</th><th>Status</th><th>Time in</th><th>Remarks</th></tr></thead><tbody>
<?php foreach($students as $s): $status=$s['status']??'Absent'; ?><tr><td><b><?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?></b><small class="sub-cell"><?= htmlspecialchars($s['student_no']) ?></small></td><td><select class="status-select" name="status[<?= $s['id'] ?>]"><?php foreach(['Present','Late','Absent'] as $opt): ?><option value="<?= $opt ?>" <?= $status===$opt?'selected':'' ?>><?= $opt ?></option><?php endforeach; ?></select></td><td><input class="time-input" type="time" name="time_in[<?= $s['id'] ?>]" value="<?= htmlspecialchars($s['time_in']??'') ?>"></td><td><input class="remarks-input" name="remarks[<?= $s['id'] ?>]" value="<?= htmlspecialchars($s['remarks']??'') ?>" placeholder="Optional note"></td></tr><?php endforeach; ?>
</tbody></table></div><div class="form-actions"><span class="muted"><?= count($students) ?> student(s) listed</span><button class="btn btn-primary" type="submit">✓ Save attendance</button></div></form><?php endif; ?></div>
<?php require 'includes/footer.php'; ?>
