<h2>Reports Page</h2>
<div class="button-group mb-3 mt-3">
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createReport">Create Report</button>

</div>
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Reports Table</h4>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Type</th>
                        <th>File Name</th>
                        <th>Name</th>
                        <th>Date Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    
                    <?php foreach ($reports as $index => $report): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($report['report_type']) ?></td>
                            <td><a href="uploads/<?= htmlspecialchars($report['file_name'])?>" target="_blank"><?= htmlspecialchars($report['file_name']) ?> </a></td>
                            <td><?= htmlspecialchars($report['name']) ?></td>
                            <td><?= htmlspecialchars($report['created_at']) ?></td>
                        </tr>

                    <?php endforeach; ?>

            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="createReport" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Create Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="card">
                    <div class="card-body">
                        <form action="create-report" method="POST" enctype="multipart/form-data" class="forms-sample">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Report Type</label>
                                <select name="report_type" id="reportType" class="form-control p-3">
                                    <option value="Student">Accident</option>
                                    <option value="Inventory">Inventory</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Name</label>
                                <input name="name" type="text" class="form-control" id="exampleInputEmail1" placeholder="Name">
                            </div>
                            <div class="form-group">
                                <label for="report-file">Report File</label>
                                <input name="file_name" type="file" class="form-control" id="report-file" placeholder="Report File">
                            </div>
                            
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>
