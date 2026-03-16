<?php
$authUser = \Core\Auth::user();
$stats = $stats ?? [
  'totalBooks' => 0,
  'totalStudents' => 0,
  'activeBorrowings' => 0,
  'pendingRequests' => 0,
  'overdueReturns' => 0,
];

$name = 'Admin';
if (!empty($authUser['firstname']) || !empty($authUser['lastname'])) {
  $name = trim(($authUser['firstname'] ?? '') . ' ' . ($authUser['lastname'] ?? ''));
} elseif (!empty($authUser['name'])) {
  $name = $authUser['name'];
} elseif (!empty($authUser['email'])) {
  $name = $authUser['email'];
}
?>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">Welcome, <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h4>
    <p class="card-description mb-0">
      Use the menu to manage books and users, view requests, and check reports.
    </p>
  </div>
</div>

<div class="row mt-4">
  <div class="col-md-4 col-lg-2 mb-3 mb-lg-0">
    <div class="card app-stat-card app-stat-card--books">
      <div class="card-body">
        <div class="app-stat-title">Total Books</div>
        <div class="app-stat-value"><?= (int)($stats['totalBooks'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4 col-lg-2 mb-3 mb-lg-0">
    <div class="card app-stat-card app-stat-card--students">
      <div class="card-body">
        <div class="app-stat-title">Total Students</div>
        <div class="app-stat-value"><?= (int)($stats['totalStudents'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4 col-lg-3 mb-3 mb-lg-0">
    <div class="card app-stat-card app-stat-card--active">
      <div class="card-body">
        <div class="app-stat-title">Active Borrowings</div>
        <div class="app-stat-value"><?= (int)($stats['activeBorrowings'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
    <div class="card app-stat-card app-stat-card--pending">
      <div class="card-body">
        <div class="app-stat-title">Pending Requests</div>
        <div class="app-stat-value"><?= (int)($stats['pendingRequests'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-lg-2">
    <div class="card app-stat-card app-stat-card--overdue">
      <div class="card-body">
        <div class="app-stat-title">Overdue Returns</div>
        <div class="app-stat-value"><?= (int)($stats['overdueReturns'] ?? 0) ?></div>
      </div>
    </div>
  </div>
</div>
