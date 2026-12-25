<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusKart - Sell Item</title>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/homepageStyles.css">
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/sellpageStyles.css">
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/theme.css">
</head>

<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="<?php echo URLROOT; ?>/pages/index" class="logo">CampusKart</a>
            <ul class="nav-links">
                <li><a href="<?php echo URLROOT; ?>/pages/index">Back to Home</a></li>
            </ul>

            <div class="user-actions">
                <div class="profile-dropdown">
                    <?php if (!empty($data['user']->profile_image)): ?>
                        <img src="<?php echo URLROOT; ?>/img/profiles/<?php echo e($data['user']->profile_image); ?>"
                            style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid white; cursor: pointer;">
                    <?php else: ?>
                        <div class="avatar-circle">
                            <?php echo e(substr($data['user']->fullname, 0, 1)); ?>
                        </div>
                    <?php endif; ?>

                    <div class="dropdown-menu">
                        <div class="user-info">
                            <strong><?php echo e($data['user']->fullname); ?></strong>
                            <small>Student</small>
                        </div>
                        <hr>
                        <a href="<?php echo URLROOT; ?>/users/account" class="menu-item">
                            <span class="icon">&#128100;</span> Account
                        </a>
                        <a href="<?php echo URLROOT; ?>/products/listings" class="menu-item">
                            <span class="icon">&#128230;</span> My Listings
                        </a>
                        <a href="<?php echo URLROOT; ?>/products/notifications" class="menu-item">
                            <span class="icon">&#128276;</span> Notifications
                        </a>
                        <a href="<?php echo URLROOT; ?>/users/messages" class="menu-item"><span class="icon">&#128172;</span> Messages</a>
                        </a>
                        <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                            <a href="<?php echo URLROOT; ?>/admin/index" class="menu-item" style="color: red; font-weight: bold; background-color: #fff0f0;">
                                <span class="icon">&#128736;</span> Admin Panel
                            </a>
                            <hr>
                        <?php endif; ?>
                        <hr>
                        <a href="<?php echo URLROOT; ?>/users/logout" class="menu-item logout">
                            <span class="icon">&#128682;</span> Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="sell-container">
            <div class="form-header">
                <h2>Rehome Your Essentials</h2>
                <p>Seamlessly trade your unused items with the student community</p>
            </div>

            <form action="<?php echo URLROOT; ?>/products/add" method="POST" enctype="multipart/form-data">

                <div class="form-section">
                    <h3>Item Details</h3>

                    <label>Product Title</label>
                    <input type="text" name="title" placeholder="e.g. Casio fx-991ES Plus Calculator" value="<?php echo e($data['title'] ?? ''); ?>" required>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Price (Tk)</label>
                            <input type="number" name="price" placeholder="e.g. 500" value="<?php echo e($data['price'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category" required>
                                <option value="" disabled <?php echo empty($data['category']) ? 'selected' : ''; ?>>Select Category</option>
                                <?php foreach (['Books' => 'Books', 'Stationery' => 'Stationery', 'Electronics' => 'Electronics', 'Accessories' => 'Accessories', 'Furniture' => 'Furniture', 'Others' => 'Home Rent'] as $value => $label): ?>
                                    <option value="<?php echo $value; ?>" <?php echo (($data['category'] ?? '') == $value) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <label>Condition</label>
                    <div class="radio-group">
                        <?php $condition = !empty($data['condition']) ? $data['condition'] : 'Used'; ?>
                        <?php foreach (['New' => 'Brand New', 'Used' => 'Used (Like New)', 'Old' => 'Used (Fair)'] as $value => $label): ?>
                            <label><input type="radio" name="condition" value="<?php echo $value; ?>" <?php echo ($condition == $value) ? 'checked' : ''; ?>> <?php echo $label; ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-section">
                    <label>Description</label>
                    <textarea name="description" rows="5"
                        placeholder="Describe your item... (e.g. Used for 1 semester, minor scratches)"
                        required><?php echo e($data['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-section">
                    <label>Upload Photo (Required, Max 1)</label>

                    <div class="upload-box" id="drop-area">
                        <input type="file" name="product_image" id="file-upload" accept=".jpg, .jpeg, .png" required>

                        <div class="upload-content" id="upload-content">
                            <p>Drag & drop or click to upload</p>
                            <small style="color:#888;">(.jpg, .png, .jpeg only)</small>
                        </div>

                        <img id="preview-img" src="" alt="Image Preview" style="display: none; max-width: 100%; max-height: 200px; margin-top: 10px;">
                    </div>

                    <p class="error-msg" id="file-error" <?php echo !empty($data['image_err']) ? 'style="display: block;"' : ''; ?>>
                        &#9888; A valid photo is required! Please upload a JPG, JPEG, or PNG image.
                    </p>
                </div>

                <button type="submit" class="submit-ad-btn">Sell Now</button>

            </form>
        </div>
    </div>

    <script src="<?php echo URLROOT; ?>/js/sellPage.js"></script>

</body>

</html>