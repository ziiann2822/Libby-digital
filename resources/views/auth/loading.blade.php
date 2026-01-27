<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loading - Goperpus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0d6efd',
                        'primary-dark': '#0b5ed7',
                        'primary-light': '#3d8bfd'
                    }
                }
            }
        }
    </script>
    <style>
        /* Loading Screen Styles */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ asset("assets/background.png") }}');
            background-size: cover;
            background-position: center;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.8s ease-out, visibility 0.8s ease-out;
        }
        
        .loading-screen::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.9) 0%, rgba(25, 135, 84, 0.8) 100%);
        }
        
        .loading-content {
            position: relative;
            z-index: 10;
            text-align: center;
            animation: fadeInUp 1s ease-out;
            width: 100%;
            max-width: 900px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: calc(100vh - 120px);
        }
        
        .logo-container {
            width: 150px;
            height: 150px;
            margin: 0 auto 1.5rem;
            position: relative;
            animation: pulse 2s infinite;
        }
        
        .logo-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4);
            position: relative;
            overflow: hidden;
        }
        
        .logo-circle::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: linear-gradient(45deg, #ffd700, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #ffd700);
            border-radius: 50%;
            z-index: -1;
            animation: gradient-rotate 3s linear infinite;
            background-size: 300% 300%;
        }
        
        .logo-img {
            width: 90%;
            height: 90%;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .welcome-text {
            color: white;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            animation: textGlow 2s ease-in-out infinite alternate;
        }
        
        .welcome-description {
            color: rgba(255, 255, 255, 0.95);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto 1.5rem;
            line-height: 1.6;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }
        
        .loading-dots {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 1.5rem;
        }
        
        .dot {
            width: 15px;
            height: 15px;
            background: white;
            border-radius: 50%;
            animation: dotBounce 1.5s infinite ease-in-out both;
            box-shadow: 0 3px 15px rgba(255, 255, 255, 0.6);
        }
        
        .dot:nth-child(1) { animation-delay: -0.32s; }
        .dot:nth-child(2) { animation-delay: -0.16s; }
        .dot:nth-child(3) { animation-delay: 0; }
        
        .loading-text {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            margin-top: 1rem;
            font-style: italic;
            animation: fadeIn 2s ease-out;
        }
        
        /* Progress bar */
        .progress-container {
            width: 250px;
            height: 6px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
            margin: 1.5rem auto;
            overflow: hidden;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #ffd700, #ff6b6b, #4ecdc4, #45b7d1);
            border-radius: 3px;
            width: 0%;
            animation: progressAnimation 13s linear forwards;
        }
        
        /* Audio control button */
        .audio-control {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 10000;
            background: rgba(255, 255, 255, 0.9);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .audio-control:hover {
            transform: scale(1.1);
            background: white;
        }
        
        /* Countdown timer */
        .countdown-timer {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            margin-top: 0.8rem;
            font-weight: 500;
        }
        
        /* Footer with creator info - Enhanced visibility */
        .creator-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5));
            backdrop-filter: blur(10px);
            padding: 20px 15px;
            text-align: center;
            color: white;
            font-size: 1.1rem;
            z-index: 1000;
            border-top: 1px solid rgba(255, 215, 0, 0.3);
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.3);
        }
        
        .creator-name {
            font-weight: 700;
            color: #ffd700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            font-size: 1.2rem;
            letter-spacing: 1px;
            display: inline-block;
            animation: shine 2s infinite;
        }
        
        .creator-icon {
            color: #ffd700;
            margin-right: 8px;
            animation: pulse 1.5s infinite;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        @keyframes gradient-rotate {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        
        @keyframes textGlow {
            from {
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3), 0 0 10px rgba(255, 255, 255, 0.3);
            }
            to {
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3), 0 0 25px rgba(255, 255, 255, 0.7);
            }
        }
        
        @keyframes dotBounce {
            0%, 80%, 100% {
                transform: scale(0);
            }
            40% {
                transform: scale(1);
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes progressAnimation {
            from {
                width: 0%;
            }
            to {
                width: 100%;
            }
        }
        
        @keyframes shine {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.8;
                transform: scale(1.05);
            }
        }
        
        /* Hide scrollbar */
        body {
            overflow: hidden;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .welcome-text {
                font-size: 2rem;
            }
            
            .welcome-description {
                font-size: 1rem;
            }
            
            .creator-footer {
                font-size: 0.9rem;
                padding: 15px 10px;
            }
            
            .creator-name {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

<!-- Loading Screen -->
<div id="loadingScreen" class="loading-screen">
    <div class="loading-content">
        <div class="logo-container">
            <div class="logo-circle">
                <img src="{{ asset('assets/logo.png') }}" alt="Goperpus Logo" class="logo-img">
            </div>
        </div>
        
        <h1 class="welcome-text">
            Welcome to <span class="text-yellow-300">Goperpus</span>
        </h1>
        
        <p class="welcome-description">
            Aplikasi peminjaman buku digital yang menyediakan akses mudah ke berbagai koleksi buku berkualitas. 
            Dari novel inspiratif hingga materi pembelajaran, semua tersedia dalam genggaman Anda.
        </p>
        
        <div class="loading-dots">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        
        <p class="loading-text">
            <i class="fas fa-spinner fa-spin mr-2"></i>
            Sedang mempersiapkan sistem...
        </p>
        
        <!-- Progress Bar -->
        <div class="progress-container">
            <div class="progress-bar"></div>
        </div>
        
        <!-- Countdown Timer -->
        <div class="countdown-timer">
            <i class="fas fa-clock mr-1"></i>
            <span id="countdown">13</span> detik lagi...
        </div>
    </div>
</div>

<!-- Creator Footer - Enhanced -->
<div class="creator-footer" id="creatorFooter">
    <i class="fas fa-code creator-icon"></i>
    Created by <span class="creator-name">Andhika Vardin 11 RPL 2</span>
</div>

<!-- Audio Element -->
<audio id="welcomeAudio" preload="auto">
    <source src="{{ asset('assets/audio.mp3') }}" type="audio/mpeg">
    Your browser does not support the audio element.
</audio>

<!-- Audio Control Button -->
<div id="audioControl" class="audio-control">
    <i class="fas fa-volume-up text-primary"></i>
</div>

<script>
    // Loading screen functionality
    window.addEventListener('load', function() {
        // Play welcome audio
        const audioElement = document.getElementById('welcomeAudio');
        const audioControl = document.getElementById('audioControl');
        let isPlaying = false;
        
        // Try to autoplay the audio
        const playAudio = function() {
            const playPromise = audioElement.play();
            
            if (playPromise !== undefined) {
                playPromise.then(_ => {
                    // Autoplay started successfully
                    isPlaying = true;
                    audioControl.innerHTML = '<i class="fas fa-volume-up text-primary"></i>';
                })
                .catch(error => {
                    // Autoplay was prevented
                    console.log("Autoplay was prevented:", error);
                    isPlaying = false;
                    audioControl.innerHTML = '<i class="fas fa-volume-mute text-gray-500"></i>';
                });
            }
        };
        
        // Play audio when page loads
        playAudio();
        
        // Toggle audio when control button is clicked
        audioControl.addEventListener('click', function() {
            if (isPlaying) {
                audioElement.pause();
                isPlaying = false;
                audioControl.innerHTML = '<i class="fas fa-volume-mute text-gray-500"></i>';
            } else {
                playAudio();
            }
        });
        
        // Countdown timer
        const countdownElement = document.getElementById('countdown');
        let countdownValue = 13;
        
        const countdownInterval = setInterval(function() {
            countdownValue--;
            countdownElement.textContent = countdownValue;
            
            if (countdownValue <= 0) {
                clearInterval(countdownInterval);
            }
        }, 1000);
        
        // Hide loading screen after 13 seconds and redirect to login
        setTimeout(function() {
            const loadingScreen = document.getElementById('loadingScreen');
            const creatorFooter = document.getElementById('creatorFooter');
            
            // Fade out loading screen
            loadingScreen.style.opacity = '0';
            loadingScreen.style.visibility = 'hidden';
            
            // Fade out creator footer
            creatorFooter.style.opacity = '0';
            creatorFooter.style.visibility = 'hidden';
            
            // Redirect to login page after fade out
            setTimeout(function() {
                window.location.href = "{{ route('login') }}";
            }, 800);
        }, 13000); // 13 seconds
    });
</script>
</body>
</html>