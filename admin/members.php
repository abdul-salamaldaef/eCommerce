<?php
/*
================================================
== Manage Members Page
== You Can Add | Edit | Delete Members From Here
================================================
*/
ob_start();
session_start();

$pageTitle = 'Members';

if (isset($_SESSION['Username'])) {

    include 'init.php';

    $do = isset($_GET['do']) ? $_GET['do'] : 'Manage';

    // ------------------ Manage Page ------------------
    if ($do == 'Manage') { 
        $stmt = $con->prepare("SELECT * FROM users WHERE GroupID != 1");
        $stmt->execute();
        $rows = $stmt->fetchAll(); ?>

        <h1 class="text-center mt-5 mb-5">Manage Members</h1>
        <div class="container">
            <table class="table table-striped">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Username</th>
                    <th scope="col">Email</th>
                    <th scope="col">FullName</th>
                    <th scope="col">Register Date</th>
                    <th scope="col">Control</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if(empty($rows)){
                    echo '<tr><td colspan="6" class="text-center text-muted">
                            <i class="fa fa-user-slash me-2"></i>No users found
                        </td></tr>';
                } else {
                    $CountTable = 1;
                    foreach($rows as $row) { ?>
                        <tr>
                            <th scope="row"><?php echo $CountTable; ?></th>
                            <td><?php echo $row['Username']; ?></td>
                            <td><?php echo $row['Email']; ?></td>
                            <td><?php echo $row['FullName']; ?></td>
                            <td><?php echo $row['CreateDate']; ?></td>
                            <td>
                                <a href="members.php?do=Edit&userid=<?php echo $row['UserID']; ?>" class="btn btn-success">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="members.php?do=Delete&userid=<?php echo $row['UserID']; ?>" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this item?');">
                                    <i class="fa fa-trash"></i> Delete
                                </a>
                                <?php if($row['RegStatus'] == 0) { ?>
                                    <a href="members.php?do=Activate&userid=<?php echo $row['UserID']; ?>" class="btn btn-info">
                                        <i class="fa fa-check"></i> Activate
                                    </a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php $CountTable++; }
                } ?>
                </tbody>
            </table>
            <a href="members.php?do=Add" class="btn btn-primary"><i class="fa fa-plus"></i> New Member</a>
        </div>
    <?php } 
    // ------------------ Pending Members Page ------------------
    elseif ($do == 'Pending') { 
        $stmt = $con->prepare("SELECT * FROM users WHERE GroupID != 1 AND RegStatus = 0");
        $stmt->execute();
        $rows = $stmt->fetchAll();?>

        <h1 class="text-center mt-5 mb-5">Pending Members</h1>
        <div class="container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Username</th>
                        <th scope="col">Email</th>
                        <th scope="col">FullName</th>
                        <th scope="col">Register Date</th>
                        <th scope="col">Control</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if(empty($rows)){
                    echo '<tr><td colspan="6" class="text-center text-muted">No users found</td></tr>';
                } else {
                    $CountTable = 1;
                    foreach($rows as $row) { ?>
                        <tr>
                            <th scope="row"><?php echo $CountTable; ?></th>
                            <td><?php echo $row['Username']; ?></td>
                            <td><?php echo $row['Email']; ?></td>
                            <td><?php echo $row['FullName']; ?></td>
                            <td><?php echo $row['CreateDate']; ?></td>
                            <td>
                                <a href="members.php?do=Edit&userid=<?php echo $row['UserID']; ?>" class="btn btn-success">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="members.php?do=Delete&userid=<?php echo $row['UserID']; ?>" class="btn btn-danger">
                                    <i class="fa fa-trash"></i> Delete
                                </a>
                                <a href="members.php?do=Activate&userid=<?php echo $row['UserID']; ?>" class="btn btn-info">
                                    <i class="fa fa-check"></i> Activate
                                </a>
                            </td>
                        </tr>
                    <?php $CountTable++; }
                } ?>
                </tbody>

            </table>
            <a href="members.php?do=Add" class="btn btn-primary"><i class="fa fa-plus"></i> New Member</a>
        </div>
    <?php } 
    // ------------------ Activate Member ------------------
    elseif ($do == 'Activate') {

        $userid = isset($_GET['userid']) && is_numeric($_GET['userid']) ? intval($_GET['userid']) : 0;
        $stmt = $con->prepare("SELECT * FROM users WHERE UserID = ? AND RegStatus = 0 LIMIT 1");
        $stmt->execute([$userid]);

        if ($stmt->rowCount() > 0) {
            $stmt = $con->prepare("UPDATE users SET RegStatus = 1 WHERE UserID = ?");
            $stmt->execute([$userid]);

            echo "<div class='container mt-5'>"; 
            $theMsg =  "<div class='alert alert-success'>" . $stmt->rowCount() . " User Activated Successfully</div>";
            RedirectHome($theMsg, "members.php");
            echo "</div>"; 
        } 
        else {
            echo "<div class='container mt-5'>"; 
            $theMsg =  "<div class='alert alert-danger'>This User ID does not exist or is already active</div>";
            RedirectHome($theMsg, "members.php");
            echo "</div>"; 
        }
    }

    // ------------------ Add Page ------------------
    elseif ($do == 'Add') { ?>
        <h1 class="text-center mt-5 mb-5">Add New Member</h1>
        <div class="container">
            <form action="?do=Insert" method="POST" enctype='multipart/form-data'>
                <!-- Username -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Username</label>
                    <div class="col-sm-10 col-md-6 form-group">
                        <input type="text" name="username" class="form-control" required placeholder="Username To Login Into Shop">
                    </div>
                </div>
                <!-- Password -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Password</label>
                    <div class="col-sm-10 col-md-6 form-group">
                        <input type="password" name="password" class="password form-control" required placeholder="Password Must Be Hard & Complex">
                        <i class="show-pass fas fa-eye fa-1x"></i>
                    </div>
                </div>
                <!-- Email -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Email</label>
                    <div class="col-sm-10 col-md-6 form-group">
                        <input type="email" name="email" class="form-control" required placeholder="Email Must Be Valid">
                    </div>
                </div>
                <!-- Full Name -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Full Name</label>
                    <div class="col-sm-10 col-md-6 form-group">
                        <input type="text" name="full" class="form-control" required placeholder="Full Name Appear In Your Profile Page">
                    </div>
                </div>
                <!-- User Avatar -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">User Avatar</label>
                    <div class="col-sm-10 col-md-6 form-group">
                        <input type="file" name="avatar" class="form-control" accept="image/*" >
                    </div>
                </div>
                <!-- Submit -->
                <div class="row mb-3">
                    <div class="offset-sm-2 col-sm-10 col-md-6">
                        <input type="submit" value="Add Member" class="btn btn-primary w-100">
                    </div>
                </div>
            </form>
        </div>
    <?php } 
    // ------------------ Insert Page ------------------
    elseif ($do == 'Insert') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user  = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $hashPass  = password_hash($pass, PASSWORD_DEFAULT);
            $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
            $name  = filter_var($_POST['full'], FILTER_SANITIZE_STRING);


            $avatarName = $_FILES['avatar']['name'];       // اسم الملف الأصلي
            $avatarTmp  = $_FILES['avatar']['tmp_name'];   // المسار المؤقت
            $avatarSize = $_FILES['avatar']['size'];       // حجم الملف
            $avatarType = $_FILES['avatar']['type'];       // نوع الملف
            $avatarError= $_FILES['avatar']['error'];      // أي خطأ أثناء الرفع

            $avatarAllowedExtension = ["jpg" , "jpeg" , "png" , "gif"];
            $avatarParts = explode(".", $avatarName);
            $avatarExtension = strtolower(end($avatarParts));




            $formErrors = array();
            if (strlen($user) < 4) $formErrors[] = 'Username Cant Be Less Than 4 Characters';
            if (strlen($user) > 20) $formErrors[] = 'Username Cant Be More Than 20 Characters';
            if (empty($user)) $formErrors[] = 'Username Cant Be Empty';
            if (empty($hashPass)) $formErrors[] = 'Password Cant Be Empty';
            if (empty($name)) $formErrors[] = 'Full Name Cant Be Empty';
            if (empty($email)) $formErrors[] = 'Email Cant Be Empty';
            if(! empty($avatarExtension) && !in_array($avatarExtension , $avatarAllowedExtension)) $formErrors[] = 'This Extension Is Not Allowd';
            if(empty($avatarExtension)) $formErrors[] = 'Avatar Cant Be Empty';

            foreach($formErrors as $error) {
                echo "<div class='container mt-5'>"; 
                $theMsg = '<div class="alert alert-danger">' . $error . '</div>';
                RedirectHome($theMsg, "back");
                echo "</div>"; 
            
            }
            $avatar = rand(0 , 100000000) . '_' . $avatarName ;
            move_uploaded_file($avatarTmp , "uploads/avatars/".$avatar);

            // ✅ إذا ما في أخطاء، نعمل إدخال
            if (empty($formErrors)) {
                $check = checkItem("Username", "users", $user);
                if($check == 1 ) {
                    echo "<div class='container mt-5'>"; 
                    $theMsg = "<div class='alert alert-danger'>Sorry This Is Exist</div>";
                    RedirectHome($theMsg, "back");
                    echo "</div>"; 
                }
                else {
                    $stmt = $con->prepare("INSERT INTO users (Username, Password, Email, FullName ,Avatar , RegStatus, CreateDate)
                                            VALUES (:zuser, :zpass, :zmail, :zname ,:zavatar , 1 , now())");
                    $stmt->execute(array(
                        'zuser'   => $user,
                        'zpass'   => $hashPass,
                        'zmail'   => $email,
                        'zname'   => $name,
                        'zavatar' => $avatar
                    ));
                    echo "<div class='container mt-5'>"; 
                    $theMsg =  "<div class='alert alert-success'>" . $stmt->rowCount() . " Record Inserted</div>";
                    RedirectHome($theMsg, "members.php");
                    echo "</div>"; 
                }
            }

        } 
        else {
            echo "<div class='container mt-5'>"; 
            $theMsg = '<div class="alert alert-danger">Sorry You Cant Browse This Page Directly</div>';
            RedirectHome($theMsg ,"back");
            echo "</div>"; 
        }
    }

    // ------------------ Edit Page ------------------
    elseif ($do == 'Edit') {
        $userid = isset($_GET['userid']) && is_numeric($_GET['userid']) ? intval($_GET['userid']) : 0;
        $stmt = $con->prepare("SELECT * FROM users WHERE UserID = ? LIMIT 1");
        $stmt->execute(array($userid));
        $row = $stmt->fetch();
        $count = $stmt->rowCount();

        if ($count > 0) { ?>

            <h1 class="text-center mt-5 mb-5">Edit Member</h1>
            <div class="container">
                <form action="?do=Update" method="POST">
                    <input type="hidden" name="userid" value="<?php echo $userid; ?>">

                    <!-- Username -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-1 col-form-label">Username</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <input type="text" name="username" class="form-control" value="<?php echo $row['Username']; ?>" required>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-1 col-form-label">Password</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <input type="hidden" name="oldpassword" value="<?php echo $row['Password']; ?>">
                            <input type="password" name="newpassword" class="form-control" placeholder="Leave Blank If You Dont Want To Change">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-1 col-form-label">Email</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <input type="email" name="email" class="form-control" value="<?php echo $row['Email']; ?>" required>
                        </div>
                    </div>

                    <!-- Full Name -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-1 col-form-label">Full Name</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <input type="text" name="full" class="form-control" value="<?php echo $row['FullName']; ?>" required>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-10 col-md-6 offset-sm-1">
                            <input type="submit" value="Save" class="btn btn-primary w-100">
                        </div>
                    </div>
                </form>
            </div>
        <?php } else {
            echo "<div class='container mt-5'>"; 
            $theMsg = "<div class='alert alert-danger'>There Is No Such ID</div>";
            RedirectHome($theMsg);
            echo "</div>"; 


        }

    } 
    // ------------------ Update Page ------------------
    elseif ($do == 'Update') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id    = $_POST['userid'];
            $user  = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
            $name  = filter_var($_POST['full'], FILTER_SANITIZE_STRING);

            $pass  = empty($_POST['newpassword']) ? $_POST['oldpassword'] : password_hash($_POST['newpassword'], PASSWORD_DEFAULT);

            $formErrors = array();
            if (strlen($user) < 4) $formErrors[] = 'Username Cant Be Less Than 4 Characters';
            if (strlen($user) > 20) $formErrors[] = 'Username Cant Be More Than 20 Characters';
            if (empty($user)) $formErrors[] = 'Username Cant Be Empty';
            if (empty($name)) $formErrors[] = 'Full Name Cant Be Empty';
            if (empty($email)) $formErrors[] = 'Email Cant Be Empty';

            foreach($formErrors as $error) {
                echo "<div class='container mt-5'>"; 
                $theMsg =  '<div class="alert alert-danger">' . $error . '</div>';
                RedirectHome($theMsg, "back");
                echo "</div>"; 
            }
            if (empty($formErrors)) {
                $stmt2 = $con->prepare("SELECT * FROM users WHERE Username = ? AND UserID != ?");
                $stmt2->execute(array($user, $id));
                $count = $stmt2->rowCount();

                if ($count == 1) {
                    echo "<div class='container mt-5'>"; 
                    $theMsg = '<div class="alert alert-danger">Sorry This Username Already Exists</div>';
                    RedirectHome($theMsg, "back");
                    echo "</div>"; 
                } 
                else {
                    $stmt = $con->prepare("UPDATE users SET Username = ?, Email = ?, FullName = ?, Password = ? WHERE UserID = ?");
                    $stmt->execute(array($user, $email, $name, $pass, $id));
                    
                    echo "<div class='container mt-5'>"; 
                    $theMsg =  "<div class='alert alert-success'>" . $stmt->rowCount() . " Record Updated</div>";
                    RedirectHome($theMsg, "back");
                    echo "</div>"; 
                }
            }

        } else {
            echo "<div class='container mt-5'>"; 
            $theMsg = '<div class="alert alert-danger">Sorry You Cant Browse This Page Directly</div>';
            RedirectHome($theMsg);
            echo "</div>"; 
        }
    }
    // ------------------ Delete Page ------------------
    elseif ($do == 'Delete') {

        // التحقق من صحة الـ ID
        $userid = isset($_GET['userid']) && is_numeric($_GET['userid']) ? intval($_GET['userid']) : 0;

        // جلب المستخدم المطلوب حذفه
        $stmt = $con->prepare("SELECT * FROM users WHERE UserID = ? LIMIT 1");
        $stmt->execute([$userid]);

        if ($stmt->rowCount() > 0) {
            // حذف المستخدم
            $stmt = $con->prepare("DELETE FROM users WHERE UserID = :zuser");
            $stmt->bindParam(":zuser", $userid, PDO::PARAM_INT);
            $stmt->execute();
            
            echo "<div class='container mt-5'>"; 
            $theMsg = "<div class='alert alert-success'>" . $stmt->rowCount() . " Record Deleted</div>";
            RedirectHome($theMsg, "back");
            echo "</div>"; 


        } else {
            
            echo "<div class='container mt-5'>"; 
            $theMsg = "<div class='alert alert-danger'>This ID does not exist</div>";
            RedirectHome($theMsg, "back");
            echo "</div>"; 

        }
    }

    include $tpl . 'footer.php';

} else {
    header('Location: index.php');
    exit();
}
ob_end_flush();

?>
