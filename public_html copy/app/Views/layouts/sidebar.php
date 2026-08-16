<aside class="cabinet-sidebar">
    <nav class="cabinet-nav">
        <a href="/account" class="tab <?= ($active_tab ?? '') == 'dashboard' ? 'active' : '' ?>">Дашборд</a>
        <a href="/account/requests" class="tab <?= ($active_tab ?? '') == 'requests' ? 'active' : '' ?>">Мои записи</a>
        <a href="/account/garage" class="tab <?= ($active_tab ?? '') == 'garage' ? 'active' : '' ?>">Гараж</a>
        <a href="/account/bonuses" class="tab <?= ($active_tab ?? '') == 'bonuses' ? 'active' : '' ?>">Бонусы</a>
        <a href="/account/reviews" class="tab <?= ($active_tab ?? '') == 'reviews' ? 'active' : '' ?>">Отзывы</a>
        <a href="/account/settings" class="tab <?= ($active_tab ?? '') == 'settings' ? 'active' : '' ?>">Настройки</a>
    </nav>
</aside>
<div class="cabinet-content">