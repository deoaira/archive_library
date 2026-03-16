<h2>Reports</h2>

<div class="card mb-3">
    <div class="card-body">
        <h4 class="card-title mb-2">Report Flow</h4>
        <p class="card-description mb-0">Select report type → Generate report → Show report</p>
    </div>
</div>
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
                        <th>Action</th>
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
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-secondary btn-sm dropdown-toggle py-2" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <form action="<?= BASE_URL ?>/report-delete" method="POST" onsubmit="return confirm('Delete this report?');">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <input type="hidden" name="report_id" value="<?= htmlspecialchars((string)($report['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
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
                                    <option value="Borrowing">Borrowing</option>
                                    <option value="Overdue">Overdue</option>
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
                <button type="submit" class="btn btn-primary">Generate Report</button>
            </div>
            </form>
        </div>
    </div>
</div>
