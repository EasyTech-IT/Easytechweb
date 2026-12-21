<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zeitplan-Editor</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .header { background: #007a33; color: #fff; padding: 20px 30px; }
        .header h1 { margin: 0; font-size: 22px; }
        .main { padding: 30px; max-width: 800px; margin: 0 auto; }
        .card { background: #fff; border: 1px solid #ddd; margin-bottom: 20px; border-radius: 4px; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; border: 1px #ccc; border-radius: 4px; }
        .form-group select { width: 100%; padding: 8px; border: 1px #ccc; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #007a33; color: #fff; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #007a33; color: #fff; }
        .toggle { width: auto; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Zeitplan-Editor</h1>
    </div>

    <div class="main">
        <div class="card">
            <h2>Neuen Zeitplan erstellen</h2>
            <form id="scheduleForm">
                <div class="form-group">
                    <label>Medien</label>
                    <select id="mediaSelect" disabled>
                        <option value="">Keine Medien gefunden</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Gerät</label>
                    <select id="deviceSelect" disabled>
                        <option value="">Keine Geräte gefunden</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Start-Datum</label>
                    <input type="date" id="startDate" required>
                </div>
                <div class="form-group">
                    <label>End-Datum</label>
                    <input type="date" id="endDate" required>
                </div>
                <div class="form-group">
                    <label>Start-Zeit</label>
                    <input type="time" id="startTime" required>
                </div>
                <div class="form-group">
                    <label>End-Zeit</label>
                    <input type="time" id="endTime" required>
                </div>
                <div class="form-group">
                    <label>Wochentage</label>
                    <select id="weekdays" multiple="multiple" disabled>
                        <option value="mo">Montag</option>
                        <option value="di">Dienstag</option>
                        <option value="mi">Mittwoch</option>
                        <option value="do">Donnerstag</option>
                        <option value="fr">Freitag</option>
                        <option value="sa">Samstag</option>
                        <option value="so">Sonntag</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Is Active</label>
                    <input type="checkbox" id="isActive" checked>
                </div>
                <button type="submit" class="btn btn-primary">Zeitplan speichern</button>
            </form>
        </div>

        <div class="card">
            <h2>Bestehende Zeitpläne</h2>
            <table>
                <thead>
                    <tr>
                        <th>Medien</th>
                        <th>Gerät</th>
                        <th>Start</th>
                        <th>Ende</th>
                        <th>Zeit</th>
                        <th>Wochentage</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="schedulesTable">
                    <!-- Loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadSchedules();

            document.getElementById('scheduleForm').addEventListener('submit', function(e) {
                e.preventDefault();
                // In a real implementation, would send data to API
                alert('Zeitplan wurde gespeichert (Demo-Modus)');
            });
        });

        function loadSchedules() {
            fetch('/api/portal_login.php?schedules=1')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.schedules) {
                        var rows = '';
                        data.schedules.forEach(function(s) {
                            rows += '<tr>';
                            rows += '<td>' + (s.media_id ? 'Medium ' + s.media_id : '—') + '</td>';
                            rows += '<td>' + (s.device_id ? 'Gerät ' + s.device_id : 'Alle') + '</td>';
                            rows += '<td>' + s.start_date + '</td>';
                            rows += '<td>' + s.end_date + '</td>';
                            rows += '<td>' + s.start_time + ' - ' + s.end_time + '</td>';
                            rows += '<td>' + (s.weekdays || '—') + '</td>';
                            rows += '<td><span style="color: ' + (s.is_active ? '#28a745' : '#6c757d') + ';">' + (s.is_active ? 'Aktiv' : 'Inaktiv') + '</span></td>';
                            rows += '</tr>';
                        });
                        if (rows === '') rows = '<tr><td colspan="7">Keine Zeitpläne gefunden</td></tr>';
                        document.getElementById('schedulesTable').innerHTML = rows;
                    }
                });
        }
    </script>
</body>
</html>
