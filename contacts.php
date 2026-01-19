<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Контакты — RD Studio</title>
  <meta name="description" content="Контакты RD Studio: форма заявки, email и мессенджеры. Ответим в течение рабочего дня.">
  <link rel="stylesheet" href="assets/styles.css">
  <link rel="canonical" href="https://rd-studio.ru/contacts.php">
  <meta property="og:site_name" content="RD Studio">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:url" content="https://rd-studio.ru/contacts.php">
  <meta name="robots" content="index,follow">
</head>
<body>
  <header>
    <div class="container navbar">
      <div class="logo">RD Studio</div>
      <nav class="nav-links">
        <a href="index.php">Главная</a>
        <a href="services.php">Услуги</a>
        <a href="cases.php">Кейсы</a>
        <a href="about.php">О студии</a>
        <a href="contacts.php">Контакты</a>
        <a href="faq.php">FAQ</a>
        <a href="blog.php">Блог</a>
      </nav>
      <div class="nav-actions">
        <button class="btn btn-secondary" data-theme-toggle>Тёмная тема</button>
        <a class="btn btn-primary" href="contacts.php">Получить консультацию</a>
      </div>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container hero-grid">
        <div>
          <h1>Давайте обсудим вашу задачу</h1>
          <p>Ответим в течение рабочего дня. Можно начать с короткого описания задачи — мы зададим уточняющие вопросы.</p>
          <div class="badges">
            <div class="badge">Telegram / WhatsApp</div>
            <div class="badge">Email и телефон</div>
            <div class="badge">Консультация 30 минут</div>
          </div>
        </div>
        <div class="card">
          <h3>Контакты</h3>
          <p>Email: hello@rd-studio.ru</p>
          <p>Телефон: +7 (900) 000‑00‑00</p>
          <p>Время: Пн‑Пт, 10:00–19:00 (МСК)</p>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <h2>Форма заявки</h2>
        <p class="lead">Чем подробнее задача, тем точнее оценка. Мы пришлём ответ с предложением и сроками.</p>
        <div class="card">
          <?php if (!empty($_GET['sent'])): ?>
            <div class="notice">Спасибо! Заявка отправлена.</div>
          <?php elseif (!empty($_GET['error'])): ?>
            <div class="notice">
              <?php if (($_GET['error'] ?? '') === 'db'): ?>
                Не удалось сохранить заявку. Попробуйте позже.
              <?php else: ?>
                Проверьте поля формы и повторите.
              <?php endif; ?>
            </div>
          <?php endif; ?>
          <form id="contact-form" data-validate action="submit.php" method="post">
            <input type="hidden" name="source" value="contacts">
            <input type="text" name="name" placeholder="Имя" data-required>
            <div class="form-hint" data-error-for="name"></div>
            <input type="email" name="email" placeholder="Email" data-required>
            <div class="form-hint" data-error-for="email"></div>
            <input type="text" name="company" placeholder="Компания / проект">
            <select name="service" data-required>
              <option value="">Что нужно сделать</option>
              <option>Сайт под ключ</option>
              <option>Веб‑приложение</option>
              <option>Автоматизация</option>
              <option>Поддержка и доработка</option>
            </select>
            <div class="form-hint" data-error-for="service"></div>
            <textarea name="message" placeholder="Кратко опишите задачу" data-required></textarea>
            <div class="form-hint" data-error-for="message"></div>
            <div class="calc" data-calc>
              <div class="calc-header">
                <h3>Калькулятор проекта</h3>
                <p>Быстрая оценка бюджета. Финальная смета после брифа.</p>
              </div>
              <div class="calc-grid">
                <label class="calc-field">
                  <span>Тип проекта</span>
                  <select name="calc_type" data-calc-type>
                    <option value="landing">Лендинг</option>
                    <option value="corporate" selected>Корпоративный сайт</option>
                    <option value="shop">Интернет-магазин</option>
                    <option value="app">Веб-приложение</option>
                  </select>
                </label>
                <label class="calc-field">
                  <span>Сложность</span>
                  <select name="calc_complexity" data-calc-complexity>
                    <option value="basic">Базовая</option>
                    <option value="standard" selected>Стандарт</option>
                    <option value="advanced">Продвинутая</option>
                  </select>
                </label>
                <label class="calc-field">
                  <span>Страницы: <strong data-calc-pages-value>8</strong></span>
                  <input type="range" min="1" max="40" step="1" value="8" name="calc_pages" data-calc-pages>
                </label>
                <label class="calc-field">
                  <span>Сроки</span>
                  <select name="calc_deadline" data-calc-deadline>
                    <option value="relaxed">Можно без спешки</option>
                    <option value="normal" selected>Стандартные сроки</option>
                    <option value="fast">Нужно срочно</option>
                  </select>
                </label>
              </div>
              <div class="calc-options">
                <label class="calc-option">
                  <input type="checkbox" value="design" data-calc-option>
                  Дизайн-система
                </label>
                <label class="calc-option">
                  <input type="checkbox" value="integrations" data-calc-option>
                  Интеграции и API
                </label>
                <label class="calc-option">
                  <input type="checkbox" value="cms" data-calc-option>
                  CMS и админка
                </label>
                <label class="calc-option">
                  <input type="checkbox" value="seo" data-calc-option>
                  SEO-оптимизация
                </label>
                <label class="calc-option">
                  <input type="checkbox" value="support" data-calc-option>
                  Поддержка 1 месяц
                </label>
              </div>
              <ul class="calc-list" data-calc-list></ul>
              <div class="calc-total">
                <div>
                  <strong>Оценка: от <span data-calc-total>0</span> ₽</strong>
                  <div class="calc-note">Итог зависит от деталей и сроков.</div>
                </div>
                <button class="btn btn-outline" type="button" data-calc-reset>Сброс</button>
              </div>
              <input type="hidden" name="estimate_total" data-calc-total-input>
              <input type="hidden" name="estimate_breakdown" data-calc-breakdown>
              <input type="hidden" name="estimate_options" data-calc-options>
            </div>
            <label class="checkbox">
              <input type="checkbox" name="policy" data-required>
              Согласен(а) с политикой конфиденциальности
            </label>
            <div class="form-hint" data-error-for="policy"></div>
            <button class="btn btn-primary" type="submit">Отправить заявку</button>
          </form>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container cta">
        <div>
          <h2>Нужна консультация?</h2>
          <p>Мы поможем подобрать формат: лендинг, корпоративный сайт, приложение или автоматизация.</p>
        </div>
        <a class="btn btn-secondary" href="services.php">Посмотреть услуги</a>
      </div>
    </section>
  </main>

  <footer>
    <div class="container footer-grid">
      <div>
        <strong>RD Studio</strong>
        <p>Современные сайты и цифровые продукты под ключ.</p>
      </div>
      <div>
        <strong>Контакты</strong>
        <p>hello@rd-studio.ru</p>
        <p>+7 (900) 000‑00‑00</p>
      </div>
      <div>
        <strong>Навигация</strong>
        <div class="taglist">
          <a class="tag" href="services.php">Услуги</a>
          <a class="tag" href="cases.php">Кейсы</a>
          <a class="tag" href="about.php">О студии</a>
          <a class="tag" href="faq.php">FAQ</a>
          <a class="tag" href="blog.php">Блог</a>
          <a class="tag" href="privacy.php">Политика</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="assets/main.js"></script>
</body>
</html>
