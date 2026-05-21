<footer>
<div class="container" style="display:flex; justify-content: space-between; align-items: center;">
<div>
<h3>PCBuilder S.A.</h3>
<p style="color:var(--text-muted)">Najlepsze części do Twojego komputera.</p>
</div>
<div>
<h3>Bądź na bieżąco (Newsletter)</h3>
<form action="index.php?page=<?= $page ?>" method="POST" style="display:flex; gap:10px;">
    <input type="hidden" name="action" value="newsletter">
    <input type="email" name="email" placeholder="Wpisz swój e-mail" required style="margin:0;">
    <button type="submit" style="background:var(--primary-purple); color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; font-weight:bold;">Zapisz</button>
</form>
</div>
</div>
<center style="margin-top:30px; color:var(--text-muted); font-size:14px;">&copy; 2024 PCBuilder. Wszystkie prawa zastrzeżone.</center>
</footer>
</body>
</html>