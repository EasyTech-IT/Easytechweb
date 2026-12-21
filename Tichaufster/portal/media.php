<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medien verwalten</title>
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
        .btn-secondary { background: #6c757d; color: #fff; }
        .upload-area { border: 2dashed #ccc; padding: 20px; text-align: center; margin: 20px 0; border-radius: 4px; }
        .upload-area:hover { border-color: #007a33; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Medien verwalten</h1>
    </div>

    <div class="main">
        <div class="card">
            <h2>Medien hochladen</h2>
            <div class="upload-area" id="uploadArea">
                <p>Dateien hierher ziehen oder <br><button class="btn btn-secondary">Durchsuchen</button></p>
                <input type="file" id="fileInput" multiple accept="image/*,video/mp4">
            </div>

            <div id="uploadForm">
                <form enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Titel</label>
                        <input type="text" id="mediaTitle" placeholder="Medientitel">
                    </div>
                    <div class="form-group">
                        <label>Typ</label>
                        <select id="mediaType">
                            <option value="image">Bild</option>
                            <option value="video">Video</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Anzeigedauer (Sekunden)</label>
                        <input type="number" id="durationSeconds" value="10">
                    </div>
                    <input type="hidden" name="is_ad" value="0">
                    <div class="form-group">
                        <label>Ist Werbung</label>
                        <label style="margin-left: 10px;"><input type="checkbox" name="is_ad"> Ja</label>
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Hochladen</button>
                </form>
            </div>
        </div>

        <div class="card">
            <h2>Verfügbare Medien</h2>
            <table>
                <thead>
                    <tr>
                        <th>Titel</th>
                        <th>Typ</th>
                        <th>Dauer</th>
                        <th>Werbung</th>
                        <th>Aktion</th>
                    </tr>
                </thead>
                <tbody id="mediaTable">
                    <!-- Loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadMedia();

            // Handle file selection
            document.getElementById('fileInput').addEventListener('change', function(e) {
                var files = e.target.files;
                if (files.length > 0) {
                    document.getElementById('uploadForm').style.display = 'block';
                    document.getElementById('uploadForm').setAttribute('data-file-name', files[0].name);
                }
            });

            // Handle form submission
            document.querySelector('#uploadForm form').addEventListener('submit', function(e) {
                e.preventDefault();
                var fileName = document.getElementById('uploadForm').getAttribute('data-file-name');
                if (!fileName) return;

                var formData = new FormData();
                formData.append('media_file', document.getElementById('fileInput').files[0]);
                formData.append('media_title', document.getElementById('mediaTitle').value);
                formData.append('media_type', document.getElementById('mediaType').value);
                formData.append('duration_seconds', document.getElementById('durationSeconds').value);
                formData.append('is_ad', document.querySelector('input[name="is_ad"]').checked ? 1 : 0);

                fetch('/api/portal_login.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Medien erfolgreich hochgeladen');
                        loadMedia();
                        document.getElementById('uploadForm').style.display = 'none';
                        document.getElementById('fileInput').value = '';
                    } else {
                        alert('Fehler: ' + (data.error || 'Upload fehlgeschlagen'));
                    }
                });
            });
        });

        function loadMedia() {
            fetch('/api/portal_login.php?media=1')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.media) {
                        var rows = '';
                        data.media.forEach(function(m) {
                            rows += '<tr>';
                            rows += '<td>' + (m.title || 'Ohne Titel') + '</td>';
                            rows += '<td>' + m.type + '</td>';
                            rows += '<td>' + (m.duration_seconds || 10) + 's</td>';
                            rows += '<td>' + (m.is_ad ? 'Ja' : 'Nein') + '</td>';
                            rows += '<td><a href="javascript:void(0)" class="btn btn-small btn-secondary">Details</a></td>';
                            rows += '</tr>';
                        });
                        if (rows === '') rows = '<tr><td colspan="5">Keine Medien gefunden</td></tr>';
                        document.getElementById('mediaTable').innerHTML = rows;
                    }
                });
        }
    </script>
</body>
</html>
