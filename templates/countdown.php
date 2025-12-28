<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo esc_html($title); ?> | <?php echo esc_html(get_bloginfo('name')); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            <?php if ($bg_image): ?>
            background-image: url('<?php echo esc_url($bg_image); ?>');
            background-size: cover;
            <?php endif; ?>
            color: #ffffff;
            padding: 20px;
            overflow: hidden;
        }
        
        .container {
            text-align: center;
            max-width: 800px;
            position: relative;
            z-index: 1;
        }
        
        /* Animated background particles */
        .particles {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            overflow: hidden;
            z-index: 0;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            animation: rise 10s infinite;
        }
        
        @keyframes rise {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateY(-10vh) scale(1); opacity: 0; }
        }
        
        .subtitle {
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 0.9rem;
            opacity: 0.7;
            margin-bottom: 20px;
        }
        
        h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 30px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Big Countdown */
        .countdown {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }
        
        .countdown-item {
            text-align: center;
        }
        
        .countdown-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 5rem;
            font-weight: 900;
            display: block;
            background: linear-gradient(180deg, #ffffff 0%, #a0a0a0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 40px rgba(102, 126, 234, 0.5);
            line-height: 1;
        }
        
        .countdown-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            opacity: 0.6;
            margin-top: 10px;
        }
        
        .countdown-separator {
            font-family: 'Orbitron', sans-serif;
            font-size: 4rem;
            font-weight: 900;
            opacity: 0.3;
            align-self: flex-start;
            padding-top: 10px;
        }
        
        p {
            font-size: 1.1rem;
            opacity: 0.8;
            max-width: 500px;
            margin: 0 auto 40px;
            line-height: 1.7;
        }
        
        .subscribe-form {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .subscribe-form input {
            padding: 18px 28px;
            border: 2px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.05);
            border-radius: 50px;
            color: #fff;
            font-size: 1rem;
            min-width: 280px;
            backdrop-filter: blur(10px);
        }
        
        .subscribe-form input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
        }
        
        .subscribe-form button {
            padding: 18px 40px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border: none;
            border-radius: 50px;
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .subscribe-form button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        
        #subscribe-message {
            margin-top: 20px;
            padding: 12px 24px;
            border-radius: 30px;
            display: inline-block;
        }
        
        @media (max-width: 600px) {
            h1 { font-size: 2rem; }
            .countdown-number { font-size: 3rem; }
            .countdown-separator { font-size: 2.5rem; }
            .countdown { gap: 15px; }
        }
    </style>
</head>
<body>
    <div class="particles">
        <?php for ($i = 0; $i < 20; $i++): ?>
        <div class="particle" style="left: <?php echo rand(0, 100); ?>%; animation-delay: <?php echo rand(0, 10); ?>s; animation-duration: <?php echo rand(8, 15); ?>s;"></div>
        <?php endfor; ?>
    </div>
    
    <div class="container">
        <div class="subtitle">Launching Soon</div>
        <h1><?php echo esc_html($title); ?></h1>
        
        <?php if (!empty($countdown_date)): ?>
        <div class="countdown" id="countdown" data-date="<?php echo esc_attr($countdown_date); ?>">
            <div class="countdown-item">
                <span class="countdown-number" id="days">00</span>
                <span class="countdown-label">Days</span>
            </div>
            <span class="countdown-separator">:</span>
            <div class="countdown-item">
                <span class="countdown-number" id="hours">00</span>
                <span class="countdown-label">Hours</span>
            </div>
            <span class="countdown-separator">:</span>
            <div class="countdown-item">
                <span class="countdown-number" id="minutes">00</span>
                <span class="countdown-label">Minutes</span>
            </div>
            <span class="countdown-separator">:</span>
            <div class="countdown-item">
                <span class="countdown-number" id="seconds">00</span>
                <span class="countdown-label">Seconds</span>
            </div>
        </div>
        <?php endif; ?>
        
        <p><?php echo nl2br(esc_html($message)); ?></p>
        
        <?php if ($show_subscribe): ?>
        <form class="subscribe-form" id="subscribe-form">
            <input type="email" name="email" placeholder="Enter your email for updates" required>
            <button type="submit">Notify Me</button>
        </form>
        <div id="subscribe-message"></div>
        <?php endif; ?>
    </div>
    
    <script>
    // Countdown
    (function() {
        const el = document.getElementById('countdown');
        if (!el) return;
        const target = new Date(el.dataset.date).getTime();
        
        function update() {
            const diff = target - Date.now();
            if (diff < 0) return;
            
            document.getElementById('days').textContent = String(Math.floor(diff / 86400000)).padStart(2, '0');
            document.getElementById('hours').textContent = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
            document.getElementById('minutes').textContent = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
            document.getElementById('seconds').textContent = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
        }
        
        update();
        setInterval(update, 1000);
    })();
    
    // Subscribe
    (function() {
        const form = document.getElementById('subscribe-form');
        if (!form) return;
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = form.querySelector('input').value;
            const msg = document.getElementById('subscribe-message');
            
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=em_maintenance_subscribe&email=' + encodeURIComponent(email) + '&nonce=<?php echo wp_create_nonce('em_maintenance_nonce'); ?>'
            })
            .then(r => r.json())
            .then(data => {
                msg.style.background = data.success ? 'rgba(16,185,129,0.3)' : 'rgba(239,68,68,0.3)';
                msg.textContent = data.data.message;
                if (data.success) form.reset();
            });
        });
    })();
    </script>
</body>
</html>
