<div class="container flex-layout">
<div class="left-side">
<h2>Skontaktuj się ze wsparciem technicznym</h2>
<p>Masz pytania dotyczące kompatybilności części (np. płyt głównych i pamięci RAM)? Napisz do nas!</p>

<?php if (isset($_SESSION['msg'])): ?>
    <div style="background: #1b4332; padding: 12px; margin-bottom: 20px; border-radius: 5px; color:#d8f3dc;"><?= $_SESSION['msg'] ?></div>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>

<form action="index.php?page=contact" method="POST">
    <input type="hidden" name="action" value="contact">
    
    <label>Imię i Nazwisko</label>
    <input type="text" name="name" placeholder="np. Jan Kowalski" required>

    <label>Adres e-mail</label>
    <input type="email" name="email" placeholder="twoj@email.pl" required>

    <label>Temat zgłoszenia</label>
    <input type="text" name="subject" placeholder="np. Kompatybilność procesora i płyty głównej" required>

    <label>Treść wiadomości</label>
    <textarea name="message" rows="6" placeholder="Opisz swój problem lub pytanie..." required></textarea>

    <button type="submit" class="game-btn">Wyślij zgłoszenie do bazy</button>
</form>
</div>

<div class="right-side" style="height:fit-content;">
<h3>Dane salonu stacjonarnego</h3>
<p><b>Nazwa firmy:</b><br>PCBuilder Sp. z o.o.</p>
<p><b>Adres:</b><br>ul. potulicka 10<br>70-454 Szczecin, Polska</p>
<p><b>Infolinia:</b><br>+48 91 444 55 66<br><small style="color:var(--text-muted)">Pon. - Pt.: 8:00 - 17:00</small></p>
<p><b>E-mail:</b><br>kabankomop@gmail.com</p>
</div>
</div>