<?php
/*
================================================
== Category Page
================================================
*/
ob_start();
session_start();
$pageTitle = 'Categories';

if (isset($_SESSION['Username'])) {

    include 'init.php';

    $do = isset($_GET['do']) ? $_GET['do'] : 'Manage';

    // ------------------ Manage Page ------------------
    if ($do == 'Manage') { 
        $sort = 'ASC';
        $sort_array = ['ASC', 'DESC'];
        if (isset($_GET['sort']) && in_array($_GET['sort'], $sort_array)) {
            $sort = $_GET['sort'];
        }

        // جلب جميع الفئات الرئيسية والفرعية
        $cats = getAllFrom('*', 'categories', 'WHERE Parent = 0', '', 'Ordering', $sort);
        $catChildern = getAllFrom('*', 'categories', 'WHERE Parent != 0', '', 'Ordering', $sort);
        ?>

        <h1 class="text-center mt-5 mb-5">Manage Categories</h1>
        <div class="container categories">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Manage Categories</span>
                    <div class="ordering">
                        <strong>Ordering:</strong>
                        <a href="?sort=ASC" class="btn btn-sm btn-light <?php echo ($sort == 'ASC') ? 'active-sort' : ''; ?>">ASC</a>
                        <a href="?sort=DESC" class="btn btn-sm btn-light <?php echo ($sort == 'DESC') ? 'active-sort' : ''; ?>">DESC</a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if(empty($cats)) { ?>
                        <p class="text-center text-muted p-3">
                            <i class="fa fa-folder-open me-2"></i>No categories found
                        </p>
                    <?php } else { 
                        foreach($cats as $cat) { ?>
                            <div class="mb-3 p-3 border rounded cat-item">
                                <!-- معلومات الفئة الرئيسية -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong class="fs-5"><?php echo htmlspecialchars($cat['Name']); ?></strong><br>
                                        <span class="text-muted">
                                            <?php echo htmlspecialchars(empty($cat['Description']) ? 'This Is Empty' : $cat['Description']); ?>
                                        </span><br>

                                        <?php if ($cat['Visibility'] == 1) { ?> 
                                            <span class="badge bg-danger">Hidden</span> 
                                        <?php } ?>

                                        <?php if ($cat['Allow_Comment'] == 1) { ?> 
                                            <span class="badge bg-warning text-dark">Comments Disabled</span> 
                                        <?php } ?>

                                        <?php if ($cat['Allow_Ads'] == 1) { ?> 
                                            <span class="badge bg-info text-dark">Ads Disabled</span> 
                                        <?php } ?>
                                    </div>

                                    <!-- أزرار التحكم للفئة الرئيسية -->
                                    <div class="btn-group">
                                        <a href="categories.php?do=Edit&catid=<?php echo $cat['ID']; ?>" 
                                        class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="categories.php?do=Delete&catid=<?php echo $cat['ID']; ?>" 
                                        class="btn btn-sm btn-outline-danger" 
                                        onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
                                    </div>
                                </div>

                                <!-- الفئات الفرعية -->
                                    <!-- الفئات الفرعية -->
                                    <?php 
                                    $hasChildren = false;
                                    foreach($catChildern as $child) {
                                        if($child['Parent'] == $cat['ID']) { 
                                            if (!$hasChildren) {
                                                echo "<div class='sub-cats mt-3'>"; // حاوية الفئات الفرعية
                                                $hasChildren = true;
                                            }
                                            ?>
                                            <div class="sub-cat-item d-flex justify-content-between align-items-center mb-2 p-2 rounded border">
                                                <span>
                                                    <i class="fa fa-angle-right me-2 text-secondary"></i>
                                                    <?php echo htmlspecialchars($child['Name']); ?>
                                                </span>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="categories.php?do=Edit&catid=<?php echo $child['ID']; ?>" 
                                                    class="btn btn-sm btn-outline-success">Edit</a>
                                                    <a href="categories.php?do=Delete&catid=<?php echo $child['ID']; ?>" 
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure you want to delete this subcategory?');">Delete</a>
                                                </div>
                                            </div>
                                    <?php } } 
                                    if ($hasChildren) echo "</div>"; ?>

                            </div>
                    <?php } } ?>
                </div>
            </div>

            <div class="d-flex justify-content-start mt-3">
                <a href="categories.php?do=Add" class="btn btn-success">
                    <i class="fa fa-plus"></i> New Category
                </a>
            </div>
        </div> 

    <?php
    }
    // ------------------ Add Page ------------------
    elseif ($do == 'Add') { ?>
        <h1 class="text-center mt-5 mb-5">Add New Category</h1>
        <div class="container">
            <form action="?do=Insert" method="POST">
                <!-- Name -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Name</label>
                    <div class="col-sm-10 col-md-6 form-group">
                        <input type="text" name="name" class="form-control" required placeholder="Enter category name">
                    </div>
                </div>

                <!-- Description -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-10 col-md-6">
                        <input type="text" name="description" class="form-control" placeholder="Enter category description">
                    </div>
                </div>

                <!-- Ordering -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Ordering</label>
                    <div class="col-sm-10 col-md-6">
                        <input type="text" name="ordering" class="form-control" placeholder="Enter category Ordering">
                    </div>
                </div>
                <!-- Category Type -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Parent ? </label>
                    <div class="col-sm-10 col-md-6">
                        <select name="parent" id="parent" class="form-select">
                            <option value="0">None</option>
                            <?php 
                                $allCats = getAllFrom('*' ,'categories' , 'WHERE Parent = 0','',  'ID' , '');
                                foreach ($allCats as $cat): ?>
                                    <option value="<?php echo $cat['ID']; ?>">
                                        <?php echo htmlspecialchars($cat['Name']); ?>
                                    </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <!-- Visibility -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Visibility</label>
                    <div class="col-sm-10 col-md-6">
                        <div class="form-check form-check-inline">
                            <input id="vis-yes" type="radio" name="visibility" value="0" class="form-check-input" checked>
                            <label for="vis-yes" class="form-check-label">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input id="vis-no" type="radio" name="visibility" value="1" class="form-check-input">
                            <label for="vis-no" class="form-check-label">No</label>
                        </div>
                    </div>
                </div>

                <!-- Comment -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Allow Comment</label>
                    <div class="col-sm-10 col-md-6">
                        <div class="form-check form-check-inline">
                            <input id="com-yes" type="radio" name="commenting" value="0" class="form-check-input" checked>
                            <label for="com-yes" class="form-check-label">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input id="com-no" type="radio" name="commenting" value="1" class="form-check-input">
                            <label for="com-no" class="form-check-label">No</label>
                        </div>
                    </div>
                </div>

                <!-- Ads -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Allow Ads</label>
                    <div class="col-sm-10 col-md-6">
                        <div class="form-check form-check-inline">
                            <input id="ads-yes" type="radio" name="ads" value="0" class="form-check-input" checked>
                            <label for="ads-yes" class="form-check-label">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input id="ads-no" type="radio" name="ads" value="1" class="form-check-input">
                            <label for="ads-no" class="form-check-label">No</label>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="row mb-3">
                    <div class="offset-sm-2 col-sm-10 col-md-6">
                        <input type="submit" value="Add Category" class="btn btn-primary w-100">
                    </div>
                </div>
            </form>

        </div>


    <?php } 
    // ------------------ Insert Page ------------------
    elseif ($do == 'Insert') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = trim($_POST['name']);
            $desc = trim($_POST['description']);
            $parent = trim($_POST['parent']);
            $order = trim($_POST['ordering']);
            $visible = $_POST['visibility'];
            $comment = $_POST['commenting'];
            $ads = $_POST['ads'];

            if (!empty($name)) {
                $check = checkItem("Name", "categories", $name);
                if($check == 1 ) {
                        echo "<div class='container mt-5'>"; 
                        $theMsg = "<div class='alert alert-danger'>Sorry This Category Is Exist</div>";
                        RedirectHome($theMsg, "back");
                        echo "</div>"; 
                    }
                else {
                        $stmt = $con->prepare("INSERT INTO categories 
                                                            (Name, Description, Parent , Ordering, Visibility, Allow_Comment, Allow_Ads) 
                                                            VALUES (:zname, :zdesc, :zparent , :zorder, :zvis, :zcom, :zads)");
                        $stmt->execute(array(
                            'zname' => $name,
                            'zdesc' => $desc,
                            'zparent' => $parent,
                            'zorder' => $order,
                            'zvis'  => $visible,
                            'zcom'  => $comment,
                            'zads'  => $ads
                        ));
                        echo "<div class='container mt-5'>"; 
                        $theMsg =  "<div class='alert alert-success'>" . $stmt->rowCount() . " Record Inserted</div>";
                        RedirectHome($theMsg, "back");
                        echo "</div>"; 


                    }
                }

        } else {
            echo "<div class='container mt-5'>"; 
            $theMsg = '<div class="alert alert-danger">Sorry You Cant Browse This Page Directly</div>';
            RedirectHome($theMsg ,"back");
            echo "</div>"; 
        }
    }
    // ------------------ Edit Page ------------------
    elseif ($do == 'Edit') {
        $catid = isset($_GET['catid']) && is_numeric($_GET['catid']) ? intval($_GET['catid']) : 0;
        $stmt = $con->prepare("SELECT * FROM categories WHERE ID = ? LIMIT 1");
        $stmt->execute(array($catid));
        $row = $stmt->fetch();
        $count = $stmt->rowCount();

        if ($count > 0) { ?>

            <h1 class="text-center mt-5 mb-5">Edit Category</h1>
            <div class="container">
                <form action="?do=Update" method="POST">
                    <input type="hidden" name="catid" value="<?php echo $row['ID']; ?>">

                    <!-- Name -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Name</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <input type="text" name="name" class="form-control" 
                                required value="<?php echo htmlspecialchars($row['Name']); ?>">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Description</label>
                        <div class="col-sm-10 col-md-6 ">
                            <input type="text" name="description" class="form-control" 
                                value="<?php echo htmlspecialchars($row['Description']); ?>">
                        </div>
                    </div>

                    <!-- Ordering -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Ordering</label>
                        <div class="col-sm-10 col-md-6">
                            <input type="text" name="ordering" class="form-control" 
                                value="<?php echo htmlspecialchars($row['Ordering']); ?>">
                        </div>
                    </div>
                    <!-- Category Type -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Parent ? </label>
                        <div class="col-sm-10 col-md-6">
                            <?php $parentId = $row['Parent']; // Parent الحالي للفئة?>
                                <select name="parent" id="parent" class="form-select">
                                    <option value="0" <?php echo ($parentId == 0) ? 'selected' : ''; ?>>None</option>
                                    <?php 
                                    $stmt = $con->prepare("SELECT * FROM categories WHERE Parent = 0 AND ID != ?");
                                    $stmt->execute(array($row['ID'])); // استثناء الفئة الحالية لتجنب أن تصبح أب لنفسها
                                    $allCats = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                    foreach ($allCats as $cat): ?>
                                        <option value="<?php echo $cat['ID']; ?>" <?php echo ($parentId == $cat['ID']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['Name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                        </div>
                    </div>


                    <!-- Visibility -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Visibility</label>
                        <div class="col-sm-10 col-md-6">
                            <div class="form-check form-check-inline">
                                <input id="vis-yes" type="radio" name="visibility" value="0" 
                                    class="form-check-input" <?php if($row['Visibility'] == 0) echo 'checked'; ?>>
                                <label for="vis-yes" class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="vis-no" type="radio" name="visibility" value="1" 
                                    class="form-check-input" <?php if($row['Visibility'] == 1) echo 'checked'; ?>>
                                <label for="vis-no" class="form-check-label">No</label>
                            </div>
                        </div>
                    </div>

                    <!-- Comment -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Allow Comment</label>
                        <div class="col-sm-10 col-md-6">
                            <div class="form-check form-check-inline">
                                <input id="com-yes" type="radio" name="commenting" value="0" 
                                    class="form-check-input" <?php if($row['Allow_Comment'] == 0) echo 'checked'; ?>>
                                <label for="com-yes" class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="com-no" type="radio" name="commenting" value="1" 
                                    class="form-check-input" <?php if($row['Allow_Comment'] == 1) echo 'checked'; ?>>
                                <label for="com-no" class="form-check-label">No</label>
                            </div>
                        </div>
                    </div>

                    <!-- Ads -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Allow Ads</label>
                        <div class="col-sm-10 col-md-6">
                            <div class="form-check form-check-inline">
                                <input id="ads-yes" type="radio" name="ads" value="0" 
                                    class="form-check-input" <?php if($row['Allow_Ads'] == 0) echo 'checked'; ?>>
                                <label for="ads-yes" class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="ads-no" type="radio" name="ads" value="1" 
                                    class="form-check-input" <?php if($row['Allow_Ads'] == 1) echo 'checked'; ?>>
                                <label for="ads-no" class="form-check-label">No</label>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="row mb-3">
                        <div class="offset-sm-2 col-sm-10 col-md-6">
                            <input type="submit" value="Update Category" class="btn btn-success w-100">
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

            $id     = $_POST['catid']; // لازم تجيب ID من الفورم hidden input
            $name   = trim($_POST['name']);
            $desc   = trim($_POST['description']);
            $parent = trim($_POST['parent']);
            $order  = trim($_POST['ordering']);
            $visible= $_POST['visibility'];
            $comment= $_POST['commenting'];
            $ads    = $_POST['ads'];

            if (!empty($name)) {

                // تأكد إن الاسم ما بيتكرر عند تعديل غيره
                $stmt2 = $con->prepare("SELECT * FROM categories WHERE Name = ? AND ID != ?");
                $stmt2->execute(array($name, $id));

                if ($stmt2->rowCount() > 0) {
                    echo '<div class="alert alert-danger">Sorry This Name Already Exists</div>';
                } else {
                    // تعديل السجل بدل إدخاله
                    $stmt = $con->prepare("UPDATE categories 
                                            SET Name = :zname, 
                                            Description = :zdesc, 
                                            Parent = :zparent, 
                                            Ordering = :zorder, 
                                            Visibility = :zvis, 
                                            Allow_Comment = :zcom, 
                                            Allow_Ads = :zads 
                                        WHERE ID = :zid");
                    $stmt->execute(array(
                        'zname' => $name,
                        'zdesc' => $desc,
                        'zparent' => $parent,
                        'zorder'=> $order,
                        'zvis'  => $visible,
                        'zcom'  => $comment,
                        'zads'  => $ads,
                        'zid'   => $id
                    ));
                    
                    echo "<div class='container mt-5'>"; 
                    $theMsg = "<div class='alert alert-success'>" . $stmt->rowCount() . " Record Updated</div>";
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
        $catid = isset($_GET['catid']) && is_numeric($_GET['catid']) ? intval($_GET['catid']) : 0;

        // جلب المستخدم المطلوب حذفه
        $stmt = $con->prepare("SELECT * FROM categories WHERE ID = ? LIMIT 1");
        $stmt->execute([$catid]);

        if ($stmt->rowCount() > 0) {
            // حذف المستخدم
            $stmt = $con->prepare("DELETE FROM categories WHERE ID = :zname");
            $stmt->bindParam(":zname", $catid, PDO::PARAM_INT);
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

}   
else {
    header('Location: index.php');
    exit();
}
ob_end_flush();
?>
