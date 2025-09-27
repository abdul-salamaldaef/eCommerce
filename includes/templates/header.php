
<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<title><?php getTitle(); ?></title>
		<!-- Font Awesome CDN -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
		<link rel="stylesheet" href="<?php echo $css ?>bootstrap.min.css" />
		<link rel="stylesheet" href="<?php echo $css ?>frontend.css" />
		<link rel="icon" type="image/png" href="layout/images/shopping.png">

	</head>
	<body>
        <div class="upper-bar">
            <div class="container">
                <?php if (isset($_SESSION['user'])): ?>
                    <div class="dropdown">
                        <a href="#" class="user-menu d-flex align-items-center" data-bs-toggle="dropdown">
                            <?php
                            $stmt = $con->prepare("SELECT Avatar FROM users WHERE UserID = ?");
                            $stmt->execute([$_SESSION['uid']]); // uid = رقم المستخدم المسجّل دخوله
                            $row = $stmt->fetch();
                            $avatar = (!empty($row['Avatar'])) ? htmlspecialchars($row['Avatar']) : 'default.png';?>
                            <img src="admin/uploads/avatars/<?php echo $avatar?>" alt="User Avatar" class="user-avatar">
                            <span class="username"><?php echo htmlspecialchars($sessionUser); ?></span>
                            <i class="fa-solid fa-caret-down ms-1"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php"><i class="fa-solid fa-user me-2"></i> My Profile</a></li>
                            <li><a class="dropdown-item" href="newad.php"><i class="fa-solid fa-plus me-2"></i> New Add</a></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
                        </ul>
                    </div>

                    <?php 
                        $userStatus = checkUserStatus($sessionUser);
                        if($userStatus == 1): ?>
                            <span class="membership-alert">Your Membership Needs Activation By Admin</span>
                    <?php endif; ?>

                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-primary btn-sm">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Login / Sign Up
                    </a>
                <?php endif; ?>
            </div>
        </div>


        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <!-- Brand -->
                <a class="navbar-brand" href="index.php"><?php echo lang('HOME_ADMIN'); ?></a>

                <!-- Toggler -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#app-nav" aria-controls="app-nav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navbar links -->
                <div class="collapse navbar-collapse" id="app-nav">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        
                        <?php $getCat = getAllFrom('*' , 'categories' , 'WHERE Parent = 0' ,'', 'ID');
                        foreach ($getCat as $cat): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="categories.php?pageid=<?php echo $cat['ID']; ?>">
                                    <?php echo htmlspecialchars($cat['Name']); ?>
                                </a>
                            </li>
                        <?php endforeach;?>
                    </ul>
                </div>
            </div>
        </nav>
