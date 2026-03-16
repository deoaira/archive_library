<h3>Add Book</h3>

                <div class="card-body">
                  
                 
                  <form action="save-book" method="POST" class="forms-sample" enctype="multipart/form-data">
                    <div class="form-group">
                      <label for="isbnInput">ISBN</label>
                      <input type="text" class="form-control" id="isbnInput" placeholder="ISBN" name="isbn" required>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputName1">Title</label>
                      <input type="text" class="form-control" id="exampleInputName1" placeholder="Name" name="title" required >
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Author</label>
                      <input type="text" class="form-control" id="exampleInputEmail3" placeholder="Author" name="author" required>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword4">Category</label>
                      <input type="text" class="form-control" id="exampleInputPassword4" placeholder="Category" name="category" required>
                    </div>
                    <div class="form-group">
                      <label for="exampleSelectGender">Copies</label>
                        <input type="number" class="form-control" id="exampleSelectGender" placeholder="Copies" name="copies" required>
                    </div>
                    <div class="form-group">
                      <label>  Available</label>
                        <input type="number" class="form-control" placeholder="Available" name="available" required>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputCity1">Location Rack</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Location Rack " name="location_rack" required>
                    </div>
                    <div class="form-group">
                      <label for="bookBannerInput">Book Banner Image</label>
                      <input type="file" class="form-control" id="bookBannerInput" name="book_banner_image" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">Submit</button>
                    <button class="btn btn-light">Cancel</button>
                  </form>
                </div>
              
