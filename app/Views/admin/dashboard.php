<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Grade System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #007bff 0%, #0056d2 100%);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .sidebar h4 {
            font-weight: 600;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            margin: 12px 0;
            padding: 8px 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .sidebar a i {
            margin-right: 10px;
            font-size: 1.1rem;
        }

        .sidebar .logout {
            color: #ffb3b3;
        }

        .main-content {
            margin-left: 260px;
            padding: 40px;
        }

        .main-content h2 {
            color: #007bff;
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div>
            <h4><i class="bi bi-mortarboard-fill me-2"></i>Admin Panel</h4>
            <hr class="text-white">

            <a href="<?= base_url('admin/students') ?>"><i class="bi bi-person-lines-fill"></i> Manage Students</a>
            <a href="<?= base_url('admin/subjects') ?>"><i class="bi bi-book-half"></i> Manage Subjects</a>
            <a href="<?= base_url('admin/grades') ?>"><i class="bi bi-clipboard-check"></i> Assign Grades</a>
        </div>

        <div>
            <a href="<?= base_url('logout') ?>" class="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <h2>🎓 Welcome to the Grade System Admin Dashboard</h2>
        <p class="text-secondary">Use the sidebar to manage students, subjects, and grades efficiently.</p>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-center p-4">
                    <i class="bi bi-person-lines-fill text-primary display-5 mb-2"></i>
                    <h5>Manage Students</h5>
                    <p class="text-muted">Add, view, or remove students.</p>
                    <a href="<?= base_url('admin/students') ?>" class="btn btn-primary btn-sm">Go</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center p-4">
                    <i class="bi bi-book-half text-success display-5 mb-2"></i>
                    <h5>Manage Subjects</h5>
                    <p class="text-muted">Create and organize subjects.</p>
                    <a href="<?= base_url('admin/subjects') ?>" class="btn btn-success btn-sm">Go</a>
                </div>
                <!-- Activity Logs Section -->
<div class="bg-white shadow-sm rounded-3 p-4 mt-4 d-flex justify-content-between align-items-center">
  <div>
    <h6 class="mb-1 fw-bold">
      <i class="bi bi-list-check text-info"></i> Activity Logs
    </h6>
    <p class="mb-0 text-muted">View all system activities.</p>
  </div>
  <a href="<?= site_url('admin/logs') ?>" class="btn btn-info text-white px-4">
    <i class="bi bi-eye"></i> View Logs
  </a>
</div>
            </div>
            <div class="col-md-4">
                <div class="card text-center p-4">
                    <i class="bi bi-clipboard-check text-warning display-5 mb-2"></i>
                    <h5>Assign Grades</h5>
                    <p class="text-muted">Record and update student grades.</p>
                    <a href="<?= base_url('admin/grades') ?>" class="btn btn-warning btn-sm text-white">Go</a>
                </div>
                


                
                <div class="card mt-4 p-3 shadow-sm border-0">
  <div class="d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center">
      <i class="bi bi-gear-fill text-primary fs-4 me-2"></i>
      <div>
        <strong>System Mode</strong><br>
        <?php 
          $system = (new \App\Models\SystemModel())->first(); 
          $mode = strtoupper($system['system_mode']);
          $isOnline = $mode === 'ONLINE';
        ?>
        <small class="text-muted">
          Current: 
          <span class="fw-bold <?= $isOnline ? 'text-success' : 'text-danger' ?>">
            <?= $mode ?>
          </span>
        </small>
      </div>
    </div>

    <a href="<?= base_url('admin/toggle-system') ?>" 
       class="btn <?= $isOnline ? 'btn-success' : 'btn-danger' ?> rounded-pill px-4 fw-semibold d-flex align-items-center">
      <i class="bi <?= $isOnline ? 'bi-wifi' : 'bi-tools' ?> me-2"></i> 
      <?= $isOnline ? 'Online' : 'Maintenance' ?>
    </a>
  </div>
</div>




            </div>
        </div>
    </div>

</body>
</html>
