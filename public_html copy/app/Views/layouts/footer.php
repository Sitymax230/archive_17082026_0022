    </div><!-- .container -->
</main>
<footer>
    <div class="container">
        <div>
            <h4>RemZona10</h4>
            <p>Сеть автосервисов с фотоотчётом</p>
        </div>
        <div>
            <h4>Контакты</h4>
            <p><a href="tel:+78001234567">+7 (800) 123-45-67</a></p>
            <p><a href="mailto:info@remzona10.ru">info@remzona10.ru</a></p>
        </div>
        <div>
            <h4>Филиалы</h4>
            <ul style="list-style:none;padding:0;">
                <li><a href="/branches">Все филиалы</a></li>
                <li><a href="/branches#map">На карте</a></li>
            </ul>
        </div>
        <div>
            <h4>Мы в соцсетях</h4>
            <a href="#">VK</a> | <a href="#">Telegram</a> | <a href="#">WhatsApp</a>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; <?= date('Y') ?> RemZona10. Все права защищены.
    </div>
</footer>
<script src="/assets/js/main.js"></script>
<?php if (isset($additional_js)): ?>
    <script src="<?= $additional_js ?>"></script>
<?php endif; ?>
</body>
</html>