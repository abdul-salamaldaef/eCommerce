<?php
/*
================================================
== Template Page
================================================
*/
ob_start();
session_start();

$pageTitle = 'Comments';

if (isset($_SESSION['Username'])) {

    include 'init.php';

    $do = isset($_GET['do']) ? $_GET['do'] : 'Manage';

    // ------------------ Manage Page ------------------
    if ($do == 'Manage') { 
        $stmt = $con->prepare("
            SELECT comments.*, items.Name AS ItemName, users.Username 
            FROM comments
            INNER JOIN items ON items.Item_ID = comments.Item_ID
            INNER JOIN users ON users.UserID = comments.User_ID
        ");
        $stmt->execute();
        $rows = $stmt->fetchAll(); 
        ?>
        <h1 class="text-center mt-5 mb-5">Manage Comments</h1>
        <div class="container">
            <table class="table table-striped">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Comment</th>
                    <th scope="col">Item Name</th>
                    <th scope="col">User Name</th>
                    <th scope="col">Added Date</th>
                    <th scope="col">Control</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if(empty($rows)){
                    echo '<tr><td colspan="6" class="text-center text-muted p-3">
                            <i class="fa fa-comments me-2"></i>No comments found
                        </td></tr>';
                } else {
                    $CountTable = 1;
                    foreach($rows as $row) { ?>
                        <tr>
                            <th scope="row"><?php echo $CountTable; ?></th>
                            <td><?php echo htmlspecialchars($row['Comment']); ?></td>
                            <td><?php echo htmlspecialchars($row['ItemName']); ?></td>
                            <td><?php echo htmlspecialchars($row['Username']); ?></td>
                            <td><?php echo htmlspecialchars($row['Comment_Date']); ?></td>
                            <td>
                                <a href="comments.php?do=Edit&comid=<?php echo $row['C_ID']; ?>" class="btn btn-success btn-sm">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="comments.php?do=Delete&comid=<?php echo $row['C_ID']; ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this comment?');">
                                <i class="fa fa-trash"></i> Delete
                                </a>
                                <?php if($row['Status'] == 0) { ?>
                                    <a href="comments.php?do=Activate&comid=<?php echo $row['C_ID']; ?>" class="btn btn-info btn-sm">
                                        <i class="fa fa-check"></i> Activate
                                    </a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php $CountTable++; }
                } ?>
                </tbody>
            </table>
        </div>
    <?php } 


    // ------------------ Edit Page ------------------
    elseif ($do == 'Edit') {
        $comid = isset($_GET['comid']) && is_numeric($_GET['comid']) ? intval($_GET['comid']) : 0;
        $stmt = $con->prepare("SELECT * FROM comments WHERE C_ID = ? LIMIT 1");
        $stmt->execute(array($comid));
        $row = $stmt->fetch();
        $count = $stmt->rowCount();

        if ($count > 0) { ?>

            <h1 class="text-center mt-5 mb-5">Edit Comment</h1>
            <div class="container">
                <form action="?do=Update" method="POST">
                    <input type="hidden" name="comid" value="<?php echo $comid; ?>">

                    <!-- Comment -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-1 col-form-label">Comment</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <textarea class="form-control" name="comment"><?php echo $row['Comment']; ?></textarea>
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

            $id    = $_POST['comid'];
            $comment  = $_POST['comment'];

            $stmt = $con->prepare("UPDATE comments SET Comment = ? WHERE C_ID = ?");
            $stmt->execute(array($comment, $id));
        
            echo "<div class='container mt-5'>"; 
            $theMsg =  "<div class='alert alert-success'>" . $stmt->rowCount() . " Record Updated</div>";
            RedirectHome($theMsg, "back");
            echo "</div>"; 
        } 
        else {
            echo "<div class='container mt-5'>"; 
            $theMsg = '<div class="alert alert-danger">Sorry You Cant Browse This Page Directly</div>';
            RedirectHome($theMsg);
            echo "</div>"; 
        }
    }
    // ------------------ Delete Page ------------------
    elseif ($do == 'Delete') {

        // التحقق من صحة الـ ID
        $comid = isset($_GET['comid']) && is_numeric($_GET['comid']) ? intval($_GET['comid']) : 0;
        $check = checkItem('C_ID', 'comments', $comid);

        if ($check > 0) {
            // حذف التعليق
            $stmt = $con->prepare("DELETE FROM comments WHERE C_ID = :comid");
            $stmt->bindParam(":comid", $comid, PDO::PARAM_INT);
            $stmt->execute();
            
            echo "<div class='container mt-5'>"; 
            $theMsg = "<div class='alert alert-success'>" . $stmt->rowCount() . " Record Deleted</div>";
            RedirectHome($theMsg, "back");
            echo "</div>"; 
        } 
        else {
            echo "<div class='container mt-5'>"; 
            $theMsg = "<div class='alert alert-danger'>This ID does not exist</div>";
            RedirectHome($theMsg, "back");
            echo "</div>"; 

        }
    }
    // ------------------ Pending Comment Page ------------------
    elseif ($do == 'Approve') { 
        $stmt = $con->prepare("
            SELECT comments.*, items.Name AS ItemName, users.Username 
            FROM comments
            INNER JOIN items ON items.Item_ID = comments.Item_ID
            INNER JOIN users ON users.UserID = comments.User_ID
            WHERE comments.Status = 0
        ");
        $stmt->execute();
        $rows = $stmt->fetchAll(); 
        ?>
        <h1 class="text-center mt-5 mb-5">Pending Comment</h1>
        <div class="container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Comment</th>
                        <th scope="col">Item Name</th>
                        <th scope="col">User Name</th>
                        <th scope="col">Added Date</th>
                        <th scope="col">Control</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if(empty($rows)){
                    echo '<tr>
                            <td colspan="6" class="text-center text-muted p-3">
                                <i class="fa fa-comments me-2"></i>No comments available
                            </td>
                        </tr>';
                } else {
                    $CountTable = 1;
                    foreach($rows as $row) { ?>
                        <tr>
                            <th scope="row"><?php echo $CountTable; ?></th>
                            <td><?php echo htmlspecialchars($row['Comment']); ?></td>
                            <td><?php echo htmlspecialchars($row['ItemName']); ?></td>
                            <td><?php echo htmlspecialchars($row['Username']); ?></td>
                            <td><?php echo htmlspecialchars($row['Comment_Date']); ?></td>
                            <td>
                                <a href="comments.php?do=Edit&comid=<?php echo $row['C_ID']; ?>" class="btn btn-success btn-sm">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="comments.php?do=Delete&comid=<?php echo $row['C_ID']; ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this comment?');">
                                <i class="fa fa-trash"></i> Delete
                                </a>
                                <?php if($row['Status'] == 0) { ?>
                                    <a href="comments.php?do=Activate&comid=<?php echo $row['C_ID']; ?>" class="btn btn-info btn-sm">
                                        <i class="fa fa-check"></i> Activate
                                    </a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php $CountTable++; }
                } ?>
                </tbody>
            </table>
        </div>
    <?php } 
    // ------------------ Activate Comment ------------------
    elseif ($do == 'Activate') {

        $comid = isset($_GET['comid']) && is_numeric($_GET['comid']) ? intval($_GET['comid']) : 0;

        // تحقق من وجود التعليق بالحالة المعلقة
        $stmt = $con->prepare("SELECT * FROM comments WHERE C_ID = ? AND Status = 0 LIMIT 1");
        $stmt->execute([$comid]);

        if ($stmt->rowCount() > 0) {
            // تفعيل التعليق
            $stmt = $con->prepare("UPDATE comments SET Status = 1 WHERE C_ID = ?");
            $stmt->execute([$comid]);

            echo "<div class='container mt-5'>"; 
            $theMsg = "<div class='alert alert-success'>" . $stmt->rowCount() . " Comment Activated Successfully</div>";
            RedirectHome($theMsg, "back");
            echo "</div>"; 
        } else {
            echo "<div class='container mt-5'>"; 
            $theMsg = "<div class='alert alert-danger'>This Comment ID does not exist or is already active</div>";
            RedirectHome($theMsg, "back");
            echo "</div>"; 
        }
    }

    include $tpl . 'footer.php';

}   
else {
    header('Location: index.php');
    exit();
}
ob_end_flush();
?>
