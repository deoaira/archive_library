<h3>Add Book</h3>

                <div class="card-body">
                  
                  
                  <form action="book-update" method="POST" class="forms-sample" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $book['book_id'] ?>">
                    <div class="form-group">
                      <label for="isbnInput">ISBN</label>
                      <input type="text" class="form-control" id="isbnInput" placeholder="ISBN" name="isbn" required value="<?= htmlspecialchars((string)($book['isbn'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputName1">Title</label>
                      <input type="text" class="form-control" id="exampleInputName1" placeholder="Name" name="title" required value="<?= $book['title'] ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Author</label>
                      <input type="text" class="form-control" id="exampleInputEmail3" placeholder="Author" name="author" required value="<?= $book['author'] ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword4">Category</label>
                      <input type="text" class="form-control" id="exampleInputPassword4" placeholder="Category" name="category" required value="<?= $book['category'] ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleSelectGender">Copies</label>
                        <input type="number" class="form-control" id="exampleSelectGender" placeholder="Copies" name="copies" required value="<?= $book['copies'] ?>">
                    </div>
                    <div class="form-group">
                      <label>  Available</label>
                        <input type="number" class="form-control" placeholder="Available" name="available" required value="<?= $book['available'] ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputCity1">Location Rack</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Location Rack " name="location_rack" required value="<?= $book['location_rack'] ?>"   >
                    </div>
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
                    <div class="form-group">
                      <label class="form-label d-block">Current Banner</label>
                      <img
                        src="<?= htmlspecialchars($bannerSrc, ENT_QUOTES, 'UTF-8') ?>"
                        alt="Book banner"
                        width="96"
                        height="54"
                        style="object-fit: cover; border-radius: 6px;"
                        onerror="this.onerror=null;this.src='<?= htmlspecialchars(ASSET_URL . '/images/favicon.png', ENT_QUOTES, 'UTF-8') ?>';"
                      >
                    </div>
                    <div class="form-group">
                      <label for="bookBannerInput">Book Banner Image</label>
                      <input type="file" class="form-control" id="bookBannerInput" name="book_banner_image" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">Submit</button>
                    <button class="btn btn-light">Cancel</button>
                  </form>
                </div>
              
