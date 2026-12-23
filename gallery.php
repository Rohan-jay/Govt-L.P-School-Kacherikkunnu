<?php
require_once "config/db.php";
$images = $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>School Gallery</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif
}

body{
  background:#f4f6f9;
  color:#333;
}

/* ================= NAVBAR ================= */
.navbar{
  position:sticky;
  top:0;
  z-index:1000;
  background:#1e88e5
}
.nav-container{
  max-width:1200px;
  margin:auto;
  padding:14px 20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  color:#fff
}
.logo{font-weight:600}
.nav-links{
  list-style:none;
  display:flex;
  gap:24px
}
.nav-links a{
  color:#fff;
  text-decoration:none
}
.menu-toggle{
  display:none;
  font-size:1.6rem;
  cursor:pointer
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
    padding:20px 0
  }
  .nav-links.show{display:flex}
}

/* ================= PAGE TITLE ================= */
.page-title{
  text-align:center;
  padding:30px 15px 10px;
}
.page-title h2{
  font-size:1.9rem;
}
.page-title p{
  color:#6b7280;
  margin-top:6px;
}

/* ================= GALLERY GRID ================= */
.grid{
  max-width:1200px;
  margin:30px auto;
  padding:0 15px;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
  gap:16px;
}

.grid img{
  width:100%;
  border-radius:14px;
  cursor:pointer;
  box-shadow:0 8px 20px rgba(0,0,0,.15);
  transition:transform .25s ease;
}
.grid img:hover{
  transform:scale(1.05);
}

/* ================= LIGHTBOX ================= */
.lightbox{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.9);
  justify-content:center;
  align-items:center;
  z-index:9999;
}

.lightbox img{
  max-width:92%;
  max-height:85%;
  border-radius:14px;
}

/* Controls */
.lightbox .close,
.lightbox .prev,
.lightbox .next{
  position:absolute;
  color:#fff;
  font-size:42px;
  cursor:pointer;
  user-select:none;
  padding:10px;
}

.close{
  top:20px;
  right:24px;
}
.prev{
  left:20px;
  top:50%;
  transform:translateY(-50%);
}
.next{
  right:20px;
  top:50%;
  transform:translateY(-50%);
}

/* Mobile tweaks */
@media(max-width:600px){
  .lightbox .close,
  .lightbox .prev,
  .lightbox .next{
    font-size:32px;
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

<!-- TITLE -->
<div class="page-title">
  <h2>🏫 Our School Gallery</h2>
  <p>Moments from campus life & activities</p>
</div>

<!-- GALLERY -->
<div class="grid">
<?php foreach($images as $i => $img): ?>
  <img src="uploads/<?php echo htmlspecialchars($img['image']); ?>"
       onclick="openLightbox(<?php echo $i; ?>)">
<?php endforeach; ?>
</div>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox">
  <span class="close" onclick="closeLightbox()">×</span>
  <span class="prev" onclick="changeImage(-1)">❮</span>
  <img id="lightboxImg">
  <span class="next" onclick="changeImage(1)">❯</span>
</div>

<script>
const images = [
<?php foreach($images as $img): ?>
  "uploads/<?php echo htmlspecialchars($img['image']); ?>",
<?php endforeach; ?>
];

let currentIndex = 0;

function openLightbox(index){
  currentIndex = index;
  document.getElementById("lightbox").style.display = "flex";
  showImage();
}

function closeLightbox(){
  document.getElementById("lightbox").style.display = "none";
}

function showImage(){
  document.getElementById("lightboxImg").src = images[currentIndex];
}

function changeImage(step){
  currentIndex = (currentIndex + step + images.length) % images.length;
  showImage();
}

/* Mobile menu */
function toggleMenu(){
  document.getElementById("navLinks").classList.toggle("show");
}

/* Keyboard navigation */
document.addEventListener("keydown", e => {
  if(document.getElementById("lightbox").style.display === "flex"){
    if(e.key === "ArrowRight") changeImage(1);
    if(e.key === "ArrowLeft") changeImage(-1);
    if(e.key === "Escape") closeLightbox();
  }
});
</script>

</body>
</html>
