<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel | Grade System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f4f6f9; }
    .sidebar {
      position: fixed;
      top: 0; left: 0;
      width: 250px; height: 100vh;
      background: #0d6efd;
      color: white;
      padding-top: 1.5rem;
    }
    .sidebar h4 {
      font-weight: 700;
      text-align: center;
      margin-bottom: 2rem;
    }
    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 10px 20px;
      margin: 5px 10px;
      border-radius: 6px;
    }
    .sidebar a:hover, .sidebar a.active {
      background: rgba(255,255,255,0.2);
    }
    .content {
      margin-left: 260px;
      padding: 2rem;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4>🎓 Admin Panel</h4>
    <a href="<?= base_url('admin/dashboard') ?>" class="<?= (uri_string() == 'admin/dashboard') ? 'active' : '' ?>">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="<?= base_url('admin/students') ?>" class="<?= (uri_string() == 'admin/students') ? 'active' : '' ?>">
      <i class="bi bi-person-lines-fill"></i> Manage Students
    </a>
    <a href="<?= base_url('admin/subjects') ?>" class="<?= (uri_string() == 'admin/subjects') ? 'active' : '' ?>">
      <i class="bi bi-book"></i> Manage Subjects
    </a>
    <a href="<?= base_url('admin/grades') ?>" class="<?= (uri_string() == 'admin/grades') ? 'active' : '' ?>">
      <i class="bi bi-award"></i> Assign Grades
    </a>
    <hr>

    <a href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-left"></i> Logout</a>
  </div>

  <!-- Main content -->
  <div class="content">
    <?= $this->renderSection('content') ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
