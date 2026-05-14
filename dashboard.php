<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESP32-CAM Capture Dashboard</title>
    <style>
        :root {
            --bg: #f5f7fb;
            --panel: #ffffff;
            --panel-soft: #eef7f6;
            --text: #172126;
            --muted: #60717a;
            --line: #d9e2e7;
            --accent: #0f8b8d;
            --accent-strong: #096c6e;
            --warn: #c76d1d;
            --danger: #bb3e3e;
            --shadow: 0 18px 45px rgba(24, 38, 46, 0.10);
            --radius: 8px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }

        .shell {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            padding: 28px 0 36px;
        }

        .topbar,
        .panel-head,
        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .topbar {
            margin-bottom: 22px;
        }

        h1,
        h2,
        p {
            margin: 0;
        }

        .title h1 {
            font-size: 28px;
            font-weight: 800;
        }

        .title p,
        .panel-head p,
        .table-header span,
        .reading-time {
            color: var(--muted);
            font-size: 14px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            min-height: 38px;
            padding: 0 13px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--panel);
            color: var(--muted);
            font-size: 14px;
            white-space: nowrap;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--warn);
        }

        .status.ok .status-dot {
            background: var(--accent);
        }

        .status.error .status-dot {
            background: var(--danger);
        }

        .grid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 18px;
            align-items: stretch;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .metric {
            min-height: 390px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .distance-value {
            margin: 26px 0 8px;
            display: flex;
            align-items: baseline;
            gap: 9px;
            flex-wrap: wrap;
        }

        .distance-value strong {
            font-size: 76px;
            line-height: 0.95;
        }

        .distance-value span {
            color: var(--muted);
            font-size: 22px;
            font-weight: 700;
        }

        .summary-list {
            display: grid;
            gap: 10px;
            margin-top: 22px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 13px 0;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 14px;
        }

        .summary-row strong {
            color: var(--text);
            text-align: right;
        }

        .preview-panel {
            min-height: 390px;
            padding: 22px;
        }

        .panel-head {
            margin-bottom: 18px;
        }

        .panel-head h2,
        .table-header h2 {
            font-size: 18px;
        }

        .refresh {
            border: 1px solid var(--line);
            background: var(--panel-soft);
            color: var(--accent-strong);
            border-radius: var(--radius);
            min-height: 36px;
            padding: 0 12px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .refresh:hover {
            border-color: var(--accent);
        }

        .photo-wrap {
            position: relative;
            min-height: 300px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fbfcfd;
            overflow: hidden;
        }

        .photo-wrap img {
            display: block;
            width: 100%;
            height: 100%;
            max-height: 460px;
            object-fit: contain;
            background: #111820;
        }

        .empty-note {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            padding: 22px;
            color: var(--muted);
            text-align: center;
            font-size: 14px;
        }

        .table-panel {
            margin-top: 18px;
            overflow: hidden;
        }

        .table-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--line);
        }

        .table-scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 820px;
        }

        th,
        td {
            padding: 14px 20px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            color: var(--muted);
            background: #fbfcfd;
            font-size: 12px;
            text-transform: uppercase;
        }

        tbody tr:hover {
            background: #f8fbfb;
        }

        .thumb {
            width: 96px;
            height: 64px;
            object-fit: cover;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: #111820;
        }

        .distance-pill,
        .action-pill {
            display: inline-flex;
            align-items: center;
            min-height: 30px;
            padding: 0 10px;
            border-radius: 999px;
            font-weight: 800;
            white-space: nowrap;
        }

        .distance-pill {
            background: var(--panel-soft);
            color: var(--accent-strong);
        }

        .action-pill {
            background: #fff4e8;
            color: var(--warn);
        }

        .message-row td {
            color: var(--muted);
            text-align: center;
            padding: 28px 20px;
        }

        @media (max-width: 820px) {
            .topbar,
            .panel-head,
            .table-header {
                align-items: stretch;
                flex-direction: column;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .distance-value strong {
                font-size: 58px;
            }

            .status,
            .refresh {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 440px) {
            .shell {
                width: min(100% - 20px, 1180px);
                padding-top: 18px;
            }

            .metric,
            .preview-panel {
                padding: 18px;
            }

            .distance-value strong {
                font-size: 46px;
            }
        }
    </style>
</head>
<body>
    <main class="shell">
        <header class="topbar">
            <div class="title">
                <h1>ESP32-CAM Capture Dashboard</h1>
                <p>Automatic photos triggered by ultrasonic distance detection.</p>
            </div>
            <div class="status" id="statusBadge">
                <span class="status-dot"></span>
                <span id="statusText">Waiting for data</span>
            </div>
        </header>

        <section class="grid">
            <article class="panel metric">
                <div>
                    <div class="label">Latest Detection</div>
                    <div class="distance-value">
                        <strong id="latestDistance">--</strong>
                        <span>cm</span>
                    </div>
                    <div class="reading-time" id="latestTime">No capture loaded yet</div>
                </div>

                <div class="summary-list">
                    <div class="summary-row">
                        <span>Action taken</span>
                        <strong id="latestAction">--</strong>
                    </div>
                    <div class="summary-row">
                        <span>Total captures loaded</span>
                        <strong id="recordCount">0</strong>
                    </div>
                    <div class="summary-row">
                        <span>Average distance</span>
                        <strong id="averageDistance">-- cm</strong>
                    </div>
                    <div class="summary-row">
                        <span>Last refresh</span>
                        <strong id="lastRefresh">--</strong>
                    </div>
                </div>
            </article>

            <article class="panel preview-panel">
                <div class="panel-head">
                    <div>
                        <h2>Latest Photo</h2>
                        <p>Newest image stored by save_data.php.</p>
                    </div>
                    <button class="refresh" type="button" id="refreshButton">Refresh</button>
                </div>
                <div class="photo-wrap">
                    <img id="latestPhoto" alt="Latest ESP32-CAM capture" hidden>
                    <div class="empty-note" id="emptyNote">Waiting for captured photos...</div>
                </div>
            </article>
        </section>

        <section class="panel table-panel">
            <div class="table-header">
                <h2>Capture History</h2>
                <span>Auto-refreshes every 3 seconds</span>
            </div>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>ID</th>
                            <th>Distance</th>
                            <th>Action</th>
                            <th>Captured At</th>
                        </tr>
                    </thead>
                    <tbody id="captureRows">
                        <tr class="message-row">
                            <td colspan="5">Loading captures...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        const API_URL = 'load_data.php?limit=30';
        const REFRESH_MS = 3000;

        const statusBadge = document.getElementById('statusBadge');
        const statusText = document.getElementById('statusText');
        const latestDistance = document.getElementById('latestDistance');
        const latestTime = document.getElementById('latestTime');
        const latestAction = document.getElementById('latestAction');
        const recordCount = document.getElementById('recordCount');
        const averageDistance = document.getElementById('averageDistance');
        const lastRefresh = document.getElementById('lastRefresh');
        const captureRows = document.getElementById('captureRows');
        const emptyNote = document.getElementById('emptyNote');
        const refreshButton = document.getElementById('refreshButton');
        const latestPhoto = document.getElementById('latestPhoto');

        function setStatus(type, message) {
            statusBadge.className = `status ${type}`;
            statusText.textContent = message;
        }

        function formatNumber(value) {
            return Number(value).toFixed(2);
        }

        function formatAction(value) {
            return String(value || 'photo_taken').replaceAll('_', ' ');
        }

        function formatDateTime(value) {
            if (!value) {
                return '--';
            }

            const normalized = value.replace(' ', 'T');
            const date = new Date(normalized);

            if (Number.isNaN(date.getTime())) {
                return value;
            }

            return date.toLocaleString([], {
                year: 'numeric',
                month: 'short',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }

        function imageUrl(path) {
            return `${path}?t=${Date.now()}`;
        }

        function renderTable(records) {
            if (!records.length) {
                captureRows.innerHTML = '<tr class="message-row"><td colspan="5">No captures saved yet.</td></tr>';
                return;
            }

            captureRows.innerHTML = records.map((record) => `
                <tr>
                    <td><img class="thumb" src="${imageUrl(record.image_path)}" alt="Capture #${record.id}"></td>
                    <td>#${record.id}</td>
                    <td><span class="distance-pill">${formatNumber(record.distance_cm)} cm</span></td>
                    <td><span class="action-pill">${formatAction(record.action_taken)}</span></td>
                    <td>${formatDateTime(record.created_at)}</td>
                </tr>
            `).join('');
        }

        function renderDashboard(records) {
            const latest = records[0];
            const total = records.length;
            const average = total
                ? records.reduce((sum, record) => sum + Number(record.distance_cm), 0) / total
                : 0;

            recordCount.textContent = total;
            averageDistance.textContent = total ? `${formatNumber(average)} cm` : '-- cm';
            lastRefresh.textContent = new Date().toLocaleTimeString();

            if (latest) {
                latestDistance.textContent = formatNumber(latest.distance_cm);
                latestTime.textContent = `Captured ${formatDateTime(latest.created_at)}`;
                latestAction.textContent = formatAction(latest.action_taken);
                latestPhoto.src = imageUrl(latest.image_path);
                latestPhoto.hidden = false;
                emptyNote.style.display = 'none';
                setStatus('ok', 'Receiving captures');
            } else {
                latestDistance.textContent = '--';
                latestTime.textContent = 'No capture loaded yet';
                latestAction.textContent = '--';
                latestPhoto.hidden = true;
                emptyNote.style.display = 'grid';
                emptyNote.textContent = 'Waiting for captured photos...';
                setStatus('', 'Waiting for data');
            }

            renderTable(records);
        }

        async function loadCaptures() {
            try {
                const response = await fetch(API_URL, { cache: 'no-store' });
                const payload = await response.json();

                if (!response.ok || !payload.success) {
                    throw new Error(payload.message || 'Unable to load capture data.');
                }

                renderDashboard(payload.data || []);
            } catch (error) {
                setStatus('error', 'API error');
                captureRows.innerHTML = '<tr class="message-row"><td colspan="5"></td></tr>';
                captureRows.querySelector('td').textContent = error.message;
                latestPhoto.hidden = true;
                emptyNote.style.display = 'grid';
                emptyNote.textContent = error.message;
            }
        }

        refreshButton.addEventListener('click', loadCaptures);
        loadCaptures();
        setInterval(loadCaptures, REFRESH_MS);
    </script>
</body>
</html>
