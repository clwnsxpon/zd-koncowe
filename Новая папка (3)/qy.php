<?php
$queryStr = "SELECT * FROM products WHERE 1=1";
$params = [];

if (!empty($_GET['search'])) {
$queryStr .= " AND title LIKE ?";
$params[] = "%" . $_GET['search'] . "%";
}
if (!empty($_GET['category'])) {
$queryStr .= " AND category = ?";
$params[] = $_GET['category'];
}
if (!empty($_GET['manufacturer'])) {
$queryStr .= " AND manufacturer = ?";
$params[] = $_GET['manufacturer'];
}

$stmt = $pdo->prepare($queryStr);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div class="container flex-layout">
<div class="right-side" style="height: fit-content;">
<h3>⚙️ Filtry wyszukiwania</h3>
<form method="GET" action="index.php">
<input type="hidden" name="page" value="products">

<label>Model / Nazwa:</label>
<input type="text" name="search" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" placeholder="Wyszukaj...">

<label>Kategoria podzespołu:</label>
<select name="category">
    <option value="">Wszystkie komponenty</option>
    <?php foreach($pdo->query("SELECT DISTINCT category FROM products") as $row): ?>
        <option value="<?= $row['category'] ?>" <?= isset($_GET['category']) && $_GET['category'] == $row['category'] ? 'selected' : '' ?>><?= $row['category'] ?></option>
    <?php endforeach; ?>
</select>

<label>Producent sprzętu:</label>
<select name="manufacturer">
    <option value="">Wszyscy producenci</option>
    <?php foreach($pdo->query("SELECT DISTINCT manufacturer FROM products") as $row): ?>
        <option value="<?= $row['manufacturer'] ?>" <?= isset($_GET['manufacturer']) && $_GET['manufacturer'] == $row['manufacturer'] ? 'selected' : '' ?>><?= $row['manufacturer'] ?></option>
    <?php endforeach; ?>
</select>

<button type="submit" class="game-btn" style="margin-top:10px;">Zastosuj filtry</button>
</form>
</div>

<div class="left-side">
<h2>Komponenty Komputerowe</h2>
<div class="products-grid">
<?php if(empty($products)): echo "<p>Brak produktów spełniających kryteria.</p>"; endif; ?>
<?php foreach ($products as $product): ?>
    <div class="product-card">
        <div style="background:#16223f; height:160px; display:flex; align-items:center; justify-content:center; border-radius:6px; margin-bottom:10px; font-size:50px;">💾</div>
        <h3><?= htmlspecialchars($product['title']) ?></h3>
        <p style="color:var(--text-muted)"><?= $product['category'] ?> — <b><?= $product['manufacturer'] ?></b></p>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:15px;">
            <span style="font-weight:bold; font-size:18px;"><?= number_format($product['price'], 2) ?> zł</span>
            <a href="index.php?page=products&basket_action=add&id=<?= $product['id'] ?>" class="game-btn" style="width:auto; min-height:auto; padding:8px 12px; font-size:14px;">Dodaj do koszyka</a>
        </div>
    </div>
<?php endforeach; ?>
</div>
</div>
</div>