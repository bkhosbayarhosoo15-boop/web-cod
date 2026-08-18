<?php
// thankyou.php
// This page shows confirmation after successful order

include 'includes/header.php';

// order id from URL
$order = isset($_GET['order']) ? intval($_GET['order']) : 0;
?>

<section class="container" style="padding-top:40px;">

```
<div class="hero-card center">

    <h1 style="color:var(--gold); margin-bottom:10px;">
        Order Successful
    </h1>

    <p style="color:var(--muted); font-size:18px;">
        Thank you for purchasing from <strong>LuxHorloge</strong>.
    </p>

    <p style="margin-top:10px;">
        Your Order ID:
        <strong>#<?php echo $order; ?></strong>
    </p>

    <p style="color:var(--muted); margin-top:15px;">
        Our team will contact you soon regarding shipping and delivery.
    </p>

    <div style="margin-top:25px;">
        <a href="index.php" class="btn">
            Back to Home
        </a>

        <a href="collection.php" class="btn" style="margin-left:10px;">
            Continue Shopping
        </a>
    </div>

</div>
```

</section>

<?php include 'includes/footer.php'; ?>
