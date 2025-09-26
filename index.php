<?php
// ByteVerse Hackathon - Joke API Handler
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');

// Handle AJAX requests
if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
    header('Content-Type: application/json');
    
    // API endpoint for jokes
    $api_url = "http://72.60.74.188:3007/joke";
    
    // Initialize cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_USERAGENT, 'ByteVerse-Hackathon/1.0');
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Fallback jokes for offline/error scenarios
    $fallback_jokes = [
        "Bhai code likhte likhte mera dimaag hang ho gaya, ab main bhi debugging mode mein hun!",
        "Teacher: Assignment submit karo. Student: Ma'am, mera laptop bhi procrastinate kar raha hai!",
        "Mummy: Beta kya kar rahe ho? Me: Mummy, bugs ko therapy de raha hun!",
        "Friend: App crash kyu ho raha hai? Me: Yaar, even my code needs a mental health day!",
        "Papa: Programming se kya hoga? Me: Papa, main AI ko Hindi sikhaunga!",
        "Girlfriend: Time nahi milta. Me: Baby, mera relationship with code is complicated!",
        "Boss: When will bug be fixed? Me: Sir, bug is working from home today!",
        "Mom: Khana ready hai. Me: 2 minutes Mom, ek semicolon lagana hai!"
    ];
    
    if ($response && $http_code == 200) {
        $data = json_decode($response, true);
        
        if ($data && isset($data['text']) && !empty($data['text'])) {
            echo json_encode([
                'success' => true,
                'text' => $data['text'],
                'language' => isset($data['language']) ? $data['language'] : 'Hinglish',
                'source' => 'api'
            ]);
        } else {
            // Use fallback if API doesn't return expected format
            echo json_encode([
                'success' => true,
                'text' => $fallback_jokes[array_rand($fallback_jokes)],
                'language' => 'Hinglish',
                'source' => 'fallback'
            ]);
        }
    } else {
        // Use fallback on API failure
        echo json_encode([
            'success' => true,
            'text' => $fallback_jokes[array_rand($fallback_jokes)],
            'language' => 'Hinglish',
            'source' => 'fallback'
        ]);
    }
    exit;
}

// Get initial joke for page load
$initial_joke = "Loading ByteVerse jokes...";
$initial_language = "Hinglish";

$api_url = "http://72.60.74.188:3007/joke";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_USERAGENT, 'ByteVerse-Hackathon/1.0');
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = @curl_exec($ch);
$http_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response && $http_code == 200) {
    $data = json_decode($response, true);
    if ($data && isset($data['text'])) {
        $initial_joke = $data['text'];
        $initial_language = isset($data['language']) ? $data['language'] : 'Hinglish';
    }
} else {
    // Fallback for initial load
    $fallback_jokes = [
        "Welcome to ByteVerse Hackathon! Ready for some tech humor?",
        "Debugging karte karte main detective ban gaya hun!",
        "Code review mein mera code bhi nervous ho jata hai!"
    ];
    $initial_joke = $fallback_jokes[array_rand($fallback_jokes)];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>ByteVerse Jokes | Hackathon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <meta name="theme-color" content="#667eea">
    <meta name="description" content="ByteVerse Hackathon - Random Hinglish Jokes for Gen-Z Developers">
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <header class="header">
            <h1 class="logo">ByteVerse</h1>
            <p class="subtitle">Hackathon Jokes Collection</p>
        </header>

        <!-- Main Joke Card -->
        <main class="joke-card">
        
            <div class="joke-text" id="jokeText"><?php echo htmlspecialchars($initial_joke); ?></div>
            <button class="hack-button" onclick="fetchNewJoke()" id="jokeBtn">
                <span id="btnText">Get New Joke</span>
            </button>
        </main>

        <!-- Status Bar -->
      
    </div>

    <script>
        // Global variables
        let isLoading = false;
        let jokeCount = 0;

        // Add particles animation
        function createParticles() {
            const particleContainer = document.createElement('div');
            particleContainer.style.position = 'fixed';
            particleContainer.style.top = '0';
            particleContainer.style.left = '0';
            particleContainer.style.width = '100%';
            particleContainer.style.height = '100%';
            particleContainer.style.pointerEvents = 'none';
            particleContainer.style.zIndex = '-1';
            document.body.appendChild(particleContainer);

            for (let i = 0; i < 15; i++) {
                const particle = document.createElement('div');
                particle.style.position = 'absolute';
                particle.style.width = '3px';
                particle.style.height = '3px';
                particle.style.background = `hsl(${200 + Math.random() * 40}, 50%, 60%)`;
                particle.style.borderRadius = '50%';
                particle.style.boxShadow = `0 0 4px currentColor`;
                particle.style.opacity = '0.4';
                
                // Random position
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                
                // Animation
                particle.style.animation = `floatParticle ${8 + Math.random() * 4}s ease-in-out infinite`;
                particle.style.animationDelay = Math.random() * 8 + 's';
                
                particleContainer.appendChild(particle);
            }
        }

        // Add CSS for particle animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes floatParticle {
                0%, 100% {
                    transform: translateY(0px) translateX(0px) rotate(0deg);
                    opacity: 0.4;
                }
                25% {
                    transform: translateY(-15px) translateX(8px) rotate(45deg);
                    opacity: 0.6;
                }
                50% {
                    transform: translateY(-30px) translateX(-8px) rotate(90deg);
                    opacity: 0.5;
                }
                75% {
                    transform: translateY(-15px) translateX(10px) rotate(135deg);
                    opacity: 0.6;
                }
            }

            .shake {
                animation: shake 0.3s ease-in-out;
            }

            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-3px); }
                75% { transform: translateX(3px); }
            }

            .bounce-in {
                animation: bounceIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            }

            @keyframes bounceIn {
                0% {
                    opacity: 0;
                    transform: scale(0.5) translateY(30px);
                }
                50% {
                    opacity: 0.8;
                    transform: scale(1.02) translateY(-5px);
                }
                100% {
                    opacity: 1;
                    transform: scale(1) translateY(0);
                }
            }

            .count-badge {
                position: absolute;
                top: -8px;
                left: -8px;
                background: linear-gradient(45deg, #4299e1, #63b3ed);
                color: white;
                border-radius: 50%;
                width: 26px;
                height: 26px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.75rem;
                font-weight: bold;
                box-shadow: 0 3px 12px rgba(66, 153, 225, 0.3);
                animation: pulse 2s infinite;
            }
        `;
        document.head.appendChild(style);

        // Fetch new joke function with enhanced animations
        async function fetchNewJoke() {
            if (isLoading) return;
            
            const btn = document.getElementById('jokeBtn');
            const btnText = document.getElementById('btnText');
            const jokeText = document.getElementById('jokeText');
            const jokeLanguage = document.getElementById('jokeLanguage');
            const jokeCard = document.querySelector('.joke-card');
            
            // Increment joke counter
            jokeCount++;
            updateJokeCounter();
            
            // Set loading state
            isLoading = true;
            btn.disabled = true;
            btnText.innerHTML = '<span class="loading"></span>Fetching Humor...';
            
            // Add loading animations
            jokeText.style.opacity = '0.4';
            jokeText.style.transform = 'translateY(10px) scale(0.98)';
            jokeCard.style.transform = 'translateY(-8px) scale(1.02) rotateX(5deg)';
            
            // Add shake effect on button click
            btn.classList.add('shake');
            setTimeout(() => btn.classList.remove('shake'), 500);
            
            try {
                const response = await fetch(`${window.location.pathname}?ajax=1&t=${Date.now()}`);
                const data = await response.json();
                
                if (data.success && data.text) {
                    // Animate in new joke
                    setTimeout(() => {
                        jokeText.textContent = data.text;
                        jokeLanguage.textContent = data.language || 'Hinglish';
                        
                        // Animate in with bounce effect
                        jokeText.style.opacity = '1';
                        jokeText.style.transform = 'translateY(0) scale(1)';
                        jokeCard.style.transform = 'translateY(-8px) scale(1.02)';
                        
                        jokeText.classList.add('bounce-in');
                        
                        // Remove animation class after animation completes
                        setTimeout(() => {
                            jokeText.classList.remove('bounce-in');
                        }, 600);
                        
                        // Reset button with success state
                        btn.disabled = false;
                        btnText.textContent = '✓ Get Another';
                        
                        // Add success pulse to button
                        btn.style.background = 'linear-gradient(135deg, #48bb78 0%, #38a169 100%)';
                        setTimeout(() => {
                            btn.style.background = 'var(--button-gradient)';
                            btnText.textContent = 'Get New Joke';
                        }, 1200);
                        
                        isLoading = false;
                    }, 800);
                } else {
                    throw new Error('Invalid response format');
                }
                
            } catch (error) {
                console.error('Failed to fetch joke:', error);
                
                // Show error state with animation
                jokeText.innerHTML = '<span class="error-state">Network error. Tap to retry! ↻</span>';
                jokeText.style.opacity = '1';
                jokeText.style.transform = 'translateY(0) scale(1)';
                jokeCard.style.transform = 'translateY(-5px)';
                
                // Error state button
                btn.disabled = false;
                btnText.textContent = '↻ Retry';
                btn.style.background = 'linear-gradient(135deg, #e53e3e 0%, #c53030 100%)';
                
                setTimeout(() => {
                    btn.style.background = 'var(--button-gradient)';
                    btnText.textContent = 'Get New Joke';
                }, 1800);
                
                isLoading = false;
            }
        }

        // Update joke counter
        function updateJokeCounter() {
            let badge = document.querySelector('.count-badge');
            if (!badge) {
                badge = document.createElement('div');
                badge.className = 'count-badge';
                document.querySelector('.joke-card').appendChild(badge);
            }
            badge.textContent = jokeCount;
            badge.style.animation = 'none';
            setTimeout(() => badge.style.animation = 'pulse 2s infinite', 10);
        }

        // Add logo click interaction
        document.querySelector('.logo').addEventListener('click', function() {
            this.style.animation = 'none';
            setTimeout(() => {
                this.style.animation = 'gradientShift 6s ease-in-out infinite';
            }, 10);
            
            // Fun easter egg - reduced frequency
            if (Math.random() > 0.9) {
                createConfetti();
            }
        });

        // Create confetti effect - more subtle
        function createConfetti() {
            for (let i = 0; i < 20; i++) {
                const confetti = document.createElement('div');
                confetti.style.position = 'fixed';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.top = '-10px';
                confetti.style.width = '6px';
                confetti.style.height = '6px';
                confetti.style.background = `hsl(${200 + Math.random() * 60}, 50%, 60%)`;
                confetti.style.pointerEvents = 'none';
                confetti.style.zIndex = '1000';
                confetti.style.borderRadius = '50%';
                confetti.style.opacity = '0.8';
                
                document.body.appendChild(confetti);
                
                const fallDuration = Math.random() * 2 + 2;
                confetti.animate([
                    { transform: 'translateY(0) rotate(0deg)', opacity: 0.8 },
                    { transform: `translateY(100vh) rotate(360deg)`, opacity: 0 }
                ], {
                    duration: fallDuration * 1000,
                    easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
                });
                
                setTimeout(() => confetti.remove(), fallDuration * 1000);
            }
        }

        // Enhanced keyboard support
        document.addEventListener('keydown', function(event) {
            if (event.code === 'Space' || event.code === 'Enter') {
                event.preventDefault();
                fetchNewJoke();
            }
            // Easter egg: Press 'C' for confetti
            if (event.code === 'KeyC' && event.ctrlKey) {
                event.preventDefault();
                createConfetti();
            }
        });

        // Enhanced touch feedback
        const button = document.getElementById('jokeBtn');
        let touchTimeout;

        button.addEventListener('touchstart', function(e) {
            this.style.transform = 'translateY(-1px) scale(0.98)';
            clearTimeout(touchTimeout);
        });

        button.addEventListener('touchend', function(e) {
            touchTimeout = setTimeout(() => {
                this.style.transform = 'translateY(-3px) scale(1.02)';
            }, 100);
        });

        // Add haptic feedback (if supported)
        button.addEventListener('click', function() {
            if (navigator.vibrate) {
                navigator.vibrate(50);
            }
        });

        // Initialize particles and animations
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            // Smooth transitions for joke text
            document.getElementById('jokeText').style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
            
            // Add initial animation to card
            setTimeout(() => {
                document.querySelector('.joke-card').classList.add('bounce-in');
            }, 300);
        });

        // Preload next joke on page load (background)
        setTimeout(() => {
            if (!isLoading) {
                fetch(`${window.location.pathname}?ajax=1&preload=1`).catch(() => {});
            }
        }, 3000);

        // Add service worker for offline capability (optional)
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/service-worker.js').catch(() => {});
            });
        }

        // Prevent zoom on double tap
        let lastTouchEnd = 0;
        document.addEventListener('touchend', function (event) {
            const now = (new Date()).getTime();
            if (now - lastTouchEnd <= 300) {
                event.preventDefault();
            }
            lastTouchEnd = now;
        }, false);

        // Add dynamic color changes based on time - more subtle
        function updateThemeByTime() {
            const hour = new Date().getHours();
            const root = document.documentElement;
            
            if (hour >= 6 && hour < 12) {
                // Morning theme - cool blues
                root.style.setProperty('--accent-gradient', 'linear-gradient(45deg, #63b3ed, #4299e1, #3182ce)');
            } else if (hour >= 12 && hour < 18) {
                // Afternoon theme - balanced
                root.style.setProperty('--accent-gradient', 'linear-gradient(45deg, #4299e1, #3182ce, #2c5282)');
            } else {
                // Evening/Night theme - deeper blues
                root.style.setProperty('--accent-gradient', 'linear-gradient(45deg, #3182ce, #2c5282, #2a4365)');
            }
        }

        // Update theme on load
        updateThemeByTime();
        
        // Update theme every hour
        setInterval(updateThemeByTime, 3600000);
    </script>
</body>
</html>
