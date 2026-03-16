<h3>Add User</h3>

<div class="card-body">
  <form action="save-user" method="POST" class="forms-sample">
    <div class="form-group">
      <label for="schoolIdInput">Student ID (School ID)</label>
      <input type="text" class="form-control" id="schoolIdInput" placeholder="School ID" name="school_id" required>
    </div>

    <div class="form-group">
      <label for="firstnameInput">Firstname</label>
      <input type="text" class="form-control" id="firstnameInput" placeholder="Firstname" name="firstname" required>
    </div>

    <div class="form-group">
      <label for="lastnameInput">Lastname</label>
      <input type="text" class="form-control" id="lastnameInput" placeholder="Lastname" name="lastname" required>
    </div>

    <div class="form-group">
      <label for="emailInput">Email</label>
      <input type="email" class="form-control" id="emailInput" placeholder="Email" name="email" required>
    </div>

    <div class="form-group">
      <label for="sectionInput">Section</label>
      <input type="text" class="form-control" id="sectionInput" placeholder="Section" name="section">
    </div>

    <div class="form-group">
      <label for="passwordInput">Password</label>
      <input type="password" class="form-control" id="passwordInput" placeholder="Password" name="password" required>
    </div>

    <button type="submit" class="btn btn-primary me-2">Submit</button>
    <a class="btn btn-light" href="<?= BASE_URL ?>/user-management">Cancel</a>
  </form>
</div>

