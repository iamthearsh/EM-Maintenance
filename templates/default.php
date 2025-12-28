<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo esc_html($title); ?> | <?php echo esc_html(get_bloginfo('name')); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, <?php echo esc_attr($bg_color); ?> 0%, #764ba2 100%);
            <?php if ($bg_image): ?>
            background-image: url('<?php echo esc_url($bg_image); ?>');
            background-size: cover;
            background-position: center;
            <?php endif; ?>
            color: <?php echo esc_attr($text_color); ?>;
            text-align: center;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            width: 100%;
            <?php if ($bg_image): ?>
            background: rgba(0,0,0,0.6);
            padding: 50px 40px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            <?php endif; ?>
        }
        
        .logo {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        p {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.8;
            margin-bottom: 30px;
        }
        
        /* Countdown */
        .countdown {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        
        .countdown-item {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            min-width: 80px;
        }
        
        .countdown-number {
            font-size: 2rem;
            font-weight: 700;
            display: block;
        }
        
        .countdown-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            opacity: 0.8;
        }
        
        /* Subscribe Form */
        .subscribe-form {
            display: flex;
            gap: 10px;
            max-width: 400px;
            margin: 0 auto 30px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .subscribe-form input[type="email"] {
            flex: 1;
            min-width: 200px;
            padding: 15px 20px;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            outline: none;
        }
        
        .subscribe-form button {
            padding: 15px 30px;
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.5);
            color: <?php echo esc_attr($text_color); ?>;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .subscribe-form button:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        
        .subscribe-message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 8px;
        }
        
        .subscribe-message.success {
            background: rgba(16, 185, 129, 0.2);
        }
        
        .subscribe-message.error {
            background: rgba(239, 68, 68, 0.2);
        }
        
        /* Social Links */
        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }
        
        .social-links a {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            color: <?php echo esc_attr($text_color); ?>;
            text-decoration: none;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-3px);
        }
        
        /* Footer */
        .footer {
            margin-top: 40px;
            opacity: 0.7;
            font-size: 0.875rem;
        }
        
        @media (max-width: 480px) {
            h1 { font-size: 1.75rem; }
            .countdown-item { min-width: 65px; padding: 15px; }
            .countdown-number { font-size: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🚧</div>
        <h1><?php echo esc_html($title); ?></h1>
        <p><?php echo nl2br(esc_html($message)); ?></p>
        
        <?php if (!empty($countdown_date)): ?>
        <div class="countdown" id="countdown" data-date="<?php echo esc_attr($countdown_date); ?>">
            <div class="countdown-item">
                <span class="countdown-number" id="days">00</span>
                <span class="countdown-label">Days</span>
            </div>
            <div class="countdown-item">
                <span class="countdown-number" id="hours">00</span>
                <span class="countdown-label">Hours</span>
            </div>
            <div class="countdown-item">
                <span class="countdown-number" id="minutes">00</span>
                <span class="countdown-label">Minutes</span>
            </div>
            <div class="countdown-item">
                <span class="countdown-number" id="seconds">00</span>
                <span class="countdown-label">Seconds</span>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($show_subscribe): ?>
        <form class="subscribe-form" id="subscribe-form">
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit">Notify Me</button>
        </form>
        <div id="subscribe-message"></div>
        <?php endif; ?>
        
        <div class="social-links">
            <a href="#" title="Facebook">📘</a>
            <a href="#" title="Twitter">🐦</a>
            <a href="#" title="Instagram">📸</a>
        </div>
        
        <div class="footer">
            &copy; <?php echo date('Y'); ?> <?php echo esc_html(get_bloginfo('name')); ?>. All rights reserved.
        </div>
    </div>
    
    <script>
    // Countdown Timer
    (function() {
        const countdownEl = document.getElementById('countdown');
        if (!countdownEl) return;
        
        const targetDate = new Date(countdownEl.dataset.date).getTime();
        
        function updateCountdown() {
            const now = new Date().getTime();
            const diff = targetDate - now;
            
            if (diff < 0) {
                countdownEl.innerHTML = '<p>We are back!</p>';
                return;
            }
            
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            document.getElementById('days').textContent = String(days).padStart(2, '0');
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        }
        
        updateCountdown();
        setInterval(updateCountdown, 1000);
    })();
    
    // Subscribe Form
    (function() {
        const form = document.getElementById('subscribe-form');
        if (!form) return;
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = form.querySelector('input[name="email"]').value;
            const messageEl = document.getElementById('subscribe-message');
            
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=em_maintenance_subscribe&email=' + encodeURIComponent(email) + '&nonce=<?php echo wp_create_nonce('em_maintenance_nonce'); ?>'
            })
            .then(response => response.json())
            .then(data => {
                messageEl.className = 'subscribe-message ' + (data.success ? 'success' : 'error');
                messageEl.textContent = data.data.message;
                if (data.success) form.reset();
            })
            .catch(() => {
                messageEl.className = 'subscribe-message error';
                messageEl.textContent = 'Something went wrong. Please try again.';
            });
        });
    })();
    </script>
</body>
</html>
