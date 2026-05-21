<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>PCBuilder - Sklep z podzespołami PC</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<a href="index.php?page=main" class="logo">⚙️ PCBuilder</a>
<nav>
    <a href="index.php?page=main" class="<?= $page=='main'?'active':'' ?>">Strona główna</a>
    <a href="index.php?page=products" class="<?= $page=='products'?'active':'' ?>">Podzespoły</a>
    <a href="index.php?page=contact" class="<?= $page=='contact'?'active':'' ?>">Kontakt</a>
</nav>
<a href="index.php?page=basket" class="basket-btn-top">Koszyk (<?= array_sum($_SESSION['basket']) ?>)</a>
</header>