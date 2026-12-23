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

/* FETCH EXAMS */
$exams = $pdo->query(
    "SELECT * FROM exams ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

/* FILTER INPUTS */
$exam_id = $_GET['exam_id'] ?? '';
$cutoff  = $_GET['cutoff'] ?? 50;

$results = [];

if ($exam_id !== '') {

    $stmt = $pdo->prepare(
        "SELECT r.*, e.title, e.academic_year
         FROM exam_results r
         JOIN exams e ON r.exam_id = e.id
         WHERE r.exam_id = ?
         ORDER BY r.score DESC, r.taken_at ASC"
    );
    $stmt->execute([$exam_id]);
    $all = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /* FILTER QUALIFIED */
    foreach ($all as $r) {
        $percent = ($r['score'] / $r['total']) * 100;
        if ($percent >= $cutoff) {
            $r['percentage'] = round($percent, 2);
            $results[] = $r;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Scholarship Qualified List</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  background: #f4f6f9;
}

/* LAYOUT */
.wrapper {
  display: grid;
  grid-template-columns: 240px 1fr;
  min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
  background: #202328;
  color: #cbd5e1;
  padding: 20px;
}

.sidebar h5 {
  color: #93c5fd;
  margin-bottom: 15px;
}

.sidebar a {
  display: block;
  color: #cbd5e1;
  text-decoration: none;
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 6px;
}

.sidebar a:hover {
  background: #334155;
}

/* CONTENT */
.content {
  padding: 25px;
}
</style>
</head>

<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
  <h5>Admin Panel</h5>
  <a href="../dashboard.php">Dashboard</a>
  <a href="admin_gallery.php">Gallery</a>
  <a href="admin_announcements.php">Announcements</a>
  <a href="admin_exam.php">Exams</a>
  <a href="admin_qualified_list.php" class="active">Results</a>
  <a href="../logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="content">

<!-- HEADER -->
<div class="card shadow-sm mb-4">
<div class="card-body d-flex justify-content-between align-items-center">
    <h4 class="mb-0">🏅 Scholarship Qualified List</h4>
    <a href="admin_exam_results.php" class="btn btn-outline-secondary btn-sm">
        ← Results Dashboard
    </a>
</div>
</div>

<!-- FILTERS -->
<div class="card shadow-sm mb-4">
<div class="card-body">
<form method="get" class="row g-3">

<div class="col-md-5">
<label class="form-label">Select Exam</label>
<select name="exam_id" class="form-select" required>
<option value="">-- Select Exam --</option>
<?php foreach ($exams as $e): ?>
<option value="<?= $e['id'] ?>"
<?= ($exam_id == $e['id']) ? 'selected' : '' ?>>
<?= htmlspecialchars($e['title']) ?> (<?= $e['academic_year'] ?>)
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-3">
<label class="form-label">Cut-off Percentage</label>
<input type="number"
       name="cutoff"
       class="form-control"
       value="<?= htmlspecialchars($cutoff) ?>"
       min="0" max="100" required>
</div>

<div class="col-md-4 d-grid align-items-end">
<button class="btn btn-success">
🏆 Generate Qualified List
</button>
</div>

</form>
</div>
</div>

<!-- QUALIFIED LIST -->
<div class="card shadow-sm">
<div class="card-body table-responsive">

<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
<th>Rank</th>
<th>Student Name</th>
<th>Score</th>
<th>Percentage</th>
<th>Exam</th>
</tr>
</thead>

<tbody>
<?php if ($exam_id !== '' && count($results) === 0): ?>
<tr>
<td colspan="5" class="text-center text-muted">
No students qualified for this cut-off.
</td>
</tr>
<?php endif; ?>

<?php foreach ($results as $i => $r): ?>
<tr>
<td><b><?= $i + 1 ?></b></td>
<td><?= htmlspecialchars($r['student_name']) ?></td>
<td><?= $r['score'] ?> / <?= $r['total'] ?></td>
<td>
<span class="badge bg-success">
<?= $r['percentage'] ?>%
</span>
</td>
<td>
<?= htmlspecialchars($r['title']) ?><br>
<small class="text-muted"><?= $r['academic_year'] ?></small>
</td>
</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>
</div>

</div>
</div>

</body>
</html>
