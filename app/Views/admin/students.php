<?= $this->extend('admin/layout'); ?>
<?= $this->section('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-primary mb-0">Manage Students</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
        <i class="bi bi-plus-circle"></i> Add Student
    </button>
</div>

<div class="card p-3 shadow-sm">
    <table class="table table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Student No</th>
                <th>Full Name</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($students)): ?>
                <?php foreach($students as $s): ?>
                    <tr>
                        <td><?= esc($s['student_id']) ?></td>
                        <td><?= esc($s['student_number']) ?></td>
                        <td><?= esc($s['fullname']) ?></td>
                        <td><?= esc($s['course']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editStudentModal<?= $s['student_id'] ?>">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>

                            <a href="<?= base_url('admin/deleteStudent/'.$s['student_id']) ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this student?');">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">No students found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="<?= base_url('admin/addStudent') ?>" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Add Student</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label class="form-label">Student Number</label>
              <input name="student_number" class="form-control" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input name="fullname" class="form-control" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Course</label>
              <input name="course" class="form-control" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Password</label>
              <input name="password" type="password" class="form-control" required>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary">Save Student</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Student Modals (moved outside table for layering fix) -->
<?php foreach($students as $s): ?>
<div class="modal fade" id="editStudentModal<?= $s['student_id'] ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="<?= base_url('admin/updateStudent/'.$s['student_id']) ?>" class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title">Edit Student</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label class="form-label">Student Number</label>
              <input name="student_number" class="form-control" value="<?= esc($s['student_number']) ?>" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input name="fullname" class="form-control" value="<?= esc($s['fullname']) ?>" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Course</label>
              <input name="course" class="form-control" value="<?= esc($s['course']) ?>" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Password (Leave blank to keep current)</label>
              <input name="password" type="password" class="form-control">
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-warning text-white">Update</button>
      </div>
    </form>
  </div>
</div>
<?php endforeach; ?>

<?= $this->endSection(); ?>
