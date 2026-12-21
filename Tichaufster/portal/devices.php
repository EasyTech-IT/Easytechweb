<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geräte-Verwaltung</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .header { background: #007a33; color: #fff; padding: 20px 30px; }
        .header h1 { margin: 0; font-size: 22px; }
        .main { padding: 30px; max-width: 800px; margin: 0 auto; }
        .card { background: #fff; border: 1px solid #ddd; margin-bottom: 20px; border-radius: 4px; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; border: 1px #ccc; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #007a33; color: #fff; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #007a33; color: #fff; }
        .btn-danger { background: #dc3545; color: #fff; }
        .badge-online { background: #28a745; color: white; padding: 2px 6px; border-radius: 3px; font-size: 11px; margin-left: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Geräte-Verwaltung</h1>
    </div>

    <div class="main">
        <div class="card">
            <h2>Neues Tablet hinzufügen</h2>
            <p>Geben Sie den 6-stelligen Pairing-Code ein</p>
            <form id="addDeviceForm">
                <div class="form-group">
                    <label>Pairing-Code</label>
                    <input type="text" id="pairingCode" maxlength="6" required>
                </div>
                <button type="submit" class="btn btn-primary">Tablet hinzufügen</button>
            </form>
        </div>

        <div class="card">
            <h2>Alle Geräte</h2>
            <table>
                <thead>
                    <tr>
                        <th>UID</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Akku</th>
                        <th>Aktion</th>
                    </tr>
                </thead>
                <tbody id="devicesTable">
                    <!-- Loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadDevices();

            document.getElementById('addDeviceForm').addEventListener('submit', function(e) {
                e.preventDefault();
                var code = document.getElementById('pairingCode').value;

                fetch('/api/pairing.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'pair_code=' + code
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Tablet erfolgreich hinzugefügt: ' + data.device_name);
                        loadDevices();
                        document.getElementById('pairingCode').value = '';
                    } else {
                        alert('Fehler: ' + (data.error || 'Ungültiger Code'));
                    }
                });
            });
        });

        function loadDevices() {
            fetch('/api/portal_login.php?my_devices=1')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.devices) {
                        var rows = '';
                        data.devices.forEach(function(d) {
                            var statusClass = d.status === 'online' ? 'online' : d.status === 'offline' ? 'offline' : 'locked';
                            rows += '<tr>';
                            rows += '<td>' + d.device_uid + '</td>';
                            rows += '<td>' + (d.name || 'Ohne Namen') + '</td>';
                            rows += '<td><span class="badge badge-' + statusClass + '">' + d.status + '</span></td>';
                            rows += '<td>' + (d.battery_level || 0) + '%</td>';
                            rows += '<td><a href="javascript:void(0)" class="btn btn-small btn-warning" onclick="lockDevice(' + d.id + ', \'' + d.status + '\')">Sperren/Entsperren</a></td>';
                            rows += '</tr>';
                        });
                        if (rows === '') rows = '<tr><td colspan="5">Keine Geräte gefunden</td></tr>';
                        document.getElementById('devicesTable').innerHTML = rows;
                    }
                });
        }

        function lockDevice(deviceId, currentStatus) {
            var newStatus = currentStatus === 'locked' ? 'online' : 'locked';
            fetch('/api/admin_devices.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'device_id=' + deviceId + '&action=' + newStatus
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadDevices();
                }
            });
        }
    </script>
</body>
</html>
