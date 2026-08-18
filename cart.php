<?php
require_once 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 0;
    $_SESSION['cart'][$id] += 1;
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'count' => array_sum($_SESSION['cart'])]);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'count' => array_sum($_SESSION['cart'] ?? [])]);
    exit;
}

// AJAX шинэчлэх
if (isset($_GET['action']) && $_GET['action'] === 'update') {
    parse_str(file_get_contents('php://input'), $post);
    if (!empty($post['qty']) && is_array($post['qty'])) {
        foreach ($post['qty'] as $id => $q) {
            $id = intval($id); $q = intval($q);
            if ($q <= 0) unset($_SESSION['cart'][$id]);
            else $_SESSION['cart'][$id] = $q;
        }
    }
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'count' => array_sum($_SESSION['cart'] ?? [])]);
    exit;
}

if (isset($_POST['checkout'])) {
    if (!empty($_POST['qty'])) {
        foreach ($_POST['qty'] as $id => $q) {
            $id = intval($id); $q = intval($q);
            if ($q <= 0) unset($_SESSION['cart'][$id]);
            else $_SESSION['cart'][$id] = $q;
        }
    }
    header('Location: /watch-shop/checkout.php');
    exit;
}

include 'includes/header.php';

$items = [];
$total = 0.0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $res = mysqli_query($mysqli, "SELECT * FROM products WHERE id IN ({$ids})");
    while ($row = mysqli_fetch_assoc($res)) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['quantity'] * $row['price'];
        $total += $row['subtotal'];
        $items[] = $row;
    }
}
?>

<section class="container" style="padding-top:32px;padding-bottom:60px;">
  <h2 style="margin-bottom:24px;">Your Cart</h2>

  <?php if (empty($items)): ?>
    <div style="text-align:center;padding:60px;color:var(--muted);">
      Таны сагс хоосон байна. <a href="/watch-shop/collection.php" style="color:var(--gold);">Цаг үзэх →</a>
    </div>
  <?php else: ?>

  <form method="post" id="cartForm">
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="border-bottom:1px solid rgba(255,255,255,.1);">
          <th style="padding:12px;text-align:left;">Бараа</th>
          <th style="padding:12px;text-align:center;">Тоо</th>
          <th style="padding:12px;text-align:right;">Үнэ</th>
          <th style="padding:12px;text-align:right;">Нийт</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($items as $it): ?>
        <tr style="border-bottom:1px solid rgba(255,255,255,.06);">
          <td style="padding:16px 12px;">
            <div style="display:flex;gap:14px;align-items:center;">
              <img src="/watch-shop/images/<?php echo htmlspecialchars($it['image']); ?>"
                style="width:72px;height:72px;object-fit:contain;border-radius:8px;background:rgba(255,255,255,.04);">
              <div>
                <div style="font-weight:700;"><?php echo htmlspecialchars($it['name']); ?></div>
                <div style="color:var(--muted);font-size:.85rem;"><?php echo htmlspecialchars($it['brand']); ?></div>
              </div>
            </div>
          </td>
          <td style="padding:16px 12px;text-align:center;">
            <div style="display:flex;align-items:center;justify-content:center;gap:8px;">
              <button type="button" onclick="changeQty(<?php echo $it['id']; ?>,-1)"
                style="width:28px;height:28px;border:1px solid rgba(255,255,255,.2);background:transparent;color:#fff;border-radius:6px;cursor:pointer;font-size:1rem;">−</button>
              <input type="number" name="qty[<?php echo $it['id']; ?>]"
                id="qty_<?php echo $it['id']; ?>"
                value="<?php echo $it['quantity']; ?>" min="0"
                style="width:52px;padding:6px;text-align:center;"
                onchange="updateRow(<?php echo $it['id']; ?>,<?php echo $it['price']; ?>)">
              <button type="button" onclick="changeQty(<?php echo $it['id']; ?>,1)"
                style="width:28px;height:28px;border:1px solid rgba(255,255,255,.2);background:transparent;color:#fff;border-radius:6px;cursor:pointer;font-size:1rem;">+</button>
            </div>
          </td>
          <td style="padding:16px 12px;text-align:right;">$<?php echo number_format($it['price'],2); ?></td>
          <td style="padding:16px 12px;text-align:right;color:var(--gold);font-weight:700;" id="sub_<?php echo $it['id']; ?>">
            $<?php echo number_format($it['subtotal'],2); ?>
          </td>
          <td style="padding:16px 12px;text-align:right;">
            <a href="/watch-shop/cart.php?action=remove&id=<?php echo $it['id']; ?>"
              style="color:#e05555;font-size:.85rem;text-decoration:none;">Устгах</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="3" style="padding:16px 12px;text-align:right;font-weight:700;">Нийт дүн</td>
          <td colspan="2" style="padding:16px 12px;text-align:right;color:var(--gold);font-size:1.2rem;font-weight:700;" id="grand-total">
            $<?php echo number_format($total,2); ?>
          </td>
        </tr>
      </tfoot>
    </table>

    <div style="margin-top:20px;display:flex;gap:12px;">
      <button type="button" id="updateBtn" onclick="syncCart()"
        style="padding:12px 24px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.2);color:#fff;border-radius:8px;cursor:pointer;font-size:.95rem;">
        🔄 Шинэчлэх
      </button>
      <button type="submit" name="checkout"
        style="padding:12px 28px;background:var(--gold);color:#111;font-weight:700;border:none;border-radius:8px;cursor:pointer;font-size:.95rem;">
        💳 Checkout →
      </button>
    </div>
  </form>

  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>

<script>
const prices = {
  <?php foreach($items as $it): ?>
  <?php echo $it['id']; ?>: <?php echo $it['price']; ?>,
  <?php endforeach; ?>
};

function changeQty(id, delta) {
  const input = document.getElementById('qty_' + id);
  let val = parseInt(input.value) + delta;
  if (val < 0) val = 0;
  input.value = val;
  updateRow(id, prices[id]);
}

function updateRow(id, price) {
  const qty = parseInt(document.getElementById('qty_' + id).value) || 0;
  const sub = document.getElementById('sub_' + id);
  if (sub) sub.textContent = '$' + (qty * price).toFixed(2);
  let total = 0;
  for (const [pid, p] of Object.entries(prices)) {
    const q = parseInt(document.getElementById('qty_' + pid)?.value) || 0;
    total += q * p;
  }
  document.getElementById('grand-total').textContent = '$' + total.toFixed(2);
}

// AJAX-р session шинэчлэх — хуудас дахин ачаалахгүй
function syncCart() {
  const btn = document.getElementById('updateBtn');
  btn.textContent = '⏳ Шинэчлэж байна...';
  btn.disabled = true;

  const qty = {};
  for (const id of Object.keys(prices)) {
    qty['qty[' + id + ']'] = document.getElementById('qty_' + id).value;
  }

  fetch('/watch-shop/cart.php?action=update', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: new URLSearchParams(qty).toString()
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      // Cart count header шинэчлэх
      const cartCount = document.querySelector('.cart-count');
      if (cartCount) cartCount.textContent = data.count;

      btn.textContent = '✅ Шинэчлэгдлээ!';
      btn.style.borderColor = '#4caf7d';
      btn.style.color = '#4caf7d';
      setTimeout(() => {
        btn.textContent = '🔄 Шинэчлэх';
        btn.style.borderColor = 'rgba(255,255,255,.2)';
        btn.style.color = '#fff';
        btn.disabled = false;
      }, 1500);
    }
  })
  .catch(() => {
    btn.textContent = '🔄 Шинэчлэх';
    btn.disabled = false;
  });
}
</script>