<h3>Update User</h3>

<?php $s = $student ?? []; ?>

<div class="card-body">
  <form action="user-update" method="POST" class="forms-sample" enctype="multipart/form-data">
    <input type="hidden" name="student_id" value="<?= htmlspecialchars((string)($s['student_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

    <div class="form-group">
      <label for="schoolIdInput">Student ID (School ID)</label>
      <input type="text" class="form-control" id="schoolIdInput" placeholder="School ID" name="school_id" required value="<?= htmlspecialchars((string)($s['school_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
      <label for="firstnameInput">Firstname</label>
      <input type="text" class="form-control" id="firstnameInput" placeholder="Firstname" name="firstname" required value="<?= htmlspecialchars((string)($s['firstname'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
      <label for="lastnameInput">Lastname</label>
      <input type="text" class="form-control" id="lastnameInput" placeholder="Lastname" name="lastname" required value="<?= htmlspecialchars((string)($s['lastname'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
      <label for="emailInput">Email</label>
      <input type="email" class="form-control" id="emailInput" placeholder="Email" name="email" required value="<?= htmlspecialchars((string)($s['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
      <label for="sectionInput">Section</label>
      <input type="text" class="form-control" id="sectionInput" placeholder="Section" name="section" value="<?= htmlspecialchars((string)($s['section'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
      <label for="passwordInput">Reset Password (optional)</label>
      <input type="password" class="form-control" id="passwordInput" placeholder="Leave blank to keep current" name="password">
    </div>

    <?php
      $imgName = trim((string)($s['profile_img_name'] ?? ''));
      $imgSrc = ASSET_URL . '/images/favicon.png';
      if ($imgName !== '') {
        $safeName = basename($imgName);
        $ext = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));
        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
        if ($safeName !== '' && $isImage && strpos($safeName, '..') === false) {
          $imgSrc = BASE_URL . '/uploads/' . rawurlencode($safeName);
        }
      }
    ?>
    <div class="form-group">
      <label class="form-label d-block">Current Profile</label>
      <img
        src="<?= htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8') ?>"
        alt="Profile"
        width="96"
        height="96"
        style="object-fit: cover; border-radius: 50%;"
        onerror="this.onerror=null;this.src='<?= htmlspecialchars(ASSET_URL . '/images/favicon.png', ENT_QUOTES, 'UTF-8') ?>';"
      >
    </div>

    <div class="form-group">
      <label for="profilePictureInput">Profile Picture</label>
      <input type="file" class="form-control" id="profilePictureInput" name="profilePicture" accept=".jpg,.jpeg,.png,.webp">
    </div>

    <button type="submit" class="btn btn-primary me-2">Submit</button>
    <a class="btn btn-light" href="<?= BASE_URL ?>/user-management">Cancel</a>
  </form>
</div>
