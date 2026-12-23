<?php
session_start();

// Protect dashboard
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$adminUser = $_SESSION['admin_user'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Govt. L.P School Kacherikkunnu</title>

  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      margin: 0;
      background: #f4f6f9;
      color: #333;
    }

    /* HEADER */
    .topbar {
      background: #1e88e5;
      color: #fff;
      padding: 15px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .topbar h1 {
      font-size: 1.2rem;
      margin: 0;
    }

    .logout {
      color: #fff;
      text-decoration: none;
      background: rgba(255,255,255,0.2);
      padding: 6px 14px;
      border-radius: 6px;
      font-size: 0.9rem;
    }

    .logout:hover {
      background: rgba(255,255,255,0.35);
    }

    /* LAYOUT */
    .container {
      display: grid;
      grid-template-columns: 240px 1fr;
      min-height: calc(100vh - 56px);
    }

    /* SIDEBAR */
    .sidebar {
      background: #232529;
      color: #cbd5e1;
      padding: 20px;
    }

    .sidebar h3 {
      font-size: 0.95rem;
      margin-bottom: 15px;
      color: #93c5fd;
    }

    .sidebar a {
      display: block;
      color: #cbd5e1;
      text-decoration: none;
      padding: 10px 12px;
      border-radius: 6px;
      margin-bottom: 6px;
      font-size: 0.9rem;
    }

    .sidebar a:hover {
      background: #334155;
    }

    /* MAIN */
    .main {
      padding: 25px;
    }

    .welcome {
      margin-bottom: 25px;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }

    .card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .card h4 {
      margin: 0 0 10px;
      color: #1e88e5;
    }

    .card p {
      font-size: 0.9rem;
      color: #555;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .container {
        grid-template-columns: 1fr;
      }

      .sidebar {
        display: none;
      }
    }
    a {
  text-decoration: none;
}
  </style>
</head>
<body>

  <div class="topbar">
    <h1>Admin Dashboard</h1>
    <a href="logout.php" class="logout">Logout</a>
  </div>

  <div class="container">
    <aside class="sidebar">
      <h3>Admin Panel</h3>
      <a href="#" class="active">Dashboard</a>
      <a href="admin/admin_gallery.php">Gallery</a>
      <a href="admin/admin_announcements.php">Announcements</a>
      <a href="admin/admin_exam.php">Exams</a>
      
      <a href="admin/admin_qualified_list.php">Results</a>
      <a href="logout.php">Logout</a> 
    </aside>

    <main class="main">
      <div class="welcome">
        <h2>Welcome, <?php echo htmlspecialchars($adminUser); ?> 👋</h2>
        <p>Use the dashboard to manage the school website content.</p>
      </div>

      <div class="cards">
        <div class="card">
          <a href="admin/admin_gallery.php"><h4>Gallery</h4></a>
          <p>Add new photos of school events and activities.</p>
        </div>

        <div class="card">
          <a href="admin/admin_announcements.php"><h4>Announcements</h4></a>
          <p>Add or remove school announcements.</p>
        </div>

        <div class="card">
          <a href="admin/admin_exam.php"><h4>Exams</h4></a>
          <p>Add new exams and manage questions.</p>
        </div>

        <div class="card">
          <a href="admin/admin_qualified_list.php"><h4>Results</h4></a>
          <p>View and manage exam results.</p>
        </div>
      </div>
    </main>
  </div>

</body>
</html>