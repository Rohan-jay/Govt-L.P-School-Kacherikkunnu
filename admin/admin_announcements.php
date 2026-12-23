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

/* ➕ ADD ANNOUNCEMENT */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {

    $title   = trim($_POST['title']);
    $content = trim($_POST['content']);
    $imageName = null;
    $fileName  = null;

    if ($title === '' || $content === '') {
        die("Title and content required");
    }

    /* IMAGE UPLOAD */
    if (!empty($_FILES['image']['name'])) {
        $imgDir = "../uploads/announcements/images/";
        if (!is_dir($imgDir)) mkdir($imgDir, 0777, true);

        $imageName = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $imgDir . $imageName);
    }

    /* FILE UPLOAD */
    if (!empty($_FILES['file']['name'])) {
        $fileDir = "../uploads/announcements/files/";
        if (!is_dir($fileDir)) mkdir($fileDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], $fileDir . $fileName);
    }

    $stmt = $pdo->prepare(
        "INSERT INTO announcements (title, content, image, file)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$title, $content, $imageName, $fileName]);

    header("Location: admin_announcements.php");
    exit;
}

/* 🗑 DELETE ANNOUNCEMENT */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $pdo->prepare(
        "SELECT image, file FROM announcements WHERE id=?"
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row['image']) {
        @unlink("../uploads/announcements/images/" . $row['image']);
    }
    if ($row['file']) {
        @unlink("../uploads/announcements/files/" . $row['file']);
    }

    $pdo->prepare("DELETE FROM announcements WHERE id=?")->execute([$id]);

    header("Location: admin_announcements.php");
    exit;
}

/* 🔍 SEARCH */
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare(
        "SELECT * FROM announcements
         WHERE title LIKE ? OR content LIKE ?
         ORDER BY id DESC"
    );
    $like = "%$search%";
    $stmt->execute([$like, $like]);
    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $announcements = $pdo->query(
        "SELECT * FROM announcements ORDER BY id DESC"
    )->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Announcement Manager</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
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

<body class="bg-light">

<!-- SIDEBAR -->
<div class="sidebar">
    <h5>Admin Panel</h5>
    <a href="../dashboard.php">Dashboard</a>
    <a href="admin_gallery.php">Gallery</a>
    <a href="admin_announcements.php" class="active">Announcements</a>
    <a href="admin_exam.php">Exams</a>
    <a href="admin_qualified_list.php">Results</a>
    
    
    <a href="../logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

<!-- HEADER -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h4 class="mb-0">📢 Announcement Manager</h4>
    </div>
</div>

<!-- SEARCH -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="get" class="row g-2">
            <div class="col-md-10">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search announcements..."
                       value="<?= htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary">🔍 Search</button>
            </div>
        </form>
    </div>
</div>

<!-- ADD ANNOUNCEMENT -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="mb-3">➕ Publish New Announcement</h5>

        <form method="post" enctype="multipart/form-data" class="row g-3">

            <div class="col-12">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="col-12">
                <label class="form-label">Announcement Text</label>
                <textarea name="content" class="form-control" rows="4" required></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Optional Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label">Optional File (PDF / DOC)</label>
                <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx">
            </div>

            <div class="col-12 d-grid">
                <button class="btn btn-success btn-lg">
                    📢 Publish Announcement
                </button>
            </div>

        </form>
    </div>
</div>

<!-- ANNOUNCEMENTS LIST -->
<div class="row g-4">

<?php if (count($announcements) === 0): ?>
<div class="col-12">
    <div class="alert alert-warning text-center">
        No announcements found.
    </div>
</div>
<?php endif; ?>

<?php foreach ($announcements as $a): ?>
<div class="col-md-6 col-lg-4">
    <div class="card h-100 shadow-sm">

        <?php if ($a['image']): ?>
        <img src="../uploads/announcements/images/<?= htmlspecialchars($a['image']); ?>"
             class="card-img-top">
        <?php endif; ?>

        <div class="card-body">
            <h5><?= htmlspecialchars($a['title']); ?></h5>
            <p><?= nl2br(htmlspecialchars($a['content'])); ?></p>

            <?php if ($a['file']): ?>
            <a href="../uploads/announcements/files/<?= htmlspecialchars($a['file']); ?>"
               class="btn btn-outline-primary btn-sm"
               download>
               📄 Download File
            </a>
            <?php endif; ?>
        </div>

        <div class="card-footer bg-white border-0">
            <a href="?delete=<?= $a['id']; ?>"
               onclick="return confirm('Delete this announcement?')"
               class="btn btn-danger w-100">
               🗑 Delete
            </a>
        </div>

    </div>
</div>
<?php endforeach; ?>

</div>

</div>
</body>
</html>
