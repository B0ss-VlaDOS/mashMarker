<?php
declare(strict_types=1);
require __DIR__.'/lib.php';
try {boot();}catch(Throwable $e){http_response_code(503);exit('Приложение не запущено. Проверьте расширения PHP, приватный каталог данных и DEPLOYMENT.md.');}
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES) ?>">
  <title>МЭШ · Помощник преподавателя</title><link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
  <link rel="stylesheet" href="assets/style.css"><script src="assets/app.js" defer></script>
</head>
<body>
<aside class="sidebar">
  <a class="brand" href="./"><span class="brand-icon">м</span><span>МЭШ<span class="brand-sub">помощник преподавателя</span></span></a>
  <div class="side-label">РАБОЧЕЕ ПРОСТРАНСТВО</div>
  <div class="nav-item active"><span>▦</span> Заполнение журнала</div>
  <div class="side-note">Оценки через API СПО<br>Сначала проверка, затем запись.</div>
  <div class="side-bottom"><span class="version">JOURNAL / 1.0</span><p>Журнал операций и восстановление.<br>PHP · без базы данных</p></div>
</aside>
<main>
  <header class="topbar"><span>Учебный процесс <span class="slash">/</span> Журнал</span><span id="sessionBadge" class="badge">Сессия не подключена</span></header>
  <div class="page">
    <div class="heading"><div><div class="eyebrow">МЕНЬШЕ РУТИНЫ · БОЛЬШЕ ВРЕМЕНИ</div><h1>Заполнение журнала</h1><p>Задайте оценки на период. Проверьте каждую ячейку перед сохранением.</p></div><div class="button-group"><button class="button secondary" id="historyBtn">История планов</button><button class="button secondary" id="demoBtn">Попробовать на демоданных ↗</button></div></div>
    <div id="notice" class="notice" role="status" hidden></div>
    <section id="appLogin" class="card" hidden><h2>Вход в помощник</h2><p class="description">Пароль этого приложения, который настроен при развёртывании. Это не пароль mos.ru.</p><form id="appLoginForm"><label>Пароль приложения<input id="appPassword" type="password" autocomplete="current-password" required></label><button id="appLoginBtn" class="button primary" type="submit">Войти</button></form></section>
    <div id="application">
    <div id="restoreBanner" class="notice neutral" hidden>Есть сохранённый журнал или план. <button id="restoreBtn" class="button small secondary">Восстановить</button></div>
    <section class="card" id="connectionCard">
      <div class="section-head"><div><span class="step">01</span><h2>Подключение МЭШ</h2></div><span class="muted">Действующая учительская сессия</span></div>
      <p class="description">Войдите в МЭШ обычным способом и перенесите заголовки одного запроса журнала. Пароль от mos.ru здесь не нужен.</p>
      <details id="authHelp"><summary>Как подключить сессию за минуту</summary><ol><li>Откройте живой журнал СПО и нажмите F12 → Network / Сеть → Fetch/XHR.</li><li>Обновите журнал. Выберите успешный запрос к <code>/api/profeducation/</code>, например <code>schedule_items</code> или <code>student_profiles</code>.</li><li>Правая кнопка → Copy → Copy as cURL (bash). Вставьте ниже. Текст разбирается как данные и не исполняется.</li><li>ID преподавателя обычно берётся из <code>Profile-Id</code>. Если это другой профиль — укажите ID учителя из запроса расписания.</li></ol><p>Вместо cURL можно вставить JSON: <code>{"Auth-Token":"…","Profile-Id":"…","x-mes-subsystem":"…"}</code>. Заголовки остаются в PHP-сессии на этом сервере; после часа бездействия удаляются.</p></details>
      <form id="connectForm"><div class="auth-grid"><label>Запрос cURL или JSON заголовков<textarea id="authSource" rows="3" placeholder="curl 'https://school.mos.ru/api/profeducation/…' -H 'Auth-Token: …' …" autocomplete="off" spellcheck="false" required></textarea></label><label>ID преподавателя <span class="optional">необязательно</span><input id="teacherId" inputmode="numeric" placeholder="Из Profile-Id"><button class="button primary" type="submit" id="connectBtn">Подключить сессию</button></label></div></form>
      <div id="connectedInfo" class="connected-info" hidden><span id="teacherName"></span><div class="button-group"><button class="text-button" id="checkAuthBtn">Проверить сессию</button><button class="text-button" id="disconnectBtn">Отключить сессию МЭШ</button></div></div>
      <p class="footnote">При истечении сессии план остаётся сохранён. Повторное подключение того же профиля не сбрасывает очередь.</p>
    </section>
    <section class="card">
      <div class="section-head"><div><span class="step">02</span><h2>Группа и период</h2></div><span id="modeBadge" class="badge">Работа с МЭШ</span></div>
      <form id="loadForm"><div class="period-grid"><label>Ссылка на журнал или ID группы<input id="groupId" placeholder="https://school.mos.ru/spo/teacher/…/623075" required></label><label>Учебный год · ID<input id="yearId" inputmode="numeric" placeholder="После подключения" list="yearOptions" required><datalist id="yearOptions"></datalist></label><label>С даты<input type="date" id="dateFrom" value="2026-11-02" required></label><label>По дату включительно<input type="date" id="dateTo" value="2026-11-08" required></label><button class="button primary" id="loadBtn" type="submit">Загрузить журнал →</button></div></form>
      <p class="footnote">Будут выбраны ваши занятия. Права на изменение оценок проверяются повторно перед записью.</p>
    </section>
    <section id="workspace" hidden>
      <div class="stats"><div><span id="statGroup">—</span><small>Учебная группа</small></div><div><span id="statStudents">0</span><small>Студентов</small></div><div><span id="statLessons">0</span><small>Ваших занятий</small></div><div><span id="statExisting">0</span><small>Существующих оценок</small></div></div>
      <div id="warnings" class="notice neutral" hidden></div>
      <section class="card">
        <div class="section-head"><div><span class="step">03</span><h2>Кому и что поставить</h2></div><label class="inline-label">Всем выбранным<select id="allGrade"><option>5</option><option selected>4</option><option>3</option><option>2</option></select><button class="button small secondary" id="fillAllBtn">Применить</button></label></div>
        <div class="settings-grid"><div><div class="list-title"><label class="inline-label"><input type="checkbox" id="selectAll" checked> Студенты</label><span class="muted">Базовая оценка</span></div><div id="studentsList" class="students-list"></div></div><div class="forms-panel"><h3>За что оценка</h3><p class="description">Для каждой новой ячейки случайно выбирается один из отмеченных вариантов. Саму тему занятия в КТП не меняем.</p><div id="formsList"></div><p class="footnote">Показаны неэкзаменационные формы с пятибалльной шкалой. Вес берётся из выбранной формы.</p></div></div>
        <div class="card-bottom"><span class="muted">Существующие оценки сохраняются. Базовая оценка — начальное заполнение, а не целевое среднее.</span><button class="button primary" id="buildBtn">Сформировать таблицу →</button></div>
      </section>
    </section>
    <section id="preview" class="card preview" hidden>
      <div class="section-head"><div><span class="step">04</span><h2>Проверка и правки</h2></div><div class="button-group"><button class="button small secondary" id="rerollBtn">↻ Перевыбрать «за что»</button><button class="button small secondary" id="exportBtn">Скачать план JSON</button></div></div>
      <div class="preview-caption"><span>Меняйте оценки и варианты в ячейках. «—» исключает ячейку из записи.</span><span class="legend"><i></i> Новая <i class="gray"></i> Уже есть <i class="red"></i> Недоступна</span></div>
      <div class="table-wrap"><table id="gradeTable"></table></div>
      <div class="save-bar"><div><strong id="planSummary">—</strong><p id="saveStatus" aria-live="polite">Ничего не отправлено в МЭШ.</p><progress id="progress" max="1" value="0" hidden></progress></div><div class="button-group"><button class="button secondary" id="reconcileBtn">Сверить с МЭШ</button><button class="button secondary" id="stopBtn" hidden>Остановить после текущей</button><button class="button primary" id="reviewBtn">Проверить и сохранить →</button></div></div>
      <div id="results" class="results" aria-live="polite" hidden></div>
    </section>
    </div>
    <footer>МЭШ · Помощник преподавателя <span><button id="diagnosticsBtn" class="text-button">Диагностика</button><button id="logoutBtn" class="text-button">Выйти из помощника</button> СПО · версия 1.0</span></footer>
  </div>
</main>
<dialog id="confirmDialog"><div class="dialog-body"><span class="step">✓</span><h2>Подтвердите план</h2><p id="confirmText"></p><p class="description">После подтверждения начнётся запись. Уже существующие оценки не заменяются. Случайные варианты зафиксированы в таблице.</p><div class="button-group"><button class="button secondary" id="cancelSaveBtn">Вернуться к таблице</button><button class="button primary" id="confirmSaveBtn">Начать сохранение</button></div></div></dialog>
<dialog id="historyDialog"><div class="dialog-body"><h2>История планов</h2><p class="description">Последние 30 планов этого браузера. Данные хранятся на сервере.</p><div id="historyList"></div><button id="closeHistoryBtn" class="button secondary">Закрыть</button></div></dialog>
</body></html>
