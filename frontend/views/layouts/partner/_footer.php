<footer class="footer">
    <nav class="footer__menu">
        <a class="footer__menu-item btn-offerta" target="_blank" href="#">Оферта
        </a>
        <a class="footer__menu-item btn-privacy-polucy" target="_blank" href="#">Политика обработки
            персональных данных
        </a>
        <?php if (Yii::$app->user->isGuest) { ?>
            <a class="footer__menu-item btn-open-popup-registry" target="_blank" href="#">Регистрация
        <?php } else { ?>
            <a class="footer__menu-item" href="/user/index">Мой кабинет
        <?php } ?>
        </a>
        <a class="footer__menu-item" target="_blank" href="/agent">Агентам</a>
        <a class="footer__menu-item" target="_blank" href="/partner-program">Партнерам</a>
    </nav>
    <p class="footer__copyright">© 2008–2026,&nbsp; Safar Travel</p>
</footer>

<?= $this->render('partials/popup/privacy-polucy') ?>
<?= $this->render('partials/popup/offer') ?>