<h2>Browse Books</h2>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">Available Books</h4>
    <p class="card-description mb-3">Browse the library catalog.</p>

    <div class="table-responsive">
      <table class="table table-hover" id="myTable">
        <thead>
          <tr>
            <th>Book Image</th>
            <th>Book ID</th>
            <th>ISBN</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Copies</th>
            <th>Available</th>
            <th>Location Rack</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (($books ?? []) as $book) : ?>
            <?php
              $bannerName = trim((string)($book['book_banner_image'] ?? ''));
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
              <td><?= htmlspecialchars((string)($book['book_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars((string)($book['isbn'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars((string)($book['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars((string)($book['author'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars((string)($book['category'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars((string)($book['copies'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars((string)($book['available'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars((string)($book['location_rack'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
              <td>
                <button
                  type="button"
                  class="btn btn-primary btn-sm py-2 js-add-request"
                  data-book-id="<?= htmlspecialchars((string)($book['book_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                  data-book-title="<?= htmlspecialchars((string)($book['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                  data-bs-toggle="modal"
                  data-bs-target="#browsebooksModal"
                >Request</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

   
  </div>
</div>

<div class="modal fade" id="browsebooksModal" tabindex="-1" aria-labelledby="browsebooksModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form class="modal-content" method="POST" action="<?= BASE_URL ?>/book-request" id="bookRequestForm">
      <div class="modal-header">
        <h5 class="modal-title" id="browsebooksModalLabel">Request Books</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="requests_json" id="requests_json" value="[]">

        <div class="mb-3">
          
          <div class="table-responsive">
            <table class="table table-sm table-hover mb-0" id="requestedBooksTable">
              <thead>
                <tr>
                  <th style="width: 90px;">Book ID</th>
                  <th>Title</th>
                  <th style="width: 90px;">Remove</th>
                </tr>
              </thead>
              <tbody id="requestedBooksTbody">
                <tr>
                  <td colspan="3" class="text-muted">No books selected yet.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label" for="requestDays">Days</label>
            <select class="form-select" id="requestDays" name="days" required>
              <option value="1">1 day</option>
              <option value="2">2 days</option>
              <option value="3">3 days</option>
              <option value="4">4 days</option>
              <option value="5">5 days</option>
              <option value="6">6 days</option>
              <option value="7">7 days</option>
            </select>
          </div>
        </div>

        <div class="mb-2">
          <label class="form-label">Terms &amp; Conditions</label>
          <div class="border rounded p-3" style="max-height: 180px; overflow: auto;">
            <p class="mb-2"><strong>Library Borrowing Terms</strong></p>
            <ol class="mb-0 ps-3">
              <li>Borrowing is subject to book availability.</li>
              <li>Please return books on or before the selected day(s).</li>
              <li>Damaged or lost items may incur penalties.</li>
              <li>Requests are subject to approval by the library admin.</li>
              <li>If a book becomes overdue, your account may be suspended for 1 week.</li>
            </ol>
          </div>
        </div>

        <div class="form-check mt-3 d-flex align-items-center ps-0">
          <input class="form-check-input ms-0 me-1 mt-0" type="checkbox" value="1" id="acceptTerms" name="accept_terms">
          <label class="form-check-label mb-0" for="acceptTerms">I agree to the Terms &amp; Conditions</label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-success" id="submitRequestBtn" disabled>Submit</button>
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
  (function() {
    const storageKey = 'requested_books_v1';

    const tbody = document.getElementById('requestedBooksTbody');
    const requestsJsonInput = document.getElementById('requests_json');
    const acceptTerms = document.getElementById('acceptTerms');
    const submitBtn = document.getElementById('submitRequestBtn');

    function loadRequested() {
      try {
        const raw = sessionStorage.getItem(storageKey);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed : [];
      } catch (e) {
        return [];
      }
    }

    function saveRequested(items) {
      sessionStorage.setItem(storageKey, JSON.stringify(items));
    }

    function setSubmitEnabled(items) {
      const hasItems = items.length > 0;
      submitBtn.disabled = !(hasItems && acceptTerms.checked);
    }

    function renderRequested() {
      const items = loadRequested();
      requestsJsonInput.value = JSON.stringify(items);

      if (items.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3" class="text-muted">No books selected yet.</td></tr>';
        setSubmitEnabled(items);
        return;
      }

      tbody.innerHTML = items.map((it) => {
        const id = String(it.book_id ?? '');
        const title = String(it.title ?? '');
        return (
          '<tr>' +
            '<td>' + id.replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;') + '</td>' +
            '<td>' + title.replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;') + '</td>' +
            '<td><button type="button" class="btn btn-danger btn-sm js-remove-request" data-book-id="' + id + '">Remove</button></td>' +
          '</tr>'
        );
      }).join('');

      setSubmitEnabled(items);
    }

    function addRequested(bookId, title) {
      const items = loadRequested();
      const idNum = Number(bookId);
      if (!Number.isFinite(idNum)) return;

      if (items.some((x) => Number(x.book_id) === idNum)) {
        return;
      }

      items.push({ book_id: idNum, title: title || '' });
      saveRequested(items);
      renderRequested();
    }

    document.addEventListener('click', function(e) {
      const addBtn = e.target.closest('.js-add-request');
      if (addBtn) {
        addRequested(addBtn.dataset.bookId, addBtn.dataset.bookTitle);
        return;
      }

      const removeBtn = e.target.closest('.js-remove-request');
      if (removeBtn) {
        const idNum = Number(removeBtn.dataset.bookId);
        const items = loadRequested().filter((x) => Number(x.book_id) !== idNum);
        saveRequested(items);
        renderRequested();
      }
    });

    acceptTerms.addEventListener('change', function() {
      setSubmitEnabled(loadRequested());
    });

    // When the modal is shown, refresh the requested list.
    const modalEl = document.getElementById('browsebooksModal');
    if (modalEl) {
      modalEl.addEventListener('show.bs.modal', renderRequested);
    } else {
      renderRequested();
    }

  })();
</script>
