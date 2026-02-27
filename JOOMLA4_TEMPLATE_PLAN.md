# План разработки шаблона Joomla 4 на базе текущего лендинга New Silk Road BRICS+

## 1) Что уже есть в лендинге и что нужно сохранить в шаблоне

Базовый визуальный стиль уже задан в `index.html` и должен быть перенесен в дизайн-систему шаблона без «ломки» визуального ДНК.

- **Палитра (dark + neon accents)**:
  - `--bg: #0b0f16`
  - `--bg-2: #111826`
  - `--surface: #161f2e`
  - `--surface-2: #1b2638`
  - `--line: #2a3a54`
  - `--text: #e6edf7`
  - `--muted: #9fb0c9`
  - `--primary: #58a6ff`
  - `--accent: #7ee787`
- **Типографика**: Inter / Segoe UI / Roboto / Arial (fallback-цепочка уже задана).
- **Основные паттерны UI**:
  - sticky header;
  - карточки с градиентами и мягкими бордерами;
  - чипы/бейджи;
  - CTA-блок;
  - аккуратная сетка (desktop + mobile breakpoint `980px`).
- **Сценарий hero**: фон с globe-анимацией и grid-overlay (можно сделать опциональным параметром шаблона).

---

## 2) Цель конечного результата

Собрать **устанавливаемый пакет расширения Joomla 4 template** (`.zip`), который:

1. Сохраняет стиль текущего лендинга.
2. Поддерживает:
   - главную страницу (landing);
   - второстепенные страницы;
   - страницы статей (текст + иллюстрации);
   - иерархическое меню (dropdown / nested);
   - мобильное off-canvas/sandwich меню;
   - переключатель языков (desktop + mobile);
   - адаптивность на всех ключевых брейкпоинтах.
3. Готов к SEO-базе (семантика, скорость, мета-часть, accessibility).

---

## 3) Структура файлов Joomla 4 шаблона (обязательный минимум)

Ниже — практичная структура production-шаблона:

```text
templates/
  newsilk/
    index.php
    component.php
    error.php
    offline.php
    templateDetails.xml
    joomla.asset.json
    favicon.ico
    screenshot.png

    css/
      template.css
      template.min.css
      print.css
      editor.css

    js/
      template.js
      menu.js
      interactions.js

    scss/                      (опционально, но желательно)
      _tokens.scss
      _layout.scss
      _header.scss
      _menu.scss
      _dropdown.scss
      _footer.scss
      _article.scss
      _utilities.scss
      template.scss

    images/
      logo.svg
      icons/
      backgrounds/

    html/                      (override layout’ов Joomla)
      mod_menu/
        default.php
        dropdown.php
      mod_languages/
        default.php
      com_content/
        article/
          default.php
        category/
          blog.php

    language/
      en-GB/
        en-GB.tpl_newsilk.ini
        en-GB.tpl_newsilk.sys.ini
      ru-RU/
        ru-RU.tpl_newsilk.ini
        ru-RU.tpl_newsilk.sys.ini

    forms/                     (если добавим template options)
      fields/
```

### Что в этих файлах должно быть

- `templateDetails.xml`
  - метаданные шаблона;
  - список файлов/папок для установки;
  - позиции модулей (`header`, `menu`, `lang`, `hero`, `top-a`, `top-b`, `content-top`, `sidebar`, `content-bottom`, `footer-*`, `mobile-menu`);
  - параметры шаблона (вкл/выкл globe, color scheme, контейнер, фиксированный header и пр.).
- `index.php`
  - главный layout шаблона;
  - `<jdoc:include type="modules" ...>` позиции;
  - `<jdoc:include type="component" />` для контента;
  - корректная семантика (`header/main/nav/footer`).
- `component.php`
  - облегченный layout для popup/печати/компонентного рендера.
- `error.php`, `offline.php`
  - стилистически согласованные 404/ошибки и offline-страница.
- `joomla.asset.json`
  - регистрация CSS/JS ассетов и зависимостей через WebAssetManager.
- `html/mod_menu/*`
  - кастомный вывод меню с многоуровневыми dropdown.
- `html/mod_languages/default.php`
  - переключатель языка в фирменном стиле + мобильный вариант.
- `html/com_content/article/default.php`
  - красивый рендер статьи (типографика, изображения, таблицы, цитаты, код-блоки).
- `html/com_content/category/blog.php`
  - сетка/список карточек статей для разделов.

---

## 4) Дизайн-система для единообразия

Чтобы все страницы выглядели «как единый продукт», нужно вынести tokens:

1. **Color tokens** (из текущего лендинга, без изменений оттенков).
2. **Typography scale**:
   - H1/H2/H3;
   - body/lead/small;
   - line-height и letter-spacing.
3. **Spacing scale**: 4/8/12/16/24/32/48/64.
4. **Border radii**: 10/12/14/16.
5. **Shadow/Glow система** для dropdown/CTA/карточек.
6. **Animation system**:
   - hover/transitions 180–250ms;
   - easing единая (например `cubic-bezier(0.2, 0.8, 0.2, 1)`).

---

## 5) Меню, dropdown и mobile sandwich (критически важно)

### Desktop-меню

- Верхний sticky-header с полупрозрачным фоном и blur, как на лендинге.
- `mod_menu` override с поддержкой вложенности `ul > li > ul`.
- Dropdown стиль:
  - фон `surface-2`;
  - border `line`;
  - radius 12;
  - мягкая тень + небольшая анимация появления (opacity + translateY).
- Для 3-го уровня меню:
  - «flyout вправо» на desktop;
  - fallback в 2-уровневый accordion на узких экранах.

### Mobile-меню (sandwich/off-canvas)

- Кнопка burger в header;
- off-canvas панель справа/слева (ширина ~80vw, max 360px);
- lock body scroll при открытии;
- вложенные пункты как accordion (tap-friendly);
- отдельная зона для language switcher;
- закрытие по Escape, backdrop click и swipe (опционально).

### Accessibility для меню

- `aria-expanded`, `aria-controls`, `aria-current`, `aria-haspopup`;
- правильный tab-order;
- keyboard-nav (Enter/Space/Arrow/Escape);
- видимый `:focus-visible`.

---

## 6) Переключатель языков Joomla (desktop + mobile)

Рекомендуем использовать `mod_languages` + override:

- Desktop:
  - компактный селектор в header (например `EN | RU` или pill dropdown);
  - активный язык визуально выделен.
- Mobile:
  - отдельный блок внутри off-canvas меню;
  - крупные touch-таргеты (минимум 44px высота).
- SEO-важно:
  - корректные alternate/hreflang ссылки (уровень Joomla + языковых настроек сайта);
  - canonical на уровне страниц.

---

## 7) Дизайн второстепенных страниц и статей

Нужно заранее спроектировать минимум 4 типа внутренних страниц:

1. **Article page**:
   - широкая колонка текста;
   - адаптивные изображения (`max-width:100%`, lazy-load);
   - стили для `h2/h3`, списков, цитат, таблиц, FAQ-блоков.
2. **Blog/Category listing**:
   - карточки превью + фильтры/пагинация;
   - единый стиль с лендинг-карточками.
3. **Simple content page** (о компании, контакты, политика):
   - hero-lite + контент секции.
4. **System pages** (404/offline):
   - фирменная графика + CTA вернуться на главную.

---

## 8) SEO best practices — да, учитывать обязательно

Да, в шаблоне стоит сразу заложить SEO-практики, которые контролирует тема:

1. Семантическая структура (`header/nav/main/aside/footer`).
2. Корректная иерархия заголовков (1 `h1` на шаблон страницы, дальше `h2/h3`).
3. Микроразметка (как минимум Organization + BreadcrumbList там, где уместно).
4. OpenGraph/Twitter meta hooks (через Joomla/плагины, но шаблон не должен мешать).
5. Скорость:
   - minified css/js;
   - preload критичных шрифтов;
   - defer/async для некритичного JS;
   - image optimization + webp/avif fallback.
6. CLS/LCP-friendly подход:
   - зарезервированные размеры изображений;
   - избегать layout shift в меню/hero.
7. Accessibility как фактор качества:
   - контраст;
   - alt-text hooks;
   - keyboard support.

---

## 9) Пошаговый план реализации (roadmap)

### Этап 1. Каркас шаблона Joomla 4

- Создать папку `templates/newsilk`.
- Подготовить `templateDetails.xml`, `index.php`, `component.php`, `error.php`, `offline.php`, `joomla.asset.json`.
- Объявить модульные позиции и template params.

### Этап 2. Перенос design tokens + базовой сетки

- Вынести цвета, типографику, отступы.
- Реализовать layout контейнеров и section-system.
- Настроить базовые utility-классы.

### Этап 3. Header + menu + language switcher

- Desktop sticky-menu + dropdown.
- Mobile sandwich/off-canvas + accordion levels.
- Override для `mod_menu` и `mod_languages`.

### Этап 4. Лендинг-страница и reusable секции

- Перенести hero/cards/cta/footer в модульные секции.
- Сделать включаемый параметр globe-фона.
- Проверить адаптивность от 320px до 1440px.

### Этап 5. Внутренние страницы и com_content overrides

- `article/default.php` + стили long-form контента.
- `category/blog.php` + карточки списков.
- Проверить изображения, таблицы, цитаты.

### Этап 6. SEO/performance/accessibility hardening

- Прогон Lighthouse (desktop/mobile);
- исправление проблем CLS/LCP;
- финальная проверка keyboard accessibility.

### Этап 7. Сборка installable package

- Проверить, что все файлы перечислены в `templateDetails.xml`;
- упаковать zip;
- установить в чистую Joomla 4 и проверить upgrade/reinstall сценарии.

---

## 10) Критерии готовности (Definition of Done)

1. Шаблон ставится как расширение через Joomla Installer без ошибок.
2. Меню поддерживает 2–3 уровня и корректно работает на desktop/mobile.
3. Language switcher работает в обеих версиях интерфейса.
4. Лендинг и article/blog страницы стилистически едины.
5. Lighthouse mobile >= 85 (Performance/Best Practices/SEO как ориентир).
6. Нет критических accessibility-ошибок в навигации.
7. Есть документация по позициям модулей и настройкам шаблона.

---

## 11) Практический next step

Следующим шагом можно сразу сделать **MVP-шаблон v0.1**: каркас Joomla-файлов + header/menu/language switcher + article/blog overrides + базовая мобильная адаптация, после чего перейти к тонкой полировке визуала и SEO.
