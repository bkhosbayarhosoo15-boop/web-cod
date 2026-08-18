<?php
require_once 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

$error = '';

// Cart мэдээлэл татах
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($items)) {
        $error = "Таны сагс хоосон байна.";
    } elseif (empty($name) || empty($email) || empty($address)) {
        $error = "Бүх талбарыг бөглөнө үү.";
    } else {
        // ← 'sssd' болгосон — total нь decimal
        $stmt = mysqli_prepare($mysqli,
            "INSERT INTO orders (customer_name, email, address, total_price, order_date) VALUES (?,?,?,?,NOW())"
        );
        mysqli_stmt_bind_param($stmt, 'sssd', $name, $email, $address, $total);

        if (!mysqli_stmt_execute($stmt)) {
            $error = "Захиалга хадгалахад алдаа гарлаа: " . mysqli_stmt_error($stmt);
        } else {
            $order_id = mysqli_insert_id($mysqli);

            // Захиалгын бараанууд
            $stmt2 = mysqli_prepare($mysqli,
                "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)"
            );
            foreach ($items as $it) {
                $qty   = intval($it['quantity']);
                $pid   = intval($it['id']);
                $price = floatval($it['price']);
                mysqli_stmt_bind_param($stmt2, 'iiid', $order_id, $pid, $qty, $price);
                mysqli_stmt_execute($stmt2);
            }

            unset($_SESSION['cart']);
            header("Location: /watch-shop/thankyou.php?order={$order_id}");
            exit;
        }
    }
}

include 'includes/header.php';

$qr_account = "1165186622";
$qr_name    = "Hadbaatar";
$qr_bank    = "Golomt Bank";
$qr_text    = urlencode("Дансны дугаар: {$qr_account} | Банк: {$qr_bank} | Нийт: $" . number_format($total, 2));
$qr_url     = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={$qr_text}";
?>

<section class="container" style="padding-top:32px;padding-bottom:60px;">
  <h2 style="margin-bottom:28px;">💳 Checkout</h2>

  <?php if ($error): ?>
    <div style="background:rgba(224,85,85,.12);border:1px solid rgba(224,85,85,.3);color:#e05555;padding:12px 16px;border-radius:8px;margin-bottom:20px;">
      ⚠️ <?php echo htmlspecialchars($error); ?>
    </div>
  <?php endif; ?>

  <?php if (empty($items)): ?>
    <div style="text-align:center;padding:60px;color:var(--muted);">
      Сагс хоосон байна. <a href="/watch-shop/collection.php" style="color:var(--gold);">Цаг үзэх →</a>
    </div>
  <?php else: ?>

  <div style="display:grid;grid-template-columns:1fr 420px;gap:32px;align-items:start;">

    <div>
      <div style="background:#1c1c22;border:1px solid rgba(255,255,255,.1);border-radius:14px;padding:28px;">
        <h3 style="margin-bottom:20px;color:#fff;">📦 Хүргэлтийн мэдээлэл</h3>
        <form method="post" id="checkoutForm">
          <div style="display:flex;flex-direction:column;gap:16px;">

            <div>
              <label style="font-size:.82rem;color:rgba(255,255,255,.5);display:block;margin-bottom:6px;">Нэр *</label>
              <input type="text" name="name" required placeholder="Батбаяр"
                value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                style="width:100%;padding:10px 14px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:8px;color:#fff;font-size:.95rem;outline:none;">
            </div>

            <div>
              <label style="font-size:.82rem;color:rgba(255,255,255,.5);display:block;margin-bottom:6px;">Имэйл *</label>
              <input type="email" name="email" required placeholder="example@mail.com"
                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                style="width:100%;padding:10px 14px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:8px;color:#fff;font-size:.95rem;outline:none;">
            </div>

            <div>
              <label style="font-size:.82rem;color:rgba(255,255,255,.5);display:block;margin-bottom:6px;">Хаяг *</label>
              <textarea name="address" required placeholder="Улаанбаатар, ..."
                style="width:100%;padding:10px 14px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:8px;color:#fff;font-size:.95rem;outline:none;resize:vertical;min-height:90px;"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
            </div>

          </div>

          <div style="margin-top:24px;border-top:1px solid rgba(255,255,255,.08);padding-top:20px;">
            <h4 style="margin-bottom:14px;color:#fff;">Захиалга</h4>
            <?php foreach($items as $it): ?>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.05);">
              <span style="color:#ccc;"><?php echo htmlspecialchars($it['name']); ?> × <?php echo $it['quantity']; ?></span>
              <span style="color:var(--gold);">$<?php echo number_format($it['subtotal'],2); ?></span>
            </div>
            <?php endforeach; ?>
            <div style="display:flex;justify-content:space-between;padding:14px 0;font-size:1.1rem;font-weight:700;">
              <span>Нийт дүн</span>
              <span style="color:var(--gold);">$<?php echo number_format($total,2); ?></span>
            </div>
          </div>

          <button type="submit" class="btn"
            style="width:100%;background:var(--gold);color:#111;font-weight:700;padding:14px;font-size:1rem;border-radius:8px;border:none;cursor:pointer;margin-top:8px;">
            ✅ Захиалга өгөх
          </button>
        </form>
      </div>
    </div>

    <div>
      <div style="background:#1c1c22;border:1px solid rgba(255,255,255,.1);border-radius:14px;padding:28px;text-align:center;">
        <h3 style="margin-bottom:6px;color:#fff;">📱 QR Төлбөр</h3>
        <p style="color:var(--muted);font-size:.88rem;margin-bottom:20px;">Утасны банкны апп-аар уншуулж төлнө үү</p>

        <img src="<?php echo $qr_url; ?>" alt="QR"
          style="width:200px;height:200px;border-radius:12px;background:#fff;padding:8px;">

        <div style="margin-top:20px;text-align:left;background:rgba(255,255,255,.04);border-radius:10px;padding:16px;">
          <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.06);">
            <span style="color:var(--muted);font-size:.88rem;">Банк</span>
            <span style="font-weight:600;"><?php echo htmlspecialchars($qr_bank); ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.06);">
            <span style="color:var(--muted);font-size:.88rem;">Дансны дугаар</span>
            <span style="font-weight:600;"><?php echo htmlspecialchars($qr_account); ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.06);">
            <span style="color:var(--muted);font-size:.88rem;">Хүлээн авагч</span>
            <span style="font-weight:600;"><?php echo htmlspecialchars($qr_name); ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;padding:8px 0;">
            <span style="color:var(--muted);font-size:.88rem;">Төлөх дүн</span>
            <span style="font-weight:700;color:var(--gold);font-size:1.1rem;">$<?php echo number_format($total,2); ?></span>
          </div>
        </div>

        <p style="margin-top:16px;font-size:.8rem;color:var(--muted);">
          ⚠️ Гүйлгээний утганд захиалгын дугаараа бичнэ үү
        </p>
      </div>
    </div>

  </div>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>