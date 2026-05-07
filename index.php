<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>GTA 6 Live-Pulse Engine | PULSE-SEC V7</title>
    
    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <!-- Leaflet.js -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- GSAP for advanced animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #000000;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Cinematic Background with Particles */
        .cinematic-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 30%, #0a0a0a 0%, #000000 100%);
            z-index: -2;
        }

        .particle-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.4;
            pointer-events: none;
        }

        .grid-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                repeating-linear-gradient(0deg, rgba(255,94,0,0.02) 0px, rgba(255,94,0,0.02) 1px, transparent 1px, transparent 40px),
                repeating-linear-gradient(90deg, rgba(255,94,0,0.02) 0px, rgba(255,94,0,0.02) 1px, transparent 1px, transparent 40px);
            z-index: -1;
            pointer-events: none;
        }

        /* Main Container */
        .main-container {
            min-height: 100vh;
            padding: 1.5rem 2rem;
            position: relative;
            z-index: 1;
        }

        /* Header */
        .game-header h1 {
            font-family: 'Bebas Neue', cursive;
            font-size: 4rem;
            letter-spacing: 5px;
            background: linear-gradient(135deg, #ff5e00, #ff2a00, #ff5e00, #ff8c42);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: gradientShift 3s ease infinite, pulseGlow 2s ease-in-out infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes pulseGlow {
            0%, 100% { text-shadow: 0 0 20px rgba(255, 94, 0, 0.3); }
            50% { text-shadow: 0 0 60px rgba(255, 94, 0, 0.8); }
        }

        /* Map Container Premium */
        .map-container {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            border: 2px solid rgba(255, 94, 0, 0.5);
            box-shadow: 0 0 30px rgba(255, 94, 0, 0.2), inset 0 0 20px rgba(0,0,0,0.5);
            transition: all 0.3s ease;
        }

        .map-container:hover {
            border-color: #ff5e00;
            box-shadow: 0 0 50px rgba(255, 94, 0, 0.4);
        }

        #gtaMap {
            height: 450px;
            width: 100%;
            background: #1a1a2a;
            filter: brightness(0.85) contrast(1.15) saturate(1.2);
        }

        /* Custom Map Controls */
        .map-stats {
            position: absolute;
            bottom: 15px;
            left: 15px;
            z-index: 1000;
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(12px);
            padding: 8px 15px;
            border-radius: 12px;
            border-left: 3px solid #ff5e00;
            font-size: 0.7rem;
            font-family: monospace;
        }

        /* Pulse Marker Animation */
        .pulse-marker-animation {
            background: #ff0000;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(255, 0, 0, 0.8);
            animation: pulseRing 1.5s infinite;
        }

        @keyframes pulseRing {
            0% { box-shadow: 0 0 0 0 rgba(255, 0, 0, 0.8); transform: scale(1); }
            70% { box-shadow: 0 0 0 25px rgba(255, 0, 0, 0); transform: scale(1.5); }
            100% { box-shadow: 0 0 0 0 rgba(255, 0, 0, 0); transform: scale(1); }
        }

        /* Scanning Effect */
        .scanning-overlay {
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 94, 0, 0.5), rgba(255, 94, 0, 0.2), transparent);
            z-index: 100;
            pointer-events: none;
        }

        .scanning-overlay.active {
            animation: scanAdvanced 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes scanAdvanced {
            0% { left: -100%; opacity: 0; }
            20% { opacity: 1; }
            100% { left: 100%; opacity: 0; }
        }

        /* iPhone 15 Pro Max - Hyper Realistic */
        .iphone-container {
            perspective: 1000px;
        }

        .iphone-frame {
            position: relative;
            background: linear-gradient(145deg, #3a3a3a, #1a1a1a);
            border-radius: 60px;
            padding: 14px;
            box-shadow: 0 40px 60px rgba(0,0,0,0.6), inset 0 1px 2px rgba(255,255,255,0.15), 0 0 0 8px #2a2a2a;
            transition: transform 0.3s ease;
        }

        .iphone-frame:hover {
            transform: translateY(-5px) rotateX(2deg);
        }

        .iphone-dynamic-island {
            position: absolute;
            top: 22px;
            left: 50%;
            transform: translateX(-50%);
            width: 110px;
            height: 34px;
            background: #000;
            border-radius: 28px;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .dynamic-island-content {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .green-dot {
            width: 8px;
            height: 8px;
            background: #34c759;
            border-radius: 50%;
            box-shadow: 0 0 5px #34c759;
            animation: blink 2s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .iphone-buttons {
            position: absolute;
            right: -3px;
            top: 100px;
            width: 3px;
            height: 30px;
            background: #4a4a4a;
            border-radius: 2px;
        }

        .iphone-buttons.volume-up { top: 100px; }
        .iphone-buttons.volume-down { top: 140px; }
        .iphone-buttons.power { top: 180px; height: 35px; }

        .iphone-screen {
            background: #000;
            border-radius: 48px;
            overflow-y: auto;
            height: 620px;
            position: relative;
            scroll-behavior: smooth;
        }

        .iphone-screen::-webkit-scrollbar {
            width: 0;
        }

        /* iOS Status Bar */
        .ios-status-bar {
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(20px);
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
            position: sticky;
            top: 0;
            z-index: 15;
        }

        /* Twitter/X Notification */
        .twitter-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #1d1d1f;
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 12px 16px;
            min-width: 320px;
            border-left: 4px solid #1da1f2;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            transform: translateX(400px);
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            z-index: 2000;
        }

        .twitter-notification.show {
            transform: translateX(0);
        }

        /* Tweet Cards - iOS Style */
        .tweet-card {
            background: #1c1c1e;
            border-radius: 20px;
            padding: 14px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(30px) scale(0.95);
            border: 0.5px solid rgba(255,255,255,0.1);
        }

        .tweet-card.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .tweet-card:active {
            transform: scale(0.98);
        }

        .tweet-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #ff5e00, #ff2a00);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
        }

        /* Threat Level Rings */
        .threat-ring {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            position: relative;
        }

        .btn-pulse {
            background: linear-gradient(135deg, #ff5e00, #cc4a00);
            border: none;
            font-family: 'Bebas Neue', cursive;
            font-size: 1.6rem;
            letter-spacing: 3px;
            padding: 16px 30px;
            border-radius: 16px;
            transition: all 0.3s ease;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .btn-pulse::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-pulse:active::before {
            width: 300px;
            height: 300px;
        }

        .action-input {
            background: rgba(20,20,25,0.9);
            border: 2px solid rgba(255,94,0,0.3);
            border-radius: 16px;
            padding: 16px;
            color: white;
            font-family: 'Inter', monospace;
            resize: none;
            transition: all 0.3s ease;
        }

        .action-input:focus {
            border-color: #ff5e00;
            box-shadow: 0 0 25px rgba(255,94,0,0.3);
            outline: none;
        }

        .breaking-ticker {
            background: linear-gradient(90deg, #8b0000, #ff0000, #ff4444, #ff0000, #8b0000);
            background-size: 200% 100%;
            animation: gradientMove 2s linear infinite;
            padding: 14px 20px;
            border-radius: 14px;
            font-family: 'Bebas Neue', cursive;
            font-size: 1.3rem;
            letter-spacing: 2px;
            overflow: hidden;
            position: relative;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        @keyframes gradientMove {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        .ticker-text {
            display: inline-block;
            animation: scrollText 18s linear infinite;
            white-space: nowrap;
        }

        @keyframes scrollText {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        .stat-card {
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            border: 1px solid rgba(255,94,0,0.3);
        }

        @media (max-width: 992px) {
            .main-container { padding: 1rem; }
            .game-header h1 { font-size: 2.2rem; }
            .iphone-screen { height: 500px; }
            #gtaMap { height: 350px; }
        }
    </style>
</head>
<body>
<div class="cinematic-bg"></div>
<canvas id="particleCanvas" class="particle-canvas"></canvas>
<div class="grid-overlay"></div>

<!-- Twitter/X Notification -->
<div id="twitterNotif" class="twitter-notification">
    <div class="d-flex align-items-center gap-3">
        <i class="fab fa-twitter text-primary fs-4"></i>
        <div class="flex-grow-1">
            <strong class="text-white">X (Twitter)</strong>
            <p class="mb-0 small text-muted" id="notifText">New pulse alert!</p>
        </div>
        <i class="fas fa-bell text-warning"></i>
    </div>
</div>

<!-- Professional Watermark - SYSTEM DEVELOPED BY BILAL BENADJA | PULSE-SEC V7 -->
<div style="position: fixed; bottom: 15px; left: 15px; z-index: 9999; 
            background: rgba(0,0,0,0.75); backdrop-filter: blur(10px); 
            padding: 8px 18px; border-radius: 30px; 
            border-left: 4px solid #ff5e00;
            font-family: 'Inter', monospace; font-size: 0.75rem; 
            letter-spacing: 0.5px; pointer-events: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);">
    <i class="fas fa-code" style="color: #ff5e00; margin-right: 8px; font-size: 0.8rem;"></i>
    <span style="color: #ffffff; font-weight: 400;">SYSTEM DEVELOPED BY</span>
    <strong style="color: #ff5e00; margin: 0 6px; font-weight: 700;">BILAL BENADJA</strong>
    <span style="color: #666666;">|</span>
    <span style="color: #ff5e00; margin-left: 6px; font-weight: 500;">PULSE-SEC V7</span>
</div>

<div class="main-container">
    <div class="game-header text-center mb-4">
        <h1><i class="fas fa-skull"></i> GTA 6 LIVE-PULSE <i class="fas fa-broadcast-tower"></i></h1>
        <p class="subtitle text-uppercase" style="letter-spacing: 4px; color: #ff5e00;">PULSE-SEC • NEXT-GEN THREAT INTELLIGENCE</p>
    </div>

    <!-- Breaking News Ticker -->
    <div class="breaking-ticker mb-4" id="breakingTicker">
        <div class="ticker-text" id="breakingNewsText">
            ⚠️ PULSE-SEC STANDBY — AWAITING PLAYER ACTION ⚠️
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Premium Map -->
        <div class="col-lg-7">
            <div class="map-container mb-3" id="mapContainer">
                <div id="gtaMap"></div>
                <div id="scanOverlay" class="scanning-overlay"></div>
                <div class="map-stats">
                    <i class="fas fa-satellite-dish text-warning"></i> LIVE TRACKING • LOS SANTOS
                </div>
            </div>

            <!-- Threat & Damage Stats -->
            <div class="row g-3 mb-3" id="statsPanel" style="display: none;">
                <div class="col-4">
                    <div class="stat-card">
                        <i class="fas fa-skull-crossbones text-danger"></i>
                        <small class="d-block text-muted">CASUALTIES</small>
                        <strong class="fs-4 text-white" id="casualtiesStat">0</strong>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-card">
                        <i class="fas fa-dollar-sign text-warning"></i>
                        <small class="d-block text-muted">DAMAGES</small>
                        <strong class="fs-6 text-white" id="damageStat">$0</strong>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-card" id="riskStat">
                        <i class="fas fa-shield-alt text-warning"></i>
                        <small class="d-block text-muted">RISK LEVEL</small>
                        <strong class="fs-4 text-white" id="riskLevelDisplay">0</strong>
                    </div>
                </div>
            </div>

            <!-- Player Action Input -->
            <div class="card bg-transparent border-0">
                <textarea id="playerAction" rows="3" class="action-input" 
                          placeholder="Describe player action...&#10;&#10;Example: 'Player hijacked a military helicopter and bombed the central bank in Downtown Los Santos causing massive civilian casualties'"></textarea>
                <button id="triggerPulse" class="btn-pulse mt-3">
                    <i class="fas fa-radar"></i> GENERATE PULSE
                </button>
            </div>
        </div>

        <!-- Right Column: Hyper-Realistic iPhone -->
        <div class="col-lg-5 iphone-container">
            <div class="iphone-frame">
                <div class="iphone-dynamic-island">
                    <div class="dynamic-island-content">
                        <div class="green-dot"></div>
                        <span style="font-size: 12px; color: white;">PULSE-SEC</span>
                    </div>
                </div>
                <div class="iphone-buttons volume-up"></div>
                <div class="iphone-buttons volume-down"></div>
                <div class="iphone-buttons power"></div>
                
                <div class="iphone-screen" id="iphoneScreen">
                    <div class="ios-status-bar">
                        <span>9:41</span>
                        <span><i class="fas fa-signal"></i> <i class="fas fa-battery-full"></i></span>
                    </div>
                    
                    <div style="padding: 0 12px;">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-secondary">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fab fa-twitter text-primary fs-5"></i>
                                <span class="fw-bold text-white">X Feed</span>
                            </div>
                            <span class="text-muted small"><i class="fas fa-bolt text-warning"></i> LIVE</span>
                        </div>
                        <div id="socialFeed">
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-mobile-alt fs-2 mb-3 d-block"></i>
                                <p>Awaiting pulse signal<br><small class="text-secondary">Tap GENERATE PULSE</small></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let audioContext = null;
    let currentMarker = null;
    let gtaMap = null;
    
    // GTA 5 Locations with precise coordinates
    const gtaLocations = {
        'Rockford Hills': { lat: 34.075, lng: -118.410, zoom: 16, address: '100 Rockford Plaza, Los Santos' },
        'Downtown Vinewood': { lat: 34.085, lng: -118.370, zoom: 16, address: '742 Vinewood Blvd, Los Santos' },
        'Little Seoul': { lat: 34.062, lng: -118.308, zoom: 16, address: 'Seoul Street, Little Seoul' },
        'Vespucci Beach': { lat: 34.025, lng: -118.475, zoom: 15, address: 'Vespucci Boardwalk, Vespucci Beach' },
        'Cypress Flats': { lat: 34.008, lng: -118.225, zoom: 15, address: 'Industrial District, Cypress Flats' },
        'Sandy Shores': { lat: 34.135, lng: -118.265, zoom: 14, address: 'Route 68, Sandy Shores' },
        'Paleto Bay': { lat: 34.375, lng: -118.915, zoom: 13, address: 'Paleto Boulevard, Paleto Bay' },
        'Los Santos International': { lat: 33.942, lng: -118.408, zoom: 14, address: 'LSIA Terminal, Los Santos' },
        'Mount Chiliad': { lat: 34.222, lng: -118.864, zoom: 12, address: 'Chiliad Mountain State Wilderness' },
        'Downtown Los Santos': { lat: 34.045, lng: -118.250, zoom: 15, address: 'Legion Square, Downtown LS' },
        'Mirror Park': { lat: 34.072, lng: -118.260, zoom: 16, address: 'Mirror Park Blvd, Mirror Park' },
        'Strawberry': { lat: 34.033, lng: -118.270, zoom: 16, address: 'Strawberry Avenue, Strawberry' }
    };
    
    // Particle System
    function initParticles() {
        const canvas = document.getElementById('particleCanvas');
        const ctx = canvas.getContext('2d');
        let particles = [];
        
        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        
        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 0.5;
                this.speedX = (Math.random() - 0.5) * 0.3;
                this.speedY = (Math.random() - 0.5) * 0.3;
                this.alpha = Math.random() * 0.5 + 0.2;
            }
            
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x < 0) this.x = canvas.width;
                if (this.x > canvas.width) this.x = 0;
                if (this.y < 0) this.y = canvas.height;
                if (this.y > canvas.height) this.y = 0;
            }
            
            draw() {
                ctx.fillStyle = `rgba(255, 94, 0, ${this.alpha})`;
                ctx.fillRect(this.x, this.y, this.size, this.size);
            }
        }
        
        function init() {
            for (let i = 0; i < 100; i++) {
                particles.push(new Particle());
            }
            animate();
        }
        
        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            requestAnimationFrame(animate);
        }
        
        window.addEventListener('resize', () => {
            resizeCanvas();
            particles = [];
            for (let i = 0; i < 100; i++) {
                particles.push(new Particle());
            }
        });
        
        resizeCanvas();
        init();
    }
    
    // Initialize GTA Map
    function initGTAMap() {
        gtaMap = L.map('gtaMap').setView([34.05, -118.30], 12);
        
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; CartoDB | GTA 6 Pulse-SEC',
            subdomains: 'abcd',
            minZoom: 10,
            maxZoom: 18
        }).addTo(gtaMap);
        
        gtaMap._container.style.filter = 'brightness(0.9) contrast(1.2) saturate(1.1)';
    }
    
    // Place advanced pulse marker
    function placePreciseMarker(lat, lng, locationName, address) {
        if (currentMarker) {
            gtaMap.removeLayer(currentMarker);
        }
        
        const customIcon = L.divIcon({
            className: 'custom-marker',
            html: `<div class="pulse-marker-animation"></div><div style="position:absolute;bottom:-25px;left:50%;transform:translateX(-50%);white-space:nowrap;background:rgba(0,0,0,0.8);padding:4px 10px;border-radius:12px;font-size:11px;font-family:monospace;color:#ff5e00;">📍 ${locationName}</div>`,
            iconSize: [20, 40],
            iconAnchor: [10, 20]
        });
        
        currentMarker = L.marker([lat, lng], { icon: customIcon }).addTo(gtaMap);
        gtaMap.flyTo([lat, lng], 15, { duration: 1.2, easeLinearity: 0.3 });
        
        setTimeout(() => {
            const shockwave = L.circle([lat, lng], {
                color: '#ff5e00',
                weight: 2,
                opacity: 0.8,
                fillOpacity: 0.15,
                radius: 100
            }).addTo(gtaMap);
            setTimeout(() => shockwave.remove(), 800);
        }, 300);
        
        setTimeout(() => {
            if (currentMarker) {
                gtaMap.removeLayer(currentMarker);
                currentMarker = null;
            }
        }, 5000);
    }
    
    // Show Twitter Notification
    function showTwitterNotification(message) {
        const notif = document.getElementById('twitterNotif');
        document.getElementById('notifText').textContent = message;
        notif.classList.add('show');
        setTimeout(() => notif.classList.remove('show'), 4000);
    }
    
    // Initialize Audio
    function initAudio() {
        if (!audioContext) {
            audioContext = new (window.AudioContext || window.webkitAudioContext)();
        }
        if (audioContext.state === 'suspended') {
            audioContext.resume();
        }
    }
    
    // Premium Sound Effects
    function playUISound(type) {
        try {
            initAudio();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            if (type === 'click') {
                oscillator.frequency.value = 880;
                gainNode.gain.value = 0.1;
                oscillator.start();
                gainNode.gain.exponentialRampToValueAtTime(0.00001, audioContext.currentTime + 0.1);
                oscillator.stop(audioContext.currentTime + 0.1);
            } else if (type === 'success') {
                oscillator.frequency.value = 523.25;
                gainNode.gain.value = 0.15;
                oscillator.start();
                setTimeout(() => { oscillator.frequency.value = 659.25; }, 80);
                setTimeout(() => { oscillator.frequency.value = 783.99; }, 160);
                gainNode.gain.exponentialRampToValueAtTime(0.00001, audioContext.currentTime + 0.5);
                oscillator.stop(audioContext.currentTime + 0.5);
            } else if (type === 'alert') {
                oscillator.frequency.value = 440;
                gainNode.gain.value = 0.2;
                oscillator.start();
                setTimeout(() => { oscillator.frequency.value = 349.23; }, 100);
                gainNode.gain.exponentialRampToValueAtTime(0.00001, audioContext.currentTime + 0.4);
                oscillator.stop(audioContext.currentTime + 0.4);
            }
        } catch(e) { console.log('Audio:', e); }
    }
    
    // Render Risk Stars
    function renderRiskStars(level) {
        let starsHtml = '';
        for (let i = 1; i <= 5; i++) {
            starsHtml += i <= level ? '<i class="fas fa-star" style="color:#ff5e00; text-shadow:0 0 5px #ff5e00;"></i>' : '<i class="far fa-star" style="color:#444;"></i>';
        }
        return starsHtml;
    }
    
    // Advanced Tweet Animation
    function animateTweetsAdvanced() {
        const tweets = document.querySelectorAll('.tweet-card');
        tweets.forEach((tweet, index) => {
            tweet.style.opacity = '0';
            tweet.style.transform = 'translateY(30px) scale(0.95)';
            gsap.to(tweet, {
                duration: 0.6,
                opacity: 1,
                y: 0,
                scale: 1,
                delay: index * 0.12,
                ease: "back.out(1.5)",
                onComplete: () => tweet.classList.add('visible')
            });
        });
    }
    
    // Update Breaking News
    function updateBreakingNews(news) {
        const ticker = document.getElementById('breakingNewsText');
        ticker.textContent = `🔥🚨 BREAKING: ${news} 🚨🔥`;
        ticker.style.animation = 'none';
        setTimeout(() => { ticker.style.animation = 'scrollText 18s linear infinite'; }, 10);
    }
    
    // Main Pulse Generation
    async function generatePulse(actionText) {
        if (!actionText.trim()) {
            alert("Please enter a player action to analyze.");
            return;
        }
        
        const btn = document.getElementById('triggerPulse');
        const originalHTML = btn.innerHTML;
        
        playUISound('click');
        
        const scanOverlay = document.getElementById('scanOverlay');
        scanOverlay.classList.remove('active');
        setTimeout(() => scanOverlay.classList.add('active'), 10);
        setTimeout(() => scanOverlay.classList.remove('active'), 1200);
        
        btn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> SCANNING THREAT...';
        btn.disabled = true;
        
        try {
            const response = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: actionText })
            });
            
            if (!response.ok) {
                const errData = await response.json();
                throw new Error(errData.error || 'API error');
            }
            
            const data = await response.json();
            console.log('Pulse Data:', data);
            
            playUISound('success');
            showTwitterNotification('🔴 PULSE ALERT: New incident detected in Los Santos!');
            
            let lat = null, lng = null, locationName = 'Los Santos', address = '';
            
            if (data.location) {
                if (typeof data.location === 'object') {
                    lat = data.location.lat;
                    lng = data.location.lng;
                    locationName = data.location.name || 'Unknown';
                    address = data.location.address || '';
                } else {
                    locationName = data.location;
                    for (const [name, coords] of Object.entries(gtaLocations)) {
                        if (locationName.toLowerCase().includes(name.toLowerCase()) || name.toLowerCase().includes(locationName.toLowerCase())) {
                            lat = coords.lat;
                            lng = coords.lng;
                            address = coords.address;
                            locationName = name;
                            break;
                        }
                    }
                }
            }
            
            if (!lat) {
                const randomLoc = Object.values(gtaLocations)[Math.floor(Math.random() * Object.values(gtaLocations).length)];
                lat = randomLoc.lat;
                lng = randomLoc.lng;
                address = randomLoc.address;
                locationName = Object.keys(gtaLocations).find(key => gtaLocations[key] === randomLoc) || 'Los Santos';
            }
            
            placePreciseMarker(lat, lng, locationName, address);
            
            document.getElementById('statsPanel').style.display = 'flex';
            document.getElementById('casualtiesStat').textContent = data.casualties || Math.floor(Math.random() * 200);
            document.getElementById('damageStat').textContent = data.damage_estimate || '$' + (Math.random() * 10).toFixed(1) + 'M';
            document.getElementById('riskLevelDisplay').innerHTML = renderRiskStars(data.risk_level || 1);
            
            if (data.breaking_news) {
                updateBreakingNews(data.breaking_news);
            }
            
            if (data.tweets && Array.isArray(data.tweets)) {
                const feedDiv = document.getElementById('socialFeed');
                feedDiv.innerHTML = '';
                
                const avatars = ['😱', '💰', '👾', '🔥', '💀', '🤖'];
                const usernames = [
                    { name: 'LosSantosCitizen', handle: '@LSLocal' },
                    { name: 'RichieRichVinewood', handle: '@WealthyLS' },
                    { name: 'PulseLeaker_', handle: '@AnonymousPulse' }
                ];
                
                data.tweets.forEach((tweet, idx) => {
                    const user = usernames[idx % usernames.length];
                    const avatar = avatars[idx % avatars.length];
                    const timestamp = Math.floor(Math.random() * 35) + 3;
                    const tweetWithTags = tweet.replace(/#\w+/g, match => `<span style="color:#ff5e00;">${match}</span>`);
                    const retweets = Math.floor(Math.random() * 500) + 20;
                    const likes = Math.floor(Math.random() * 2000) + 100;
                    
                    const tweetHTML = `
                        <div class="tweet-card">
                            <div class="d-flex gap-3">
                                <div class="tweet-avatar">${avatar}</div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <strong class="text-white">${user.name}</strong>
                                        <span class="text-muted small">${user.handle}</span>
                                        <span class="text-muted small">· ${timestamp}m</span>
                                    </div>
                                    <p class="tweet-text mb-2">${tweetWithTags}</p>
                                    <div class="d-flex gap-4 text-muted small">
                                        <span><i class="far fa-heart"></i> ${likes.toLocaleString()}</span>
                                        <span><i class="fas fa-retweet"></i> ${retweets.toLocaleString()}</span>
                                        <span><i class="far fa-comment"></i> ${Math.floor(likes / 10)}</span>
                                        <span><i class="fas fa-chart-line"></i> ${Math.floor(Math.random() * 500) + 50}K views</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    feedDiv.innerHTML += tweetHTML;
                });
                
                animateTweetsAdvanced();
                setTimeout(() => {
                    const firstTweet = document.querySelector('.tweet-card');
                    if (firstTweet) firstTweet.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 200);
            }
            
        } catch (error) {
            console.error('Pulse Error:', error);
            document.getElementById('socialFeed').innerHTML = `
                <div class="alert alert-danger" style="background:#1a1a1a; border:1px solid #ff0000;">
                    <i class="fas fa-exclamation-triangle"></i> Pulse Error: ${error.message}<br>
                    <small>Check API connection and keys</small>
                </div>
            `;
            playUISound('alert');
        } finally {
            btn.innerHTML = originalHTML;
            btn.disabled = false;
        }
    }
    
    // Initialize everything
    document.addEventListener('DOMContentLoaded', () => {
        initGTAMap();
        initParticles();
    });
    
    document.getElementById('triggerPulse').addEventListener('click', () => {
        const action = document.getElementById('playerAction').value;
        generatePulse(action);
    });
    
    document.body.addEventListener('click', () => { initAudio(); }, { once: true });
    
    window.onload = () => {
        document.getElementById('playerAction').value = "Player hijacked a Merryweather armored convoy, stole classified railgun prototypes, and caused a 5-car pileup on the Del Perro Freeway";
    };
</script>
</body>
</html>