<?= $this->extend('admin/layout'); ?>
<?= $this->section('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-primary mb-0">Manage Grades</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGradeModal">
        <i class="bi bi-plus-circle"></i> Add Grades
    </button>
</div>

<div class="card p-3 shadow-sm">
    <table class="table table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Subject</th>
                <th>Grade</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($grades)): ?>
                <?php foreach ($grades as $g): ?>
                    <tr>
                        <td><?= esc($g['grade_id']) ?></td>
                        <td><?= esc($g['fullname']) ?></td>
                        <td><?= esc($g['subject_name']) ?></td>
                        <td><?= esc($g['grade']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning editGradeBtn"
                                data-student="<?= $g['student_id'] ?>"
                                data-fullname="<?= $g['fullname'] ?>">
                                <i class="bi bi-pencil"></i> Edit All
                            </button>
                            <a href="<?= base_url('admin/deleteGrade/'.$g['grade_id']) ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this grade?');">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">No grades found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Grade Modal -->
<div class="modal fade" id="addGradeModal" tabindex="-1" aria-labelledby="addGradeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" action="<?= base_url('admin/addGrade') ?>" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Assign Grades</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label class="form-label">Student</label>
              <select name="student_id" class="form-select" required>
                  <option value="">Select Student</option>
                  <?php foreach($students as $st): ?>
                      <option value="<?= $st['student_id'] ?>"><?= $st['fullname'] ?></option>
                  <?php endforeach; ?>
              </select>
          </div>

          <div id="subject-grades-container">
              <label class="form-label">Subjects & Grades</label>
              <?php foreach($subjects as $sb): ?>
              <div class="d-flex align-items-center mb-2 border rounded p-2">
                  <div class="form-check me-3">
                      <input class="form-check-input" type="checkbox" name="subject_ids[]" value="<?= $sb['subject_id'] ?>" id="subject<?= $sb['subject_id'] ?>">
                      <label class="form-check-label" for="subject<?= $sb['subject_id'] ?>">
                          <?= $sb['subject_name'] ?>
                      </label>
                  </div>
                  <input type="text" name="grades[<?= $sb['subject_id'] ?>]" class="form-control form-control-sm w-25 ms-auto" placeholder="Enter grade">
              </div>
              <?php endforeach; ?>
              <small class="text-muted">Check subjects and assign their grades.</small>
          </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary">Save Grades</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Grade Modal -->
<div class="modal fade" id="editGradeModal" tabindex="-1" aria-labelledby="editGradeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" action="<?= base_url('admin/updateGradesForStudent') ?>" class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Edit All Grades for <span id="editStudentName"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="editGradesContainer">
          <!-- Will be loaded via AJAX -->
          <p class="text-muted text-center">Loading subjects and grades...</p>
      </div>
      <div class="modal-footer">
        <input type="hidden" name="student_id" id="editStudentId">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-warning">Update Grades</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Handle "Edit All" click
    document.querySelectorAll('.editGradeBtn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const studentId = this.dataset.student;
            const studentName = this.dataset.fullname;
            document.getElementById('editStudentName').innerText = studentName;
            document.getElementById('editStudentId').value = studentId;

            // Fetch the student's grades
            const res = await fetch('<?= base_url("admin/getStudentGrades/") ?>' + studentId);
            const html = await res.text();

            document.getElementById('editGradesContainer').innerHTML = html;
            new bootstrap.Modal(document.getElementById('editGradeModal')).show();
        });
    });
});
</script>

<?= $this->endSection(); ?>
