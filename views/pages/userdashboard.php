<?php
$authUser = \Core\Auth::user();
$stats = $stats ?? [
  'borrowedBooks' => 0,
  'pendingRequests' => 0,
  'overdueBooks' => 0,
  'totalRequests' => 0,
];

$name = 'User';
if (!empty($authUser['firstname']) || !empty($authUser['lastname'])) {
  $name = trim(($authUser['firstname'] ?? '') . ' ' . ($authUser['lastname'] ?? ''));
} elseif (!empty($authUser['name'])) {
  $name = $authUser['name'];
} elseif (!empty($authUser['email'])) {
  $name = $authUser['email'];
}
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Welcome, <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h4>
        <p class="card-description mb-0">
          Use the menu to request books, view your profile, and check updates.
        </p>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
    <div class="card app-stat-card app-stat-card--active">
      <div class="card-body">
        <div class="app-stat-title">My Borrowed Books</div>
        <div class="app-stat-value"><?= (int)($stats['borrowedBooks'] ?? 0) ?></div>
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
  <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
    <div class="card app-stat-card app-stat-card--overdue">
      <div class="card-body">
        <div class="app-stat-title">Overdue Books</div>
        <div class="app-stat-value"><?= (int)($stats['overdueBooks'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card app-stat-card app-stat-card--requests">
      <div class="card-body">
        <div class="app-stat-title">Total Requests Made</div>
        <div class="app-stat-value"><?= (int)($stats['totalRequests'] ?? 0) ?></div>
      </div>
    </div>
  </div>
</div>
