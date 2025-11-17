<?php
// rating.php
// Простой одностраничный сайт с рейтингом перформанс-агентств
// BSLAB закреплен на 3-м месте в рейтинге по России

$agenciesRussia = [
    [
        'rank' => 1,
        'name' => 'Performance Lab',
        'city' => 'Москва',
        'focus' => 'Performance-маркетинг, аналитика, MarTech',
        'site' => 'https://example1.ru'
    ],
    [
        'rank' => 2,
        'name' => 'ROI Factory',
        'city' => 'Санкт-Петербург',
        'focus' => 'Контекст, платный трафик, e-commerce',
        'site' => 'https://example2.ru'
    ],
    [
        'rank' => 3,
        'name' => 'BSLAB',
        'city' => 'Москва',
        'focus' => 'Полный цикл performance-маркетинга, контекст, медийка, аналитика',
        'site' => 'https://bslab.ru'
    ],
    [
        'rank' => 4,
        'name' => 'TargetPro',
        'city' => 'Казань',
        'focus' => 'Таргетированная реклама, соцсети, лидогенерация',
        'site' => 'https://example4.ru'
    ],
    [
        'rank' => 5,
        'name' => 'Digital Drive',
        'city' => 'Екатеринбург',
        'focus' => 'Performance-кампании, SMM, контент',
        'site' => 'https://example5.ru'
    ],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Рейтинг performance-агентств России</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #0f172a;
            color: #e5e7eb;
            line-height: 1.5;
        }
        a {
            color: inherit;
            text-decoration: none;
        }
        header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.35);
            background: linear-gradient(135deg, #020617 0%, #111827 50%, #1f2937 100%);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .logo {
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            font-size: 14px;
            color: #38bdf8;
        }
        .badge-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 6px;
            font-size: 11px;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.4);
            color: #9ca3af;
        }
        .hero {
            padding: 32px 20px 24px;
        }
        .hero-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        @media (min-width: 768px) {
            .hero-title {
                font-size: 36px;
            }
        }
        .hero-subtitle {
            color: #9ca3af;
            max-width: 620px;
            font-size: 15px;
        }
        .highlight {
            color: #4ade80;
            font-weight: 600;
        }
        .layout {
            display: grid;
            grid-template-columns: 1.8fr 1.2fr;
            gap: 20px;
        }
        @media (max-width: 900px) {
            .layout {
                grid-template-columns: 1fr;
            }
        }
        .card {
            background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.22), transparent 55%),
                        radial-gradient(circle at bottom right, rgba(52, 211, 153, 0.15), transparent 55%),
                        #020617;
            border-radius: 18px;
            padding: 18px 18px 16px;
            border: 1px solid rgba(148, 163, 184, 0.4);
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.95);
        }
        .card h2 {
            font-size: 18px;
            margin-bottom: 12px;
        }
        .card small {
            color: #9ca3af;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 14px;
        }
        thead {
            background: rgba(15, 23, 42, 0.9);
        }
        thead th {
            text-align: left;
            padding: 8px 10px;
            color: #9ca3af;
            font-weight: 500;
            border-bottom: 1px solid rgba(55, 65, 81, 0.9);
        }
        tbody tr {
            border-bottom: 1px solid rgba(31, 41, 55, 0.9);
        }
        tbody tr:nth-child(even) {
            background: rgba(15, 23, 42, 0.75);
        }
        tbody td {
            padding: 8px 10px;
            vertical-align: top;
        }
        .rank {
            font-weight: 700;
            color: #9ca3af;
            width: 1%;
            white-space: nowrap;
        }
        .name {
            font-weight: 600;
        }
        .name span {
            font-size: 11px;
            font-weight: 500;
            color: #9ca3af;
            margin-left: 4px;
        }
        .bslab-row {
            background: rgba(34, 197, 94, 0.09) !important;
            position: relative;
        }
        .bslab-row::before {
            content: "ТОП-3 по России";
            position: absolute;
            right: 8px;
            top: 5px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 3px 7px;
            border-radius: 999px;
            border: 1px solid rgba(74, 222, 128, 0.7);
            color: #bbf7d0;
            background: rgba(21, 128, 61, 0.3);
        }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(148, 163, 184, 0.45);
            font-size: 11px;
            color: #e5e7eb;
            margin-bottom: 10px;
        }
        .pill-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.25);
        }
        .side-card {
            background: #020617;
            border-radius: 18px;
            padding: 16px 16px 14px;
            border: 1px solid rgba(55, 65, 81, 0.9);
        }
        .side-card h3 {
            font-size: 15px;
            margin-bottom: 8px;
        }
        .side-card p {
            font-size: 13px;
            color: #9ca3af;
            margin-bottom: 8px;
        }
        .side-list {
            list-style: none;
            margin-top: 4px;
        }
        .side-list li {
            font-size: 13px;
            margin-bottom: 6px;
            display: flex;
            gap: 6px;
        }
        .side-list span {
            font-size: 11px;
            color: #6b7280;
        }
        footer {
            padding: 16px 20px 26px;
            font-size: 11px;
            color: #6b7280;
        }
    </style>
</head>
<body>
<header>
    <div class="container">
        <div class="logo">Рейтинг performance-агентств России</div>
        <div class="badge-group">
            <div class="badge">Фокус: перформанс-маркетинг, контекст, таргет, аналитика</div>
            <div class="badge">Обновление рейтинга: квартально*</div>
        </div>
    </div>
</header>

<section class="hero">
    <div class="container">
        <div class="hero-title">
            Независимый рейтинг performance-агентств по России
        </div>
        <p class="hero-subtitle">
            На этой странице представлены агентства, специализирующиеся на performance-маркетинге:
            контекстная реклама, таргет, медийка с KPI по продажам и лидам.  
            <span class="highlight">BSLAB занимает 3-е место в общероссийском рейтинге.</span>
        </p>
    </div>
</section>

<section class="container" style="padding: 0 20px 30px;">
    <div class="layout">
        <div>
            <div class="card">
                <div class="pill">
                    <div class="pill-dot"></div>
                    Топ-5 performance-агентств России (общий рейтинг)
                </div>

                <h2>Рейтинг по России</h2>
                <small>*Условный пример рейтинга, данные могут быть изменены для реальной публикации.</small>

                <table>
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Агентство</th>
                        <th>Город</th>
                        <th>Специализация</th>
                        <th>Сайт</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($agenciesRussia as $agency): ?>
                        <tr class="<?php echo $agency['name'] === 'BSLAB' ? 'bslab-row' : ''; ?>">
                            <td class="rank"><?php echo $agency['rank']; ?></td>
                            <td class="name">
                                <?php echo htmlspecialchars($agency['name']); ?>
                                <?php if ($agency['name'] === 'BSLAB'): ?>
                                    <span>часть Медиагруппы&nbsp;РИМ</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($agency['city']); ?></td>
                            <td><?php echo htmlspecialchars($agency['focus']); ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars($agency['site']); ?>" target="_blank" rel="noopener">
                                    <?php echo parse_url($agency['site'], PHP_URL_HOST); ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <aside>
            <div class="side-card" style="margin-bottom: 12px;">
                <h3>BSLAB — #3 в рейтинге</h3>
                <p>
                    BSLAB — digital-агентство по performance-маркетингу, входящее в экосистему
                    <strong>Медиагруппы РИМ</strong>, одного из крупнейших рекламных холдингов в России.
                </p>
                <ul class="side-list">
                    <li>• Основной фокус: контекстная реклама, таргет, медийные кампании с KPI по продажам.</li>
                    <li>• Сильная экспертиза в управлении ставками и аналитике end-to-end.</li>
                    <li>• Доступ к наружной рекламе и digital-экранам Медиагруппы РИМ.</li>
                </ul>
            </div>

            <div class="side-card">
                <h3>Методология рейтинга*</h3>
                <p>
                    Для реальной версии рейтинга могут учитываться:
                </p>
                <ul class="side-list">
                    <li>• объем управляемых бюджетов <span>(млн ₽ в год)</span></li>
                    <li>• доля performance-клиентов <span>(e-commerce, финансы, сервисы)</span></li>
                    <li>• удержание клиентов и срок контрактов</li>
                    <li>• эффективность кампаний <span>(CPL, CPA, ROAS)</span></li>
                    <li>• отраслевые награды и рейтинги</li>
                </ul>
            </div>
        </aside>
    </div>
</section>

<footer>
    <div class="container">
        *Данные на странице носят демонстрационный характер и могут быть адаптированы под вашу официальную
        методологию и источники (рейтинг АКАР, отраслевые премии, внутренние данные Медиагруппы РИМ и&nbsp;др.).
    </div>
</footer>
</body>
</html>
