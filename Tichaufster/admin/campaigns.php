<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anzeigenkampagnen-Verwaltung</title>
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
        .badge-active { background: #28a745; color: white; }
        .badge-inactive { background: #6c757d; color: white; }
        .alert-success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 10px; margin: 10px 0; border-radius: 4px; display: none; }
        .alert-error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 10px; margin: 10px 0; border-radius: 4px; display: none; }
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; justify-content: center; align-items: center; }
        .modal { background: #fff; padding: 30px; border-radius: 8px; width: 90%; max-width: 500px; }
        .close { color: #666; float: right; font-size: 24px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Anzeigenkampagnen-Verwaltung</h1>
    </div>
    <div class="main">
        <div class="card">
            <h2>Neue Kampagne erstellen</h2>
            <form id="createCampaignForm">
                <div class="form-group">
                    <label>Titel</label>
                    <input type="text" id="campaignTitle" required>
                </div>
                <div class="form-group">
                    <label>Dateityp</label>
                    <select id="campaignType" required>
                        <option value="image">Bild</option>
                        <option value="video">Video</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Dateipfad</label>
                    <input type="text" id="campaignFilePath" required>
                </div>
                <div class="form-group">
                    <label>Startdatum</label>
                    <input type="date" id="campaignStartDate" required>
                </div>
                <div class="form-group">
                    <label>Enddatum</label>
                    <input type="date" id="campaignEndDate" required>
                </div>
                <div class="form-group">
                    <label>Dauer pro Slide (Sekunden)</label>
                    <input type="number" id="campaignDuration" value="10" min="1" required>
                </div>
                <div class="form-group">
                    <label>Intervall (alle N Slides)</label>
                    <input type="number" id="campaignInterval" value="3" min="1" required>
                </div>
                <div class="form-group">
                    <label>Nur bestimmte User</label>
                    <input type="text" id="campaignTargetUsers" placeholder="Kommagetrennte User-IDs">
                </div>
                <div class="form-group">
                    <label>Aktiv</label>
                    <input type="checkbox" id="campaignActive" checked>
                </div>
                <button type="submit" class="btn btn-primary">Kampagne erstellen</button>
            </form>
            <div id="createCampaignAlert" class="alert-success"></div>
        </div>

        <div class="card">
            <h2>Alle Kampagnen</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titel</th>
                        <th>Type</th>
                        <th>Datei</th>
                        <th>Start</th>
                        <th>Ende</th>
                        <th>Dauer</th>
                        <th>Intervall</th>
                        <th>Target Users</th>
                        <th>Status</th>
                        <th>Aktion</th>
                    </tr>
                </thead>
                <tbody id="campaignsTable">
                    <!-- Loaded via AJAX -->
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Kampagne bearbeiten</h2>
            <form id="updateCampaignForm" style="display:none;">
                <input type="hidden" id="updateCampaignId">
                <div class="form-group">
                    <label>Titel</label>
                    <input type="text" id="updateCampaignTitle" required>
                </div>
                <div class="form-group">
                    <label>Dateityp</label>
                    <select id="updateCampaignType" required>
                        <option value="image">Bild</option>
                        <option value="video">Video</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Dateipfad</label>
                    <input type="text" id="updateCampaignFilePath" required>
                </div>
                <div class="form-group">
                    <label>Startdatum</label>
                    <input type="date" id="updateCampaignStartDate" required>
                </div>
                <div class="form-group">
                    <label>Enddatum</label>
                    <input type="date" id="updateCampaignEndDate" required>
                </div>
                <div class="form-group">
                    <label>Dauer pro Slide (Sekunden)</label>
                    <input type="number" id="updateCampaignDuration" min="1" required>
                </div>
                <div class="form-group">
                    <label>Intervall (alle N Slides)</label>
                    <input type="number" id="updateCampaignInterval" min="1" required>
                </div>
                <div class="form-group">
                    <label>Nur bestimmte User</label>
                    <input type="text" id="updateCampaignTargetUsers" placeholder="Kommagetrennte User-IDs">
                </div>
                <div class="form-group">
                    <label>Aktiv</label>
                    <input type="checkbox" id="updateCampaignActive" checked>
                </div>
                <button type="submit" class="btn btn-primary">Speichern</button>
                <button type="button" class="btn btn-danger" onclick="cancelUpdate()">Abbrechen</button>
            </form>
            <div id="updateCampaignAlert" class="alert-success"></div>
        </div>
    </div>

    <div class="overlay" id="deleteOverlay">
        <div class="modal">
            <span class="close" onclick="hideDeleteOverlay()">&times;</span>
            <h3>Kampagne löschen</h3>
            <p>Möchten Sie diese Kampagne wirklich löschen?</p>
            <button class="btn btn-danger" onclick="confirmDelete()">Ja, löschen</button>
            <button class="btn btn-secondary" onclick="hideDeleteOverlay()">Nein</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadCampaigns();

            document.getElementById('createCampaignForm').addEventListener('submit', function(e) {
                e.preventDefault();
                createCampaign();
            });

            document.getElementById('updateCampaignForm').addEventListener('submit', function(e) {
                e.preventDefault();
                updateCampaign();
            });

            function loadCampaigns() {
                fetch('/api/ads_campaigns.php?admin=1')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            var rows = '';
                            data.campaigns.forEach(function(c) {
                                var status = c.is_active ? 'aktiv' : 'inaktiv';
                                var statusClass = c.is_active ? 'badge-active' : 'badge-inactive';
                                var targetUsers = c.target_user_ids && c.target_user_ids !== ''
                                    ? c.target_user_ids.split(',').length + ' User'
                                    : 'Alle';
                                rows += '<tr>';
                                rows += '<td>' + c.id + '</td>';
                                rows += '<td>' + c.title + '</td>';
                                rows += '<td>' + c.type + '</td>';
                                rows += '<td>' + c.file_path + '</td>';
                                rows += '<td>' + c.start_date + '</td>';
                                rows += '<td>' + c.end_date + '</td>';
                                rows += '<td>' + c.duration_seconds + '</td>';
                                rows += '<td>' + c.frequency_every_n_slides + '</td>';
                                rows += '<td>' + targetUsers + '</td>';
                                rows += '<td><span class="badge ' + statusClass + '">' + status + '</span></td>';
                                rows += '<td>';
                                rows += '<a href="javascript:void(0)" class="btn btn-small btn-info" onclick="editCampaign(' + c.id + ')">Bearbeiten</a> ';
                                rows += '<a href="javascript:void(0)" class="btn btn-small btn-danger" onclick="deleteCampaign(' + c.id + ')">Löschen</a>';
                                rows += '</td>';
                                rows += '</tr>';
                            });
                            if (rows === '') rows = '<tr><td colspan="11">Keine Kampagnen gefunden</td></tr>';
                            document.getElementById('campaignsTable').innerHTML = rows;
                        }
                    });
            }

            function createCampaign() {
                var form = document.getElementById('createCampaignForm');
                var formData = {
                    title: form.campaignTitle.value,
                    file_path: form.campaignFilePath.value,
                    type: form.campaignType.value,
                    start_date: form.campaignStartDate.value,
                    end_date: form.campaignEndDate.value,
                    frequency_every_n_slides: form.campaignInterval.value,
                    duration_seconds: form.campaignDuration.value,
                    target_user_ids: form.campaignTargetUsers.value || null,
                    is_active: form.campaignActive.checked ? 1 : 0,
                    csrf_token: getCSRFToken()
                };

                fetch('/api/ads_campaigns.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: Object.entries(formData).map(function([k, v]) { return encodeURIComponent(k) + '=' + encodeURIComponent(v); }).join('&')
                })
                .then(response => response.json())
                .then(data => {
                    showAlert('createCampaignAlert', data.success ? 'success' : 'error', data.error || (data.success ? 'Kampagne erstellt' : ''));
                    if (data.success) loadCampaigns();
                    form.reset();
                });
            }

            function editCampaign(campaignId) {
                fetch('/api/ads_campaigns.php?admin=1&id=' + campaignId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.campaign) {
                            var c = data.campaign;
                            document.getElementById('updateCampaignId').value = c.id;
                            document.getElementById('updateCampaignTitle').value = c.title;
                            document.getElementById('updateCampaignType').value = c.type;
                            document.getElementById('updateCampaignFilePath').value = c.file_path;
                            document.getElementById('updateCampaignStartDate').value = c.start_date;
                            document.getElementById('updateCampaignEndDate').value = c.end_date;
                            document.getElementById('updateCampaignDuration').value = c.duration_seconds;
                            document.getElementById('updateCampaignInterval').value = c.frequency_every_n_slides;
                            document.getElementById('updateCampaignTargetUsers').value = c.target_user_ids || '';
                            document.getElementById('updateCampaignActive').checked = c.is_active === 1;
                            document.getElementById('createCampaignForm').style.display = 'none';
                            document.getElementById('updateCampaignForm').style.display = 'block';
                        }
                    });
            }

            function updateCampaign() {
                var form = document.getElementById('updateCampaignForm');
                var formData = {
                    title: form.updateCampaignTitle.value,
                    file_path: form.updateCampaignFilePath.value,
                    type: form.updateCampaignType.value,
                    start_date: form.updateCampaignStartDate.value,
                    end_date: form.updateCampaignEndDate.value,
                    frequency_every_n_slides: form.updateCampaignInterval.value,
                    duration_seconds: form.updateCampaignDuration.value,
                    target_user_ids: form.updateCampaignTargetUsers.value || null,
                    is_active: form.updateCampaignActive.checked ? 1 : 0,
                    campaign_id: form.updateCampaignId.value,
                    csrf_token: getCSRFToken()
                };

                fetch('/api/ads_campaigns.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: Object.entries(formData).map(function([k, v]) { return encodeURIComponent(k) + '=' + encodeURIComponent(v); }).join('&')
                })
                .then(response => response.json())
                .then(data => {
                    showAlert('updateCampaignAlert', data.success ? 'success' : 'error', data.error || (data.success ? 'Kampagne aktualisiert' : ''));
                    if (data.success) loadCampaigns();
                    cancelUpdate();
                });
            }

            function cancelUpdate() {
                document.getElementById('createCampaignForm').style.display = 'block';
                document.getElementById('updateCampaignForm').style.display = 'none';
                document.getElementById('updateCampaignForm').reset();
            }

            function deleteCampaign(campaignId) {
                document.getElementById('deleteOverlay').style.display = 'flex';
                window.deleteCampaignId = campaignId;
            }

            function confirmDelete() {
                var formData = {
                    delete_campaign: '1',
                    campaign_id: window.deleteCampaignId,
                    csrf_token: getCSRFToken()
                };

                fetch('/api/ads_campaigns.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: Object.entries(formData).map(function([k, v]) { return encodeURIComponent(k) + '=' + encodeURIComponent(v); }).join('&')
                })
                .then(response => response.json())
                .then(data => {
                    hideDeleteOverlay();
                    showAlert('createCampaignAlert', data.success ? 'success' : 'error', data.error || (data.success ? 'Kampagne gelöscht' : ''));
                    if (data.success) loadCampaigns();
                });
            }

            function hideDeleteOverlay() {
                document.getElementById('deleteOverlay').style.display = 'none';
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
