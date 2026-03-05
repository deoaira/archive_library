<h2>Inventory Management</h2>
<div class="button-group m-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItem">Add Item</button>
</div>
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Inventory Table</h4>

        <div class="table-responsive">
            <table class="table table-hover dataTables expandable-table no-footer">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Product Name</th>
                        <th>Product Description</th>
                        <th>Product Quantity</th>
                        <th>Product Price</th>
                        <th>Date</th>

                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['sku'] ?></td>
                            <td><?= $item['product_name'] ?></td>
                            <td><?= $item['product_description'] ?></td>
                            <td><?= $item['product_qty'] ?></td>
                            <td><?= $item['product_price'] ?></td>
                            <td><?= date('F j, Y', strtotime($item['created_at'])) ?></td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="addItem" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="card">
                    <div class="card-body">
                        <form action="addItem" method="POST" class="forms-sample">
                            <div class="form-group">
                                <label for="sku">SKU</label>
                                <input name="sku" type="text" class="form-control" id="sku" placeholder="SKU">
                            </div>
                            <div class="form-group">
                                <label for="product_name">Product Name</label>
                                <input name="product_name" type="text" class="form-control" id="product_name" placeholder="Product Name">
                            </div>
                            <div class="form-group">
                                <label for="product_description">Product Description</label>
                                <input name="product_description" type="text" class="form-control" id="product_description" placeholder="Product Description">
                            </div>
                            <div class="form-group">
                                <label for="product_qty">Product Quantity</label>
                                <input name="product_qty" type="number" class="form-control" id="product_qty" placeholder="Product Quantity">
                            </div>
                            <div class="form-group">
                                <label for="product_price">Product Price</label>
                                <input name="product_price" type="number" step="0.01" class="form-control" id="product_price" placeholder="Product Price">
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