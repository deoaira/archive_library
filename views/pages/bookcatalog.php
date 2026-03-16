<h2>Book Catalog Management</h2>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">Books Table</h4>

    <div class="table-responsive">
      <table class="table table-hover expandable-table no-footer dataTable" id="myTable">
        <thead>
          <tr>
            <th>Book Image</th>
            <th>Book ID </th>
            <th>ISBN</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Copies</th>
            <th>Available</th>
            <th>Location Rack</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book) : ?>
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
                <td><?= $book['book_id'] ?></td>
                <td><?= htmlspecialchars((string)($book['isbn'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $book['title'] ?></td>
                <td><?= $book['author'] ?></td>
                <td><?= $book['category'] ?></td>
                <td><?= $book['copies'] ?></td>
                <td><?= $book['available'] ?></td>
                <td><?= $book['location_rack'] ?></td>
                <td>
                <div class="dropdown">
                  <button class="btn btn-secondary btn-sm dropdown-toggle py-2" type="button" id="dropdownMenuSizeButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Action
                  </button>
                  <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3" style="">
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-info" href="<?= BASE_URL ?>/update-book?book_id=<?= $book['book_id'] ?>"><i class="fa fa-edit"></i> Edit</a>
                    <form action="<?= BASE_URL ?>/book-delete" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
                      <input type="hidden" name="_method" value="DELETE">
                      <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
                      <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete</button>
                    </form>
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
