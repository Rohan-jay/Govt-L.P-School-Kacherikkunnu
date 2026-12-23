<?php
session_start();
require_once "../config/db.php";

/* 🔐 Protect admin page */
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit;
}

$msg = "";

/* 📤 Upload multiple images */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['photos']['name'][0])) {

    $dir = "../uploads/";
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    foreach ($_FILES['photos']['name'] as $key => $originalName) {

        if ($_FILES['photos']['error'][$key] === 0) {

            $name = time() . "_" . uniqid() . "_" . basename($originalName);
            $path = $dir . $name;

            if (move_uploaded_file($_FILES['photos']['tmp_name'][$key], $path)) {
                $stmt = $pdo->prepare("INSERT INTO gallery (image) VALUES (?)");
                $stmt->execute([$name]);
            }
        }
    }
    $msg = "✅ Images uploaded successfully";
}

/* 🗑️ Delete image */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $pdo->prepare("SELECT image FROM gallery WHERE id=?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();

    if ($img && file_exists("../uploads/$img")) {
        unlink("../uploads/$img");
    }

    $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$id]);
    header("Location: admin_gallery.php");
    exit;
}

$images = $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Gallery Manager</title>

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
  background: #232529;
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
  <a href="admin_gallery.php" class="active">Gallery</a>
  <a href="admin_announcements.php">Announcements</a>
  <a href="admin_exam.php">Exams</a>
  <a href="admin_qualified_list.php">Results</a>
  <a href="../logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="content">

<!-- HEADER -->
<div class="card shadow-sm mb-4">
<div class="card-body d-flex justify-content-between align-items-center">
<h4 class="mb-0">📸 Gallery Manager</h4>
</div>
</div>

<!-- UPLOAD FORM -->
<div class="card shadow-sm mb-4">
<div class="card-body">

<h5 class="card-title mb-3">➕ Upload Images</h5>

<?php if($msg): ?>
<div class="alert alert-success"><?php echo $msg; ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="row g-3">
<div class="col-12">
<input type="file" name="photos[]" class="form-control" multiple required>
</div>

<div class="col-12 d-grid">
<button class="btn btn-primary btn-lg">⬆ Upload Images</button>
</div>
</form>

</div>
</div>

<!-- GALLERY GRID -->
<div class="row g-4">

<?php if (count($images) === 0): ?>
<div class="col-12">
<div class="alert alert-warning text-center">No images uploaded yet.</div>
</div>
<?php endif; ?>

<?php foreach($images as $img): ?>
<div class="col-6 col-md-4 col-lg-3">
<div class="card h-100 shadow-sm">
<img src="../uploads/<?php echo htmlspecialchars($img['image']); ?>"
     class="card-img-top"
     style="height:180px; object-fit:cover;">
<div class="card-body p-2 d-grid">
<a href="?delete=<?php echo $img['id']; ?>"
   onclick="return confirm('Delete image?')"
   class="btn btn-danger btn-sm">🗑 Delete</a>
</div>
</div>
</div>
<?php endforeach; ?>

</div>
</div>
</div>

</body>
</html>
