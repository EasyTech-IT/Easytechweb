<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super-Admin Panel</title>
    <style>
        /* Modern minimalist UI - high contrast, responsive */
        :root {
            --primary: #007a33;
            --primary-dark: #005f2a;
            --bg-light: #f8f9fa;
            --bg-dark: #212529;
            --text: #212529;
            --text-light: #6c757d;
            --card-bg: #ffffff;
            --border: #dee2e6;
            --warning: #ffc107;
            --danger: #dc3545;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            background: var(--bg-light);
            color: var(--text);
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: var(--bg-dark);
            color: #fff;
            padding: 20px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .header .logo {
            font-size: 20px;
            font-weight: 700;
        }

        /* Main content */
        .main {
            margin-top: 80px;
            padding: 30px;
        }

        /* Cards grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 25px;
            transition: box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin: 0 0 15px 0;
            font-size: 18px;
            font-weight: 600;
            color: var(--primary);
        }

        .card.stat {
            text-align: center;
        }

        .card.stat .number {
            font-size: 42px;
            font-weight: 700;
            color: var(--primary);
        }

        .card.stat .label {
            color: var(--text-light);
            font-size: 14px;
            margin-top: 5px;
        }

        .card.warning .number {
            color: var(--warning);
        }

        .card.danger .number {
            color: var(--danger);
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: var(--bg-dark);
            color: #fff;
            padding: 12px;
            text-align: left;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
        }

        tr:hover td {
            background: #fafafa;
        }

        /* Status badges */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-online { background: #28a745; color: white; }
        .badge-offline { background: #dc3545; color: white; }
        .badge-locked { background: #6c757d; color: white; }
        .badge-warning { background: var(--warning); color: #212529; }

        /* Forms */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-warning {
            background: var(--warning);
            color: #212529;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }

        .modal-content {
            background: var(--card-bg);
            margin: 10% auto;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
        }

        .close {
            color: #666;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        @media (max-width: 480px) {
            .header {
                padding: 15px;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">EasyTech Super-Admin</div>
    </header>

    <main class="main">
        <div class="cards-grid" id="statsGrid">
            <!-- Stats loaded via JS -->
        </div>

        <div style="margin-top: 40px;">
            <h2>Verwaltung</h2>
            <div class="cards-grid">
                <div class="card">
                    <h3>Alle Unternehmen</h3>
                    <a href="/admin/companies.php" style="color: var(--primary); text-decoration: underline;">Verwalten</a>
                </div>
                <div class="card">
                    <h3>Alle Geräte</h3>
                    <a href="/admin/devices.php" style="color: var(--primary); text-decoration: underline;">Übersicht</a>
                </div>
                <div class="card">
                    <h3>Werbe-Kampagnen</h3>
                    <a href="/admin/campaigns.php" style="color: var(--primary); text-decoration: underline;">Verwalten</a>
                </div>
                <div class="card">
                    <h3>Alarme & Warnungen</h3>
                    <a href="/admin/alerts.php" style="color: var(--primary); text-decoration: underline;">Übersicht</a>
                </div>
            </div>
        </div>
    </main>

    <!-- Alerts Modal -->
    <div class="modal" id="alertsModal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>System-Warnungen</h3>
            <div id="alertsList">
                <!-- Loaded via AJAX -->
            </div>
        </div>
    </div>

    <script>
        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            loadStats();
            loadAlerts();

            // Refresh stats every 30 seconds
            setInterval(loadStats, 30000);
        });

        function loadStats() {
            fetch('/api/admin_devices.php?admin=1')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        var devices = data.devices;
                        var total = devices.length;
                        var online = devices.filter(d => d.status === 'online').length;
                        var offline = devices.filter(d => d.status === 'offline').length;
                        var locked = devices.filter(d => d.status === 'locked').length;

                        document.getElementById('statsGrid').innerHTML = ''
                            + '<div class="card stat online"><div class="number">' + total + '</div><div class="label">Gesamte Geräte</div></div>'
                            + '<div class="card stat online"><div class="number">' + online + '</div><div class="label">Online</div></div>'
                            + '<div class="card stat warning"><div class="number">' + offline + '</div><div class="label">Offline</div></div>'
                            + '<div class="card stat danger"><div class="number">' + locked + '</div><div class="label">Gesperrt</div></div>';
                    }
                })
                .catch(err => console.error('Fehler:', err));
        }

        function loadAlerts() {
            fetch('/api/admin_alerts.php?admin=1')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.alerts.length > 0) {
                        var list = '';
                        data.alerts.forEach(function(a) {
                            list += '<div style="padding: 8px 0; border-bottom: 1px solid #eee;">';
                            list += '<strong>' + a.device_uid + '</strong> - ' + a.type + ': ' + a.message;
                            list += ' <a href="javascript:void(0)" class="btn btn-small btn-warning" onclick="markRead(' + a.id + ')">Als gelesen</a>';
                            list += '</div>';
                        });
                        document.getElementById('alertsList').innerHTML = list;
                        document.getElementById('alertsModal').style.display = 'block';
                    }
                })
                .catch(err => console.error('Fehler:', err));
        }

        function markRead(alertId) {
            fetch('/api/admin_alerts.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'alert_id=' + alertId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadAlerts();
                }
            });
        }

        // Modal close
        document.querySelector('.close').onclick = function() {
            document.getElementById('alertsModal').style.display = 'none';
        };
        window.onclick = function(event) {
            if (event.target == document.getElementById('alertsModal')) {
                document.getElementById('alertsModal').style.display = 'none';
            }
        };
    </script>
</body>
</html>
