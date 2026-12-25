<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - CampusKart</title>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/homepageStyles.css">
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/sellpageStyles.css">
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/theme.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="<?php echo URLROOT; ?>/pages/index" class="logo">CampusKart</a>
            <ul class="nav-links">
                <li><a href="<?php echo URLROOT; ?>/products/listings">Back to Listings</a></li>
            </ul>
            <div class="user-actions">
                <div class="profile-dropdown">
                    <?php if(!empty($data['user']->profile_image)): ?>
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
                        <a href="<?php echo URLROOT; ?>/users/account" class="menu-item"><span class="icon">&#128100;</span> Account</a>
                        <a href="<?php echo URLROOT; ?>/products/listings" class="menu-item"><span class="icon">&#128230;</span> My Listings</a>
                        <a href="<?php echo URLROOT; ?>/products/notifications" class="menu-item"><span class="icon">&#128276;</span> Notifications</a>
                        <a href="<?php echo URLROOT; ?>/users/messages" class="menu-item"><span class="icon">&#128172;</span> Messages</a>
                        <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                            <a href="<?php echo URLROOT; ?>/admin/index" class="menu-item" style="color: red; font-weight: bold; background-color: #fff0f0;">
                                <span class="icon">&#128736;</span> Admin Panel
                            </a>
                            <hr>
                        <?php endif; ?>
                        <hr>
                        <a href="<?php echo URLROOT; ?>/users/logout" class="menu-item logout"><span class="icon">&#128682;</span> Sign Out</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="sell-container">
            <div class="form-header">
                <h2>Edit Listing</h2>
            </div>

            <form action="<?php echo URLROOT; ?>/products/edit/<?php echo e($data['id']); ?>" method="POST" enctype="multipart/form-data">
                
                <div class="form-section">
                    <label>Product Title</label>
                    <input type="text" name="title" value="<?php echo e($data['title']); ?>" required>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Price (Tk)</label>
                            <input type="number" name="price" value="<?php echo e($data['price']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category" required>
                                <?php foreach (['Books' => 'Books', 'Stationery' => 'Stationery', 'Electronics' => 'Electronics', 'Accessories' => 'Accessories', 'Furniture' => 'Furniture', 'Others' => 'Home Rent'] as $value => $label): ?>
                                    <option value="<?php echo $value; ?>" <?php echo ($data['category'] == $value) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <label>Condition</label>
                    <div class="radio-group">
                        <?php foreach (['New' => 'Brand New', 'Used' => 'Used (Like New)', 'Old' => 'Used (Fair)'] as $value => $label): ?>
                            <label><input type="radio" name="condition" value="<?php echo $value; ?>" <?php echo ($data['condition'] == $value) ? 'checked' : ''; ?> required> <?php echo $label; ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-section">
                    <label>Description</label>
                    <textarea name="description" rows="5" required><?php echo e($data['description']); ?></textarea>
                </div>

                <div class="form-section">
                    <?php $hasPhoto = !empty($data['image']) && $data['image'] != 'no_image.png'; ?>
                    <label><?php echo $hasPhoto ? 'Change Photo (Optional)' : 'Upload Photo (Required)'; ?></label>
                    <div class="upload-box">
                        <input type="file" name="product_image" accept=".jpg, .jpeg, .png" <?php echo $hasPhoto ? '' : 'required'; ?>>
                        <p>Click to upload new image</p>
                    </div>
                    <?php if($hasPhoto): ?>
                        <p style="font-size: 13px; color: green; margin-top: 5px;">&#10003; Current Image exists</p>
                    <?php endif; ?>
                    <?php if(!empty($data['image_err'])): ?>
                        <p class="error-msg" style="display: block;">&#9888; A valid photo is required! Please upload a JPG, JPEG, or PNG image.</p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="submit-ad-btn">Update Listing</button>
            </form>
        </div>
    </div>


</body>
</html>