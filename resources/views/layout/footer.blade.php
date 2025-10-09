<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer للأطفال</title>
    <style>
        .footer {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #6c7ce7 0%, #a8b6f5 100%);
            padding: 40px 0 20px 0;
            color: white;
            position: relative;
            overflow: hidden;
            margin: 0;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: -10px;
            left: 0;
            right: 0;
            height: 20px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"><path d="M0,60 Q300,0 600,60 T1200,60 V120 H0 Z" fill="white"/></svg>') no-repeat center;
            background-size: cover;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
            margin-bottom: 30px;
        }

        .footer-logo {
            text-align: center;
        }

        .logo-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.6);
            background: white;
            padding: 10px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .logo-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .logo-title {
            font-size: 28px;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            margin-bottom: 10px;
        }

        .logo-subtitle {
            font-size: 16px;
            opacity: 0.9;
        }

        .contact-info {
            text-align: center;
        }

        .contact-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .contact-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.15);
            padding: 15px 20px;
            border-radius: 25px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .contact-item:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .contact-icon {
            font-size: 24px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        .contact-text {
            font-size: 18px;
            font-weight: bold;
        }

        .whatsapp-link {
            color: inherit;
            text-decoration: none;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 2px solid rgba(255, 255, 255, 0.3);
            font-size: 16px;
            opacity: 0.9;
        }

        .stars {
            position: absolute;
            color: rgba(255, 255, 255, 0.6);
            animation: twinkle 3s infinite;
            font-size: 20px;
        }

        .stars:nth-child(1) {
            top: 20%;
            right: 10%;
            animation-delay: 0s;
        }

        .stars:nth-child(2) {
            top: 60%;
            right: 85%;
            animation-delay: 1s;
        }

        .stars:nth-child(3) {
            top: 30%;
            right: 70%;
            animation-delay: 2s;
        }

        .stars:nth-child(4) {
            top: 80%;
            right: 20%;
            animation-delay: 1.5s;
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: 0.3;
                transform: scale(1);
            }

            50% {
                opacity: 1;
                transform: scale(1.2);
            }
        }

        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
                text-align: center;
            }

            .logo-image {
                width: 100px;
                height: 100px;
            }

            .logo-title {
                font-size: 24px;
            }

            .contact-title {
                font-size: 20px;
            }

            .contact-item {
                flex-direction: column;
                gap: 8px;
            }

            .contact-text {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
    <footer class="footer">
        <div class="stars">✨</div>
        <div class="stars">⭐</div>
        <div class="stars">🌟</div>
        <div class="stars">💫</div>

        <div class="footer-container">
            <div class="footer-content">
                <!-- Logo Section -->
                <div class="footer-logo">
                    <div class="logo-image">
                        <img src="{{ asset('images/WhatsApp Image 2025-08-23 at 18.02.19_281010a9.jpg') }}"
                            alt="سوبر اكتيفيتي ماث">
                    </div>
                    <div class="logo-title">سوبر اكتيفيتي ماث</div>
                    <div class="logo-subtitle">🎓 التعلم ممتع ومفيد مع الرياضيات! 🎓</div>
                </div>

                <!-- Contact Info -->
                <div class="contact-info">
                    <div class="contact-title">📞 تواصل معنا</div>

                    <a href="https://wa.me/963934584674" class="whatsapp-link" target="_blank">
                        <div class="contact-item">
                            <span class="contact-icon">📱</span>
                            <div class="contact-text">واتساب: 963 934 584 674</div>
                        </div>
                    </a>

                    <div class="contact-item">
                        <span class="contact-icon">📧</span>
                        <div class="contact-text">البريدsa.alzain@gmail.com</div>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon">📍</span>
                        <div class="contact-text">الموالموقع سوريا حمص</div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>© 2025 سوبر اكتيفيتي ماث - جميع الحقوق محفوظة 🌟</p>
                <p>صُنع بحب للأطفال الأذكياء 💖</p>
            </div>
        </div>
    </footer>
</body>

</html>