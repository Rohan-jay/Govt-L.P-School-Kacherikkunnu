<?php
require_once "config/db.php";

/* SEARCH */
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
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>School Announcements</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
body{
    background:#f4f6f9;
    color:#333;
}

/* ===== NAVBAR ===== */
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

/* ===== PAGE ===== */
.page-content{
    max-width:900px;
    margin:auto;
    padding:20px;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

/* ===== SEARCH ===== */
.search-box{
    margin-bottom:25px;
}
.search-box form{
    display:flex;
    gap:10px;
}
.search-box input{
    flex:1;
    padding:12px;
    border-radius:8px;
    border:1px solid #ccc;
}
.search-box button{
    padding:12px 18px;
    border:none;
    border-radius:8px;
    background:#0d6efd;
    color:#fff;
    cursor:pointer;
}

/* ===== CARD ===== */
.card{
    background:#fff;
    padding:22px;
    border-radius:14px;
    box-shadow:0 8px 20px rgba(0,0,0,0.12);
    margin-bottom:22px;
}
.card h3{
    color:#1e88e5;
    margin-bottom:6px;
}
.card img{
    width:100%;
    border-radius:12px;
    margin-top:15px;
}

/* META */
.date{
    font-size:13px;
    color:#777;
    margin-bottom:12px;
}

/* DOWNLOAD */
.download-btn{
    display:inline-block;
    margin-top:15px;
    padding:10px 16px;
    background:#198754;
    color:white;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
}
.download-btn:hover{
    background:#157347;
}

/* ===== MOBILE IMPROVEMENTS ===== */
@media(max-width:600px){
    h2{font-size:1.4rem}
    .card{padding:18px}
    .search-box form{
        flex-direction:column;
    }
    .search-box button{
        width:100%;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">Govt. L.P School Kacherikkunnu</div>
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
        <ul class="nav-links" id="navLinks">
           <li><a href="index.php">Home</a></li> 
      <li><a href="announcement.php">Announcement</a></li>
       <li><a href="gallery.php">Gallery</a></li>
      <li><a href="academic.php">Academics</a></li>
      <li><a href="aboutus.php">About us</a></li>
      <li><a href="contact.php">Contact us</a></li>
        </ul>
    </div>
</nav>

<div class="page-content">

<h2>📢 School Announcements</h2>

<!-- SEARCH -->
<div class="search-box">
<form method="get">
<input type="text"
       name="search"
       placeholder="Search announcements..."
       value="<?php echo htmlspecialchars($search); ?>">
<button type="submit">Search</button>
</form>
</div>

<?php if (count($announcements) === 0): ?>
<p style="text-align:center;color:#777;">No announcements found.</p>
<?php endif; ?>

<?php foreach($announcements as $a): ?>
<div class="card">

<h3><?php echo htmlspecialchars($a['title']); ?></h3>

<div class="date">
<?php echo date("d M Y", strtotime($a['created_at'])); ?>
</div>

<p><?php echo nl2br(htmlspecialchars($a['content'])); ?></p>

<?php if($a['image']): ?>
<img src="uploads/announcements/images/<?php echo htmlspecialchars($a['image']); ?>">
<?php endif; ?>

<?php if($a['file']): ?>
<a href="uploads/announcements/files/<?php echo htmlspecialchars($a['file']); ?>"
   class="download-btn" download>
📄 Download Attachment
</a>
<?php endif; ?>

</div>
<?php endforeach; ?>

</div>

<script>
function toggleMenu(){
    document.getElementById("navLinks").classList.toggle("show");
}
</script>

</body>
</html>
