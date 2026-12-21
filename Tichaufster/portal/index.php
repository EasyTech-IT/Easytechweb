<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyTech Kundenportal</title>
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
        .btn-secondary { background: #6c757d; color: #fff; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; display: none; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>EasyTech Kundenportal</h1>
    </div>

    <div class="main">
        <!-- Login/Register Section -->
        <div class="card" id="authCard">
            <h2>Willkommen zurück</h2>

            <div class="alert" id="loginAlert"></div>

            <form id="loginForm">
                <div class="form-group">
                    <label>E-Mail</label>
                    <input type="email" id="loginEmail" required>
                </div>
                <div class="form-group">
                    <label>Passwort</label>
                    <input type="password" id="loginPassword" required>
                </div>
                <button type="submit" class="btn btn-primary">Einloggen</button>
            </form>

            <p style="margin-top: 20px; font-size: 14px; color: #666;">
                Noch kein Konto? <a href="javascript:void(0)" onclick="showRegister()">Jetzt registrieren</a>
            </p>
        </div>

        <!-- Register Section (hidden by default) -->
        <div class="card" id="registerCard" style="display: none;">
            <h2>Neue Registrierung</h2>

            <div class="alert" id="registerAlert"></div>

            <form id="registerForm">
                <div class="form-group">
                    <label>Firmenname</label>
                    <input type="text" id="regCompany" required>
                </div>
                <div class="form-group">
                    <label>E-Mail</label>
                    <input type="email" id="regEmail" required>
                </div>
                <div class="form-group">
                    <label>Passwort</label>
                    <input type="password" id="regPassword" required>
                </div>
                <button type="submit" class="btn btn-primary">Registrieren</button>
            </form>

            <p style="margin-top: 20px; font-size: 14px; color: #666;">
                Bereits ein Konto? <a href="javascript:void(0)" onclick="showLogin()">Einloggen</a>
            </p>
        </div>

        <!-- Dashboard (shown after login) -->
        <div class="card" id="dashboardCard" style="display: none;">
            <h2>Dashboard</h2>

            <p style="color: #666; margin-bottom: 20px;">
                Willkommen, <span id="userName"></span>!
            </p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card">
                    <h3>Meine Geräte</h3>
                    <p>Verwaltung aller Tablets</p>
                    <a href="/portal/devices.php" class="btn btn-primary">Zur Geräte-Verwaltung</a>
                </div>
                <div class="card">
                    <h3>Medien hochladen</h3>
                    <p>Bilder und Videos hinzufügen</p>
                    <a href="/portal/media.php" class="btn btn-primary">Medien verwalten</a>
                </div>
                <div class="card">
                    <h3>Zeitpläne</h3>
                    <p>Anzeige-Zeitpläne festlegen</p>
                    <a href="/portal/schedules.php" class="btn btn-primary">Zeitplan-Editor</a>
                </div>
                <div class="card">
                    <h3>Bewertungen</h3>
                    <p>Google-Bewertungs-Link konfigurieren</p>
                    <a href="/portal/reviews.php" class="btn btn-primary">Bewertungs-Center</a>
                </div>
            </div>

            <div class="card">
                <h2>Benachrichtigungen</h2>
                <p>Sie erhalten Warnungen, wenn ein Tablet unter 15% Akku fällt, offline geht oder ein Diebstahl-Alarm auslöst.</p>
                <p><small>E-Mail-Versand wird vorbereitet</small></p>
            </div>

            <div class="card">
                <h2>Diebstahlschutz-Einstellungen</h2>
                <p>Schalten Sie den Diebstahlschutz pro Gerät ein/aus und legen Sie einen 4-stelligen PIN fest.</p>
                <p><small>Konfiguration in den Geräteeinstellungen</small></p>
            </div>

            <button id="logoutBtn" class="btn btn-secondary" style="width: 100%; margin-top: 20px;">
                Abmelden
            </button>
        </div>
    </div>

    <script>
        // Check auth status on load
        document.addEventListener('DOMContentLoaded', function() {
            // Check if already logged in
            var userId = '<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0; ?>';

            if (userId) {
                showDashboard(userId);
            } else {
                showLogin();
            }

            // Login form
            document.getElementById('loginForm').addEventListener('submit', function(e) {
                e.preventDefault();
                var email = document.getElementById('loginEmail').value;
                var password = document.getElementById('loginPassword').value;

                fetch('/api/portal_login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'email=' + email + '&password=' + password + '&login=1'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showDashboard(data.user_id || 0);
                    } else {
                        showAlert('loginAlert', data.error || 'Login fehlgeschlagen', 'error');
                    }
                });
            });

            // Register form
            document.getElementById('registerForm').addEventListener('submit', function(e) {
                e.preventDefault();
                var company = document.getElementById('regCompany').value;
                var email = document.getElementById('regEmail').value;
                var password = document.getElementById('regPassword').value;

                fetch('/api/portal_login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'email=' + email + '&password=' + password + '&register=1&company_name=' + company
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showDashboard(data.user_id || 0);
                    } else {
                        showAlert('registerAlert', data.error || 'Registrierung fehlgeschlagen', 'error');
                    }
                });
            });
        });

        function showLogin() {
            document.getElementById('authCard').innerHTML = document.getElementById('authCard').querySelector('form').outerHTML;
            document.getElementById('loginCard').style.display = 'block';
            document.getElementById('registerCard').style.display = 'none';
        }

        function showRegister() {
            document.getElementById('authCard').innerHTML = document.getElementById('authCard').querySelector('form').outerHTML;
            document.getElementById('loginCard').style.display = 'none';
            document.getElementById('registerCard').style.display = 'block';
        }

        function showDashboard(userId) {
            document.getElementById('authCard').style.display = 'none';
            document.getElementById('dashboardCard').style.display = 'block';
            document.getElementById('userName').innerText = '<?php echo isset($_SESSION['company_name']) ? $_SESSION['company_name'] : 'Kunde'; ?>';
        }

        function showAlert(id, message, type) {
            var alert = document.getElementById(id);
            alert.removeAttribute('style');
            alert.querySelector('p').innerText = message;
            alert.style.display = 'block';
            setTimeout(function() { alert.style.display = 'none'; }, 5000);
        }

        // Logout
        document.getElementById('logoutBtn').addEventListener('click', function() {
            fetch('/api/portal_login.php?logout=1')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showLogin();
                }
            });
        });
    </script>
</body>
</html>
