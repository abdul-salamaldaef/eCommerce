<?php
ob_start();
session_start();
$pageTitle = 'Tags';

include 'init.php';

$name = isset($_GET['name']) ? trim(filter_var($_GET['name'], FILTER_SANITIZE_STRING)) : '';

$GetItems = [];
if (!empty($name)) {
    // نستخدم LIKE للبحث داخل tags
    $GetItems = getAllFrom('*','items',"WHERE Tags LIKE '%$name%'","AND Approve = 1","Add_Date");
}
?>

<div class="container categories mt-5">
    <h1 class="text-center mb-5">Showing items with tag: <span class="text-primary"><?php echo htmlspecialchars($name); ?></span></h1>
    <div class="row g-4">
        <?php if (!empty($GetItems)) : ?>
            <?php foreach ($GetItems as $item): ?>
                <div class="col-sm-6 col-md-3">
                    <div class="card h-100 shadow-sm position-relative">

                        <!-- السعر -->
                        <span class="position-absolute top-0 start-0 bg-success text-white px-3 py-1 m-2 rounded">
                            <?php echo htmlspecialchars($item['Price']); ?>
                        </span>

                        <!-- الصورة -->
                        <img src="layout/images/img_avatar.png" class="card-img-top" alt="<?php echo htmlspecialchars($item['Name']); ?>">

                        <div class="card-body">
                            <a href="items.php?itemid=<?php echo $item['Item_ID']?>" class="text-decoration-none">
                                <i class="fa-solid fa-box me-2 text-secondary"></i>
                                <h5 class="card-title text-primary fw-bold hover-underline">
                                    <?php echo htmlspecialchars($item['Name']); ?>
                                </h5>
                            </a>
                            <p class="card-text"><?php echo htmlspecialchars($item['Description']); ?></p>
                            <div class="text-end">
                                <div class="badge bg-secondary"><?php echo htmlspecialchars($item['Add_Date']); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-warning text-center">No items found for this tag.</div>
        <?php endif; ?>
    </div>
</div>

<?php
include $tpl . 'footer.php';
ob_end_flush();
?>
