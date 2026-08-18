<?php
require_once 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /watch-shop/login.php');
    exit;
}

$uid      = $_SESSION['user_id'];
$username = $_SESSION['user_name'];

// Хэрэглэгчийн мэдээлэл
$uStmt = mysqli_prepare($mysqli, "SELECT * FROM users WHERE id=?");
mysqli_stmt_bind_param($uStmt, 'i', $uid);
mysqli_stmt_execute($uStmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($uStmt));

// Захиалгын түүх
$oStmt = mysqli_prepare($mysqli,
    "SELECT * FROM orders WHERE email=? ORDER BY order_date DESC"
);
mysqli_stmt_bind_param($oStmt, 's', $user['email']);
mysqli_stmt_execute($oStmt);
$orders = mysqli_stmt_get_result($oStmt);

include 'includes/header.php';
?>

<section class="container" style="padding:48px 0 80px;">

  <!-- Profile header -->
  <div class="hero-card scroll-reveal" style="display:flex;align-items:center;gap:28px;margin-bottom:40px;flex-wrap:wrap;">
    <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:900;color:#111;flex-shrink:0;">
      <?php echo strtoupper(substr($username, 0, 1)); ?>
    </div>
    <div style="flex:1;">
      <h2 style="font-family:'Playfair Display',serif;margin-bottom:4px;"><?php echo htmlspecialchars($username); ?></h2>
      <p style="color:var(--muted);font-size:.9rem;"><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
    </div>
    <a href="/watch-shop/logout.php" style="color:var(--red);text-decoration:none;font-size:.88rem;border:1px solid rgba(224,85,85,.3);padding:8px 16px;border-radius:8px;transition:background .2s;"
      onmouseover="this.style.background='rgba(224,85,85,.1)'" onmouseout="this.style.background='transparent'">
      Гарах
    </a>
  </div>

  <!-- Stats -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:40px;">
    <?php
      $totalOrders = mysqli_num_rows($orders);
      mysqli_data_seek($orders, 0);
      $totalSpent = 0;
      while ($o = mysqli_fetch_assoc($orders)) $totalSpent += $o['total_price'];
      mysqli_data_seek($orders, 0);
    ?>
    <div style="background:var(--glass);border:1px solid var(--border);border-radius:14px;padding:20px;text-align:center;">
      <div style="font-size:2rem;font-weight:700;color:var(--gold);font-family:'Playfair Display',serif;"><?php echo $totalOrders; ?></div>
      <div style="color:var(--muted);font-size:.82rem;margin-top:4px;">Нийт захиалга</div>
    </div>
    <div style="background:var(--glass);border:1px solid var(--border);border-radius:14px;padding:20px;text-align:center;">
      <div style="font-size:2rem;font-weight:700;color:var(--gold);font-family:'Playfair Display',serif;">$<?php echo number_format($totalSpent, 0); ?></div>
      <div style="color:var(--muted);font-size:.82rem;margin-top:4px;">Нийт зарцуулсан</div>
    </div>
    <div style="background:var(--glass);border:1px solid var(--border);border-radius:14px;padding:20px;text-align:center;">
      <div style="font-size:2rem;font-weight:700;color:var(--gold);font-family:'Playfair Display',serif;"><?php echo date('Y'); ?></div>
      <div style="color:var(--muted);font-size:.82rem;margin-top:4px;">Гишүүн болсон</div>
    </div>
  </div>

  <!-- Захиалгын түүх -->
  <h2 style="font-family:'Playfair Display',serif;margin-bottom:8px;">
    Захиалгын <em style="color:var(--gold);font-style:italic;">түүх</em>
  </h2>
  <div class="gold-line"></div>

  <?php if ($totalOrders === 0): ?>
    <div style="text-align:center;padding:60px;color:var(--muted);">
      <div style="font-size:3rem;margin-bottom:16px;opacity:.3;">📦</div>
      <p>Одоогоор захиалга байхгүй байна.</p>
      <a href="/watch-shop/collection.php" class="btn" style="margin-top:20px;display:inline-flex;">Цаг үзэх →</a>
    </div>
  <?php else: ?>

    <div style="display:flex;flex-direction:column;gap:16px;margin-top:8px;">
      <?php while ($order = mysqli_fetch_assoc($orders)):
        // Захиалгын барааг татах
        $iStmt = mysqli_prepare($mysqli,
            "SELECT oi.*, p.name, p.image, p.brand FROM order_items oi
             JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = ?"
        );
        mysqli_stmt_bind_param($iStmt, 'i', $order['id']);
        mysqli_stmt_execute($iStmt);
        $orderItems = mysqli_stmt_get_result($iStmt);
        $itemList   = [];
        while ($it = mysqli_fetch_assoc($orderItems)) $itemList[] = $it;
      ?>
      <div class="hero-card scroll-reveal" style="padding:24px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
          <div>
            <div style="font-size:.75rem;color:var(--muted);letter-spacing:1px;text-transform:uppercase;margin-bottom:4px;">Захиалга #<?php echo $order['id']; ?></div>
            <div style="font-size:.88rem;color:rgba(255,255,255,.6);"><?php echo date('Y.m.d H:i', strtotime($order['order_date'])); ?></div>
          </div>
          <div style="text-align:right;">
            <div style="font-size:1.2rem;font-weight:700;color:var(--gold);font-family:'Playfair Display',serif;">
              $<?php echo number_format($order['total_price'], 2); ?>
            </div>
            <div style="margin-top:4px;">
              <?php
                $status = $order['status'] ?? 'pending';
                $sColor = $status==='pending' ? '#c8a45a' : ($status==='completed' ? '#4caf7d' : '#e05555');
                $sLabel = $status==='pending' ? 'Хүлээгдэж байна' : ($status==='completed' ? 'Дууссан' : $status);
              ?>
              <span style="font-size:.75rem;padding:4px 10px;border-radius:20px;background:<?php echo $sColor; ?>22;color:<?php echo $sColor; ?>;border:1px solid <?php echo $sColor; ?>44;">
                <?php echo $sLabel; ?>
              </span>
            </div>
          </div>
        </div>

        <!-- Бараанууд -->
        <div style="display:flex;flex-direction:column;gap:10px;">
          <?php foreach ($itemList as $it): ?>
          <div style="display:flex;align-items:center;gap:14px;padding:10px;background:rgba(255,255,255,.03);border-radius:10px;border:1px solid var(--border);">
            <img src="/watch-shop/images/<?php echo htmlspecialchars($it['image']); ?>"
              style="width:48px;height:48px;object-fit:contain;border-radius:8px;background:rgba(255,255,255,.05);">
            <div style="flex:1;">
              <div style="font-weight:600;font-size:.9rem;"><?php echo htmlspecialchars($it['name']); ?></div>
              <div style="color:var(--muted);font-size:.8rem;"><?php echo htmlspecialchars($it['brand']); ?></div>
            </div>
            <div style="text-align:right;">
              <div style="color:var(--muted);font-size:.82rem;">× <?php echo $it['quantity']; ?></div>
              <div style="color:var(--gold);font-weight:600;font-size:.9rem;">$<?php echo number_format($it['price'] * $it['quantity'], 2); ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Хүргэлтийн хаяг -->
        <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);display:flex;gap:8px;align-items:flex-start;">
          <span style="color:var(--muted);font-size:.8rem;white-space:nowrap;">📍 Хаяг:</span>
          <span style="color:rgba(255,255,255,.6);font-size:.82rem;"><?php echo htmlspecialchars($order['address']); ?></span>
        </div>
      </div>
      <?php endwhile; ?>
    </div>

  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>