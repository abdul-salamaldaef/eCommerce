<?php
ob_start();
session_start();
$noNavbar  = '';
$pageTitle = 'New Add';
include 'init.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
$formErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // جلب بيانات النموذج مع الفلترة
    $title    = filter_var($_POST['name']        ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $desc     = filter_var($_POST['description'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $price    = filter_var($_POST['price']       ?? '', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $status   = filter_var($_POST['status']      ?? '', FILTER_SANITIZE_NUMBER_INT);
    $category = filter_var($_POST['category']    ?? '', FILTER_SANITIZE_NUMBER_INT);
    $country  = filter_var($_POST['country']     ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $tags     = $_POST['tags'];

    $price    = (float) $price;
    $memberID = $_SESSION['uid']; // معرف المستخدم

    // التحقق من البيانات
    if (empty($title) || strlen($title) < 4) { $formErrors[] = "Name must be at least 4 characters."; }
    // if (empty($desc)) { $formErrors[] = "Description can't be empty."; }
    if ($price <= 0) { $formErrors[] = "Price must be a positive number."; }
    if (empty($country)) { $formErrors[] = "Country can't be empty."; }
    if ($status <= 0) { $formErrors[] = "Please choose a valid status."; }
    if ($category <= 0) { $formErrors[] = "Please choose a category."; }

    // إذا لا توجد أخطاء
    if (empty($formErrors)) {

        // التحقق من عدم تكرار العنصر
        if (checkItem("Name", "items", $title) == 1) {
            $theMsg = "<div class='alert alert-danger'>Sorry This Item Already Exists</div>";
            RedirectHome($theMsg, "back");
            exit();
        }

        // إدخال العنصر
        $stmt = $con->prepare("INSERT INTO items 
            (Name, Description, Price, Country_Made, tags , Status, Add_Date, Cat_ID, Member_ID)
            VALUES (:ztitle, :zdesc, :zprice, :zcountry, :ztags , :zstatus, NOW(), :zcat, :zmember)");

        $stmt->execute([
            'ztitle'   => $title,
            'zdesc'    => $desc,
            'zprice'   => $price,
            'zcountry' => $country,
            'ztags'    => $tags,
            'zstatus'  => $status,
            'zcat'     => $category,
            'zmember'  => $memberID
        ]);
        echo "<div class='container mt-5'>"; 
        $theMsg = "<div class='alert alert-success'>" . $stmt->rowCount() . " Item Inserted</div>";
        RedirectHome($theMsg, "items.php");
        echo "</div>";  

    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-5 text-primary fw-bold">➕ <?php echo $pageTitle ?></h1>
    <div class="row g-4">

        <!-- عرض الأخطاء -->
        <?php if(!empty($formErrors)): ?>
            <div class="mb-3">
                <?php foreach($formErrors as $error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Form Section -->
        <div class="col-md-8">
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" class="p-4 border rounded shadow-sm bg-light">
                
                <!-- Name -->
                <div class="mb-3 form-group">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" class="form-control live-name" required placeholder="Enter item name">
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" class="form-control live-desc" rows="2" placeholder="Enter item description"></textarea>
                </div>

                <!-- Price -->
                <div class="mb-3 form-group">
                    <label class="form-label fw-semibold">Price</label>
                    <input type="number" name="price" class="form-control live-price" required placeholder="Enter item price">
                </div>

                <!-- Country -->
                <div class="mb-3 form-group">
                    <label class="form-label fw-semibold">Country</label>
                    <input type="text" name="country" class="form-control" required placeholder="Enter item country">
                </div>

                <!-- Status -->
                <div class="mb-3 ">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="0" selected disabled>Choose status...</option>
                        <option value="1">New</option>
                        <option value="2">Like New</option>
                        <option value="3">Used</option>
                        <option value="4">Very Old</option>
                    </select>
                </div>

                <!-- Categories -->
                <div class="mb-3">
                    <label class="col-sm-2 col-form-label">Category</label>
                    <select name="category" class="form-select" required>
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

                <!-- Tags -->
                <div class="mb-3 form-group">
                    <label class="form-label fw-semibold">Tags</label>
                        <input type="text" name="tags" class="form-control" placeholder="Enter item Tags, separated by commas">
                        <small class="text-muted">Separate tags with commas (e.g., phone, electronics, new)</small>
                </div>

                <!-- Submit -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-plus-circle"></i> Add Item
                    </button>
                </div>
            </form>
        </div>

        <!-- Card Section -->
        <div class="col-md-4">
            <div class="card h-100 shadow-lg border-0">
                <div class="position-relative">
                    <img src="layout/images/img_avatar.png" class="newad card-img-top" alt="Item Image">
                    <span class="price-badge position-absolute top-0 start-0 m-2 px-3 py-1 rounded bg-primary text-white fw-bold price-preview">
                        $0
                    </span>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold text-dark name-preview">Item Name</h5>
                    <p class="card-text text-muted desc-preview">Item description will appear here.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include $tpl . 'footer.php'; 
ob_end_flush();
?>
