<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablet Pairing</title>
    <style>
        /* Classic, simple styles - works on old Android too */
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            color: #333;
            text-align: center;
        }
        .pair-code {
            font-size: 80px;
            font-weight: bold;
            letter-spacing: 10px;
            color: #000;
            background: #fff;
            padding: 20px;
            margin: 20px auto;
            border: 4px solid #333;
            width: 100%;
            max-width: 300px;
        }
        .instruction {
            margin: 20px auto;
            max-width: 300px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            background: #007a33;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            margin: 10px;
            cursor: pointer;
        }
        .btn:hover {
            background: #005f2a;
        }
    </style>
</head>
<body>
    <h1>Tablet Pairing</h1>
    <div class="pair-code" id="pairCode">123456</div>
    <div class="instruction">
        Geben Sie den 6-stelligen Code in Ihrem Kundenportal ein, um dieses Tablet zu verbinden.
    </div>
    <button id="pairBtn" class="btn">Pairen</button>

    <script type="text/javascript">
        // ES5 compatible - no modern features needed

        document.addEventListener('DOMContentLoaded', function() {
            // Generate new code when page loads
            generateCode();
            initPairing();
        });

        function initPairing() {
            var btn = document.getElementById('pairBtn');
            if (btn) {
                btn.onclick = function() { submitPair(); };
            }
        }

        function generateCode() {
            var code = '';
            for (var i = 0; i < 6; i++) {
                code += Math.floor(Math.random() * 10);
            }
            document.getElementById('pairCode').innerText = code;
        }

        // Simple form submission for pairing
        function submitPair() {
            var code = document.getElementById('pairCode').innerText;
            var xhr = new XMLHttpRequest();
            xhr.open('POST', '/api/pairing.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        window.location.href = '/display/' + response.device_uid;
                    } else {
                        alert('Ungültiger Code. Bitte erneut versuchen.');
                        generateCode();
                    }
                }
            };
            xhr.send('pair_code=' + code);
        }

    </script>

    <!-- Hidden field for device UID will be set by server -->
    <input type="hidden" id="deviceUid" value="">
</body>
</html>
