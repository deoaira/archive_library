<!DOCTYPE html>
<html lang="en">

<head>
    <?php $styleVersion = @filemtime(__DIR__ . '/../../public/assets/css/style.css') ?: time(); ?>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($title ?? 'My App') ?></title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="<?= ASSET_URL ?>/vendors/feather/feather.css">
    <link rel="stylesheet" href="<?= ASSET_URL ?>/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="<?= ASSET_URL ?>/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="<?= ASSET_URL ?>/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= ASSET_URL ?>/vendors/mdi/css/materialdesignicons.min.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- <link rel="stylesheet" href="<?= ASSET_URL ?>/vendors/datatables.net-bs4/dataTables.bootstrap4.css"> -->
    <!-- <link rel="stylesheet" href="<?= ASSET_URL ?>/vendors/datatables.net-bs5/dataTables.bootstrap5.css"> -->
    <link rel="stylesheet" href="<?= ASSET_URL ?>/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" type="text/css" href="<?= ASSET_URL ?>/js/select.dataTables.min.css">
    <link rel="stylesheet" href="<?= ASSET_URL ?>/css/jquery.dataTables.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="<?= ASSET_URL ?>/css/style.css?v=<?= $styleVersion ?>">
    <!-- endinject -->
    <link rel="shortcut icon" href="<?= ASSET_URL ?>/images/favicon.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <head>

    <body>


        <main class="container-scroller">
            <?php require __DIR__ . '/../partials/navbar.php'; ?>
            <div class="container-fluid page-body-wrapper">
                <!-- partial:partials/_sidebar.html -->
                <?php require __DIR__ . '/../partials/sidebar.php'; ?>
                <div class="main-panel">
                    <div class="content-wrapper">
                        <?= $content ?>
                    </div>
                </div>
            </div>
        </main>

        <script src="<?= ASSET_URL ?>/vendors/js/vendor.bundle.base.js"></script>
        <!-- endinject -->
        <!-- Plugin js for this page -->
        <script src="<?= ASSET_URL ?>/vendors/chart.js/chart.umd.js"></script>
        <!-- <script src="<?= ASSET_URL ?>/vendors/datatables.net/jquery.dataTables.js"></script> -->
        <!-- <script src="<?= ASSET_URL ?>/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script> -->
        <!-- <script src="<?= ASSET_URL ?>/vendors/datatables.net-bs5/dataTables.bootstrap5.js"></script> -->

        <!-- End plugin js for this page -->
        <!-- inject:js -->
        <script src="<?= ASSET_URL ?>/js/off-canvas.js"></script>
        <script src="<?= ASSET_URL ?>/js/template.js"></script>
        <script src="<?= ASSET_URL ?>/js/settings.js"></script>
        <script src="<?= ASSET_URL ?>/js/todolist.js"></script>
        <!-- endinject -->
        <!-- Custom js for this page-->
        <script src="<?= ASSET_URL ?>/js/jquery.cookie.js" type="text/javascript"></script>
        <script src="<?= ASSET_URL ?>/js/dashboard.js"></script>
        <script src="<?= ASSET_URL ?>/js/sweetalert2.all.min.js"></script>
        <script src="<?= ASSET_URL ?>/js/jquery.dataTables.js"></script>
        <script src="<?= ASSET_URL ?>/js/jquery.dataTables.min.js"></script>
        <!-- <script src="<?= ASSET_URL ?>/js/Chart.roundedBarCharts.js"></script> -->
        <!-- End custom js for this page-->
        <?php if ($alert = \Core\Flash::get('alert')): ?>

            <script>
                Swal.fire({
                    icon: <?= json_encode($alert['icon'] ?? 'info') ?>,
                    title: <?= json_encode($alert['title'] ?? '') ?>,
                    text: <?= json_encode($alert['text'] ?? ($alert['message'] ?? '')) ?>
                });
            </script>
        <?php endif; ?>
        <script>
            $(document).ready(function() {
                $('#myTable').DataTable({
                    paging: true,
                    searching: true,
                    ordering: true,
                    pageLength: 10,
                    lengthMenu: [5, 10, 25, 50],
                });
            });
        </script>

    </body>

</html>
