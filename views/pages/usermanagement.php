<h2>User Management</h2>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">View Users</h4>

    <div class="table-responsive text-nowrap">
      <table class="table table-hover" id="myTable">
        <thead class="table-light">
          <tr>
            <th>Student ID</th>
            <th>Firstname</th>
            <th>Lastname</th>
            <th>Email</th>
            <th>Section</th>
            <th>Books Borrowed Count</th>
            <th>Last Borrowed Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          <?php if (empty($students ?? [])): ?>
            <tr>
              <td colspan="8" class="text-muted">No student accounts found.</td>
            </tr>
          <?php else: ?>
            <?php foreach (($students ?? []) as $s): ?>
              <tr>
                <td><?= htmlspecialchars((string)($s['school_id'] ?? ($s['student_id'] ?? '')), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)($s['firstname'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)($s['lastname'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)($s['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)($s['section'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)($s['books_borrowed_count'] ?? 0), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)($s['last_borrowed_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                  <div class="dropdown">
                    <button class="btn btn-secondary btn-sm dropdown-toggle py-2" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      Action
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item text-info" href="<?= BASE_URL ?>/update-user?student_id=<?= htmlspecialchars((string)($s['student_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">Edit</a>
                      <form method="POST" action="<?= BASE_URL ?>/student-delete" onsubmit="return confirm('Delete this student account?');">
                        <input type="hidden" name="_method" value="DELETE">
                        <input type="hidden" name="student_id" value="<?= htmlspecialchars((string)($s['student_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                    </div>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
