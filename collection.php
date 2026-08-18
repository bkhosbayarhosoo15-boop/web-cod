<?php
require_once 'includes/db.php';
include 'includes/header.php';

// read filters
$brand = isset($_GET['brand']) ? mysqli_real_escape_string($mysqli, $_GET['brand']) : '';
$type = isset($_GET['type']) ? mysqli_real_escape_string($mysqli, $_GET['type']) : '';
$price = isset($_GET['price']) ? mysqli_real_escape_string($mysqli, $_GET['price']) : '';
$search = isset($_GET['q']) ? mysqli_real_escape_string($mysqli, $_GET['q']) : '';

// build query
$where = [];
if ($brand) $where[] = "brand = '{$brand}'";
if ($type) $where[] = "category = '{$type}'";
if ($search) $where[] = "(name LIKE '%{$search}%' OR description LIKE '%{$search}%')";
if ($price) {
    if ($price === 'under500') $where[] = "price < 500";
    if ($price === '500to2000') $where[] = "price BETWEEN 500 AND 2000";
    if ($price === '2000plus') $where[] = "price > 2000";
}
$sql = "SELECT * FROM products";
if (count($where)) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY id DESC";
$res = mysqli_query($mysqli, $sql);
$products = mysqli_fetch_all($res, MYSQLI_ASSOC);

// categories and brands list for filters
$catRes = mysqli_query($mysqli, "SELECT * FROM categories");
$categories = mysqli_fetch_all($catRes, MYSQLI_ASSOC);
$brandsRes = mysqli_query($mysqli, "SELECT DISTINCT brand FROM products");
$brands = mysqli_fetch_all($brandsRes, MYSQLI_ASSOC);
?>
<section class="container" style="padding-top:28px;">
  <h2>Collection</h2>
  <form id="filter-form" class="filters" method="get">
    <input id="search-input" type="search" name="q" placeholder="Search watches..." value="<?php echo htmlspecialchars($search); ?>">
    <select name="brand">
      <option value="">All brands</option>
      <?php foreach($brands as $b): ?>
        <option value="<?php echo htmlspecialchars($b['brand']); ?>" <?php if($brand==$b['brand']) echo 'selected'; ?>><?php echo htmlspecialchars($b['brand']); ?></option>
      <?php endforeach; ?>
    </select>
    <select name="type">
      <option value="">All types</option>
      <?php foreach($categories as $c): ?>
        <option value="<?php echo htmlspecialchars($c['name']); ?>" <?php if($type==$c['name']) echo 'selected'; ?>><?php echo htmlspecialchars($c['name']); ?></option>
      <?php endforeach; ?>
    </select>
    <select name="price">
      <option value="">Any price</option>
      <option value="under500" <?php if($price=='under500') echo 'selected'; ?>>Under $500</option>
      <option value="500to2000" <?php if($price=='500to2000') echo 'selected'; ?>>$500 — $2,000</option>
      <option value="2000plus" <?php if($price=='2000plus') echo 'selected'; ?>>$2,000+</option>
    </select>
    <button class="btn" type="submit">Apply</button>
  </form>

  <div class="grid">
    <?php if (count($products)===0): ?>
      <div class="center" style="color:var(--muted);padding:24px;">No watches found.</div>
    <?php endif; ?>

    <?php foreach($products as $p): ?>
      <div class="card">
        <a href="/watch-shop/product.php?id=<?php echo $p['id']; ?>">
          <div class="img-wrap">
            <img src="/watch-shop/images/<?php echo htmlspecialchars($p['image']); ?>" alt="">
          </div>
        </a>
        <div class="meta">
          <div>
            <div class="title"><?php echo htmlspecialchars($p['name']); ?></div>
            <div style="color:var(--muted);font-size:0.85rem;"><?php echo htmlspecialchars($p['brand']); ?> • <?php echo htmlspecialchars($p['category']); ?></div>
          </div>
          <div>
            <div class="price">$<?php echo number_format($p['price'],2); ?></div>
            <button class="btn add-to-cart" data-id="<?php echo $p['id']; ?>" style="margin-top:6px;">Add</button>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>