<?php
/**
 * Главная страница – без виджета «Свободные подъёмники»
 * Все данные из контроллера: $branches, $services, $topMasters, $reviews, $selected_branch
 */
?>
<div class="home-page">

    <!-- ========== HERO ========== -->
    <section class="hero-section">
        <div class="hero-bg"></div>
        <div class="hero-content container">
            <div class="hero-text">
                <div class="hero-badge">
                    <span class="badge-dot"></span> Сеть автосервисов · 3 филиала · с 2016 года
                </div>
                <h1>Ваш автомобиль заслуживает <span class="brand-text">честного</span> сервиса</h1>
                <p class="hero-desc">
                    Запись в 4 шага за 30 секунд. Фотоотчёт каждого ремонта в реальном времени. Рейтинг каждого мастера — на основе реальных отзывов.
                </p>
                <div class="hero-actions">
                    <button class="btn btn-red btn-pulse" onclick="openBooking()">
                        Записаться онлайн
                        <svg class="icon-arrow" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                    </button>
                    <button class="btn btn-outline-light" onclick="document.getElementById('branches').scrollIntoView({behavior:'smooth'})">
                        <svg class="icon-pin" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                        Выбрать филиал
                    </button>
                </div>
                <div class="hero-stats">
                    <div><span>38 500+</span> ремонтов с фотоотчётом</div>
                    <div><span>4.8</span> средний рейтинг мастеров</div>
                    <div><span>15 мин</span> менеджер на связи</div>
                </div>
            </div>
            <div class="hero-liftboard">
                <!-- Табло подъёмников удалено -->
                <div class="card p-4 text-white bg-coal/80" style="border:1px solid rgba(255,255,255,0.15);border-radius:16px;backdrop-filter:blur(4px);">
                    <p class="text-white/70 text-sm text-center">🚗 Ближайшая запись: <strong class="text-white">сегодня 14:00</strong></p>
                    <button class="btn btn-red btn-sm w-full mt-3" onclick="openBooking()">Показать слоты</button>
                </div>
            </div>
        </div>
        <!-- бегущая строка -->
        <div class="ticker-wrap">
            <div class="ticker rz-marquee">
                <?php
                $tickerItems = ['ТО — от 2 900 ₽', 'Диагностика за 40 минут', 'Фотоотчёт каждого ремонта', 'Подтверждение записи за 15 минут', 'Баллы за каждый визит и отзыв', 'Эвакуатор — от 2 500 ₽', 'Рейтинг каждого мастера', '3 филиала — одна бонусная программа'];
                foreach (array_merge($tickerItems, $tickerItems) as $item): ?>
                    <span class="ticker-item">
                        <?= $item ?>
                        <svg class="icon-wrench" viewBox="0 0 24 24"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/></svg>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ========== СЕЙЧАС СВОБОДНО (УДАЛЁН) ========== -->
    <!-- Блок полностью убран -->

    <!-- ========== УСЛУГИ ========== -->
    <section id="services" class="services-section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-kicker">Каталог услуг</span>
                    <h2>Услуги, которые мы оказываем</h2>
                    <p class="section-sub">Перечень и цены зависят от филиала — выберите свой, чтобы увидеть точный список.</p>
                </div>
                <div>
                    <select id="branch-filter" class="field" onchange="location.href='?branch='+this.value">
                        <?php foreach ($branches as $b): ?>
                            <option value="<?= $b['id'] ?>" <?= ($selected_branch == $b['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($b['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="services-grid">
                <?php foreach ($services as $s): ?>
                    <div class="service-card" onclick="openBooking({serviceId: <?= $s['id'] ?>, branchId: <?= $selected_branch ?? 0 ?>})">
                        <div class="service-icon">
                            <svg class="icon-service" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/><path d="M12 8v4l3 3"/></svg>
                        </div>
                        <h3><?= htmlspecialchars($s['name']) ?></h3>
                        <p><?= htmlspecialchars($s['description'] ?? '') ?></p>
                        <div class="service-meta">
                            <span class="price">от <?= number_format($s['price_from'], 0, ',', ' ') ?> ₽</span>
                            <span class="duration">
                                <svg class="icon-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                <?= $s['duration_minutes'] ?> мин
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="service-card placeholder">
                    <div class="service-icon"><svg class="icon-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M16.5 16.5L21 21"/></svg></div>
                    <h3>Не нашли свою?</h3>
                    <p>Опишите симптом на шаге записи — подберём услугу.</p>
                    <button class="btn-link" onclick="openBooking()">Подобрать →</button>
                </div>
            </div>
            <p class="services-note">* Цены ориентировочные. Точная стоимость — после диагностики, согласуется с вами до начала работ.</p>
        </div>
    </section>

    <!-- ========== ДИАГНОСТИКА (ТЕСТ + ФОТО) ========== -->
    <section id="diagnose" class="diagnose-section">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">Не знаете, что случилось?</span>
                <h2>Поставим диагноз за 30 секунд</h2>
                <p class="section-sub">Пройдите короткий тест или пришлите фото — подскажем услугу и сориентируем по цене ещё до визита.</p>
            </div>
            <div class="diagnose-grid">
                <!-- Тест -->
                <div class="diagnose-card" id="symptom-quiz">
                    <div class="card-header">
                        <span class="badge-brand">Тест · 30 секунд</span>
                        <button class="btn-reset" onclick="resetQuiz()" style="display:none;">сначала</button>
                    </div>
                    <div class="quiz-progress"><span class="progress-bar" style="width:0%"></span></div>
                    <div class="quiz-body" id="quiz-container"></div>
                </div>
                <!-- Оценка по фото -->
                <div class="diagnose-card dark" id="photo-estimate">
                    <span class="badge-brand">Онлайн-оценка по фото</span>
                    <h3>Пришлите фото — мастер оценит до визита</h3>
                    <p>Сфотографируйте деталь или повреждение. Получите предварительный диапазон стоимости бесплатно.</p>
                    <div class="photo-upload-area" id="photo-upload">
                        <input type="file" accept="image/*" id="photo-input" style="display:none;">
                        <button class="btn-upload" onclick="document.getElementById('photo-input').click()">
                            <svg class="icon-camera" viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            <span>Нажмите, чтобы выбрать фото</span>
                            <small>JPG или PNG · до 10 МБ</small>
                        </button>
                    </div>
                    <div id="photo-preview" style="display:none;">
                        <img id="preview-img" src="" alt="Ваше фото">
                        <button class="btn-replace" onclick="document.getElementById('photo-input').click()">заменить</button>
                    </div>
                    <div id="photo-result" style="display:none;"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== КАК МЫ РАБОТАЕМ ========== -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-head light">
                <span class="section-kicker">Запись за 30 секунд</span>
                <h2>Как мы работаем</h2>
                <p class="section-sub">Четыре шага — и заявка в очереди у менеджера вашего филиала.</p>
            </div>
            <div class="steps-grid">
                <div class="step-card"><span class="step-num">01</span><h3>Услуга и филиал</h3><p>Крупные иконки услуг, умный поиск по симптомам и ближайший филиал по геолокации.</p></div>
                <div class="step-card"><span class="step-num">02</span><h3>Дата и время</h3><p>Свободные слоты в реальном времени и конкретный мастер — если есть предпочтения.</p></div>
                <div class="step-card"><span class="step-num">03</span><h3>Авто и контакты</h3><p>Регистрация по email за 20 секунд и автомобиль из «Гаража». Без SMS-кодов.</p></div>
                <div class="step-card"><span class="step-num">04</span><h3>Заявка у менеджера</h3><p>Менеджер подтвердит запись в течение 15 минут и назначит мастера. Уведомление — на email.</p></div>
            </div>
            <div class="process-badge">
                <span class="badge-brand">Дальше — прозрачная обработка</span>
                <ul>
                    <li><span>1</span> Менеджер рассматривает</li>
                    <li><span>2</span> Назначает мастера</li>
                    <li><span>3</span> Подтверждение на Email</li>
                    <li><span>4</span> Фотоотчёт в процессе</li>
                    <li><span>5</span> Итоговая цена после диагностики</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- ========== ЭВАКУАТОР ========== -->
    <section class="tow-truck">
        <div class="container">
            <div class="tow-content">
                <div class="tow-text">
                    <div class="tow-icon"><svg viewBox="0 0 24 24"><path d="M4 17h16M4 17a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm16 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM4 17V7l3-3h10l3 3v10"/><path d="M7 7h10v6H7z"/></svg></div>
                    <h2>Машина не на ходу? Вызовем эвакуатор</h2>
                    <p>Прямо с сайта — с расчётом стоимости до ближайшего филиала RemZona10. Подача в среднем 40 минут.</p>
                </div>
                <div class="tow-calc">
                    <div class="calc-row">
                        <label>Расстояние до сервиса <span id="tow-km-label">10 км</span></label>
                        <input type="range" id="tow-km" min="2" max="50" value="10" step="1">
                    </div>
                    <div class="calc-result">
                        <span>Итого, подача + <span id="tow-km-display">10</span> км</span>
                        <span class="price" id="tow-price">2 500 ₽</span>
                    </div>
                    <button class="btn btn-dark" onclick="callTow()">Вызвать эвакуатор</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== МАСТЕРА ========== -->
    <section id="masters" class="masters-section">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">Лучшие мастера месяца</span>
                <h2>Мастера, которым доверяют</h2>
                <p class="section-sub">Рейтинг формируется только из реальных отзывов клиентов — после каждого визита.</p>
                <div class="rating-badge">
                    <span>🏅 Средний рейтинг сети</span>
                    <span>⭐ 4.8 · 5 214 отзывов</span>
                </div>
            </div>
            <div class="masters-grid">
                <?php foreach ($topMasters as $m): ?>
                    <div class="master-card">
                        <div class="master-photo">
                            <img src="<?= $m['photo'] ?: '/assets/images/default-avatar.png' ?>" alt="<?= htmlspecialchars($m['full_name']) ?>">
                            <span class="master-rating">★ <?= number_format($m['rating'], 1) ?></span>
                        </div>
                        <h3><?= htmlspecialchars($m['full_name']) ?></h3>
                        <p class="master-spec"><?= htmlspecialchars($m['specialization']) ?></p>
                        <p class="master-meta">стаж <?= $m['experience'] ?> лет · <?= $m['reviews_count'] ?? 0 ?> отзывов</p>
                        <p class="master-branch">📍 <?= htmlspecialchars($m['branch_name'] ?? '') ?></p>
                        <button class="btn btn-dark btn-sm" onclick="openBooking({masterId: <?= $m['id'] ?>, branchId: <?= $m['branch_id'] ?? 0 ?>})">
                            Записаться · <?= $m['next_slot'] ?? 'свободен' ?>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ========== ФИЛИАЛЫ + КАРТА ========== -->
    <section id="branches" class="branches-section">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">Наши сервисы</span>
                <h2>RemZona10 рядом с вами</h2>
                <p class="section-sub">Одна бонусная программа и общая история — во всех филиалах сети. Выбирайте удобный: у дома или у работы.</p>
            </div>
            <div class="branches-grid">
                <div class="branch-map">
                    <!-- SVG карта (без подъёмников) -->
                    <svg viewBox="0 0 100 76" class="map-svg">
                        <rect width="100" height="76" fill="#f4f5f7" rx="6"/>
                        <g stroke="#dfe2e9" stroke-width="0.8">
                            <?php for ($y = 12; $y < 70; $y+=14): ?><line x1="0" y1="<?= $y ?>" x2="100" y2="<?= $y ?>" /><?php endfor; ?>
                            <?php for ($x = 14; $x < 96; $x+=16): ?><line x1="<?= $x ?>" y1="0" x2="<?= $x ?>" y2="76" /><?php endfor; ?>
                        </g>
                        <path d="M0 60 C 20 52, 34 66, 52 58 S 84 46, 100 54 L 100 76 L 0 76 Z" fill="#dbeafe" />
                        <g stroke="#c9cdd6" stroke-width="2.2" stroke-linecap="round">
                            <line x1="0" y1="40" x2="100" y2="40" />
                            <line x1="46" y1="0" x2="46" y2="76" />
                            <line x1="0" y1="18" x2="100" y2="18" />
                        </g>
                        <!-- Вы здесь -->
                        <g transform="translate(40 47)">
                            <circle r="2.2" fill="#0c0e12" />
                            <circle r="4.5" fill="none" stroke="#0c0e12" stroke-width="0.7" opacity="0.4" class="rz-blink" />
                            <text x="3.4" y="1" font-size="3.4" fill="#5c6470" font-weight="700">вы здесь</text>
                        </g>
                        <?php foreach ($branches as $b): ?>
                            <g transform="translate(<?= $b['map_x'] ?? 20 + $b['id']*18 ?> <?= $b['map_y'] ?? 20 + $b['id']*12 ?>)"
                               onclick="selectBranch(<?= $b['id'] ?>)" style="cursor:pointer;">
                                <?php if ($selected_branch == $b['id']): ?>
                                    <circle r="8" fill="#e63946" opacity="0.15" class="rz-blink" />
                                <?php endif; ?>
                                <path d="M0 1.2 C -3.4 -2.6 -3 -6.6 0 -7.4 C 3 -6.6 3.4 -2.6 0 1.2 Z" transform="scale(1.5)"
                                      fill="<?= $selected_branch == $b['id'] ? '#e63946' : '#0c0e12' ?>" />
                                <circle cy="-8.6" r="1.7" fill="#fff" />
                                <text x="4.5" y="-6" font-size="3.6" font-weight="800"
                                      fill="<?= $selected_branch == $b['id'] ? '#e63946' : '#101216' ?>">
                                    <?= htmlspecialchars(mb_substr($b['name'], 0, 6)) ?>
                                </text>
                            </g>
                        <?php endforeach; ?>
                    </svg>
                    <span class="map-label">Интерактивная карта сети</span>
                </div>
                <div class="branch-list">
                    <?php foreach ($branches as $b): ?>
                        <div class="branch-item <?= ($selected_branch == $b['id']) ? 'active' : '' ?>" onclick="selectBranch(<?= $b['id'] ?>)">
                            <div class="branch-header">
                                <div>
                                    <h3><?= htmlspecialchars($b['name']) ?></h3>
                                    <?php if ($b['favorite'] ?? false): ?>
                                        <span class="badge-fav">любимый</span>
                                    <?php endif; ?>
                                </div>
                                <button class="btn-fav" onclick="event.stopPropagation(); toggleFavorite(<?= $b['id'] ?>)">
                                    <svg viewBox="0 0 24 24" class="<?= ($b['favorite'] ?? false) ? 'filled' : '' ?>"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                </button>
                            </div>
                            <p><?= htmlspecialchars($b['address']) ?> · <?= $b['distance_km'] ?? 0 ?> км от вас</p>
                            <div class="branch-meta">
                                <span>⭐ <?= number_format($b['rating'], 1) ?></span>
                                <span>
                                    <svg class="icon-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                    <?= htmlspecialchars($b['working_hours'] ?? '09:00–21:00') ?>
                                </span>
                                <span>
                                    <svg class="icon-phone" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.574 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    <?= htmlspecialchars($b['phone'] ?? '') ?>
                                </span>
                            </div>
                            <div class="branch-footer">
                                <!-- Информация о подъёмниках удалена -->
                                <span class="text-steel text-sm">Запись онлайн</span>
                                <button class="btn btn-red btn-sm" onclick="event.stopPropagation(); openBooking({branchId: <?= $b['id'] ?>})">Записаться сюда</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== ОТЗЫВЫ ========== -->
    <section id="reviews" class="reviews-section">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">5 214 отзывов о сотрудниках</span>
                <h2>Что говорят клиенты</h2>
                <p class="section-sub">Отзывы — на услугу, филиал и каждого сотрудника отдельно. Только после реального визита.</p>
            </div>
            <div class="reviews-grid">
                <?php if (empty($reviews)): ?>
                    <div class="review-card"><p>Отзывы скоро появятся.</p></div>
                <?php else: ?>
                    <?php foreach ($reviews as $r): ?>
                        <figure class="review-card">
                            <div class="review-stars"><?= str_repeat('⭐', min(5, max(1, round($r['rating'] ?? 5)))) ?></div>
                            <blockquote>«<?= htmlspecialchars($r['text'] ?? '') ?>»</blockquote>
                            <?php if ($r['master_name'] ?? false): ?>
                                <div class="review-master">
                                    <img src="<?= $r['master_photo'] ?: '/assets/images/default-avatar.png' ?>" alt="">
                                    <span>Мастер: <strong><?= htmlspecialchars($r['master_name']) ?></strong></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($r['reply'] ?? false): ?>
                                <div class="review-reply"><strong>Ответ RemZona10:</strong> <?= htmlspecialchars($r['reply']) ?></div>
                            <?php endif; ?>
                            <figcaption><?= htmlspecialchars($r['author'] ?? '') ?> · <?= htmlspecialchars($r['car'] ?? '') ?> · <?= date('d.m.Y', strtotime($r['created_at'] ?? 'now')) ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ========== БОНУСЫ ========== -->
    <section class="bonuses-section">
        <div class="container">
            <div class="bonuses-grid">
                <div class="bonuses-text">
                    <span class="section-kicker">Геймификация</span>
                    <h2>Копите баллы — экономьте в любом филиале</h2>
                    <p>1 балл = 1 ₽. Получайте баллы за каждую запись, отзыв и приведённого друга. Оплачивайте до 20% стоимости услуг и товаров в магазине.</p>
                    <ul class="bonus-list">
                        <li><span>Запись на сервис</span> <span class="bonus-amount">+50 баллов</span></li>
                        <li><span>Отзыв с фото</span> <span class="bonus-amount">+100 баллов</span></li>
                        <li><span>Друг приехал по вашей ссылке</span> <span class="bonus-amount">+1000 ₽ вам и другу</span></li>
                    </ul>
                    <button class="btn btn-dark" onclick="location.href='/account/bonuses'">Узнать о программе</button>
                </div>
                <div class="bonuses-levels">
                    <div class="level-card">
                        <div class="level-header">
                            <span>Уровни программы</span>
                            <span>🏅</span>
                        </div>
                        <div class="level-item"><span>Новичок <span class="level-points">0+ баллов</span></span><span>знакомство с сервисом</span><div class="level-bar"><div style="width:25%"></div></div></div>
                        <div class="level-item"><span>Постоянный клиент <span class="level-points">500+ баллов</span></span><span>скидка 5% на работы</span><div class="level-bar"><div style="width:60%"></div></div></div>
                        <div class="level-item"><span>Железный друг <span class="level-points">1500+ баллов</span></span><span>приоритетная запись и 10%</span><div class="level-bar"><div style="width:100%"></div></div></div>
                        <p class="level-note">Реферальная ссылка выдаётся каждому клиенту в личном кабинете — друг получает 1000 ₽ на первый визит.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== ФИНАЛЬНЫЙ CTA ========== -->
    <section class="final-cta">
        <div class="container">
            <div class="cta-content">
                <span class="cta-kicker">RemZona10 · всегда рядом</span>
                <h2>Готовы доверить нам свой автомобиль?</h2>
                <p>Запишитесь сейчас — это займёт не больше минуты. Мы покажем каждый шаг ремонта.</p>
                <div class="cta-actions">
                    <button class="btn btn-red btn-pulse" onclick="openBooking()">
                        Записаться онлайн
                        <svg class="icon-arrow" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                    </button>
                    <a href="tel:+78001234567" class="btn btn-outline-light">📞 +7 800 123-45-67</a>
                </div>
            </div>
        </div>
    </section>

</div>

<!-- ========== JAVASCRIPT ========== -->
<script>
// Глобальные функции для навигации
function openBooking(params) {
    let url = '/booking/step1';
    if (params) {
        const query = new URLSearchParams();
        if (params.serviceId) query.set('service_id', params.serviceId);
        if (params.branchId) query.set('branch_id', params.branchId);
        if (params.masterId) query.set('master_id', params.masterId);
        if (params.carId) query.set('car_id', params.carId);
        const qs = query.toString();
        if (qs) url += '?' + qs;
    }
    window.location.href = url;
}
function selectBranch(id) {
    window.location.href = '?branch=' + id;
}
function toggleFavorite(id) {
    fetch('/api/favorite', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({branch_id: id})
    }).then(() => location.reload());
}

// ТЕСТ-ДИАГНОСТИКА
const QUIZ_DATA = {
    q: "Где проявляется проблема?",
    opts: [
        { label: "Под капотом", next: { q: "Что именно там?", opts: [
            { label: "Стучит или гремит", to: "susp" },
            { label: "Дымит из выхлопа", to: "engine" },
            { label: "Греется двигатель", to: "engine" }
        ] } },
        { label: "Под машиной / ходовая", next: { q: "Когда заметно?", opts: [
            { label: "Стук на кочках", to: "susp" },
            { label: "Скрип при торможении", to: "brake" },
            { label: "Уводит руль в сторону", to: "align" }
        ] } },
        { label: "В салоне", next: { q: "Что не так?", opts: [
            { label: "Кондиционер не холодит", to: "ac" },
            { label: "Не горит свет / приборы", to: "electric" },
            { label: "Вибрация на руле", to: "align" }
        ] } },
        { label: "Не заводится", next: { q: "Что происходит при запуске?", opts: [
            { label: "Стартер крутит, но не схватывает", to: "diag" },
            { label: "Полная тишина", to: "electric" },
            { label: "Быстро садится аккумулятор", to: "electric" }
        ] } }
    ]
};

let quizTrail = [QUIZ_DATA];
let quizPicked = [];
let quizResult = null;

function renderQuiz() {
    const container = document.getElementById('quiz-container');
    if (!container) return;
    const node = quizTrail[quizTrail.length - 1];

    if (quizResult) {
        const service = getServiceById(quizResult);
        const promoCode = 'ZIMA10';
        container.innerHTML = `
            <div class="quiz-result">
                <div class="result-icon">🔧</div>
                <h3>Похоже, это «${service.name}»</h3>
                <p>${service.desc}</p>
                <div class="result-meta">
                    <span>от ${service.priceFrom} ₽</span>
                    <span>⏱ ${service.duration}</span>
                </div>
                <div class="seasonal-challenge">
                    <div>
                        <p>🎁 Сезонный челлендж пройден</p>
                        <p>Промокод <strong>${promoCode}</strong> — скидка 10% в магазине · 7 дней</p>
                    </div>
                    <button onclick="copyPromo('${promoCode}')" title="Скопировать промокод">
                        <svg viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                    </button>
                </div>
                <div class="quiz-actions">
                    <button class="btn btn-red" onclick="openBooking({serviceId: '${service.id}'})">Записаться</button>
                    <button class="btn btn-outline" onclick="shareDiagnosis()">Поделиться</button>
                </div>
            </div>
        `;
        document.querySelector('.btn-reset').style.display = 'inline-block';
        const bar = document.querySelector('.progress-bar');
        if (bar) bar.style.width = '100%';
        return;
    }

    document.querySelector('.btn-reset').style.display = 'none';
    let html = `<h3>${node.q}</h3><div class="quiz-options">`;
    node.opts.forEach(o => {
        html += `<button class="quiz-option" onclick="pickQuiz('${o.label}', ${o.to ? `'${o.to}'` : 'null'}, ${o.next ? JSON.stringify(o.next).replace(/"/g, "'") : 'null'})">${o.label} →</button>`;
    });
    html += `</div>`;
    if (quizPicked.length) {
        html += `<p class="quiz-picked">Вы ответили: <strong>${quizPicked.join(' → ')}</strong></p>`;
    }
    container.innerHTML = html;

    const bar = document.querySelector('.progress-bar');
    if (bar) bar.style.width = Math.min(50 + quizPicked.length * 25, 100) + '%';
}

function pickQuiz(label, to, next) {
    quizPicked.push(label);
    if (to) quizResult = to;
    else if (next) quizTrail.push(next);
    renderQuiz();
}

function resetQuiz() {
    quizTrail = [QUIZ_DATA];
    quizPicked = [];
    quizResult = null;
    renderQuiz();
}

function getServiceById(id) {
    const map = {
        susp: { id: 'susp', name: 'Ремонт подвески', desc: 'Диагностика и ремонт ходовой части', priceFrom: '2 500', duration: '60 мин' },
        engine: { id: 'engine', name: 'Диагностика двигателя', desc: 'Комплексная проверка ДВС', priceFrom: '3 200', duration: '90 мин' },
        brake: { id: 'brake', name: 'Ремонт тормозной системы', desc: 'Замена колодок, дисков, ремонт суппортов', priceFrom: '1 800', duration: '45 мин' },
        align: { id: 'align', name: 'Развал-схождение', desc: 'Регулировка углов установки колёс', priceFrom: '1 200', duration: '30 мин' },
        ac: { id: 'ac', name: 'Диагностика кондиционера', desc: 'Проверка герметичности, заправка фреоном', priceFrom: '2 000', duration: '40 мин' },
        electric: { id: 'electric', name: 'Электрооборудование', desc: 'Диагностика генератора, стартера, проводки', priceFrom: '2 200', duration: '50 мин' },
        diag: { id: 'diag', name: 'Комплексная диагностика', desc: 'Полная проверка всех систем автомобиля', priceFrom: '2 900', duration: '60 мин' }
    };
    return map[id] || { id: id, name: 'Диагностика', desc: 'Уточните проблему на приёме', priceFrom: '2 500', duration: '40 мин' };
}

function shareDiagnosis() {
    const text = `Мой автомобиль жалуется: ${quizPicked.join(' → ')}. RemZona10 поставил диагноз за 30 секунд 🚗 #RemZona10`;
    if (navigator.share) navigator.share({ title: 'Диагноз RemZona10', text });
    else navigator.clipboard.writeText(text).then(() => alert('Скопировано!'));
}

function copyPromo(code) {
    navigator.clipboard.writeText(code).then(() => alert('Промокод скопирован!'));
}

// ФОТООЦЕНКА
document.getElementById('photo-input')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(ev) {
        document.getElementById('photo-upload').style.display = 'none';
        document.getElementById('photo-preview').style.display = 'block';
        document.getElementById('preview-img').src = ev.target.result;
        document.getElementById('photo-result').style.display = 'block';
        document.getElementById('photo-result').innerHTML = `
            <div class="estimate-result">
                <p>Предварительная оценка</p>
                <p class="estimate-price">2 500 – 4 200 ₽</p>
                <p>Точную цену назовём после осмотра.</p>
                <button class="btn btn-red" onclick="openBooking({serviceId:'diag'})">Записаться на диагностику</button>
            </div>
        `;
    };
    reader.readAsDataURL(file);
});

// ЭВАКУАТОР
document.getElementById('tow-km')?.addEventListener('input', function() {
    const km = parseInt(this.value);
    const price = 2500 + km * 60;
    document.getElementById('tow-km-label').textContent = km + ' км';
    document.getElementById('tow-km-display').textContent = km;
    document.getElementById('tow-price').textContent = price.toLocaleString() + ' ₽';
});

function callTow() {
    alert('Эвакуатор вызван! Подача к вам, далее — филиал «Ленина, 42». Менеджер свяжется в течение 5 минут.');
}

// ИНИЦИАЛИЗАЦИЯ
document.addEventListener('DOMContentLoaded', function() {
    renderQuiz();
});
</script>