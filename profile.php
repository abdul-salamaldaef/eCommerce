<?php
ob_start();
session_start();
$noNavbar = '';
$pageTitle = 'Profile';
include 'init.php';

if(isset($_SESSION['user'])) {
    $getUser = $con->prepare("SELECT * FROM users WHERE Username = ?");
    $getUser->execute(array($_SESSION['user']));
    $info = $getUser->fetch();

    $userID = $info["UserID"];
?>
<div class="container my-5">
    <h1 class="text-center mb-5">My Profile</h1>

    <div class="row">
        <!-- Left Column: User Info -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">My Information</div>
                <div class="card-body">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($info['Username']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($info['Email']); ?></p>
                    <p><strong>FullName:</strong> <?php echo htmlspecialchars($info['FullName']); ?></p>
                    <p><strong>CreateDate:</strong> <?php echo htmlspecialchars($info['CreateDate']); ?></p>
                    <p><strong>RegStatus:</strong> <?php echo htmlspecialchars($info['RegStatus']); ?></p>
                </div>
                <div class="card-footer">Edit Information</div>
            </div>
        </div>

        <!-- Right Column: Ads and Comments -->
        <div class="col-md-8">
            <!-- My Ads -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-success text-white">My Ads</div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php
                        
                        $getItems = getAllFrom('*', 'items', "WHERE Member_ID = $userID",'', 'Approve' , 'ASC');
                        if(count($getItems) > 0){
                            foreach($getItems as $item){ ?>
                                <div class="col-sm-6 col-md-4">
                                    <div class="card h-100 shadow-sm position-relative ad-card">
                                        <!-- السعر في زاوية الصورة -->
                                        <span class="price-badge position-absolute top-0 start-0 m-2 rounded">
                                            $<?php echo htmlspecialchars($item['Price']); ?>
                                        </span>

                                        <?php if($item['Approve'] == 0): ?>
                                            <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark">
                                                Waiting Approval
                                            </span>
                                        <?php endif; ?>

                                        <img src="layout/images/img_avatar.png" class="card-img-top" alt="<?php echo htmlspecialchars($item['Name']); ?>">
                                        <div class="card-body">
                                            <div><a href="items.php?itemid=<?php echo $item['Item_ID']?>" class="text-decoration-none">
                                                <i class="fa-solid fa-box me-2 text-secondary"></i>
                                                <h5 class="card-title fw-bold text-primary mb-2 hover-underline">
                                                    <?php echo htmlspecialchars($item['Name']); ?>
                                                </h5>
                                            </a></div>
                                            <p class="card-text"><?php echo htmlspecialchars($item['Description']); ?></p>
                                            <div class="text-end">
                                                <div class="badge bg-secondary">
                                                    <?php echo htmlspecialchars($item['Add_Date']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php 
                            } 
                        } else {
                            echo '<p>No Ads Found</p>';
                        }
                        ?>

                    </div>
                </div>
            </div>

            <!-- My Comments -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">My Comments</div>
                <div class="card-body">
                    <?php
                    $getItems = getAllFrom('Comment', 'comments', "WHERE User_ID = $userID",'', 'Comment_Date');
                    if(count($getItems) > 0){
                        echo '<ul class="list-group list-group-flush">';
                        foreach($getItems as $item){
                            echo '<li class="list-group-item">' . htmlspecialchars($item['Comment']) . '</li>';
                        }
                        echo '</ul>';
                    } else {
                        echo '<p>No Comments Found</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
} else {
    header('Location: login.php');
    exit();
}
include $tpl . 'footer.php'; ob_end_flush();

?>
