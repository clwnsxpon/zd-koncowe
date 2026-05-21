<div class="container">
<h2>Twój Koszyk Podzespołów</h2>

<?php if (isset($_SESSION['msg'])): ?>
<div style="background: #1b4332; border: 1px solid #2d6a4f; padding: 15px; margin-bottom: 20px; border-radius: 5px; color:#d8f3dc;"><?= $_SESSION['msg'] ?></div>
<?php unset($_SESSION['msg']); ?>
<?php endif; ?>

<?php if (empty($_SESSION['basket'])): ?>
<p>Twój koszyk aktualnie jest pusty. <a href="index.php?page=products" style="color:var(--primary-blue)">Wybierz części do nowego komputera.</a></p>
<?php else: ?>
<div class="flex-layout">
<div class="left-side">
<table class="basket-table">
<tr>
    <th>Komponent</th>
    <th>Ilość sztuk</th>
    <th>Cena</th>
    <th>Łącznie</th>
    <th>Usuń</th>
</tr>
<?php
$subtotal = 0;
foreach ($_SESSION['basket'] as $id => $qty):
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    $item_sum = $product['price'] * $qty;
    $subtotal += $item_sum;
?>
<tr>
    <td><b><?= htmlspecialchars($product['title']) ?></b><br><small style="color:var(--text-muted)"><?= $product['category'] ?></small></td>
    <td>
        <a href="index.php?page=basket&basket_action=update&id=<?= $id ?>&qty=<?= $qty-1 ?>" style="color:white; text-decoration:none; padding:2px 8px; background:#16223f; border-radius:3px;">-</a>
        <span style="margin: 0 10px; font-weight:bold;"><?= $qty ?></span>
        <a href="index.php?page=basket&basket_action=update&id=<?= $id ?>&qty=<?= $qty+1 ?>" style="color:white; text-decoration:none; padding:2px 8px; background:#16223f; border-radius:3px;">+</a>
    </td>
    <td><?= number_format($product['price'], 2) ?> zł</td>
    <td><?= number_format($item_sum, 2) ?> zł</td>
    <td><a href="index.php?page=basket&basket_action=remove&id=<?= $id ?>" style="color:#ff4d4d; text-decoration:none;">❌</a></td>
</tr>
<?php endforeach; ?>
</table>
<br>
<a href="index.php?page=basket&basket_action=clear" style="color:var(--text-muted); text-decoration:none;">🗑️ Opróżnij koszyk podzespołów</a>
</div>

<div class="right-side">
<h3>Podsumowanie zamówienia</h3>
<p>Wartość części: <?= number_format($subtotal, 2) ?> zł</p>
<p>Wysyłka kurierska: <span style="color:#2a9d8f; font-weight:bold;">0.00 zł (Darmowa)</span></p>

<?php if ($_SESSION['discount']['value'] > 0): ?>
<p style="color:#ff4d4d; font-weight:bold;">Zastosowany rabat: -<?= number_format($_SESSION['discount']['value'], 2) ?> zł 
<form action="index.php?page=basket" method="POST" style="display:inline;">
    <input type="hidden" name="action" value="remove_code">
    <button type="submit" style="background:none; border:none; color:var(--text-muted); cursor:pointer; text-decoration:underline; font-size:12px;">[Usuń kod]</button>
</form></p>
<?php endif; ?>

<hr style="border-color:var(--border-color)">
<?php $final_price = max(0, $subtotal - $_SESSION['discount']['value']); ?>
<h3 style="font-size:22px;">Do zapłaty: <span style="color:var(--primary-blue);"><?= number_format($final_price, 2) ?> zł</span></h3>

<form action="index.php?page=basket" method="POST" style="display:flex; gap:10px; margin-top:20px;">
<input type="hidden" name="action" value="apply_code">
<input type="text" name="code" placeholder="Kod rabatowy (np. PC2026)" style="margin:0;" required>
<button type="submit" style="background:var(--primary-blue); border:none; color:white; padding:0 15px; border-radius:5px; cursor:pointer; font-weight:bold;">Dodaj</button>
</form>

<form action="index.php?page=basket" method="POST" style="margin-top:25px;">
<input type="hidden" name="action" value="checkout">
<button type="submit" class="game-btn">Złóż zamówienie (Zapisz w DB)</button>
</form>
</div>
</div>
<?php endif; ?>
</div>