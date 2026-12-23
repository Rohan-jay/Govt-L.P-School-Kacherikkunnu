<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>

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
    padding:30px 20px;
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#1e88e5;
}

/* ===== CONTACT CARD ===== */
.contact-card{
    background:#fff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 8px 20px rgba(0,0,0,0.12);
    margin-bottom:25px;
}

/* ===== CONTACT INFO ===== */
.contact-info p{
    margin-bottom:10px;
    line-height:1.6;
}

/* ===== FORM ===== */
form{
    display:flex;
    flex-direction:column;
    gap:15px;
}
input, textarea{
    padding:12px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}
textarea{
    resize:none;
    height:120px;
}
button{
    padding:12px;
    border:none;
    border-radius:8px;
    background:#0d6efd;
    color:#fff;
    cursor:pointer;
    font-size:15px;
}
button:hover{
    background:#0b5ed7;
}

/* ===== MAP ===== */
.map iframe{
    width:100%;
    height:300px;
    border-radius:12px;
    border:none;
}

/* ===== MOBILE ===== */
@media(max-width:600px){
    h2{font-size:1.4rem}
    .contact-card{padding:18px}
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

    <h2>Contact Us</h2>

    <!-- Contact Details -->
    <div class="contact-card contact-info">
        <h3>School Address</h3>
        <p>
        6RP7+742,<br>
        Thalikkunu Shiva Temple Rd,<br>
        Kacheri Kunnu Rd,<br>
        Mankave,<br>
        Kozhikode,<br>
        Kerala 673007
        </p>

        <!-- <p><strong>Email:</strong> info@govtlpschool.com</p> -->
        <p><strong>Phone:</strong> +91-8837669464</p>
    </div>

    <!-- Contact Form -->
    <div class="contact-card">
        <h3>Send Us a Message</h3>

        <form action="#" method="post">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>

    <!-- Google Map -->
    <div class="contact-card map">
        <h3>Find Us on Map</h3>
        <iframe 
        src="https://maps.google.com/maps?q=6RP7+742,+Thalikkunu+Shiva+Temple+Rd,+Kacheri+Kunnu+Rd,+Mankave,+Kozhikode,+Kerala+673007&t=&z=15&ie=UTF8&iwloc=&output=embed">
        </iframe>
    </div>

</div>

<script>
function toggleMenu(){
    document.getElementById("navLinks").classList.toggle("show");
}
</script>

</body>
</html>
