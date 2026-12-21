<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unternehmen verwalten</title>
    <style>
        /* Reuse admin CSS patterns - simplified */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .header { background: #007a33; color: #fff; padding: 20px 30px; }
        .header h1 { margin: 0; font-size: 22px; }
        .main { padding: 30px; }
        .card { background: #fff; border: 1px solid #ddd; margin-bottom: 20px; border-radius: 4px; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border: 1pxccc; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #007a33; color: #fff; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #007a33; color: #fff; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-secondary { background: #6c757d; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Unternehmen verwalten</h1>
    </div>
    <div class="main">
        <h2>Neues Unternehmen anlegen</h2>
        <div class="card">
            <form id="companyForm">
                <div class="form-group">
                    <label>Firmenname</label>
                    <input type="text" id="companyName" required>
                </div>
                <div class="form-group">
                    <label>E-Mail</label>
                    <input type="email" id="companyEmail" required>
                </div>
                <button type="submit" class="btn btn-primary">Speichern</button>
            </form>
        </div>

        <h2 style="margin-top: 40px;">Bestehende Unternehmen</h2>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>E-Mail</th>
                        <th>Status</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody id="companiesTable">
                    <!-- Loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadCompanies();

            document.getElementById('companyForm').addEventListener('submit', function(e) {
                e.preventDefault();
                var name = document.getElementById('companyName').value;
                var email = document.getElementById('companyEmail').value;

                fetch('/api/admin_devices.php?admin=1', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=add_company&company_name=' + name + '&email=' + email
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadCompanies();
                        document.getElementById('companyName').value = '';
                        document.getElementById('companyEmail').value = '';
                    } else {
                        alert('Fehler: ' + (data.error || 'Unbekannter Fehler'));
                    }
                });
            });
        });

        function loadCompanies() {
            fetch('/api/admin_devices.php?admin=1')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        var companies = data.devices.map(function(d) { return { user_id: d.user_id, company_name: d.user_id ? 'Firma ' + d.user_id : 'unassigned' }; });
                        // In a real implementation, we'd query users specifically
                        var rows = '';
                        // Placeholder - would load actual user data
                        if (companies.length === 0) {
                            rows = '<tr><td colspan="4">Keine Unternehmen gefunden</td></tr>';
                        }
                        document.getElementById('companiesTable').innerHTML = rows;
                    }
                });
        }
    </script>
</body>
</html>
