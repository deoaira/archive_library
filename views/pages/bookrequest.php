<h2>Book Request</h2>

<?php if (\Core\Auth::role() === 'admin'): ?>
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Submitted Requests</h4>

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
            <?php if (empty($adminRequests ?? [])): ?>
              <tr>
                <td colspan="8" class="text-muted">No submitted requests yet.</td>
              </tr>
            <?php else: ?>
              <?php foreach (($adminRequests ?? []) as $row): ?>
                <?php
                  $status = (string)($row['status'] ?? 'Pending');
                  $reason = (string)($row['rejection_reason'] ?? '');
                  $badgeClass = 'bg-warning text-dark';
                  if ($status === 'Approved') $badgeClass = 'bg-success';
                  if ($status === 'Rejected') $badgeClass = 'bg-danger';
                  if ($status === 'Returned') $badgeClass = 'bg-info text-dark';
                  if ($status === 'Overdue') $badgeClass = 'bg-danger';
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
                    <?php if ($status === 'Rejected' && $reason !== ''): ?>
                      <div class="text-muted small mt-1">Reason: <?= htmlspecialchars($reason, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                    <?php if ($status === 'Pending'): ?>
                      <div class="dropdown mt-2">
                        <button class="btn btn-secondary btn-sm dropdown-toggle py-2" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Action
                        </button>
                        <div class="dropdown-menu">
                          <form method="POST" action="<?= BASE_URL ?>/book-request-status">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="request_id" value="<?= htmlspecialchars((string)($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="status" value="Approved">
                            <button type="submit" class="dropdown-item text-success">Approve</button>
                          </form>
                          <div class="dropdown-divider"></div>
                          <h6 class="dropdown-header">Reject reason</h6>
                          <form method="POST" action="<?= BASE_URL ?>/book-request-status" onsubmit="return confirm('Reject: Out of stock?');">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="request_id" value="<?= htmlspecialchars((string)($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="status" value="Rejected">
                            <input type="hidden" name="reason" value="Out of stock">
                            <button type="submit" class="dropdown-item text-danger">Out of stock</button>
                          </form>
                          <form method="POST" action="<?= BASE_URL ?>/book-request-status" onsubmit="return confirm('Reject: Book reserved?');">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="request_id" value="<?= htmlspecialchars((string)($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="status" value="Rejected">
                            <input type="hidden" name="reason" value="Book reserved">
                            <button type="submit" class="dropdown-item text-danger">Book reserved</button>
                          </form>
                          <form method="POST" action="<?= BASE_URL ?>/book-request-status" onsubmit="return confirm('Reject: Invalid request?');">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="request_id" value="<?= htmlspecialchars((string)($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="status" value="Rejected">
                            <input type="hidden" name="reason" value="Invalid request">
                            <button type="submit" class="dropdown-item text-danger">Invalid request</button>
                          </form>
                        </div>
                      </div>
                    <?php else: ?>
                      <div class="text-muted small mt-1">No actions available</div>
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
<?php else: ?>
  <?php if (empty($requests ?? [])): ?>
    <div class="alert alert-info mb-3">
      No requested books yet. Go to <a href="<?= BASE_URL ?>/browse-books">Browse Books</a> to request.
    </div>
  <?php else: ?>
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Requested Books</h4>
        <p class="card-description mb-3">
          Borrowing duration: <strong><?= htmlspecialchars((string)($days ?? ''), ENT_QUOTES, 'UTF-8') ?></strong> day(s)
        </p>

        <div class="table-responsive">
          <table class="table table-hover" id="myTable">
            <thead>
              <tr>
                <th>Book ID</th>
                <th>Title</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (($requests ?? []) as $req): ?>
                <tr>
                  <td><?= htmlspecialchars((string)($req['book_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars((string)($req['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php endif; ?>
<?php endif; ?>
