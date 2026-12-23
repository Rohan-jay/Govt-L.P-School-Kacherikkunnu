<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config/db.php";

/* -----------------------------
   FETCH ALL EXAMS
------------------------------ */
$exams = $pdo->query(
    "SELECT * FROM exams ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

/* -----------------------------
   SELECTED EXAM
------------------------------ */
$exam = null;
$questions = [];

if (isset($_GET['exam_id'])) {
    $eid = (int)$_GET['exam_id'];

    $stmt = $pdo->prepare("SELECT * FROM exams WHERE id=?");
    $stmt->execute([$eid]);
    $exam = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($exam) {
        $qStmt = $pdo->prepare(
            "SELECT * FROM exam_questions WHERE exam_id=?"
        );
        $qStmt->execute([$exam['id']]);
        $questions = $qStmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

/* -----------------------------
   HANDLE SUBMISSION
------------------------------ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['exam_id'])) {

    $student_name = trim($_POST['student_name']);
    $exam_id = (int)$_POST['exam_id'];

    if ($student_name === '') {
        die("Student name is required");
    }

    $check = $pdo->prepare(
        "SELECT id FROM exam_results WHERE student_name=? AND exam_id=?"
    );
    $check->execute([$student_name, $exam_id]);

    if ($check->fetch()) {
        die("<h2 style='text-align:center;color:red'>❌ Attempt Not Allowed</h2>");
    }

    $qStmt = $pdo->prepare(
        "SELECT * FROM exam_questions WHERE exam_id=?"
    );
    $qStmt->execute([$exam_id]);
    $questions = $qStmt->fetchAll(PDO::FETCH_ASSOC);

    $score = 0;
    foreach ($questions as $q) {
        $answer = $_POST['q'.$q['id']] ?? '';
        if ($answer === $q['correct_option']) {
            $score++;
        }
    }

    $stmt = $pdo->prepare(
        "INSERT INTO exam_results
        (student_name, exam_id, score, total)
        VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([
        $student_name,
        $exam_id,
        $score,
        count($questions)
    ]);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Exam Submitted</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <h2 class="text-success">🎉 Exam Submitted</h2>
                <p>
                    <b><?= htmlspecialchars($student_name) ?></b><br>
                    Score: <?= $score ?> / <?= count($questions) ?>
                </p>
                <a href="academic.php" class="btn btn-primary">Back to Exams</a>
            </div>
        </div>
    </div>
    </body>
    </html>
    <?php exit; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Scholarship Exams</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* ===== NAVBAR (SAME AS ANNOUNCEMENTS) ===== */
.navbar{
    position:sticky;
    top:0;
    z-index:1000;
    background:#1e88e5;
}
.nav-container{
    max-width:1200px;
    margin:auto;
    padding:14px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
}
.logo{font-weight:600}
.nav-links{
    list-style:none;
    display:flex;
    gap:24px;
}
.nav-links a{
    color:#fff;
    text-decoration:none;
}
.menu-toggle{
    display:none;
    font-size:1.6rem;
    cursor:pointer;
}
@media(max-width:768px){
    .menu-toggle{display:block}
    .nav-links{
        display:none;
        position:absolute;
        top:60px;
        left:0;
        width:100%;
        background:#1e88e5;
        flex-direction:column;
        align-items:center;
        padding:20px 0;
    }
    .nav-links.show{display:flex}
}
.site-navbar{
    position: sticky;
    top: 0;
    z-index: 1000;
    background: #1e88e5;
}
</style>
</head>

<body class="bg-light">

<!-- ===== NAVBAR ===== -->
<nav class="site-navbar">
  <div class="nav-container">
    <div class="logo">Govt. L.P School Kacherikkunnu</div>
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>
    <ul class="nav-links" id="navLinks">
 <li><a href="index.php">Home</a></li> 
      <li><a href="announcement.php">Announcement</a></li>
       <li><a href="gallery.php">Gallery</a></li>
      <li><a href="academic.php">Academics</a></li>
      <li><a href="aboutus.php">About</a></li>
      <li><a href="contact.php">Contact us</a></li>
</ul>
</div>
</nav>

<div class="container py-4">

<?php if (!$exam): ?>

<h3 class="mb-4 text-center">🏆 Available Scholarship Exams</h3>

<div class="row">
<?php foreach ($exams as $ex): ?>
<div class="col-md-6 col-lg-4 mb-4">
<div class="card shadow-sm h-100">
<div class="card-body text-center">
<h5><?= htmlspecialchars($ex['title']) ?></h5>
<p>Academic Year: <b><?= $ex['academic_year'] ?></b></p>
<p class="text-muted">Duration: <?= $ex['duration'] ?> mins</p>
<a href="?exam_id=<?= $ex['id'] ?>" class="btn btn-success">
▶ Attempt Exam
</a>
</div>
</div>
</div>
<?php endforeach; ?>
</div>

<?php else: ?>

<div class="card shadow-sm mb-4 text-center">
<div class="card-body">
<h3><?= htmlspecialchars($exam['title']) ?></h3>
<p>Academic Year: <b><?= $exam['academic_year'] ?></b></p>
<p class="text-muted">Duration: <?= $exam['duration'] ?> minutes</p>
</div>
</div>

<div class="card shadow-sm">
<div class="card-body">
<form method="post">
<input type="hidden" name="exam_id" value="<?= $exam['id'] ?>">

<div class="mb-4">
<label class="form-label">Student Name</label>
<input type="text" name="student_name" class="form-control" required>
</div>

<?php foreach ($questions as $i => $q): ?>
<div class="mb-4">
<p><b><?= ($i+1).". ".htmlspecialchars($q['question']) ?></b></p>
<?php foreach (['A','B','C','D'] as $opt): ?>
<div class="form-check">
<input class="form-check-input" type="radio"
name="q<?= $q['id'] ?>" value="<?= $opt ?>" required>
<label class="form-check-label">
<?= htmlspecialchars($q['option_'.strtolower($opt)]) ?>
</label>
</div>
<?php endforeach; ?>
</div>
<?php endforeach; ?>

<button class="btn btn-success btn-lg w-100">Submit Exam</button>
</form>
</div>
</div>

<?php endif; ?>

</div>

<script>
function toggleMenu(){
    document.getElementById("navLinks").classList.toggle("show");
}
</script>

</body>
</html>
