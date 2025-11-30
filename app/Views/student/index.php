<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Grade Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* Global styles */
    body {
      background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      font-family: "Poppins", sans-serif;
    }

    /* Navigation bar */
    .navbar {
      background-color: #2e7d32;
      padding: 0.75rem 2rem;
      width: 100%;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      position: fixed;
      top: 0;
      z-index: 10;
    }

    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
      font-size: 1.25rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .navbar-brand i {
      font-size: 1.5rem;
    }

    /* Card styles */
    .portal-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      padding: 2rem;
      width: 100%;
      max-width: 480px;
      margin-top: 7rem;
      transition: all 0.3s ease;
    }

    .portal-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .header-icon {
      font-size: 3.5rem;
      color: #43a047;
    }

    .btn-primary {
      background-color: #43a047;
      border: none;
      font-weight: 500;
    }

    .btn-primary:hover {
      background-color: #388e3c;
    }

    .footer-links a {
      color: #2e7d32;
      text-decoration: none;
    }

    .footer-links a:hover {
      text-decoration: underline;
    }

    .form-label {
      color: #2e7d32;
    }
  </style>
</head>

<body>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <i class="bi bi-mortarboard"></i> Student Grades System
      </a>
    </div>
  </nav>

  <!-- Main Portal Card -->
  <div class="portal-card text-center">
    <div class="mb-3">
      <i class="bi bi-person-lines-fill header-icon"></i>
    </div>
    <h3 class="text-success mb-3 fw-bold">Student Grade Portal</h3>
    <p class="text-muted mb-4">Enter your details to view your academic grades.</p>

    <?php if(session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('student/view-grades') ?>" method="post">
      <div class="mb-3 text-start">
        <label class="form-label fw-semibold"><i class="bi bi-person-badge"></i> Student Number</label>
        <input type="text" class="form-control" name="student_number" placeholder="e.g. 2025-0001" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label fw-semibold"><i class="bi bi-person"></i> Full Name</label>
        <input type="text" class="form-control" name="fullname" placeholder="e.g. Juan Dela Cruz" required>
      </div>
      <div class="mb-4 text-start">
        <label class="form-label fw-semibold"><i class="bi bi-journal-bookmark"></i> Course</label>
        <input type="text" class="form-control" name="course" placeholder="e.g. BS Information Technology" required>
      </div>

      <button class="btn btn-primary w-100 py-2"><i class="bi bi-eye"></i> View Grades</button>
    </form>

    <div class="footer-links mt-4">
      <p class="text-muted mb-1">Need help? Contact your department office.</p>
      <a href="<?= base_url('/logout') ?>"><i class="bi bi-box-arrow-in-left"></i> Back to Login</a>
    </div>
  </div>

</body>
</html>
