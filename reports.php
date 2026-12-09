<?php
$pageTitle='Reports'; require_once 'includes/auth.php'; require_login();
$from=$_GET['from']??date('Y-m-01'); $to=$_GET['to']??date('Y-m-d');
$stmt=$pdo->prepare("SELECT a.attendance_date,s.student_no,s.first_name,s.last_name,s.course,s.year_section,a.status,a.time_in,a.remarks FROM attendance a JOIN students s ON s.id=a.student_id WHERE a.attendance_date BETWEEN ? AND ? ORDER BY a.attendance_date DESC,s.last_name,s.first_name"); $stmt->execute([$from,$to]); $rows=$stmt->fetchAll();
$counts=['Present'=>0,'Late'=>0,'Absent'=>0]; foreach($rows as $r){$counts[$r['status']]++;}
if(isset($_GET['export']) && $_GET['export']==='csv'){
    header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="Attendance-report.csv"');
    $out=fopen('php://output','w'); fputcsv($out,['Date','Student No.','Student Name','Course','Year & Section','Status','Time In','Remarks']);
    foreach($rows as $r) fputcsv($out,[$r['attendance_date'],$r['student_no'],$r['first_name'].' '.$r['last_name'],$r['course'],$r['year_section'],$r['status'],$r['time_in'],$r['remarks']]); fclose($out); exit;
}
require 'includes/header.php';
?>
<div class="page-intro"><div><h1>Attendance reports</h1><p>Review attendance records for your selected date range.</p></div><a class="btn btn-primary" href="?from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>&export=csv">↓ Export CSV</a></div>
<div class="panel"><form method="get" class="report-filter"><div class="field"><label>From</label><input type="date" name="from" value="<?= htmlspecialchars($from) ?>"></div><div class="field"><label>To</label><input type="date" name="to" value="<?= htmlspecialchars($to) ?>"></div><button class="btn btn-dark" type="submit">Apply filter</button></form>
<div class="report-stats"><div><small>Present</small><b class="green-text"><?= $counts['Present'] ?></b></div><div><small>Late</small><b class="orange-text"><?= $counts['Late'] ?></b></div><div><small>Absent</small><b class="red-text"><?= $counts['Absent'] ?></b></div><div><small>Total records</small><b><?= count($rows) ?></b></div></div>
<div class="panel-heading report-heading"><div><h3>Attendance records</h3><p><?= date('M d, Y',strtotime($from)) ?> — <?= date('M d, Y',strtotime($to)) ?></p></div></div>
<?php if(!$rows): ?><div class="empty-state">No attendance records for this date range.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Date</th><th>Student</th><th>Course / Section</th><th>Status</th><th>Time in</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= date('M d, Y',strtotime($r['attendance_date'])) ?></td><td><b><?= htmlspecialchars($r['first_name'].' '.$r['last_name']) ?></b><small class="sub-cell"><?= htmlspecialchars($r['student_no']) ?></small></td><td><?= htmlspecialchars(trim($r['course'].' '.$r['year_section'])?:'—') ?></td><td><span class="pill <?= strtolower($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td><td><?= $r['time_in']?date('h:i A',strtotime($r['time_in'])):'—' ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
<?php require 'includes/footer.php'; ?>
