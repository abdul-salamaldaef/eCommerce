<?php
/*
================================================
== Items Page
================================================
*/
ob_start();
session_start();

$pageTitle = 'Items';

if (isset($_SESSION['Username'])) {

    include 'init.php';

    $do = isset($_GET['do']) ? $_GET['do'] : 'Manage';

    // ------------------ Manage Page ------------------
    if ($do == 'Manage') { 
        $stmt = $con->prepare("
                                SELECT items.*, categories.Name AS CatName, users.Username 
                                FROM items
                                INNER JOIN categories ON categories.ID = items.Cat_ID
                                INNER JOIN users ON users.UserID = items.Member_ID
        ");
        $stmt->execute();
        $items = $stmt->fetchAll();
        ?>
        <h1 class="text-center mt-5 mb-5">Manage Items</h1>
        <div class="container">
            <table class="table table-striped">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Description</th>
                    <th scope="col">Price</th>
                    <th scope="col">Adding Date</th>
                    <th scope="col">Category</th>
                    <th scope="col">Username</th>
                    <th scope="col">Control</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if(empty($items)){
                    echo '<tr><td colspan="8" class="text-center text-muted">
                            <i class="fa fa-box-open me-2"></i>No items found
                        </td></tr>';
                } else {
                    $CountTable = 1;
                    foreach($items as $item) { ?>
                        <tr>
                            <th scope="row"><?php echo $CountTable; ?></th>
                            <td><?php echo $item['Name']; ?></td>
                            <td><?php echo $item['Description']; ?></td>
                            <td><?php echo $item['Price']; ?></td>
                            <td><?php echo $item['Add_Date']; ?></td>
                            <td><?php echo $item['CatName']; ?></td>
                            <td><?php echo $item['Username']; ?></td>
                            <td>
                                <a href="items.php?do=Edit&itemid=<?php echo $item['Item_ID']; ?>" class="btn btn-success">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="items.php?do=Delete&itemid=<?php echo $item['Item_ID']; ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this item?');">
                                    <i class="fa fa-trash"></i> Delete
                                </a>
                                <?php if($item['Approve'] == 0) { ?>
                                    <a href="items.php?do=Activate&itemid=<?php echo $item['Item_ID']; ?>" class="btn btn-info">
                                        <i class="fa fa-check"></i> Approve
                                    </a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php $CountTable++; }
                } ?>
                </tbody>

            </table>
            <a href="items.php?do=Add" class="btn btn-primary"><i class="fa fa-plus"></i> New Item</a>
        </div>
    <?php } 

    // ------------------ Add Page ------------------
    elseif ($do == 'Add') { ?>
        <h1 class="text-center mt-5 mb-5">Add New Item</h1>
        <div class="container">
            <form action="?do=Insert" method="POST">
                <!-- Name -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Name</label>
                    <div class="col-sm-10 col-md-6 form-group">
                        <input type="text" name="name" class="form-control" required placeholder="Enter item name">
                    </div>
                </div>

                <!-- Description -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-10 col-md-6 form-group">
                        <input type="text" name="description" class="form-control" required placeholder="Enter item description">
                    </div>
                </div>

                <!-- Price -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Price</label>
                    <div class="col-sm-10 col-md-6 form-group">
                        <input type="text" name="price" class="form-control" required placeholder="Enter item price">
                    </div>
                </div>

                <!-- Country -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Country</label>
                    <div class="col-sm-10 col-md-6 form-group">
                        <input type="text" name="country" class="form-control" required placeholder="Enter item country">
                    </div>
                </div>

                <!-- Status -->
                <div class="row mb-4 align-items-center">
                    <label class="col-sm-2 col-form-label">Status</label>
                    <div class="col-sm-10 col-md-6">
                        <select name="status" class="form-select form-select-md" >
                            <option value="0" selected>Choose status...</option>
                            <option value="1">New</option>
                            <option value="2">Like New</option>
                            <option value="3">Used</option>
                            <option value="4">Very Old</option>
                        </select>
                    </div>
                </div>
                <!-- Members -->
                <div class="row mb-4 align-items-center">
                    <label class="col-sm-2 col-form-label">Members</label>
                    <div class="col-sm-10 col-md-6">
                        <select name="member" class="form-select form-select-md" required 
                                style="max-height: 150px; overflow-y: auto;">
                            <option value="0"  selected>Choose Member...</option>
                            <?php 
                                $users = getAllFrom('*' , 'users' , '' ,'',  'UserID' , '');
                                foreach($users as $user) {
                                    echo '<option value="' . $user['UserID'] . '">' . htmlspecialchars($user['Username']) . '</option>';
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <!-- Categories -->
                <div class="row mb-4 align-items-center">
                    <label class="col-sm-2 col-form-label">Category</label>
                    <div class="col-sm-10 col-md-6">
                        <select name="category" class="form-select form-select-md" required style="max-height: 150px; overflow-y: auto;">
                            <option value="0" selected>Choose Category...</option>
                            <?php 
                                // جلب الفئات الرئيسية
                                $cats = getAllFrom('*', 'categories', 'WHERE Parent = 0', '', 'ID', '');

                                foreach($cats as $cat) {

                                    echo '<option value="' . $cat['ID'] . '">' . htmlspecialchars($cat['Name']) . '</option>';

                                    // جلب الفئات الفرعية لهذا الأب
                                    $catChildren = getAllFrom('*', 'categories', "WHERE Parent = {$cat['ID']}", '', 'ID', '');
                                    foreach($catChildren as $child) {
                                        echo '<option value="' . $child['ID'] . '" >&nbsp;&nbsp;-- ' . htmlspecialchars($child['Name']) . '</option>';
                                    }
                                }
                            ?>
                        </select>

                    </div>
                </div>

                <!-- Tags -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Tags</label>
                    <div class="col-sm-10 col-md-6">
                        <input type="text" name="tags" class="form-control" placeholder="Enter item Tags, separated by commas">
                        <small class="text-muted">Separate tags with commas (e.g., phone, electronics, new)</small>
                    </div>
                </div>
                <!-- Submit -->
                <div class="row mb-3">
                    <div class="offset-sm-2 col-sm-10 col-md-6">
                        <input type="submit" value="Add Item" class="btn btn-primary w-100">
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
            $price = $_POST['price'];
            $country  = $_POST['country'];
            $status  = $_POST['status'];
            $member  = $_POST['member'];
            $category  = $_POST['category'];
            $tags  = $_POST['tags'];

            $formErrors = [];

            if (empty($name)) $formErrors[] = 'Name Cant Be Empty';
            if (empty($desc)) $formErrors[] = 'Description Cant Be Empty';
            if (empty($price)) $formErrors[] = 'Price Cant Be Empty';
            if (empty($country)) $formErrors[] = 'Country Cant Be Empty';
            if ($status   === "0") $formErrors[] = 'Status Must Be Selected';
            if ($member   === "0") $formErrors[] = 'Member Must Be Selected';
            if ($category === "0") $formErrors[] = 'Category Must Be Selected';

            if (!empty($formErrors)) {
                foreach($formErrors as $error) {
                    echo "<div class='container mt-5'>"; 
                    echo '<div class="alert alert-danger">' . $error . '</div>';
                    echo "</div>";
                }
                RedirectHome("", "back"); // يمكنك تمرير رسالة عامة أو تركها فارغة
            } else {
                // التحقق من عدم تكرار العنصر
                $check = checkItem("Name", "items", $name);
                if($check == 1) {
                    $theMsg = "<div class='alert alert-danger'>Sorry This Item Already Exists</div>";
                    RedirectHome($theMsg, "back");
                } else {
                    $stmt = $con->prepare("INSERT INTO items 
                                           (Name, Description, Price, Country_Made , tags , Status, Add_Date, Cat_ID, Member_ID)
                                            VALUES (:zname, :zdesc, :zprice, :zcountry,:ztags, :zstatus, now(), :zcat, :zmember)");

                    $stmt->execute(array(
                        'zname'    => $name,
                        'zdesc'    => $desc,
                        'zprice'   => $price,
                        'zcountry' => $country,
                        'ztags'    => $tags,
                        'zstatus'  => $status,
                        'zcat'     => $category,
                        'zmember'  => $member,
                    ));
                        echo "<div class='container mt-5'>"; 
                        $theMsg = "<div class='alert alert-success'>" . $stmt->rowCount() . " Item Inserted</div>";
                        RedirectHome($theMsg, "items.php");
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
        $itemid = isset($_GET['itemid']) && is_numeric($_GET['itemid']) ? intval($_GET['itemid']) : 0;
        // جلب العنصر المطلوب ـعديله
        $stmt = $con->prepare("SELECT * FROM items WHERE Item_ID = ? LIMIT 1");
        $stmt->execute([$itemid]);
        $item = $stmt->fetch();

        $count = $stmt->rowCount();

        if ($count > 0) { ?>

            <h1 class="text-center mt-5 mb-5">Edit Item</h1>
            <div class="container">
                <form action="?do=Update" method="POST">
                    <input type="hidden" name="itemid" value="<?php echo $itemid; ?>">

                    <!-- Name -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Name</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <input type="text" name="name" class="form-control" value="<?php echo $item['Name']; ?>" required >
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Description</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <input type="text" name="description" class="form-control" value="<?php echo $item['Description']; ?>" required>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Price</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <input type="text" name="price" class="form-control" value="<?php echo $item['Price']; ?>" required>
                        </div>
                    </div>

                    <!-- Country -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Country</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <input type="text" name="country" class="form-control" value="<?php echo $item['Country_Made']; ?>" required >
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="row mb-4 align-items-center">
                        <label class="col-sm-2 col-form-label">Status</label>
                        <div class="col-sm-10 col-md-6">
                            <select name="status" class="form-select form-select-md">
                                <option value="1" <?php if($item['Status'] == 1) echo 'selected'; ?>>New</option>
                                <option value="2" <?php if($item['Status'] == 2) echo 'selected'; ?>>Like New</option>
                                <option value="3" <?php if($item['Status'] == 3) echo 'selected'; ?>>Used</option>
                                <option value="4" <?php if($item['Status'] == 4) echo 'selected'; ?>>Very Old</option>
                            </select>
                        </div>
                    </div>
                    <!-- Members -->
                    <div class="row mb-4 align-items-center">
                        <label class="col-sm-2 col-form-label">Members</label>
                        <div class="col-sm-10 col-md-6">
                            <select name="member" class="form-select form-select-md" required 
                                    style="max-height: 150px; overflow-y: auto;">
                                <?php 
                                    $users = getAllFrom('*' , 'users' , '' ,'',  'UserID' , '');
                                    foreach($users as $user) {
                                        $selected = ($item['Member_ID'] == $user['UserID']) ? 'selected' : '';
                                        echo '<option value="' . $user['UserID'] . '" ' . $selected . '>' 
                                            . htmlspecialchars($user['Username']) . 
                                            '</option>';
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <!-- Categories -->
                    <div class="row mb-4 align-items-center">
                        <label class="col-sm-2 col-form-label">Category</label>
                        <div class="col-sm-10 col-md-6">
                            <select name="category" class="form-select form-select-md" required 
                                    style="max-height: 150px; overflow-y: auto;">
                                <?php 
                                    $cats = getAllFrom('*' , 'categories' , '' , '' , 'ID' , '');
                                    foreach($cats as $cat) {
                                        $selected = ($item['Cat_ID'] == $cat['ID']) ? 'selected' : '';
                                        echo '<option value="' . $cat['ID'] . '" ' . $selected . '>'
                                            . htmlspecialchars($cat['Name']) . 
                                            '</option>';
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <!-- Tags -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Tags</label>
                        <div class="col-sm-10 col-md-6 form-group">
                            <input type="text" name="tags" class="form-control" required placeholder="Enter item Tags, separated by commas" 
                                value="<?php echo isset($item['Tags']) ? htmlspecialchars($item['Tags']) : ''; ?>">
                            <small class="text-muted">Separate tags with commas (e.g., phone, electronics, new)</small>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="row mb-3">
                        <div class="offset-sm-2 col-sm-10 col-md-6">
                            <input type="submit" value="Save Item" class="btn btn-primary w-100">
                        </div>
                    </div>
                </form> 
                <?php
                $stmt = $con->prepare("
                                        SELECT comments.*, users.Username 
                                        FROM comments
                                        INNER JOIN users ON users.UserID = comments.User_ID 
                                        WHERE Item_ID = ? 
                ");
                $stmt->execute(array($itemid));
                $rows = $stmt->fetchAll(); 
                ?>
                <h1 class="text-center mt-5 mb-5">Manage <span class="text-success">"<?php echo $item['Name']; ?>"</span> Comments</h1>
                <div class="container">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                            <th scope="col">#</th>
                            <th scope="col">Comment</th>
                            <th scope="col">User Name</th>
                            <th scope="col">Added Date</th>
                            <th scope="col">Control</th>
                            </tr>
                        </thead>
                        <tbody> 
                            <?php  $CountTable = 1;
                                foreach($rows as $row) { ?>
                                    <tr>
                                        <th scope="row"><?php echo $CountTable; ?></th>
                                        <td><?php echo $row['Comment']; ?></td>
                                        <td><?php echo $row['Username']; ?></td>
                                        <td><?php echo $row['Comment_Date']; ?></td>
                                        <td>
                                            <a href="comments.php?do=Edit&comid=<?php echo $row['C_ID']; ?>" class="btn btn-success">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                            <a href="comments.php?do=Delete&comid=<?php echo $row['C_ID']; ?>" class="btn btn-danger">
                                                <i class="fa fa-trash"></i> Delete
                                            </a>
                                            <?php if($row['Status'] == 0) { ?>
                                                <a href="comments.php?do=Activate&comid=<?php echo $row['C_ID']; ?>" class="btn btn-info">
                                                    <i class="fa fa-check"></i> Activate
                                                </a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php $CountTable++; ?>
                                <?php } ?>
                        </tbody>
                    </table>
                </div>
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
            
            $id = $_POST['itemid'];
            $name = trim($_POST['name']);
            $desc = trim($_POST['description']);
            $price = $_POST['price'];
            $country  = $_POST['country'];
            $status  = $_POST['status'];
            $member  = $_POST['member'];
            $category  = $_POST['category'];
            $tags  = $_POST['tags'];

            $formErrors = [];   
            if (empty($name)) $formErrors[] = 'Name Cant Be Empty';
            if (empty($desc)) $formErrors[] = 'Description Cant Be Empty';
            if (empty($price)) $formErrors[] = 'Price Cant Be Empty';
            if (empty($country)) $formErrors[] = 'Country Cant Be Empty';
            if ($status   === "0") $formErrors[] = 'Status Must Be Selected';
            if ($member   === "0") $formErrors[] = 'Member Must Be Selected';
            if ($category === "0") $formErrors[] = 'Category Must Be Selected';

            foreach($formErrors as $error) {
                    echo "<div class='container mt-5'>"; 
                    $theMsg =  '<div class="alert alert-danger">' . $error . '</div>';
                    RedirectHome($theMsg, "back");
                    echo "</div>"; 
            }

            if (empty($formErrors)) {
                    $stmt = $con->prepare("UPDATE items 
                                           SET Name = ?, Description = ?, Price = ?, Country_Made = ?, tags = ? , Status = ?, Member_ID = ?, Cat_ID = ? 
                                           WHERE Item_ID = ?");

                    $stmt->execute(array($name, $desc, $price, $country, $tags , $status, $member, $category, $id));

                    echo "<div class='container mt-5'>"; 
                    $theMsg =  "<div class='alert alert-success'>" . $stmt->rowCount() . " Record Updated</div>";
                    RedirectHome($theMsg, "back");
                    echo "</div>"; 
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
        $itemid = isset($_GET['itemid']) && is_numeric($_GET['itemid']) ? intval($_GET['itemid']) : 0;

        // جلب العنصر المطلوب حذفه
        $cats = getAllFrom('*' , 'items' , "WHERE Item_ID = $itemid" , '' , 'item_ID' , '');
        $count = count($cats);

        if ($count > 0) {
            // حذف العنصر
            $stmt = $con->prepare("DELETE FROM items WHERE Item_ID = :zitem");
            $stmt->bindParam(":zitem", $itemid, PDO::PARAM_INT);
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
    // ------------------ Approve Item Page ------------------
    elseif ($do == 'Approve') { 
        $stmt = $con->prepare("
                                SELECT items.*, categories.Name AS CatName, users.Username 
                                FROM items
                                INNER JOIN categories ON categories.ID = items.Cat_ID
                                INNER JOIN users ON users.UserID = items.Member_ID 
                                WHERE Approve = 0
        ");
        $stmt->execute();
        $items = $stmt->fetchAll();
        ?>
        <h1 class="text-center mt-5 mb-5">Approve Item</h1>
        <div class="container">
            <table class="table table-striped">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Description</th>
                    <th scope="col">Price</th>
                    <th scope="col">Adding Date</th>
                    <th scope="col">Category</th>
                    <th scope="col">Username</th>
                    <th scope="col">Control</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if(empty($items)){
                    echo '<tr><td colspan="8" class="text-center text-muted">
                            <i class="fa fa-box-open me-2"></i>No items found
                        </td></tr>';
                } else {
                    $CountTable = 1;
                    foreach($items as $item) { ?>
                        <tr>
                            <th scope="row"><?php echo $CountTable; ?></th>
                            <td><?php echo $item['Name']; ?></td>
                            <td><?php echo $item['Description']; ?></td>
                            <td><?php echo $item['Price']; ?></td>
                            <td><?php echo $item['Add_Date']; ?></td>
                            <td><?php echo $item['CatName']; ?></td>
                            <td><?php echo $item['Username']; ?></td>
                            <td>
                                <a href="items.php?do=Edit&itemid=<?php echo $item['Item_ID']; ?>" class="btn btn-success">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="items.php?do=Delete&itemid=<?php echo $item['Item_ID']; ?>" class="btn btn-danger">
                                    <i class="fa fa-trash"></i> Delete
                                </a>
                                <a href="items.php?do=Activate&itemid=<?php echo $item['Item_ID']; ?>" class="btn btn-info">
                                    <i class="fa fa-check"></i> Activate
                                </a>
                            </td>
                        </tr>
                    <?php $CountTable++; }
                } ?>
                </tbody>

            </table>
            <a href="items.php?do=Add" class="btn btn-primary"><i class="fa fa-plus"></i> New Item</a>
        </div>
    <?php } 
    // ------------------ Activate Item ------------------
    elseif ($do == 'Activate') {
                $itemid = isset($_GET['itemid']) && is_numeric($_GET['itemid']) ? intval($_GET['itemid']) : 0;

                // التحقق من أن العنصر موجود ولم يتم تفعيله بعد
                $itemActive = getAllFrom('*' , 'items' , "WHERE Item_ID = $itemid " ,'AND Approve = 0',  'Item_ID' , '');
                $count = count($itemActive);
                if ($count > 0) {
                    // تفعيل العنصر
                    $stmt = $con->prepare("UPDATE items SET Approve = 1 WHERE Item_ID = ?");
                    $stmt->execute([$itemid]);

                    echo "<div class='alert alert-success'>Item Activated Successfully</div>";
                    header("refresh:2;url=items.php?do=Approve");
                    exit();
                } else {
                    echo "<div class='alert alert-danger'>This Item does not exist or is already active</div>";
                    header("refresh:2;url=items.php?do=Approve");
                    exit();
                }
            }

            include $tpl . 'footer.php';

    }   
else
{
    header('Location: index.php');
    exit();
}
ob_end_flush();
?>
