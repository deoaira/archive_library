<div class="button-group mb-3">
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
    Add Record
  </button>
</div>
<div class="card">
  <div class="card-body">
    <h4 class="card-title">Students Table</h4>

    <div class="table-responsive">
      <table class="table table-hover expandable-table no-footer dataTable" id="myTable">
        <thead>
          <tr>
            <th>Student ID </th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Section</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>


          <?php foreach ($students as $student): ?>
            <tr>
              <td><?= htmlspecialchars($student['student_id']) ?></td>
              <td><?= htmlspecialchars($student['firstname']) ?></td>
              <td><?= htmlspecialchars($student['lastname']) ?></td>
              <td><?= htmlspecialchars($student['email']) ?></td>
              <td><?= htmlspecialchars($student['section']) ?></td>
              <td><label class="badge <?= ($student['status'] == 'inactive') ? 'bg-danger' : 'bg-success' ?>"><?= htmlspecialchars(ucfirst($student['status'])) ?></label></td>
              <td>
                <div class="dropdown">
                  <button class="btn btn-secondary btn-sm dropdown-toggle py-2" type="button" id="dropdownMenuSizeButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Action
                  </button>
                  <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3" style="">
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-info"
                      data-bs-toggle="modal"
                      data-bs-target="#editStudentModal"
                      data-id="<?= $student['student_id'] ?>"
                      data-firstname="<?= htmlspecialchars($student['firstname']) ?>"
                      data-lastname="<?= htmlspecialchars($student['lastname']) ?>"
                      data-email="<?= htmlspecialchars($student['email']) ?>"
                      data-section="<?= htmlspecialchars($student['section']) ?>"
                      data-status="<?= htmlspecialchars($student['status']) ?>"><i class="fa fa-edit"></i> Edit</a>
                    <a href="<?= BASE_URL ?>/students/delete/<?= $student['student_id'] ?>" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this record?');"><i class="fa fa-trash"></i> Delete</a>
                  </div>
                </div>
              </td>

            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add Record</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="card">
          <div class="card-body">
            <form action="addrecord" method="POST" class="forms-sample">
              <div class="form-group">
                <label for="exampleInputUsername1">First Name</label>
                <input name="firstname" type="text" class="form-control" id="exampleInputUsername1" placeholder="First Name">
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Last Name</label>
                <input name="lastname" type="text" class="form-control" id="exampleInputEmail1" placeholder="Last Name">
              </div>
              <div class="form-group">
                <label for="exampleInputPassword1">Email</label>
                <input name="email" type="email" class="form-control" id="exampleInputPassword1" placeholder="Email">
              </div>
              <div class="form-group">
                <label>Section</label>
                <input type="text" name="section" class="form-control" placeholder="Section">
              </div>
              <div class="form-group">
                <label>Status</label>
                <select name="status" id="status" class="form-control">
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                </select>
              </div>


          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
      </form>
    </div>
  </div>
</div>


<!-- Edit Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= BASE_URL ?>/students/update" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Student</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="student_id" id="edit-id">
        <label for="edit-firstname">First Name</label>
        <input class="form-control mb-2" name="firstname" id="edit-firstname" required>
        <label for="edit-lastname">Last Name</label>
        <input class="form-control mb-2" name="lastname" id="edit-lastname" required>
        <label for="edit-email">Email</label>
        <input class="form-control mb-2" name="email" id="edit-email" required>
        <label for="edit-section">Section</label>
        <input class="form-control mb-2" name="section" id="edit-section" required>
        <label for="edit-status">Status</label>
        <select class="form-control py-3" name="status" id="edit-status">
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary" type="submit">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.getElementById('editStudentModal').addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget;

    document.getElementById('edit-id').value = button.dataset.id;
    document.getElementById('edit-firstname').value = button.dataset.firstname;
    document.getElementById('edit-lastname').value = button.dataset.lastname;
    document.getElementById('edit-email').value = button.dataset.email;
    document.getElementById('edit-section').value = button.dataset.section;
    document.getElementById('edit-status').value = button.dataset.status;
  });
</script>