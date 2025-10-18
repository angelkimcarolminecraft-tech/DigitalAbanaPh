<?php
// Initialize filter arrays
$aMan = $aPCat = $aCat = [];

// Collect manufacturer filters
if (isset($_REQUEST['man']) && is_array($_REQUEST['man'])) {
  foreach ($_REQUEST['man'] as $val) {
    if ((int)$val != 0) $aMan[(int)$val] = (int)$val;
  }
}

// Collect product category filters
if (isset($_REQUEST['p_cat']) && is_array($_REQUEST['p_cat'])) {
  foreach ($_REQUEST['p_cat'] as $val) {
    if ((int)$val != 0) $aPCat[(int)$val] = (int)$val;
  }
}

// Collect main category filters
if (isset($_REQUEST['cat']) && is_array($_REQUEST['cat'])) {
  foreach ($_REQUEST['cat'] as $val) {
    if ((int)$val != 0) $aCat[(int)$val] = (int)$val;
  }
}
?>

<!-- ✅ Modern AbanaPh Sidebar -->
<aside class="sidebar-outer">
  <div class="sidebar-inner">

    <!-- Manufacturers -->
    <div class="filter-group">
      <h3 class="sidebar-title">Manufacturers</h3>
      <div class="accordion">
        <?php
        $get_manufacturer = "SELECT * FROM manufacturers";
        $run_manufacturer = mysqli_query($con, $get_manufacturer);
        while ($row = mysqli_fetch_array($run_manufacturer)) {
          $id = $row['manufacturer_id'];
          $title = $row['manufacturer_title'];
          $img = $row['manufacturer_image'] ? "admin_area/other_images/{$row['manufacturer_image']}" : '';
        ?>
          <label class="filter-item">
            <input type="checkbox" class="get_manufacturer" name="manufacturer" value="<?= $id ?>" <?= isset($aMan[$id]) ? 'checked' : '' ?>>
            <?php if ($img): ?><img src="<?= $img ?>" width="20" alt=""><?php endif; ?>
            <span><?= htmlspecialchars($title) ?></span>
          </label>
        <?php } ?>
      </div>
    </div>

    <!-- Product Categories -->
    <div class="filter-group">
      <h3 class="sidebar-title">Product Categories</h3>
      <div class="accordion">
        <?php
        $get_p_cats = "SELECT * FROM product_categories";
        $run_p_cats = mysqli_query($con, $get_p_cats);
        while ($row = mysqli_fetch_array($run_p_cats)) {
          $id = $row['p_cat_id'];
          $title = $row['p_cat_title'];
          $img = $row['p_cat_image'] ? "admin_area/other_images/{$row['p_cat_image']}" : '';
        ?>
          <label class="filter-item">
            <input type="checkbox" class="get_p_cat" name="p_cat" value="<?= $id ?>" <?= isset($aPCat[$id]) ? 'checked' : '' ?>>
            <?php if ($img): ?><img src="<?= $img ?>" width="20" alt=""><?php endif; ?>
            <span><?= htmlspecialchars($title) ?></span>
          </label>
        <?php } ?>
      </div>
    </div>

    <!-- Categories -->
    <div class="filter-group">
      <h3 class="sidebar-title">Categories</h3>
      <div class="accordion">
        <?php
        $get_cat = "SELECT * FROM categories";
        $run_cat = mysqli_query($con, $get_cat);
        while ($row = mysqli_fetch_array($run_cat)) {
          $id = $row['cat_id'];
          $title = $row['cat_title'];
          $img = $row['cat_image'] ? "admin_area/other_images/{$row['cat_image']}" : '';
        ?>
          <label class="filter-item">
            <input type="checkbox" class="get_cat" name="cat" value="<?= $id ?>" <?= isset($aCat[$id]) ? 'checked' : '' ?>>
            <?php if ($img): ?><img src="<?= $img ?>" width="20" alt=""><?php endif; ?>
            <span><?= htmlspecialchars($title) ?></span>
          </label>
        <?php } ?>
      </div>
    </div>

    <!-- Price Filter -->
    <div class="filter-group price-filter">
      <h3 class="sidebar-title">Price Range</h3>
      <input type="range" id="price-range" min="100" max="2000" step="50" value="2000" />
      <div class="range-values">
        <span>₱100</span>
        <span id="current-price">₱2000</span>
      </div>
    </div>
  </div>
</aside>

<script>
  // Update price range dynamically
  const range = document.getElementById('price-range');
  const valueLabel = document.getElementById('current-price');
  if (range && valueLabel) {
    range.addEventListener('input', () => {
      valueLabel.textContent = '₱' + range.value;
    });
  }
</script>
