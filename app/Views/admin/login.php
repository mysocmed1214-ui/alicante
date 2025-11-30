<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login | Grade System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 p-4 bg-white shadow rounded" style="max-width: 450px;">
  <h3 class="text-center text-primary mb-4">👨‍💼 Admin Login</h3>

  <?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <!-- Updated form action to match Admin controller auth() -->
  <form action="<?= base_url('admin/auth') ?>" method="post">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <!-- Frontend = username, will match hardcoded 'admin' -->
      <input type="text" class="form-control" name="username" placeholder="admin" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <!-- Frontend = password, will match hardcoded 'admin123' -->
      <input type="password" class="form-control" name="password" placeholder="admin123" required>
    </div>
    <button class="btn btn-primary w-100">Login</button>
  </form>

  <div class="text-center mt-3">
    <a href="<?= base_url('login') ?>" class="text-decoration-none">Login as Student</a>
  </div>
</div>
</body>
</html>
