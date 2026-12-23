<!DOCTYPE html>
<?php
require_once "config/db.php";

/* Fetch latest 2 announcements */
$latestAnnouncements = $pdo->query(
    "SELECT id, title, content, created_at 
     FROM announcements 
     ORDER BY id DESC 
     LIMIT 2"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Govt. L.P School Kacherikkunnu</title>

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
  line-height:1.6
}

/* NAVBAR */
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

/* HEADER */
header{
  background:linear-gradient(135deg,#1e88e5,#43a047);
  color:#fff;
  text-align:center;
  padding:70px 20px
}
header h1{font-size:2.4rem}

/* SECTIONS */
section{
  max-width:1100px;
  margin:40px auto;
  padding:0 20px
}
.card{
  background:#fff;
  padding:30px;
  border-radius:12px;
  box-shadow:0 10px 25px rgba(0,0,0,.08);
  margin-bottom:30px
}
.card h2{color:#1e88e5;margin-bottom:15px}

/* GRID */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:20px
}

/* CAROUSEL */
.carousel{
  position:relative;
  overflow:hidden;
  border-radius:14px;
  box-shadow:0 12px 30px rgba(0,0,0,.12)
}
.slides{
  display:flex;
  transition:transform .6s ease
}
.slides img{
  width:100%;
  height:420px;
  object-fit:cover;
  flex-shrink:0
}
.nav{
  position:absolute;
  top:50%;
  transform:translateY(-50%);
  background:rgba(0,0,0,.45);
  color:#fff;
  border:none;
  font-size:24px;
  padding:10px 14px;
  cursor:pointer;
  border-radius:50%
}
.prev{left:15px}
.next{right:15px}

/* TEAM */
.team-track{
  display:flex;
  transition:transform .2s ease
}
.team-card{
  min-width:250px;
  margin:0 10px;
  padding:20px;
  text-align:center;
  border-radius:14px;
  background:#fff;
  box-shadow:0 8px 20px rgba(0,0,0,.1)
}
.team-card img{
  width:130px;
  height:130px;
  border-radius:50%;
  object-fit:cover;
  border:4px solid #1e88e5;
  margin-bottom:12px
}
.team-card h4{color:#1e88e5}

/* FOOTER */
footer{
  background:#1e293b;
  color:#cbd5e1;
  text-align:center;
  padding:20px
}
footer span{color:#60a5fa}
.logo {
  display: flex;
  align-items: center;
  gap: 0px;
}

.logo-img {
  height: 60px;      /* ✅ controls logo size */
  width: auto;       /* keeps aspect ratio */
  max-width: 60px;   /* extra safety */
  object-fit: contain;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-container">
    
    <div class="logo">
      <img src="assets/logo.png" alt="School Logo" class="logo-img">
      <span>Govt. L.P School Kacherikkunnu</span>
    </div>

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

<header>
<h1>Govt. L.P School Kacherikkunnu</h1>
<p>Nurturing Young Minds • Quality Primary Education</p>
</header>

<!-- IMAGE CAROUSEL -->
<section>
<div class="carousel">
<div class="slides" id="slides">
<img src="images/carousel_2.jpeg">
<img src="images/carousel_3.jpeg">
<img src="images/unnamed-2.jpg">
</div>
<button class="nav prev" onclick="moveSlide(-1)">❮</button>
<button class="nav next" onclick="moveSlide(1)">❯</button>
</div>
</section>

<!-- LATEST ANNOUNCEMENTS -->
<section>
  <div class="card">
    <h2>📢 Latest Announcements</h2>

    <?php if(count($latestAnnouncements) === 0): ?>
      <p>No announcements available.</p>
    <?php endif; ?>

    <?php foreach($latestAnnouncements as $a): ?>
      <div style="border-bottom:1px solid #e5e7eb; padding-bottom:12px; margin-bottom:15px;">
        <h4><?php echo htmlspecialchars($a['title']); ?></h4>
        <small style="color:#6b7280;">
          <?php echo date("d M Y", strtotime($a['created_at'])); ?>
        </small>
        <p style="margin-top:8px;">
          <?php
          echo nl2br(htmlspecialchars(
            strlen($a['content']) > 120
            ? substr($a['content'], 0, 120) . "..."
            : $a['content']
          ));
          ?>
        </p>
      </div>
    <?php endforeach; ?>

    <div style="text-align:right;">
      <a href="announcement.php"
         style="padding:10px 18px;background:#1e88e5;color:#fff;border-radius:8px;text-decoration:none;">
        View All Announcements →
      </a>
    </div>
  </div>
</section>

<!-- OUR TEAM -->
<section>
<div class="card">
<h2>👩‍🏫 Our Team</h2>

<div style="overflow:hidden">
<div class="team-track" id="teamTrack">

<div class="team-card">
<img src="images/teachers/t1.png">
<h4>Mrs. Anitha</h4>
<p>Head Mistress</p>
</div>

<div class="team-card">
<img src="images/teachers/t2.png">
<h4>Mr. Suresh</h4>
<p>Primary Teacher</p>
</div>

<div class="team-card">
<img src="images/teachers/t3.png">
<h4>Mrs. Latha</h4>
<p>Science Teacher</p>
</div>

<div class="team-card">
<img src="images/teachers/t4.png">
<h4>Mr. Rajesh</h4>
<p>Sports Instructor</p>
</div>

<div class="team-card">
<img src="images/teachers/t5.png">
<h4>Mrs. Divya</h4>
<p>Hindi Teacher</p>
</div>

<div class="team-card">
<img src="images/teachers/t6.png">
<h4>Mr. Manoj</h4>
<p>English Teacher</p>
</div>

</div>
</div>
</div>
</section>

<!-- ABOUT -->
<section>
<div class="card">
<h2>About Our School</h2>
<p>Govt. L.P School Kacherikkunnu provides quality primary education in a nurturing environment.</p>
</div>

<div class="grid">
<div class="card"><h2>Our Vision</h2><p>Empowering young minds.</p></div>
<div class="card"><h2>Our Mission</h2><p>Quality education through dedication.</p></div>
<div class="card"><h2>Facilities</h2><p>Child-friendly campus.</p></div>
</div>
</section>

<footer>
<p>© <?php echo date("Y"); ?> <span>Govt. L.P School Kacherikkunnu</span></p>
</footer>

<script>
let i=0;
const slides=document.getElementById("slides");
const total=slides.children.length;
function moveSlide(step){
  i=(i+step+total)%total;
  slides.style.transform=`translateX(-${i*100}%)`;
}
setInterval(()=>moveSlide(1),5000);

let t=0;
const team=document.getElementById("teamTrack");
const count=team.children.length;
setInterval(()=>{
  t++;
  if(t>count-3) t=0;
  team.style.transform=`translateX(-${t*270}px)`;
},3000);

function toggleMenu(){
  document.getElementById("navLinks").classList.toggle("show");
}
</script>

</body>
</html>
