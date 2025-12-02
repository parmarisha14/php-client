<?php
session_start();
include("../includes/db.php");

$cat_query = "select * from ec_categories";
$cat_result = mysqli_query($conn, $cat_query);

$subcat_query = "select * from ec_subcategories where status='Active'";
$subcat_result = mysqli_query($conn, $subcat_query);
$subcategories = [];
while ($row = mysqli_fetch_assoc($subcat_result)) {
    $subcategories[$row['cate_id']][] = $row;
}

$where = "";
if (isset($_GET['cate_id'])) {
    $cate_id = (int)$_GET['cate_id'];
    $where = "where cate_id = $cate_id";
}
if (isset($_GET['subcate_id'])) {
    $subcate_id = (int)$_GET['subcate_id'];
    $where = "where subcate_id = $subcate_id";
}

$product_query = "select * from product $where";
$product_result = mysqli_query($conn, $product_query);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products | Water Supply</title>
  <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../Assets/css/product.css">
</head>
<body>

<?php include("../includes/header.php"); ?>

<div class="container category-section">
  <div class="category-grid">
    <?php mysqli_data_seek($cat_result, 0); ?>
    <?php while ($cat = mysqli_fetch_assoc($cat_result)) { ?>
      <div class="category-card" onclick="toggleSubcategories(<?= $cat['cate_id']; ?>)">
        <?= $cat['cate_name']; ?>
      </div>
    <?php } ?>
  </div>
</div>

<div class="container">
  <div id="subcat-container" class="subcategories shadow-sm"></div>
</div>

<div class="container mt-4">
  <div class="products">
    <?php if ($product_result && mysqli_num_rows($product_result) > 0) { 
      while ($row = mysqli_fetch_assoc($product_result)) { ?>
        <a href="product-details.php?pro_id=<?= $row['pro_id']; ?>" class="product-card">
          <div class="product-img">
            <img src="/admin/public/uploads/<?= $row['pro_image']; ?>" 
                 alt="<?= $row['pro_name']; ?>" 
                 onerror="this.src='../Assets/img/no-image.png'">
          </div>
          <div class="product-info">
            <h5><?= $row['pro_name']; ?></h5>
            <div class="free-delivery">🚚 Free Delivery</div>
            <div class="product-price">₹<?= number_format($row['selling_price'], 2); ?></div>
          </div>
        </a>
    <?php } } else { ?>
      <p class="text-center text-muted">No products found.</p>
    <?php } ?>
  </div>
</div>

<script src="../Assets/js/bootstrap.bundle.min.js"></script>
<script>
const subcategories = <?php echo json_encode($subcategories); ?>;

function toggleSubcategories(catId) {
  const container = document.getElementById('subcat-container');
  if (container.dataset.openCat == catId) {
    container.style.display = 'none';
    container.dataset.openCat = '';
    return;
  }

  container.dataset.openCat = catId;
  container.style.display = 'flex';
  container.style.flexWrap = 'wrap';
  container.style.gap = '12px';
  container.innerHTML = '';

  if (subcategories[catId]) {
    subcategories[catId].forEach(sub => {
      const box = document.createElement('div');
      box.className = 'subcat-box';
      box.textContent = sub.subcategory_name;
      box.onclick = () => { window.location.href = '?subcate_id=' + sub.subcate_id; };
      container.appendChild(box);
    });
  } else {
    container.innerHTML = '<p class="text-center text-muted m-0">No subcategories available.</p>';
  }
}

document.addEventListener('click', function(event) {
  const subcatContainer = document.getElementById('subcat-container');
  const clickedCategory = event.target.closest('.category-card');
  if (!clickedCategory && !event.target.closest('#subcat-container')) {
    subcatContainer.style.display = 'none';
    subcatContainer.dataset.openCat = '';
  }
});
</script>
</body>
</html>
