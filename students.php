<?php
$pageTitle='Students'; require_once 'includes/auth.php'; require_login();
$message=''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action=$_POST['action'] ?? '';
    if ($action==='add') {
        $no=trim($_POST['student_no']??''); $first=trim($_POST['first_name']??''); $last=trim($_POST['last_name']??'');
        if ($no && $first && $last) {
            try { $st=$pdo->prepare("INSERT INTO students(student_no,first_name,last_name,course,year_section) VALUES(?,?,?,?,?)"); $st->execute([$no,$first,$last,trim($_POST['course']??''),trim($_POST['year_section']??'')]); $message='Student added successfully.'; }
            catch(PDOException $e){ $error='Student number already exists or the data could not be saved.'; }
        } else $error='Please complete the required fields.';
    } elseif ($action==='delete') {
        $st=$pdo->prepare("DELETE FROM students WHERE id=?"); $st->execute([(int)$_POST['id']]); $message='Student deleted.';
    }
}
$search=trim($_GET['q']??'');
if($search!==''){ $st=$pdo->prepare("SELECT * FROM students WHERE student_no LIKE ? OR first_name LIKE ? OR last_name LIKE ? ORDER BY last_name,first_name"); $like="%$search%"; $st->execute([$like,$like,$like]); $students=$st->fetchAll(); }
else $students=$pdo->query("SELECT * FROM students ORDER BY last_name,first_name")->fetchAll();
require 'includes/header.php';
?>
<div class="page-intro"><div><h1>Student directory</h1><p>Manage your registered students in one place.</p></div><span class="count-chip"><?= count($students) ?> shown</span></div>
<?php if($message): ?><div class="success-alert"><?= htmlspecialchars($message) ?></div><?php endif; ?><?php if($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="panel form-panel"><div class="panel-heading"><div><h3>Add new student</h3><p>Fields with * are required.</p></div><span class="form-tag">NEW RECORD</span></div>
<form method="post" class="student-form"><input type="hidden" name="action" value="add"><div class="field"><label>Student number *</label><input name="student_no" required placeholder="e.g. 2026-0001"></div><div class="field"><label>First name *</label><input name="first_name" required placeholder="First name"></div><div class="field"><label>Last name *</label><input name="last_name" required placeholder="Last name"></div><div class="field"><label>Course</label><input name="course" placeholder="e.g. BSIT"></div><div class="field"><label>Year & section</label><input name="year_section" placeholder="e.g. 3-A"></div><div class="field field-button"><button class="btn btn-primary" type="submit">＋ Add student</button></div></form></div>
<div class="panel"><div class="panel-heading"><div><h3>All students</h3><p><?= count($students) ?> student record(s)</p></div><form class="search-form" method="get"><input name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search student..."><button class="btn btn-dark" type="submit">Search</button></form></div>
<?php if(!$students): ?><div class="empty-state">No students found. Add a student using the form above.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Student</th><th>Student no.</th><th>Course</th><th>Year & section</th><th>Action</th></tr></thead><tbody><?php foreach($students as $s): ?><tr><td><div class="student-name"><span class="student-avatar"><?= strtoupper(substr($s['first_name'],0,1)) ?></span><b><?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?></b></div></td><td><?= htmlspecialchars($s['student_no']) ?></td><td><?= htmlspecialchars($s['course']?:'—') ?></td><td><?= htmlspecialchars($s['year_section']?:'—') ?></td><td><form method="post" onsubmit="return confirm('Delete this student and their attendance records?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="delete-btn" type="submit">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
<?php require 'includes/footer.php'; ?>
