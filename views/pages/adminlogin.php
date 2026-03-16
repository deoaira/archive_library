<html lang="en">

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-start py-5 px-4 px-sm-5">
              <div class="brand-logo">
                <img src="<?= ASSET_URL ?>/images/Logo.png" class="app-auth-logo" alt="Logo">
              </div>
              
              <h4>Admin Portal</h4>
              <h6 class="fw-light">Sign in as admin to continue.</h6>
              <form method="POST" action="<?= BASE_URL ?>/admin/login" class="pt-3">
                <div class="form-group">
                  <input name="email" type="email" class="form-control form-control-lg" id="adminEmail" placeholder="Email">
                </div>
                <div class="form-group">
                  <input name="password" type="password" class="form-control form-control-lg" id="adminPassword" placeholder="Password">
                </div>
                <div class="mt-3 d-grid gap-2">
                  <button class="btn btn-block btn-primary btn-lg fw-medium auth-form-btn" type="submit">SIGN IN</button>
                </div>
                <div class="text-center mt-4 fw-light">
                  Not an admin? <a href="<?= BASE_URL ?>/login" class="text-primary">User login</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
