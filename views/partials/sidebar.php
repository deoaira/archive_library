<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <?php $authUser = \Core\Auth::user(); ?>
    <?php $role = $authUser['role'] ?? 'user'; ?>
    <li class="nav-item">
      <a class="nav-link" href="<?= ($role === 'admin') ? 'dashboard' : 'user-dashboard' ?>">
        <i class="icon-grid menu-icon"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>

    <?php if ($role === 'admin'): ?>
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#book-catalog-menu" aria-expanded="false" aria-controls="book-catalog-menu">
        <i class="icon-book menu-icon"></i>
        <span class="menu-title">Book Catalog</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="book-catalog-menu" data-bs-parent="#sidebar">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="book-catalog">View Books</a></li>
          <li class="nav-item"><a class="nav-link" href="add-book">Add Books</a></li>
          <li class="nav-item"><a class="nav-link" href="update-book">Update Books</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link" href='book-request' aria-expanded="false">
        <i class="ti-clipboard menu-icon"></i>
        <span class="menu-title">Book Request</span>

      </a>

    </li>
    <li class="nav-item">
      <a class="nav-link" href='book-return-management' aria-expanded="false">
        <i class="icon-layout menu-icon"></i>
        <span class="menu-title">Borrowing and <br> Return Management</span>

      </a>

    </li>
    
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#user-management-menu" aria-expanded="false" aria-controls="user-management-menu">
        <i class="ti-user menu-icon"></i>
        <span class="menu-title">User Management</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="user-management-menu" data-bs-parent="#sidebar">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="user-management">View Users</a></li>
          <li class="nav-item"><a class="nav-link" href="add-user">Add Users</a></li>
          <li class="nav-item"><a class="nav-link" href="update-user">Update Users</a></li>
        </ul>
      </div>
    </li>
  
    <li class="nav-item">
      <a class="nav-link" href='reports' aria-expanded="false">
        <i class="icon-file menu-icon"></i>
        <span class="menu-title">Reports</span>

      </a>

    </li>
    <?php else: ?>
      <li class="nav-item">
      <a class="nav-link" href="profile" aria-expanded="false">
        <i class="icon-head menu-icon"></i>
        <span class="menu-title">Profile</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="browse-books" aria-expanded="false">
        <i class="icon-search menu-icon"></i>
        <span class="menu-title">Browse Books</span>
      </a>
    </li>

   

    <li class="nav-item">
      <a class="nav-link" href="track-books" aria-expanded="false">
        <i class="ti-map-alt menu-icon"></i>
        <span class="menu-title">Track Books</span>
      </a>
    </li>

    
    <?php endif; ?>

  </ul>
</nav>
