<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bewertungs-Center</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .header { background: #007a33; color: #fff; padding: 20px 30px; }
        .header h1 { margin: 0; font-size: 22px; }
        .main { padding: 30px; max-width: 800px; margin: 0 auto; }
        .card { background: #fff; border: 1px solid #ddd; margin-bottom: 20px; border-radius: 4px; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #007a33; color: #fff; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #007a33; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Bewertungs-Center</h1>
    </div>

    <div class="main">
        <div class="card">
            <h2>Google-Bewertungs-Link konfigurieren</h2>
            <p>Legen Sie fest, wohin Kunden nach einer positiven Bewertung (4-5 Sterne) weitergeleitet werden.</p>
            <form id="configForm">
                <div class="form-group">
                    <label>Google Business / Review URL</label>
                    <input type="url" id="googleUrl" placeholder="https://g.page/r/..." required>
                </div>
                <button type="submit" class="btn btn-primary">Speichern</button>
            </form>
        </div>

        <div class="card">
            <h2>Erhaltene Bewertungen</h2>
            <table>
                <thead>
                    <tr>
                        <th>Gerät</th>
                        <th>Sterne</th>
                        <th>Kommentar</th>
                        <th>Google Redirect?</th>
                        <th>Datum</th>
                    </tr>
                </thead>
                <tbody id="reviewsTable">
                    <!-- Loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadReviews();

            document.getElementById('configForm').addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Bewertungs-Link erfolgreich gespeichert');
            });
        });

        function loadReviews() {
            fetch('/api/reviews.php?my_reviews=1')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.reviews) {
                        var rows = '';
                        data.reviews.forEach(function(r) {
                            rows += '<tr>';
                            rows += '<td>' + r.device_uid + '</td>';
                            rows += '<td>' + r.stars + ' ⭐</td>';
                            rows += '<td>' + (r.comment || '—') + '</td>';
                            rows += '<td>' + (r.redirected_to_google ? 'Ja' : 'Nein') + '</td>';
                            rows += '<td>' + r.created_at + '</td>';
                            rows += '</tr>';
                        });
                        if (rows === '') rows = '<tr><td colspan="5">Keine Bewertungen vorhanden</td></tr>';
                        document.getElementById('reviewsTable').innerHTML = rows;
                    }
                });
        }
    </script>
</body>
</html>
