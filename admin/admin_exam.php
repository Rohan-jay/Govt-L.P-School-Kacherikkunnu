<?php
session_start();
require_once "../config/db.php";

/* 🔐 Protect admin page */
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit;
}

/* 🗑 DELETE QUESTION */
if (isset($_GET['delete_question'])) {
    $qid = (int)$_GET['delete_question'];
    $pdo->prepare("DELETE FROM exam_questions WHERE id=?")->execute([$qid]);
    header("Location: admin_exam.php");
    exit;
}

/* 🗑 DELETE EXAM */
if (isset($_GET['delete_exam'])) {
    $eid = (int)$_GET['delete_exam'];

    // delete all related questions first
    $pdo->prepare("DELETE FROM exam_questions WHERE exam_id=?")->execute([$eid]);

    // delete exam
    $pdo->prepare("DELETE FROM exams WHERE id=?")->execute([$eid]);

    header("Location: admin_exam.php");
    exit;
}

/* CREATE EXAM */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_exam'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO exams (title, academic_year, duration)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([
        $_POST['title'],
        $_POST['academic_year'],
        $_POST['duration']
    ]);
}

/* ADD QUESTION */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO exam_questions
        (exam_id, question, option_a, option_b, option_c, option_d, correct_option)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $_POST['exam_id'],
        $_POST['question'],
        $_POST['a'],
        $_POST['b'],
        $_POST['c'],
        $_POST['d'],
        $_POST['correct']
    ]);
}

$exams = $pdo->query("SELECT * FROM exams ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Scholarship Exam Manager</title>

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
  background: #1e232a;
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
  <a href="admin_exam.php" class="active">Exams</a>
  <a href="admin_qualified_list.php">Results</a>
  <a href="../logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="content">

<h4 class="mb-3">🏆 Scholarship Exam Manager</h4>

<div class="mb-3 text-end">
    <a href="admin_exam_results.php" class="btn btn-dark">
        📊 Go to Admin Result Dashboard
    </a>
</div>

<!-- CREATE EXAM -->
<div class="card mb-4 shadow-sm">
<div class="card-body">
<form method="post" class="row g-2">
<input type="hidden" name="create_exam">

<div class="col-md-4">
<input class="form-control" name="title" placeholder="Exam Title" required>
</div>

<div class="col-md-3">
<input class="form-control" name="academic_year" placeholder="2025–26" required>
</div>

<div class="col-md-3">
<input type="number" class="form-control" name="duration" placeholder="Duration (min)" required>
</div>

<div class="col-md-2 d-grid">
<button class="btn btn-success">Create</button>
</div>
</form>
</div>
</div>

<!-- EXAMS -->
<?php foreach ($exams as $exam): ?>

<?php
$qstmt = $pdo->prepare(
    "SELECT * FROM exam_questions WHERE exam_id=? ORDER BY id DESC"
);
$qstmt->execute([$exam['id']]);
$questions = $qstmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card mb-4 shadow-sm">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center">
  <h5 class="mb-0">
    <?= htmlspecialchars($exam['title']) ?>
    <span class="text-muted">(<?= $exam['academic_year'] ?>)</span>
  </h5>

  <a href="?delete_exam=<?= $exam['id'] ?>"
     onclick="return confirm('Delete this exam and ALL its questions?')"
     class="btn btn-sm btn-outline-danger">
     🗑 Delete Exam
  </a>
</div>

<!-- ADD QUESTION FORM -->
<form method="post" class="row g-2 mt-3">
<input type="hidden" name="add_question">
<input type="hidden" name="exam_id" value="<?= $exam['id'] ?>">

<div class="col-12">
<input class="form-control" name="question" placeholder="Question" required>
</div>

<div class="col-md-6">
<input class="form-control" name="a" placeholder="Option A" required>
</div>

<div class="col-md-6">
<input class="form-control" name="b" placeholder="Option B" required>
</div>

<div class="col-md-6">
<input class="form-control" name="c" placeholder="Option C" required>
</div>

<div class="col-md-6">
<input class="form-control" name="d" placeholder="Option D" required>
</div>

<div class="col-md-4">
<select class="form-select" name="correct" required>
<option value="">Correct Option</option>
<option value="A">A</option>
<option value="B">B</option>
<option value="C">C</option>
<option value="D">D</option>
</select>
</div>

<div class="col-md-8 d-grid">
<button class="btn btn-primary">➕ Add Question</button>
</div>
</form>

<!-- EXISTING QUESTIONS -->
<?php if ($questions): ?>
<hr>
<h6 class="mt-3">📋 Existing Questions</h6>

<div class="list-group mt-2">
<?php foreach ($questions as $q): ?>
<div class="list-group-item d-flex justify-content-between align-items-start">

<div>
<strong><?= htmlspecialchars($q['question']) ?></strong>
<div class="small text-muted mt-1">
A. <?= htmlspecialchars($q['option_a']) ?> |
B. <?= htmlspecialchars($q['option_b']) ?> |
C. <?= htmlspecialchars($q['option_c']) ?> |
D. <?= htmlspecialchars($q['option_d']) ?>
<br>
Correct: <b><?= $q['correct_option'] ?></b>
</div>
</div>

<a href="?delete_question=<?= $q['id'] ?>"
   onclick="return confirm('Delete this question?')"
   class="btn btn-sm btn-danger">
   🗑
</a>

</div>
<?php endforeach; ?>
</div>
<?php endif; ?>

</div>
</div>

<?php endforeach; ?>

</div>
</div>

</body>
</html>
