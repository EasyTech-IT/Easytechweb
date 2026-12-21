<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1.0">
    <title>Display Player</title>
    <style>
        /* Minimal, clean styles - no modern CSS hacks */
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: Arial, sans-serif;
            background: #000;
            color: #fff;
            overflow: hidden;
        }
        /* Kiosk touch lock: block selection, pinch zoom, scrolling */
        body {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
            touch-action: none;
        }
        #player-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000;
            opacity: 0;
            -webkit-transition: opacity 1s ease-in-out;
            transition: opacity 1s ease-in-out;
            z-index: 1;
        }
        .slide.active {
            opacity: 1;
            z-index: 2;
        }
        .slide img,
        .slide video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            border: 0;
        }
        .controls {
            position: absolute;
            bottom: 20px;
            width: 100%;
            padding: 0 10px;
            box-sizing: border-box;
        }
        .control-btn {
            background: rgba(0,0,0,0.5);
            color: #fff;
            border: none;
            padding: 8px 16px;
            margin: 0 5px;
            font-size: 14px;
            cursor: pointer;
        }
        .control-btn:hover {
            background: rgba(0,0,0,0.7);
        }
        /* Hidden unlock corner - tap target, top right */
        #unlockCorner {
            position: absolute;
            top: 0;
            right: 0;
            width: 120px;
            height: 120px;
            z-index: 1000;
            background: transparent;
        }
        /* PIN overlay - hidden by default */
        #pinOverlay {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 2000;
            text-align: center;
            padding-top: 20%;
        }
        #pinOverlay h2 { color: #fff; font-size: 22px; }
        #pinInput {
            font-size: 28px;
            letter-spacing: 8px;
            text-align: center;
            width: 200px;
            padding: 10px;
            border: 2px solid #007a33;
            background: #111;
            color: #fff;
        }
        #pinError { color: #dc3545; margin-top: 10px; font-size: 14px; min-height: 18px; }
        .pin-btn {
            display: inline-block;
            background: #007a33;
            color: #fff;
            border: none;
            padding: 12px 24px;
            font-size: 16px;
            margin: 15px 5px 0 5px;
            cursor: pointer;
        }
        .pin-btn.btn-secondary { background: #6c757d; }
    </style>
</head>
<body>
    <div id="player-container"></div>

    <div class="controls">
        <button class="control-btn" id="prevBtn">Vorherige</button>
        <button class="control-btn" id="nextBtn">Nächste</button>
    </div>

    <div id="unlockCorner"></div>

    <div id="pinOverlay">
        <h2>Admin-Zugang</h2>
        <div>
            <input type="password" id="pinInput" maxlength="4" inputmode="numeric" autocomplete="off">
        </div>
        <div id="pinError"></div>
        <div>
            <button type="button" class="pin-btn" id="pinSubmit">Entsperren</button>
            <button type="button" class="pin-btn btn-secondary" id="pinCancel">Abbrechen</button>
        </div>
    </div>

    <script type="text/javascript">
        // ES5 strict only: no fetch, no async/await, no arrow functions,
        // no URLSearchParams, no const/let, no Array.prototype.forEach/map.
        // Compatible with Android 4.4.2 stock browser and old laptops.

        var currentSlideIndex = 0;
        var slides = [];
        var slideMedia = []; // media entries matching the currently rendered slides
        var deviceUid = '';
        var heartbeatTimer = null;
        var batteryLevel = 100;
        var isCharging = 0;
        var advanceTimer = null;

        var ADMIN_PIN = '1234'; // 4-digit PIN for the hidden admin unlock
        var REFRESH_INTERVAL = 5 * 60 * 1000; // reload schedule every 5 min
        var TAP_WINDOW = 3000; // 5 taps must occur within 3 seconds
        var TAP_COUNT_NEEDED = 5;

        // ---------- ES5-safe query string parsing (no URLSearchParams) ----------
        function getQueryParam(name) {
            var search = window.location.search;
            if (search.length > 1) {
                var pairs = search.substring(1).split('&');
                for (var i = 0; i < pairs.length; i++) {
                    var eq = pairs[i].indexOf('=');
                    var key, val;
                    if (eq === -1) {
                        key = pairs[i];
                        val = '';
                    } else {
                        key = pairs[i].substring(0, eq);
                        val = pairs[i].substring(eq + 1);
                    }
                    if (key === name) return val;
                }
            }
            return '';
        }

        // ---------- Kiosk touch lock ----------
        function setupKioskLock() {
            if (document.oncontextmenu) {
                document.oncontextmenu = function() { return false; };
            }
            if (document.ondragstart) {
                document.ondragstart = function() { return false; };
            }
            if (document.onselectstart) {
                document.onselectstart = function() { return false; };
            }

            var self = this;
            if (document.addEventListener) {
                document.addEventListener('contextmenu', function(e) {
                    if (e.preventDefault) e.preventDefault();
                }, false);
                document.addEventListener('gesturestart', function(e) {
                    if (e.preventDefault) e.preventDefault();
                }, false);
                document.addEventListener('touchmove', function(e) {
                    if (e.preventDefault) e.preventDefault();
                }, false);
            }
        }

        // ---------- Hidden admin unlock: 5 quick taps top-right ----------
        var tapTimes = [];

        function setupUnlockCorner() {
            var corner = document.getElementById('unlockCorner');
            if (!corner) return;

            if (corner.addEventListener) {
                corner.addEventListener('click', function() {
                    var now = Date.now();
                    var recent = [];
                    for (var i = 0; i < tapTimes.length; i++) {
                        if (now - tapTimes[i] < TAP_WINDOW) {
                            recent.push(tapTimes[i]);
                        }
                    }
                    recent.push(now);
                    tapTimes = recent;

                    if (tapTimes.length >= TAP_COUNT_NEEDED) {
                        tapTimes = [];
                        showPinOverlay();
                    }
                }, false);
            } else if (corner.attachEvent) {
                corner.attachEvent('onclick', function() {
                    var now = Date.now();
                    var recent = [];
                    for (var i = 0; i < tapTimes.length; i++) {
                        if (now - tapTimes[i] < TAP_WINDOW) {
                            recent.push(tapTimes[i]);
                        }
                    }
                    recent.push(now);
                    tapTimes = recent;

                    if (tapTimes.length >= TAP_COUNT_NEEDED) {
                        tapTimes = [];
                        showPinOverlay();
                    }
                });
            }
        }

        function showPinOverlay() {
            var overlay = document.getElementById('pinOverlay');
            var input = document.getElementById('pinInput');
            document.getElementById('pinError').innerHTML = '';
            if (input) input.value = '';
            overlay.style.display = 'block';
            if (input && input.focus) input.focus();
        }

        function hidePinOverlay() {
            document.getElementById('pinOverlay').style.display = 'none';
        }

        function setupPinButtons() {
            var submit = document.getElementById('pinSubmit');
            var cancel = document.getElementById('pinCancel');
            var input = document.getElementById('pinInput');

            if (!submit || !cancel || !input) return;

            if (submit.addEventListener) {
                submit.addEventListener('click', function() {
                    if (input.value === ADMIN_PIN) {
                        hidePinOverlay();
                        window.location.href = '/portal/index.php';
                    } else {
                        document.getElementById('pinError').innerHTML = 'Falsche PIN.';
                        input.value = '';
                    }
                }, false);
                cancel.addEventListener('click', function() {
                    hidePinOverlay();
                }, false);
                input.addEventListener('keydown', function(e) {
                    if (e.keyCode === 13) {
                        submit.click();
                    }
                }, false);
            } else if (submit.attachEvent) {
                submit.attachEvent('onclick', function() {
                    if (input.value === ADMIN_PIN) {
                        hidePinOverlay();
                        window.location.href = '/portal/index.php';
                    } else {
                        document.getElementById('pinError').innerHTML = 'Falsche PIN.';
                        input.value = '';
                    }
                });
            }
        }

        // ---------- Schedule matching (date / time / weekday) ----------
        function pad2(n) {
            return n < 10 ? '0' + n : '' + n;
        }

        function getCurrentDateStr() {
            var d = new Date();
            return d.getFullYear() + '-' + pad2(d.getMonth() + 1) + '-' + pad2(d.getDate());
        }

        function getCurrentTimeStr() {
            var d = new Date();
            return pad2(d.getHours()) + ':' + pad2(d.getMinutes());
        }

        var WEEKDAY_KEYS = ['so', 'mo', 'di', 'mi', 'do', 'fr', 'sa'];

        function getCurrentWeekdayKey() {
            return WEEKDAY_KEYS[new Date().getDay()];
        }

        function matchesSchedule(m) {
            var currentDate = getCurrentDateStr();
            var currentTime = getCurrentTimeStr();
            var weekdayKey = getCurrentWeekdayKey();

            // Date range (YYYY-MM-DD compares correctly as string)
            if (m.start_date && m.start_date > currentDate) return false;
            if (m.end_date && m.end_date < currentDate) return false;

            // Time range (HH:MM compares correctly as string)
            if (m.start_time && m.start_time > currentTime) return false;
            if (m.end_time && m.end_time < currentTime) return false;

            // Weekdays (comma-separated e.g. "mo,di,mi" or "*" for all)
            if (m.weekdays && m.weekdays !== '*') {
                var days = m.weekdays.split(',');
                var found = false;
                for (var i = 0; i < days.length; i++) {
                    if (days[i] === weekdayKey) { found = true; break; }
                }
                if (!found) return false;
            }
            return true;
        }

        // ---------- XHR helper (with ActiveXObject fallback) ----------
        function createXhr() {
            if (window.XMLHttpRequest) return new XMLHttpRequest();
            if (window.ActiveXObject) {
                try { return new ActiveXObject('Microsoft.XMLHTTP'); } catch (e) {}
            }
            return null;
        }

        function loadSchedule() {
            var xhr = createXhr();
            if (!xhr) return;
            xhr.open('GET', '/api/heartbeat.php?device_uid=' + encodeURIComponent(deviceUid), true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    var response = null;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        response = null;
                    }
                    if (response && response.success && response.media && response.media.length > 0) {
                        if (scheduleChanged(response.media)) {
                            mediaData = response.media;
                            renderSlides(mediaData);
                        }
                    }
                }
            };
            xhr.send();
        }

        function scheduleChanged(newMedia) {
            if (!mediaData || !newMedia || mediaData.length !== newMedia.length) return true;
            for (var i = 0; i < newMedia.length; i++) {
                if (String(mediaData[i].id) !== String(newMedia[i].id)) return true;
            }
            return false;
        }

        // ---------- Rendering ----------
        function renderSlides(mediaList) {
            var container = document.getElementById('player-container');
            container.innerHTML = '';

            slides = [];
            slideMedia = [];
            currentSlideIndex = 0;

            for (var i = 0; i < mediaList.length; i++) {
                var m = mediaList[i];
                if (!matchesSchedule(m)) continue;

                var slide = document.createElement('div');
                slide.className = 'slide';

                if (m.type === 'video') {
                    var video = document.createElement('video');
                    video.setAttribute('src', m.file_path);
                    video.setAttribute('muted', 'muted');
                    video.setAttribute('playsinline', 'playsinline');
                    video.setAttribute('webkit-playsinline', 'webkit-playsinline');
                    video.setAttribute('autoplay', 'autoplay');
                    video.setAttribute('loop', 'loop');
                    slide.appendChild(video);
                } else {
                    var img = document.createElement('img');
                    img.setAttribute('src', m.file_path);
                    img.setAttribute('alt', m.title || '');
                    slide.appendChild(img);
                }
                slides.push(slide);
                slideMedia.push(m);
                container.appendChild(slide);
            }

            if (slides.length > 0) {
                slides[0].className = 'slide active';
            }
        }

        // ---------- Playback ----------
        function stopSlideMedia(index) {
            var slide = slides[index];
            if (!slide) return;
            var nodes = slide.getElementsByTagName('video');
            for (var i = 0; i < nodes.length; i++) {
                try {
                    if (nodes[i].pause) nodes[i].pause();
                } catch (e) {}
            }
        }

        function showSlide(index) {
            if (slides.length === 0) return;
            var prev = slides[currentSlideIndex];
            stopSlideMedia(currentSlideIndex);
            prev.className = 'slide';

            currentSlideIndex = index;
            var next = slides[currentSlideIndex];
            next.className = 'slide active';

            // Show media, advance when it ends (or after its configured duration)
            var nodes = next.getElementsByTagName('video');
            if (nodes.length > 0) {
                var v = nodes[0];
                if (v.onended !== undefined) v.onended = function() { showNextSlide(); };
                try {
                    if (v.pause) v.pause();
                    v.currentTime = 0;
                    if (v.play) v.play();
                } catch (e) {}
                scheduleSlideAdvance();
            } else {
                scheduleSlideAdvance();
            }
        }

        function showNextSlide() {
            if (slides.length === 0) return;
            showSlide((currentSlideIndex + 1) % slides.length);
        }

        function showPrevSlide() {
            if (slides.length === 0) return;
            showSlide((currentSlideIndex - 1 + slides.length) % slides.length);
        }

        function slideDurationMs(index) {
            var d = slideMedia[index] ? parseInt(slideMedia[index].duration_seconds, 10) : 0;
            if (isNaN(d) || d <= 0) return 10000;
            return d * 1000;
        }

        function scheduleSlideAdvance() {
            if (advanceTimer) {
                clearTimeout(advanceTimer);
                advanceTimer = null;
            }
            var nodes = slides[currentSlideIndex].getElementsByTagName('video');
            if (nodes.length > 0) {
                // For videos, advance on 'ended'; keep a safety timeout too
                advanceTimer = setTimeout(showNextSlide, slideDurationMs(currentSlideIndex) + 5000);
            } else {
                // Images advance after their configured duration
                advanceTimer = setTimeout(showNextSlide, slideDurationMs(currentSlideIndex));
            }
        }

        // ---------- Button listeners ----------
        function setupControls() {
            var prevBtn = document.getElementById('prevBtn');
            var nextBtn = document.getElementById('nextBtn');

            if (prevBtn && prevBtn.addEventListener) {
                prevBtn.addEventListener('click', function() { showPrevSlide(); }, false);
            }
            if (nextBtn && nextBtn.addEventListener) {
                nextBtn.addEventListener('click', function() { showNextSlide(); }, false);
            }
        }

        // ---------- Heartbeat (every 60s) ----------
        function readBattery() {
            var batteryObj = null;
            if (navigator.getBattery) {
                try {
                    var p = navigator.getBattery();
                    if (p && p.then) {
                        p.then(function(b) {
                            if (b) {
                                batteryLevel = Math.round(b.level * 100);
                                isCharging = b.charging ? 1 : 0;
                            }
                        }, function() {});
                    } else {
                        batteryObj = p;
                    }
                } catch (e) {}
            }
            if (!batteryObj && navigator.webkitBattery) {
                try {
                    batteryObj = navigator.webkitBattery;
                } catch (e) {}
            }
            if (batteryObj) {
                try {
                    batteryLevel = Math.round(batteryObj.level * 100);
                    isCharging = batteryObj.charging ? 1 : 0;
                } catch (e) {}
            }
        }

        function sendHeartbeat() {
            readBattery();
            var xhr = createXhr();
            if (!xhr) return;
            xhr.open('POST', '/api/heartbeat.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                // Server records last_heartbeat; response ignored
            };
            xhr.send('device_uid=' + encodeURIComponent(deviceUid) +
                     '&battery_level=' + batteryLevel +
                     '&is_charging=' + isCharging);
        }

        // ---------- Init ----------
        function initPlayer() {
            deviceUid = getQueryParam('device_uid');

            setupKioskLock();
            setupUnlockCorner();
            setupPinButtons();
            setupControls();

            loadSchedule();
            sendHeartbeat();

            if (heartbeatTimer) clearInterval(heartbeatTimer);
            heartbeatTimer = setInterval(sendHeartbeat, 60000);
            setInterval(loadSchedule, REFRESH_INTERVAL);
        }

        if (window.addEventListener) {
            window.addEventListener('load', initPlayer, false);
        } else if (window.attachEvent) {
            window.attachEvent('onload', initPlayer);
        }
    </script>
</body>
</html>
