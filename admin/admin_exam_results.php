<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "../config/db.php";

/* 🔐 Protect admin page */
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit;
}

/* 🗑 DELETE RESULT */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM exam_results WHERE id=?")->execute([$id]);
    header("Location: admin_exam_results.php");
    exit;
}

/* FETCH EXAMS */
$exams = $pdo->query(
    "SELECT * FROM exams ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

/* FILTER */
$exam_id = $_GET['exam_id'] ?? '';
$search  = trim($_GET['search'] ?? '');

$sql = "
SELECT r.*, e.title, e.academic_year
FROM exam_results r
JOIN exams e ON r.exam_id = e.id
WHERE 1
";

$params = [];

if ($exam_id !== '') {
    $sql .= " AND r.exam_id = ?";
    $params[] = $exam_id;
}

if ($search !== '') {
    $sql .= " AND r.student_name LIKE ?";
    $params[] = "%$search%";
}

$sql .= " ORDER BY r.taken_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Scholarship Exam Results</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f8f9fa;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #212529;
    padding: 20px;
}

.sidebar h5 {
    color: #fff;
    margin-bottom: 20px;
}

.sidebar a {
    display: block;
    padding: 10px 12px;
    color: #adb5bd;
    text-decoration: none;
    border-radius: 6px;
    margin-bottom: 6px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #343a40;
    color: #fff;
}

/* MAIN CONTENT */
.main-content {
    margin-left: 260px;
    padding: 25px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h5>🎓 Admin Panel</h5>
    <a href="../dashboard.php">Dashboard</a>
    <a href="admin_gallery.php">Gallery</a>
    <a href="admin_announcements.php">Announcements</a>
    <a href="admin_exam.php" class="active">Exams</a>
    <a href="admin_qualified_list.php">Results</a>
    
   
    <a href="../logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

<!-- HEADER -->
<div class="card shadow-sm mb-4">
<div class="card-body d-flex justify-content-between align-items-center">
    <h4 class="mb-0">🏆 Scholarship Exam Results</h4>
    <a href="admin_exam.php" class="btn btn-outline-secondary btn-sm">
        ← Exam Manager
    </a>
</div>
</div>

<!-- FILTERS -->
<div class="card shadow-sm mb-4">
<div class="card-body">
<form method="get" class="row g-2">

<div class="col-md-4">
<select name="exam_id" class="form-select">
<option value="">All Exams</option>
<?php foreach ($exams as $e): ?>
<option value="<?= $e['id'] ?>"
<?= ($exam_id == $e['id']) ? 'selected' : '' ?>>
<?= htmlspecialchars($e['title']) ?> (<?= $e['academic_year'] ?>)
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6">
<input type="text"
       name="search"
       class="form-control"
       placeholder="Search student name..."
       value="<?= htmlspecialchars($search) ?>">
</div>

<div class="col-md-2 d-grid">
<button class="btn btn-primary">🔍 Filter</button>
</div>

</form>
</div>
</div>

<!-- RESULTS TABLE -->
<div class="card shadow-sm">
<div class="card-body table-responsive">

<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
<th>#</th>
<th>Student Name</th>
<th>Exam</th>
<th>Score</th>
<th>Percentage</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php if (count($results) === 0): ?>
<tr>
<td colspan="7" class="text-center text-muted">
No results found
</td>
</tr>
<?php endif; ?>

<?php foreach ($results as $i => $r): ?>
<tr>
<td><?= $i + 1 ?></td>
<td><?= htmlspecialchars($r['student_name']) ?></td>
<td>
<?= htmlspecialchars($r['title']) ?><br>
<small class="text-muted"><?= $r['academic_year'] ?></small>
</td>
<td>
<b><?= $r['score'] ?> / <?= $r['total'] ?></b>
</td>
<td>
<?php
$percent = round(($r['score'] / $r['total']) * 100, 2);
?>
<span class="badge <?= $percent >= 50 ? 'bg-success' : 'bg-danger' ?>">
<?= $percent ?>%
</span>
</td>
<td>
<?= date("d M Y, h:i A", strtotime($r['taken_at'])) ?>
</td>
<td>
<a href="?delete=<?= $r['id'] ?>"
   onclick="return confirm('Delete this result?')"
   class="btn btn-danger btn-sm">
   🗑
</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>
</div>

</div>
</body>
</html>
