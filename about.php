<?php include 'includes/header.php'; ?>

<section class="container" style="padding:120px 0 80px;">

  <!-- Hero -->
  <div style="max-width:800px;margin:0 auto 80px;text-align:center;">
    <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:16px;">Our Story</div>
    <h1 style="font-family:'Cormorant',serif;font-size:3.5rem;font-weight:300;line-height:1.1;margin-bottom:20px;">
      The Art of <em>Timekeeping</em>
    </h1>
    <div style="width:40px;height:2px;background:var(--accent);margin:0 auto 24px;"></div>
    <p style="color:var(--text2);font-size:1rem;line-height:1.8;max-width:600px;margin:auto;">
      LuxHorloge is a luxury watch collection showcasing premium craftsmanship, elegant design, and timeless engineering.
    </p>
  </div>

  <!-- 3 багана -->
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:2px;margin-bottom:80px;">

    <div style="background:var(--bg2);padding:48px 36px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:16px;">Heritage</div>
      <h3 style="font-family:'Cormorant',serif;font-size:1.8rem;font-weight:300;margin-bottom:16px;">Rooted in Tradition</h3>
      <p style="color:var(--text2);font-size:.88rem;line-height:1.8;">
        Every watch in our collection reflects centuries of Swiss watchmaking tradition, brought to life through modern precision engineering.
      </p>
    </div>

    <div style="background:var(--text);padding:48px 36px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:rgba(255,255,255,.4);margin-bottom:16px;">Craftsmanship</div>
      <h3 style="font-family:'Cormorant',serif;font-size:1.8rem;font-weight:300;margin-bottom:16px;color:#fff;">Built to Last</h3>
      <p style="color:rgba(255,255,255,.6);font-size:.88rem;line-height:1.8;">
        Our collection includes sport watches, classic dress watches, and high-end luxury timepieces designed for collectors and enthusiasts.
      </p>
    </div>

    <div style="background:var(--bg2);padding:48px 36px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:16px;">Innovation</div>
      <h3 style="font-family:'Cormorant',serif;font-size:1.8rem;font-weight:300;margin-bottom:16px;">Forward Thinking</h3>
      <p style="color:var(--text2);font-size:.88rem;line-height:1.8;">
        Every watch reflects precision, heritage, and innovation — a perfect blend of the past and the future.
      </p>
    </div>

  </div>

  <!-- Stats -->
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:0;border:1px solid var(--border);margin-bottom:80px;">
    <?php
    $stats = [
      ['100+', 'Watches'],
      ['3', 'Collections'],
      ['2', 'Year Warranty'],
      ['Swiss', 'Made'],
    ];
    foreach ($stats as $i => $s):
    ?>
    <div style="padding:40px 24px;text-align:center;<?php echo $i < 3 ? 'border-right:1px solid var(--border);' : ''; ?>">
      <div style="font-family:'Cormorant',serif;font-size:2.8rem;font-weight:700;color:var(--text);margin-bottom:6px;"><?php echo $s[0]; ?></div>
      <div style="font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);"><?php echo $s[1]; ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- CTA -->
  <div style="text-align:center;padding:60px;background:var(--bg2);border:1px solid var(--border);">
    <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:16px;">Explore</div>
    <h2 style="font-family:'Cormorant',serif;font-size:2.4rem;font-weight:300;margin-bottom:20px;">
      Discover Our <em>Collection</em>
    </h2>
    <a href="/watch-shop/collection.php" class="btn">View All Watches →</a>
  </div>

</section>

<?php include 'includes/footer.php'; ?>