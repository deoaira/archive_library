<h2>Book Return Management</h2>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">Borrowing & Return Records</h4>

    <div class="table-responsive text-nowrap">
      <table class="table table-hover" id="myTable">
        <thead class="table-light">
          <tr>
            <th>Book Image</th>
            <th>Book ID</th>
            <th>Book Name</th>
            <th>Borrower</th>
            <th>Date Borrowed</th>
            <th>Return Date</th>
            <th>Duration (Days)</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          <?php if (empty($borrowings ?? [])): ?>
            <tr>
              <td colspan="8" class="text-muted">No borrowing records yet. Approve a request first.</td>
            </tr>
          <?php else: ?>
            <?php foreach (($borrowings ?? []) as $row): ?>
              <?php
                $status = (string)($row['status'] ?? 'Borrowed');
                $badgeClass = 'bg-primary';
                if ($status === 'Overdue') $badgeClass = 'bg-danger';
                if ($status === 'Returned') $badgeClass = 'bg-info text-dark';

                $borrower = trim((string)($row['requester_name'] ?? ''));
                $borrowerEmail = trim((string)($row['requester_email'] ?? ''));
                if ($borrower === '') $borrower = 'Unknown';

                $bannerName = trim((string)($row['book_banner_image'] ?? ''));
                $bannerSrc = ASSET_URL . '/images/favicon.png';
                if ($bannerName !== '') {
                  $safeName = basename($bannerName);
                  $ext = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));
                  $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
                  if ($safeName !== '' && $isImage && strpos($safeName, '..') === false) {
                    $bannerSrc = BASE_URL . '/uploads/' . rawurlencode($safeName);
                  }
                }

                $borrowingId = (int)($row['id'] ?? 0);
                $isStudentBorrower = (($row['requester_guard'] ?? '') === 'student');
                $suspendedUntilRaw = trim((string)($row['student_suspended_until'] ?? ''));
                $isSuspended = false;
                $suspendedLabel = '';
                if ($suspendedUntilRaw !== '') {
                  $ts = strtotime($suspendedUntilRaw);
                  if ($ts !== false && $ts > time()) {
                    $isSuspended = true;
                    $suspendedLabel = date('M d, Y h:i A', $ts);
                  }
                }
              ?>
              <tr>
                <td>
                  <img
                    src="<?= htmlspecialchars($bannerSrc, ENT_QUOTES, 'UTF-8') ?>"
                    alt="Book banner"
                    width="54"
                    height="32"
                    style="object-fit: cover; border-radius: 4px;"
                    onerror="this.onerror=null;this.src='<?= htmlspecialchars(ASSET_URL . '/images/favicon.png', ENT_QUOTES, 'UTF-8') ?>';"
                  >
                </td>
                <td><?= htmlspecialchars((string)($row['book_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)($row['book_title'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                  <?= htmlspecialchars($borrower, ENT_QUOTES, 'UTF-8') ?>
                  <?php if ($borrowerEmail !== ''): ?>
                    <div class="text-muted small"><?= htmlspecialchars($borrowerEmail, ENT_QUOTES, 'UTF-8') ?></div>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars((string)($row['borrow_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)($row['return_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)($row['days'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                  <span class="badge <?= htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></span>

                  <?php if ($borrowingId > 0): ?>
                    <div class="dropdown mt-2">
                      <button class="btn btn-secondary btn-sm dropdown-toggle py-2" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" <?= $status === 'Returned' ? 'disabled' : '' ?>>
                        Action
                      </button>
                      <div class="dropdown-menu">
                        <?php if (in_array($status, ['Borrowed', 'Overdue'], true)): ?>
                          <form method="POST" action="<?= BASE_URL ?>/borrowing-status" onsubmit="return confirm('Mark as Returned? This will increase book availability.');">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="borrowing_id" value="<?= htmlspecialchars((string)$borrowingId, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="status" value="Returned">
                            <button type="submit" class="dropdown-item text-success">Returned</button>
                          </form>
                        <?php endif; ?>

                        <?php if ($status === 'Borrowed'): ?>
                          <form method="POST" action="<?= BASE_URL ?>/borrowing-status" onsubmit="return confirm('Set as Overdue? This will suspend the student account for 1 week.');">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="borrowing_id" value="<?= htmlspecialchars((string)$borrowingId, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="status" value="Overdue">
                            <button type="submit" class="dropdown-item text-danger">Overdue</button>
                          </form>
                        <?php endif; ?>

                        <?php if ($status === 'Returned'): ?>
                          <span class="dropdown-item-text text-muted">No actions available</span>
                        <?php endif; ?>
                      </div>
                    </div>

                    <?php if ($status === 'Overdue' && $isStudentBorrower): ?>
                      <?php if ($isSuspended): ?>
                        <div class="text-muted small mt-2">Suspended until: <?= htmlspecialchars($suspendedLabel, ENT_QUOTES, 'UTF-8') ?></div>
                      <?php endif; ?>

                      <form method="POST" action="<?= BASE_URL ?>/student-suspend" class="mt-2" onsubmit="return confirm('Suspend this student for 1 week?');">
                        <input type="hidden" name="_method" value="PATCH">
                        <input type="hidden" name="borrowing_id" value="<?= htmlspecialchars((string)$borrowingId, ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="btn btn-app-overdue btn-sm py-2">
                          <?= $isSuspended ? 'Extend Suspension (1 week)' : 'Suspend Account (1 week)' ?>
                        </button>
                      </form>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
