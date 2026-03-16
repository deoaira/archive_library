<h2>Track Books</h2>

<?php if (empty($requests ?? [])): ?>
  <div class="alert alert-info mb-3">
    No tracked requests yet. Go to <a href="<?= BASE_URL ?>/browse-books">Browse Books</a> to submit a request.
  </div>
<?php else: ?>
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Submitted Requests</h4>

      <div class="table-responsive">
        <table class="table table-hover" id="myTable">
          <thead>
            <tr>
              <th>Book Image</th>
              <th>Book ID</th>
              <th>Title</th>
              <th>Borrow Date</th>
              <th>Return Date</th>
              <th>Borrowing Duration</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (($requests ?? []) as $req): ?>
              <?php
                $bookId = (int)($req['book_id'] ?? 0);
                $bannerName = trim((string)($req['book_banner_image'] ?? ''));
                $bannerSrc = ASSET_URL . '/images/favicon.png';
                if ($bannerName !== '') {
                  $safeName = basename($bannerName);
                  $ext = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));
                  $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
                  if ($safeName !== '' && $isImage && strpos($safeName, '..') === false) {
                    $bannerSrc = BASE_URL . '/uploads/' . rawurlencode($safeName);
                  }
                }

                $isLegacy = (bool)($useLegacySession ?? false);
                $title = $isLegacy ? (string)($req['title'] ?? '') : (string)($req['book_title'] ?? '');
                $borrowDate = $isLegacy ? (string)($legacyBorrowDate ?? '-') : (string)($req['borrow_date'] ?? '-');
                $returnDate = $isLegacy ? (string)($legacyReturnDate ?? '-') : (string)($req['return_date'] ?? '-');
                $days = $isLegacy ? (string)($legacyDays ?? '-') : (string)($req['days'] ?? '-');

                $status = $isLegacy ? 'Pending' : (string)($req['status'] ?? 'Pending');
                $reason = $isLegacy ? '' : (string)($req['rejection_reason'] ?? '');
                $badgeClass = 'bg-warning text-dark';
                if ($status === 'Approved') $badgeClass = 'bg-success';
                if ($status === 'Rejected') $badgeClass = 'bg-danger';
                if ($status === 'Returned') $badgeClass = 'bg-info text-dark';
                if ($status === 'Overdue') $badgeClass = 'bg-danger';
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
                <td><?= htmlspecialchars((string)($req['book_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($borrowDate, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($returnDate, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($days, ENT_QUOTES, 'UTF-8') ?> day(s)</td>
                <td>
                  <span class="badge <?= htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></span>
                  <?php if ($status === 'Rejected' && $reason !== ''): ?>
                    <div class="text-muted small mt-1">Reason: <?= htmlspecialchars($reason, ENT_QUOTES, 'UTF-8') ?></div>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php endif; ?>
