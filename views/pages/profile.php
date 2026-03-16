<div class="container-xl px-4 mt-4">
    
    <hr class="mt-0 mb-4">
    <?php
    $profileImage = ASSET_URL . '/images/faces/face28.jpg';
    if (!empty($user['profile_img_name'])) {
        $profileImage = 'uploads/' . rawurlencode($user['profile_img_name']);
    }
    ?>
    <div class="row">
        <div class="col-xl-4">
            <div class="card mb-4 mb-xl-0">
                <div class="card-header">Profile Picture</div>
                <div class="card-body text-center"> <img class="img-account-profile rounded-circle mb-2" width="315" height="315" src="<?= htmlspecialchars($profileImage, ENT_QUOTES, 'UTF-8') ?>" alt="Profile picture">

                    <div class="small font-italic text-muted mb-4">JPG or PNG no larger than 5 MB</div> <button class="btn btn-primary" type="button" onclick="triggerFileInput()">Upload new image</button>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">Account Details</div>
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data" action="<?= BASE_URL ?>/profile-save">
                        <input type="file" class="form-control mb-3 d-none" id="profilePicture" name="profilePicture" accept=".jpg,.jpeg,.png,.webp">
                        <input type="hidden" name="id" value="<?= htmlspecialchars((string)\Core\Auth::id(), ENT_QUOTES, 'UTF-8') ?>">
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1" for="inputFirstName">First name</label>
                                <input class="form-control" id="inputFirstName" type="text" name="firstname" placeholder="Enter your first name" value="<?= htmlspecialchars((string)($user['firstname'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1" for="inputLastName">Last name</label>
                                <input class="form-control" id="inputLastName" type="text" name="lastname" placeholder="Enter your last name" value="<?= htmlspecialchars((string)($user['lastname'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="small mb-1" for="inputEmailAddress">Email address</label>
                            <input class="form-control" id="inputEmailAddress" type="email" name="email" placeholder="Enter your email address" value="<?= htmlspecialchars((string)($user['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1" for="inputPhone">Phone number</label>
                                <input class="form-control" id="inputPhone" type="tel" name="phone" placeholder="Enter your phone number" value="<?= htmlspecialchars((string)($user['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>

                        <?php if (\Core\Auth::guard() === 'student'): ?>
                        <div class="mb-3">
                            <label class="small mb-1" for="inputSchoolId">School ID</label>
                            <input class="form-control" id="inputSchoolId" type="text" name="school_id" placeholder="Enter your school ID" value="<?= htmlspecialchars((string)($user['school_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1" for="inputAddress">Address</label>
                            <input class="form-control" id="inputAddress" type="text" name="address" placeholder="Enter your address" value="<?= htmlspecialchars((string)($user['address'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1" for="inputSection">Section</label>
                            <input class="form-control" id="inputSection" type="text" name="section" placeholder="Enter your section" value="<?= htmlspecialchars((string)($user['section'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1" for="inputUsername">Username</label>
                            <input class="form-control" id="inputUsername" type="text" name="username" placeholder="Enter your username" value="<?= htmlspecialchars((string)($user['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <?php endif; ?>

                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1" for="inputNewPassword">New Password</label>
                                <input class="form-control" id="inputNewPassword" type="password" name="new_password" placeholder="Leave blank to keep current password">
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1" for="inputConfirmPassword">Confirm Password</label>
                                <input class="form-control" id="inputConfirmPassword" type="password" name="confirm_password" placeholder="Confirm new password">
                            </div>
                        </div>

                        <button class="btn btn-primary" type="submit">Save changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('profilePicture').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.querySelector('.img-account-profile').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    function triggerFileInput() {
        document.getElementById('profilePicture').click();
    }
</script>
