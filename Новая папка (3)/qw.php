<div class="container">
<div style="background: linear-gradient(135deg, #0b1324 0%, #16223f 100%); padding:60px; text-align:center; border-radius:8px; border: 1px solid var(--border-color); margin-bottom:40px;">
<h1 style="font-size:40px; margin:0; color:var(--primary-blue);">Zbuduj swoją maszynę marzeń</h1>
<p style="color:var(--text-muted); font-size:18px;">Wybieraj spośród setek markowych podzespołów komputerowych w najniższych cenach.</p>
<br>
<a href="index.php?page=products" class="game-btn" style="width:auto; display:inline-flex;">Przeglądaj komponenty</a>
</div>

<h2>Bestsellery tygodnia</h2>
<div class="products-grid">
<?php
$stmt = $pdo->query("SELECT * FROM products LIMIT 3");
foreach($stmt as $product):
?>
<div class="product-card">
    <div style="background:#16223f; height:140px; display:flex; align-items:center; justify-content:center; border-radius:6px; margin-bottom:10px; font-size:40px;">🖥️</div>
    <h3><?= htmlspecialchars($product['title']) ?></h3>
    <p style="color:var(--text-muted)"><?= $product['category'] ?> | <?= $product['manufacturer'] ?></p>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:15px;">
        <span style="font-weight:bold; font-size:18px;"><?= number_format($product['price'], 2) ?> zł</span>
        <a href="index.php?page=main&basket_action=add&id=<?= $product['id'] ?>" class="game-btn" style="width:auto; min-height:auto; padding:5px 10px; font-size:14px;">+ Koszyk</a>
    </div>
</div>
<?php endforeach; ?>
</div>
</div>