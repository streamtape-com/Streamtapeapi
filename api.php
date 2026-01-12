<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* CSS Styles */
        .vpn-notice {
            background-color: #fff3cd; /* Light yellow warning background */
            color: #856404;            /* Dark brownish-yellow text */
            border: 1px solid #ffeeba; /* Border color */
            padding: 12px 20px;
            border-radius: 8px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            font-size: 14px;
            display: flex;
            align-items: center;
            max-width: 600px;
            margin: 20px auto;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .vpn-notice i {
            margin-right: 10px;
            font-weight: bold;
            font-style: normal;
        }

        /* Optional: Adding a small pulsing effect to grab attention */
        .vpn-icon {
            display: inline-block;
            width: 10px;
            height: 10px;
            background-color: #856404;
            border-radius: 50%;
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <!-- HTML Structure -->
    <div class="vpn-notice">
        <span class="vpn-icon"></span>
        <p>Please use a <strong>VPN</strong> if the video doesn't play.</p>
    </div>

</body>
</html>
<?php
$url = $_GET["url"] ?? '';

if($url) {
    if(strpos($url,"/e/") !== false){
        $url = str_replace("/e/","/v/",$url);
    }

    $html = @file_get_contents($url);
    if (!$html) {
        die("Could not fetch URL.");
    }

    preg_match("/norobotlink'\\)\\.innerHTML = (.+?);/",$html,$m);
    preg_match("/token=([^&']+)/",$m[1],$t);
    preg_match('/id="ideoooolink"[^>]*>([^<]+)/',$html,$s);

    $final = "https:/".$s[1]."&token=".$t[1]."&dl=1s";
    
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $isMobile = preg_match('/iPhone|Android|Mobile|iPad|iPod|BlackBerry|Windows Phone/', $userAgent);
    
    echo '<!DOCTYPE html>
    <html>
    
    <script src="https://pl28441221.effectivegatecpm.com/76/40/c9/7640c9a771f2af735e00fb1b1052e10a.js"></script>
    <head>
    <title>Streamtape Player</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
    <style>
        body { margin: 0; padding: 0; background: #000; display: flex; justify-content: center; align-items: center; min-height: 100vh; flex-direction: column; font-family: Arial, sans-serif; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none; }
        .container { width: 100%; max-width: 1000px; padding: 20px; text-align: center; }
        .player-wrapper { width: 100%; max-width: 900px; margin: 0 auto 20px; position: relative; border-radius: 10px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .player-switcher { background: #1a1a1a; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; justify-content: center; align-items: center; gap: 20px; }
        .player-switcher h3 { color: #fff; margin: 0; font-size: 16px; }
        .player-btn { background: #2a2a2a; color: #ccc; border: 2px solid #444; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; transition: all 0.3s; }
        .player-btn.active { background: #f0b90b; color: #000; border-color: #f0b90b; }
        .player-hidden { display: none !important; }
        
        /* Disable context menu overlay visual */
        video { width: 100%; height: auto; pointer-events: auto; }
        
        .fake-download-btn { background: #f0b90b; color: #000; border: none; padding: 15px 40px; font-size: 18px; font-weight: bold; border-radius: 8px; cursor: pointer; margin-top: 20px; }
    </style>
    </head>
    <body oncontextmenu="return false;"> <!-- Global Right-Click Disable -->
    
    <div class="container">
        <div class="player-switcher">
            <h3>Switch Player:</h3>
            <button class="player-btn" id="defaultBtn" onclick="switchPlayer(\'default\')">Default Player</button>
            <button class="player-btn" id="plyrBtn" onclick="switchPlayer(\'plyr\')">Plyr Player</button>
        </div>
        
        <!-- Default HTML5 Player with nodownload attribute -->
        <div class="player-wrapper" id="defaultPlayerWrapper">
            <video id="defaultPlayer" controls controlsList="nodownload" oncontextmenu="return false;" playsinline>
                <source src="' . $final . '" type="video/mp4">
            </video>
        </div>
        
        <!-- Plyr Player (Download disabled in JS config) -->
        <div class="player-wrapper player-hidden" id="plyrPlayerWrapper">
            <video id="plyrPlayer" playsinline oncontextmenu="return false;">
                <source src="' . $final . '" type="video/mp4">
            </video>
        </div>
        
        <!-- This is your ad link button -->
        <button class="fake-download-btn" onclick="openAdLink()">⬇️ Download Video</button>
    </div>
    
    <script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>
    <script>
    let currentPlayer = null;
    let savedPlaybackTime = 0;

    // Initialize Plyr WITHOUT the download button in controls
    const plyr = new Plyr("#plyrPlayer", {
        autoplay: false,
        controls: [
            \'play-large\', 
            \'play\', 
            \'progress\', 
            \'current-time\', 
            \'mute\', 
            \'volume\', 
            \'captions\', 
            \'settings\', 
            \'pip\', 
            \'airplay\', 
            \'fullscreen\'
        ],
        // Disable download via settings
        urls: { download: null }
    });

    const defaultVideo = document.getElementById("defaultPlayer");
    const plyrVideo = document.getElementById("plyrPlayer");

    // Block right-click specifically on video tags
    document.querySelectorAll(\'video\').forEach(v => {
        v.addEventListener(\'contextmenu\', e => e.preventDefault());
    });

    function switchPlayer(playerType) {
        if (currentPlayer === playerType) return;

        if (currentPlayer === "default") {
            savedPlaybackTime = defaultVideo.currentTime;
            defaultVideo.pause();
            defaultVideo.muted = true;
        } else if (currentPlayer === "plyr") {
            savedPlaybackTime = plyr.currentTime;
            plyr.pause();
            plyr.muted = true;
        }

        document.getElementById("defaultPlayerWrapper").classList.add("player-hidden");
        document.getElementById("plyrPlayerWrapper").classList.add("player-hidden");
        document.getElementById("defaultBtn").classList.remove("active");
        document.getElementById("plyrBtn").classList.remove("active");

        if (playerType === "default") {
            document.getElementById("defaultPlayerWrapper").classList.remove("player-hidden");
            document.getElementById("defaultBtn").classList.add("active");
            defaultVideo.muted = false;
            defaultVideo.currentTime = savedPlaybackTime;
            setTimeout(() => { defaultVideo.play().catch(e => {}); }, 100);
        } else {
            document.getElementById("plyrPlayerWrapper").classList.remove("player-hidden");
            document.getElementById("plyrBtn").classList.add("active");
            plyr.muted = false;
            plyr.currentTime = savedPlaybackTime;
            setTimeout(() => { plyr.play().catch(e => {}); }, 100);
        }

        currentPlayer = playerType;
    }

    document.addEventListener("DOMContentLoaded", function() {
        const startType = ' . ($isMobile ? '"default"' : '"plyr"') . ';
        currentPlayer = (startType === "default") ? "plyr" : "default"; 
        switchPlayer(startType);
    });

    function openAdLink() {
        defaultVideo.pause();
        plyr.pause();
        window.open("https://otieu.com/4/10430176", "_blank");
    }

    // Disable F12, Ctrl+U, and Ctrl+S to prevent easy inspection/saving
    document.onkeydown = function(e) {
        if (e.ctrlKey && (e.keyCode === 67 || e.keyCode === 86 || e.keyCode === 85 || e.keyCode === 83)) {
            return false;
        }
        if (e.keyCode === 123) {
            return false;
        }
    };
    </script>
    </body>
    </html>';
} else {
    echo "No URL provided.";
}
?>

<script async="async" data-cfasync="false" src="https://pl28441663.effectivegatecpm.com/f80cd7a2e10ca9948db3ae7aba54d753/invoke.js"></script>
<div id="container-f80cd7a2e10ca9948db3ae7aba54d753"></div>
