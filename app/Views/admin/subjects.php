<?= $this->extend('admin/layout'); ?>
<?= $this->section('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-primary mb-0">Subjects</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
        <i class="bi bi-plus-circle"></i> Add Subject
    </button>
</div>

<div class="card shadow-sm p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Subject Name</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($subjects)): ?>
                    <?php foreach ($subjects as $sub): ?>
                        <tr>
                            <td><?= esc($sub['subject_id']) ?></td>
                            <td><?= esc($sub['subject_name']) ?></td>
                            <td class="text-center">
                                <button 
                                    class="btn btn-sm btn-warning editBtn"
                                    data-id="<?= esc($sub['subject_id']) ?>"
                                    data-name="<?= esc($sub['subject_name']) ?>"
                                    data-bs-toggle="modal" data-bs-target="#editSubjectModal">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                <a href="<?= base_url('admin/deleteSubject/'.$sub['subject_id']) ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this subject?');">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-3">No subjects found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Subject Modal -->
<div class="modal fade" id="addSubjectModal" tabindex="-1" aria-labelledby="addSubjectModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" action="<?= base_url('admin/addSubject') ?>" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="addSubjectModalLabel">Add Subject</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label class="form-label">Subject Name</label>
              <input type="text" name="subject_name" class="form-control" placeholder="Enter subject name" required>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Subject</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Subject Modal -->
<div class="modal fade" id="editSubjectModal" tabindex="-1" aria-labelledby="editSubjectModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" action="<?= base_url('admin/updateSubject') ?>" class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="editSubjectModalLabel">Edit Subject</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
          <input type="hidden" name="subject_id" id="edit_subject_id">
          <div class="mb-3">
              <label class="form-label">Subject Name</label>
              <input type="text" name="subject_name" id="edit_subject_name" class="form-control" required>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-warning text-dark">Update Subject</button>
      </div>
    </form>
  </div>
</div>

<!-- Script to load modal data -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const editButtons = document.querySelectorAll('.editBtn');
    editButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');
            document.getElementById('edit_subject_id').value = id;
            document.getElementById('edit_subject_name').value = name;
        });
    });
});
</script>

<?= $this->endSection(); ?>
