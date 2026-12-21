<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alarm-Verwaltung</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .header { background: #007a33; color: #fff; padding: 20px 30px; }
        .header h1 { margin: 0; font-size: 22px; }
        .main { padding: 30px; }
        .card { background: #fff; border: 1px solid #ddd; margin-bottom: 20px; border-radius: 4px; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border: 1px #ccc; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #007a33; color: #fff; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #007a33; color: #fff; }
        .btn-danger { background: #dc3545; color: #fff; }
        .badge { padding: 2px 6px; border-radius: 3px; font-size: 11px; margin-left: 5px; }
        .badge-read { background: #28a745; color: white; }
        .badge-unread { background: #fd7e14; color: white; }
        .alert-success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 10px; margin: 10px 0; border-radius: 4px; display: none; }
        .alert-error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 10px; margin: 10px 0; border-radius: 4px; display: none; }
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; justify-content: center; align-items: center; }
        .modal { background: #fff; padding: 30px; border-radius: 8px; width: 90%; max-width: 500px; }
        .close { color: #666; float: right; font-size: 24px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Alarm-Verwaltung</h1>
    </div>
    <div class="main">
        <div class="card">
            <h2>Alle Alarme</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gerät</th>
                        <th>Typ</th>
                        <th>Meldung</th>
                        <th>Zeit</th>
                        <th>Status</th>
                        <th>Benutzer</th>
                        <th>Handlung</th>
                    </tr>
                </thead>
                <tbody id="alertsTable">
                    <!-- Loaded via AJAX -->
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Alarme markieren als gelesen</h2>
            <form id="markAsReadForm">
                <div class="form-group">
                    <label>Alarme ID</label>
                    <input type="number" id="alertId" required>
                </div>
                <button type="submit" class="btn btn-primary">Als gelesen markieren</button>
            </form>
            <div id="markAsReadAlert" class="alert-success"></div>
        </div>
    </div>

    <div class="overlay" id="markAsReadOverlay">
        <div class="modal">
            <span class="close" onclick="hideMarkAsReadOverlay()">&times;</span>
            <h3>Bestätigung</h3>
            <p>Möchten Sie diese Alarme als gelesen markieren?</p>
            <button class="btn btn-success" onclick="confirmMarkAsRead()">Ja</button>
            <button class="btn btn-secondary" onclick="hideMarkAsReadOverlay()">Nein</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadAlerts();

            document.getElementById('markAsReadForm').addEventListener('submit', function(e) {
                e.preventDefault();
                markAsRead();
            });

            function loadAlerts() {
                fetch('/api/admin_alerts.php?admin=1')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            var rows = '';
                            data.alerts.forEach(function(a) {
                                var status = a.is_read ? 'gelesen' : 'ungelesen';
                                var statusClass = a.is_read ? 'badge-read' : 'badge-unread';
                                rows += '<tr>';
                                rows += '<td>' + a.id + '</td>';
                                rows += '<td>' + a.device_uid + '</td>';
                                rows += '<td>' + a.type + '</td>';
                                rows += '<td>' + a.message + '</td>';
                                rows += '<td>' + a.created_at + '</td>';
                                rows += '<td><span class="badge ' + statusClass + '">' + status + '</span></td>';
                                rows += '<td>' + a.email + '</td>';
                                rows += '<td><a href="javascript:void(0)" class="btn btn-small btn-warning" onclick="markAsReadRow(' + a.id + ')">' + (a.is_read ? 'Gelesen' : 'Als gelesen markieren') + '</a></td>';
                                rows += '</tr>';
                            });
                            if (rows === '') rows = '<tr><td colspan="8">Keine Alarme gefunden</td></tr>';
                            document.getElementById('alertsTable').innerHTML = rows;
                        }
                    });
            }

            function markAsRead() {
                var form = document.getElementById('markAsReadForm');
                var formData = {
                    alert_id: form.alertId.value,
                    csrf_token: getCSRFToken()
                };

                fetch('/api/admin_alerts.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: Object.entries(formData).map(function([k, v]) { return encodeURIComponent(k) + '=' + encodeURIComponent(v); }).join('&')
                })
                .then(response => response.json())
                .then(data => {
                    showAlert('markAsReadAlert', data.success ? 'success' : 'error', data.error || (data.success ? 'Alarme als gelesen markiert' : ''));
                    if (data.success) loadAlerts();
                    form.reset();
                });
            }

            function markAsReadRow(alertId) {
                var formData = {
                    alert_id: alertId,
                    csrf_token: getCSRFToken()
                };

                fetch('/api/admin_alerts.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: Object.entries(formData).map(function([k, v]) { return encodeURIComponent(k) + '=' + encodeURIComponent(v); }).join('&')
                })
                .then(response => response.json())
                .then(data => {
                    showAlert('markAsReadAlert', data.success ? 'success' : 'error', data.error || (data.success ? 'Alarme als gelesen markiert' : ''));
                    if (data.success) loadAlerts();
                });
            }

            function confirmMarkAsRead() {
                document.getElementById('markAsReadForm').submit();
            }

            function hideMarkAsReadOverlay() {
                document.getElementById('markAsReadOverlay').style.display = 'none';
            }

            function showAlert(divId, type, message) {
                var alertDiv = document.getElementById(divId);
                alertDiv.removeAttribute('style');
                alertDiv.className = 'alert alert-' + type;
                alertDiv.textContent = message;
                alertDiv.style.display = 'block';
                setTimeout(function() {
                    alertDiv.style.display = 'none';
                }, 5000);
            }

            function getCSRFToken() {
                return '<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>';
            }
        });
    </script>
</body>
</html>
