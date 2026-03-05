<div class="card">
    <div class="card-body position-relative">
        <span class="mdi mdi-crown-circle fs-4 text-warning" style="position: absolute; top: 1rem; right:1rem;"></span>
        <h4 class="card-title">Table with contextual classes</h4>
        <p class="card-description">
            Add class <code>.table-{color}</code>
        </p>
        
        <div class="table-responsive pt-3">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>
                            Product ID
                        </th>
                        <th>
                            Product Name
                        </th>
                        <th>
                            Product Description
                        </th>
                        <th>
                            Product Price
                        </th>
                        <th>
                            Created At
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars($product['product_id']) ?></td>
                            <td><?= htmlspecialchars($product['product_name']) ?></td>
                            <td><?= htmlspecialchars($product['product_description']) ?></td>
                            <td><?= htmlspecialchars($product['product_price']) ?></td>
                            <td><?= htmlspecialchars($product['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>

                    
                </tbody>
            </table>
        </div>
    </div>
</div>