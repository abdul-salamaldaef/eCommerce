<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <!-- Brand -->
    <a class="navbar-brand" href="dashboard.php"><?php echo lang('HOME_ADMIN') ?></a>

    <!-- Toggler -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#app-nav" aria-controls="app-nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar links -->
    <div class="collapse navbar-collapse" id="app-nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="categories.php"><?php echo lang('CATEGORIES') ?></a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="itemsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <?php echo lang('ITEMS') ?>
          </a>
          <ul class="dropdown-menu" aria-labelledby="itemsDropdown">
            <li>
              <a class="dropdown-item" href="items.php">
                <?php echo 'All Items' ?>
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="items.php?do=Approve">
                <?php echo 'Activate' ?>
              </a>
            </li>
          </ul>
        </li>

        <!-- Members -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="membersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <?php echo "Members" ?>
          </a>
          <ul class="dropdown-menu" aria-labelledby="membersDropdown">
            <li>
              <a class="dropdown-item" href="members.php?do=Pending">
                <?php echo "Pending" ?>
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="members.php">
                <?php echo "All Members" ?>
              </a>
            </li>
          </ul>
        </li>
   
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="commentsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <?php echo 'Comments' ?>
          </a>
          <ul class="dropdown-menu" aria-labelledby="commentsDropdown">
            <li>
              <a class="dropdown-item" href="comments.php?do=Approve">
                <?php echo 'Padding' ?>
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="comments.php">
                <?php echo "All Comments" ?>
              </a>
            </li>
          </ul>
        </li>
    </ul>

    <!-- User dropdown -->
    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Admin
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
          <li><a  class="dropdown-item"href="../index.php">Visit Shop</a></li>
          <li><a class="dropdown-item" href="members.php?do=Edit&userid=<?php echo $_SESSION['ID'] ?>">Edit Profile</a></li>
          <li><a class="dropdown-item" href="#">Settings</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
        </ul>
      </li>
    </ul>
  </div>

  </div>
</nav>
