<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo esc_html($title); ?> | <?php echo esc_html(get_bloginfo('name')); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: <?php echo esc_attr($bg_color); ?>;
            <?php if ($bg_image): ?>
            background-image: url('<?php echo esc_url($bg_image); ?>');
            background-size: cover;
            background-position: center;
            <?php endif; ?>
            color: <?php echo esc_attr($text_color); ?>;
            padding: 20px;
        }
        
        .container {
            text-align: center;
            max-width: 500px;
        }
        
        .logo {
            font-size: 64px;
            margin-bottom: 30px;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }
        
        p {
            font-weight: 300;
            line-height: 1.8;
            opacity: 0.85;
            margin-bottom: 40px;
        }
        
        .subscribe-form {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .subscribe-form input {
            padding: 14px 24px;
            border: 2px solid rgba(255,255,255,0.3);
            background: transparent;
            border-radius: 8px;
            color: <?php echo esc_attr($text_color); ?>;
            font-size: 1rem;
            min-width: 220px;
        }
        
        .subscribe-form input::placeholder {
            color: <?php echo esc_attr($text_color); ?>;
            opacity: 0.6;
        }
        
        .subscribe-form input:focus {
            outline: none;
            border-color: rgba(255,255,255,0.8);
        }
        
        .subscribe-form button {
            padding: 14px 28px;
            background: <?php echo esc_attr($text_color); ?>;
            color: <?php echo esc_attr($bg_color); ?>;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .subscribe-form button:hover {
            transform: scale(1.05);
        }
        
        #subscribe-message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 6px;
        }
        
        .footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 0.8rem;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">⚡</div>
        <h1><?php echo esc_html($title); ?></h1>
        <p><?php echo nl2br(esc_html($message)); ?></p>
        
        <?php if ($show_subscribe): ?>
        <form class="subscribe-form" id="subscribe-form">
            <input type="email" name="email" placeholder="your@email.com" required>
            <button type="submit">Subscribe</button>
        </form>
        <div id="subscribe-message"></div>
        <?php endif; ?>
    </div>
    
    <div class="footer">
        <?php echo esc_html(get_bloginfo('name')); ?>
    </div>
    
    <script>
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
            .then(r => r.json())
            .then(data => {
                messageEl.style.background = data.success ? 'rgba(16,185,129,0.2)' : 'rgba(239,68,68,0.2)';
                messageEl.textContent = data.data.message;
                if (data.success) form.reset();
            });
        });
    })();
    </script>
</body>
</html>
