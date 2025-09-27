<?php
ob_start();
session_start();
$pageTitle = 'Show Item';
include 'init.php';

// جلب معرف العنصر من الرابط
$itemid = isset($_GET['itemid']) && is_numeric($_GET['itemid']) ? intval($_GET['itemid']) : 0;

// استعلام جلب العنصر مع اسم الفئة واسم المستخدم
$stmt = $con->prepare("
                        SELECT items.*, categories.Name AS CategoryName, users.Username 
                        FROM items
                        INNER JOIN categories ON items.Cat_ID = categories.ID
                        INNER JOIN users ON items.Member_ID = users.UserID
                        WHERE items.Item_ID = ?
                        AND Approve = 1
                        LIMIT 1
");
$stmt->execute([$itemid]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);
// معالجة إضافة التعليق
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment']) && isset($_SESSION['uid'])) {
    $comment = filter_var($_POST['comment'], FILTER_SANITIZE_STRING);
    $userid  = $_SESSION['uid'];
    $itemid  = $item['Item_ID'];

    if (!empty($comment)) {
        $stmt = $con->prepare("INSERT INTO comments (Comment, Status, Comment_Date, Item_ID, User_ID)
                               VALUES (:zcomment, 0, NOW(), :zitemid, :zuserid)");
        $stmt->execute([
            'zcomment' => $comment,
            'zitemid' => $itemid,
            'zuserid' => $userid
        ]);
    }
    // إعادة التوجيه لمنع إعادة إرسال الفورم عند تحديث الصفحة
    header("Location: " . $_SERVER['PHP_SELF'] . "?itemid=" . $itemid);
    exit();
}
?>

<div class="container my-5">
    <?php if ($item): ?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card-modern-horizontal">
                    <!-- الصورة -->
                    <div class="card-img-wrapper">
                        <img src="layout/images/img_avatar.png" alt="<?php echo htmlspecialchars($item['Name']); ?>">
                        <div class="price-strip">$<?php echo htmlspecialchars($item['Price']); ?></div>
                    </div>

                    <!-- تفاصيل العنصر -->
                    <div class="card-info">
                        <h3><i class="fa-solid fa-box-open me-2"></i><?php echo htmlspecialchars($item['Name']); ?></h3>
                        <p><i class="fa-solid fa-align-left me-2"></i><?php echo htmlspecialchars($item['Description']); ?></p>
                        <p><i class="fa fa-tags me-2"></i>
                            <a href="categories.php?pageid=<?php echo $item['Cat_ID']; ?>&pagename=<?php echo urlencode($item['CategoryName']); ?>" class="badge rounded-1"><?php echo htmlspecialchars($item['CategoryName']); ?></a>
                        </p>
                        <p><i class="fa-solid fa-user me-2"></i><?php echo htmlspecialchars($item['Username']); ?></p>
                        <p><i class="fa-solid fa-calendar-days me-2"></i><?php echo date('d M Y', strtotime($item['Add_Date'])); ?></p>
                        <p><i class="fa-solid fa-flag me-2"></i><?php echo htmlspecialchars($item['Country_Made']); ?></p>
                        
                        <p><i class="fa fa-tags me-2"></i>
                            <?php 
                                $allTags = explode(",", $item['Tags']); 
                                foreach($allTags as $tag){
                                    $tag = trim($tag);
                                    if (!empty($tag)) {
                                        echo "<a href='tags.php?name=" . urlencode($tag) . "' class='badge bg-secondary me-1 rounded-1'>" . htmlspecialchars($tag) . "</a>";
                                    }
                                    else {
                                        echo '<span class="text-muted">No tags</span>';
                                    }
                                }
                            ?>
                        </p>

                    </div>
                </div>
                <!-- قسم التعليقات -->
                <div class="mt-4">
                    <h4 class="mb-3"><i class="fa-solid fa-comments me-2"></i>Comments</h4>

                    <?php if(isset($_SESSION['user'])): ?>
                        <!-- نموذج إضافة تعليق -->
                        <form action="<?php echo $_SERVER['PHP_SELF'] . '?itemid=' . $itemid; ?>" method="POST" class="mb-3">
                            <div class="mb-2">
                                <textarea name="comment" class="form-control" rows="3" placeholder="Add your comment..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-paper-plane me-1"></i> Submit
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-warning">You need to <a href="login.php">login</a> to comment.</div>
                    <?php endif; ?>

                    <!-- عرض التعليقات -->
                    <div class="list-group">
                        <?php
                        $stmt = $con->prepare("
                                                SELECT comments.*, users.Username 
                                                FROM comments
                                                INNER JOIN users ON comments.User_ID = users.UserID
                                                WHERE Item_ID = ?
                                                AND Status = 1
                                                ORDER BY Comment_Date DESC
                        ");
                        $stmt->execute([$itemid]);
                        $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if(count($comments) > 0):
                            foreach($comments as $comment): ?>
                                <div class="list-group-item d-flex align-items-start">
                                    <img src="layout/images/img_avatar.png" class="rounded-circle me-3" width="50" height="50" alt="<?php echo htmlspecialchars($comment['Username']); ?>">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($comment['Username']); ?></h6>
                                        <p class="mb-0"><?php echo htmlspecialchars($comment['Comment']); ?></p>
                                        <small class="text-muted"><?php echo timeAgoHoursMinutes($comment['Comment_Date']); ?></small>
                                    </div>
                                </div>
                            <?php endforeach;
                        else: ?>
                            <div class="alert alert-info">No comments yet. Be the first to comment!</div>
                        <?php endif; ?>
                    </div>

                </div>

            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">Item Not Found  Or This Is Waiting Approve!</div>
    <?php endif; ?>
</div>
<?php 
include $tpl . 'footer.php'; 
ob_end_flush();
?>