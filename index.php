<?php
require_once 'includes/db.php';
include 'includes/header.php';
$result = mysqli_query($mysqli, "SELECT * FROM products ORDER BY id DESC LIMIT 6");
?>

<!-- ═══════ HERO SLIDER ═══════ -->
<div class="hero-slider" id="heroSlider">

  <div class="hero-slide active" style="background-image:url('/watch-shop/images/hero1.jpg');background-size:cover;background-position:center;">
    <div class="hero-content">
      <div class="hero-eyebrow">New Collection 2025</div>
      <h1 class="hero-title">Timeless<strong>Craftsmanship</strong></h1>
      <p class="hero-subtitle">Swiss Made · Precision Engineering</p>
      <a href="collection.php" class="hero-cta"><span>Discover Now</span><span>→</span></a>
    </div>
  </div>

  <div class="hero-slide" style="background-image:url('/watch-shop/images/hero2.jpg');background-size:cover;background-position:center;">
    <div class="hero-content">
      <div class="hero-eyebrow">Luxury Collection</div>
      <h1 class="hero-title">The Art of<strong>Watchmaking</strong></h1>
      <p class="hero-subtitle">Heritage · Elegance · Excellence</p>
      <a href="collection.php?category=luxury" class="hero-cta"><span>Explore Luxury</span><span>→</span></a>
    </div>
  </div>

  <div class="hero-slide" style="background-image:url('/watch-shop/images/hero3.jpg');background-size:cover;background-position:center;">
    <div class="hero-content">
      <div class="hero-eyebrow">Sport Series</div>
      <h1 class="hero-title">Built for<strong>Achievers</strong></h1>
      <p class="hero-subtitle">Performance · Durability · Style</p>
      <a href="collection.php?category=sport" class="hero-cta"><span>Shop Sport</span><span>→</span></a>
    </div>
  </div>

  <button class="slider-arrow slider-prev" onclick="changeSlide(-1)">←</button>
  <button class="slider-arrow slider-next" onclick="changeSlide(1)">→</button>

  <div class="slider-dots" id="sliderDots">
    <div class="slider-dot active" onclick="goSlide(0)"></div>
    <div class="slider-dot" onclick="goSlide(1)"></div>
    <div class="slider-dot" onclick="goSlide(2)"></div>
  </div>

</div>

<!-- ═══════ MARQUEE ═══════ -->
<div class="marquee-bar">
  <div class="marquee-track">
    <span>Swiss Made</span><span class="dot">·</span>
    <span>Free Shipping</span><span class="dot">·</span>
    <span>2 Year Warranty</span><span class="dot">·</span>
    <span>Authentic Luxury</span><span class="dot">·</span>
    <span>Premium Materials</span><span class="dot">·</span>
    <span>Swiss Made</span><span class="dot">·</span>
    <span>Free Shipping</span><span class="dot">·</span>
    <span>2 Year Warranty</span><span class="dot">·</span>
    <span>Authentic Luxury</span><span class="dot">·</span>
    <span>Premium Materials</span><span class="dot">·</span>
  </div>
</div>

<!-- ═══════ FEATURED ═══════ -->
<section class="container">
  <div class="section-header scroll-reveal">
    <div>
      <div class="section-eyebrow">Our Selection</div>
      <h2>Featured <em>Watches</em></h2>
    </div>
    <a href="collection.php" class="view-all">View All Collections →</a>
  </div>

  <div class="grid">
    <?php $delay=0; while($product = mysqli_fetch_assoc($result)):
      $image = !empty($product['image']) ? $product['image'] : "placeholder.png"; ?>
    <div class="card reveal scroll-reveal" style="animation-delay:<?php echo $delay; ?>s;">
      <a href="product.php?id=<?php echo $product['id']; ?>">
        <div class="img-wrap">
          <img src="images/<?php echo htmlspecialchars($image); ?>"
               alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
      </a>
      <div class="meta">
        <div class="brand-name"><?php echo htmlspecialchars($product['brand']); ?></div>
        <div class="title"><?php echo htmlspecialchars($product['name']); ?></div>
        <div class="meta-bottom" style="margin-top:16px;">
          <div class="price">$<?php echo number_format($product['price'],2); ?></div>
          <button class="btn add-to-cart" data-id="<?php echo $product['id']; ?>">
            Add to Cart
          </button>
        </div>
      </div>
    </div>
    <?php $delay+=0.1; endwhile; ?>
  </div>
</section>

<!-- ═══════ ABOUT STRIP ═══════ -->
<div class="about-strip scroll-reveal">
  <div class="container">
    <div class="section-eyebrow" style="color:rgba(255,255,255,.5);justify-content:center;display:flex;margin-bottom:16px;">Our Heritage</div>
    <h2>Luxury Watch <em>Heritage</em></h2>
    <p>LuxHorloge curates the world's finest timepieces. Each watch in our collection represents the pinnacle of Swiss craftsmanship, precision engineering, and timeless design philosophy.</p>
    <a href="about.php" class="btn btn-white"><span>Discover Our Story</span></a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
// ═══ HERO SLIDER ═══
let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const dots   = document.querySelectorAll('.slider-dot');
let autoplay = setInterval(() => changeSlide(1), 5000);

function goSlide(n) {
  slides[currentSlide].classList.remove('active');
  dots[currentSlide].classList.remove('active');
  currentSlide = (n + slides.length) % slides.length;
  slides[currentSlide].classList.add('active');
  dots[currentSlide].classList.add('active');
}

function changeSlide(dir) {
  clearInterval(autoplay);
  goSlide(currentSlide + dir);
  autoplay = setInterval(() => changeSlide(1), 5000);
}

// ═══ HEADER SCROLL ═══
window.addEventListener('scroll', () => {
  document.querySelector('.site-header').classList.toggle('scrolled', scrollY > 20);
});

// ═══ SCROLL REVEAL ═══
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.1 });
document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));

// ═══ ADD TO CART ═══
document.querySelectorAll('.add-to-cart').forEach(btn => {
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    const id   = this.dataset.id;
    const orig = this.textContent;
    fetch(`/watch-shop/cart.php?action=add&id=${id}`)
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          this.textContent = 'Added ✓';
          this.style.background = '#2ecc71';
          this.style.borderColor = '#2ecc71';
          const count = document.querySelector('.cart-count');
          if (count) count.textContent = data.count;
          setTimeout(() => {
            this.textContent = orig;
            this.style.background = '';
            this.style.borderColor = '';
          }, 1500);
        }
      });
  });
});
</script>