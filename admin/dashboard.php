<?php
ob_start();
session_start();

if (!isset($_SESSION['Username'])) {
    header('Location: index.php');
    exit();
}

$pageTitle = 'Dashboard';
include 'init.php';

$LatestUsers = GetLatest('users' , 'UserID');
$LatestItems = GetLatest('items' , 'Item_ID');
?>
<div class="main-content">
    <div class="container home-stats">
        <h1 class="text-center mt-5 mb-5"><?php echo $pageTitle; ?></h1>
        <div class="row">
            <!-- Total Members -->
            <div class="col-md-3">
                <div class="stat card text-center p-3 shadow-sm st-members">
                    <h5>Total Members</h5>
                    <a href="members.php">
                        <span><?php echo CountItem('UserID', 'users'); ?></span>
                    </a>
                </div>
            </div>

            <!-- Pending Members -->
            <div class="col-md-3">
                <div class="stat card text-center p-3 shadow-sm st-pending">
                    <h5>Pending Members</h5>
                    <a href="members.php?do=Pending">
                        <span><?php echo checkItem('RegStatus', 'users', 0); ?></span>
                    </a>
                </div>
            </div>

            <!-- Total Items -->
            <div class="col-md-3">
                <div class="stat card text-center p-3 shadow-sm st-items">
                    <h5>Total Items</h5>
                    <a href="items.php">
                        <span><?php echo CountItem('Item_ID', 'items'); ?></span>
                    </a>
                </div>
            </div>

            <!-- Total Comments -->
            <div class="col-md-3">
                <div class="stat card text-center p-3 shadow-sm st-comments">
                    <h5>Total Comments</h5>
                    <a href="comments.php">
                        <span><?php echo CountItem('C_ID', 'comments'); ?></span>
                    </a>    
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row">
            <!-- Latest Registered Users -->
            <div class="col-md-6">
                <div class="card shadow-sm p-3 mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Latest Registered Users</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($LatestUsers)) { ?>
                            <p class="empty-message"><i class="fa fa-user-slash"></i> No users registered yet</p>
                        <?php } else { ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($LatestUsers as $row) { ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?php echo $row['Username']; ?>
                                        <span class="badge bg-secondary"><?php echo $row['CreateDate']; ?></span>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Latest Items -->
            <div class="col-md-6">
                <div class="card shadow-sm p-3 mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Latest Items</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($LatestItems)) { ?>
                                <p class="empty-message"><i class="fa fa-box"></i> No items added yet</p>
                        <?php } else { ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($LatestItems as $row) { ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?php echo $row['Name']; ?>
                                        <span class="badge bg-secondary"><?php echo $row['Add_Date']; ?></span>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Comments -->
    <div class="container my-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Latest Comments</h5>
                        <button id="toggleBtn" class="btn btn-light btn-sm" data-hidden="false">Hide Comments</button>
                    </div>
                    <div id="commentsWrapper">
                        <div class="card-body">
                            <?php
                            $stmt = $con->prepare("
                                SELECT comments.*, users.UserID, users.Username 
                                FROM comments
                                INNER JOIN users ON users.UserID = comments.User_ID
                                ORDER BY comments.Comment_Date DESC
                                LIMIT 10
                            ");
                            $stmt->execute();
                            $rows = $stmt->fetchAll();
                            if (empty($rows)) {
                                echo "<p class='empty-message'><i class='fa fa-comments'></i> No comments yet</p>";
                            } else {
                            ?>
                                <ul class="list-group list-group-flush" id="commentsList">
                                    <?php foreach ($rows as $row) { ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center comment-item">
                                            <div>
                                                <a href="profile.php?userid=<?php echo $row['UserID']; ?>" class="fw-bold text-decoration-none text-primary">
                                                    <?php echo $row['Username']; ?>
                                                </a>
                                                <br>
                                                <small class="text-muted"><?php echo $row['Comment']; ?></small>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-secondary rounded-pill me-3">
                                                    <?php echo date("d M Y", strtotime($row['Comment_Date'])); ?>
                                                </span>
                                                <a href="comments.php?do=Edit&comid=<?php echo $row['C_ID']; ?>" class="btn btn-sm btn-warning me-1">✏️</a>
                                                <a href="comments.php?do=Delete&comid=<?php echo $row['C_ID']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this comment?');">🗑️</a>
                                            </div>
                                        </li>
                                    <?php } ?>
                                </ul>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include $tpl . 'footer.php';ob_end_flush();
 ?>
