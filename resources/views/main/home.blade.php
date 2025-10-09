<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>

<body>
    @include('layout.header')

    <main>
        <style>
            body {
                font-family: 'Comic Sans MS', cursive, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }

            .welcome-section {
                padding: 80px 0;
                min-height: 80vh;
                display: flex;
                align-items: center;
            }

            .welcome-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border-radius: 30px;
                padding: 50px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
                text-align: center;
                border: 3px solid rgba(255, 255, 255, 0.3);
            }

            .welcome-title {
                font-size: 48px;
                font-weight: bold;
                color: #333;
                margin-bottom: 20px;
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            }

            .welcome-subtitle {
                font-size: 24px;
                color: #666;
                margin-bottom: 40px;
                line-height: 1.6;
            }

            .user-info {
                background: linear-gradient(45deg, #667eea, #764ba2);
                color: white;
                padding: 20px;
                border-radius: 20px;
                margin-bottom: 40px;
                font-size: 20px;
                font-weight: bold;
            }

            .level-info {
                font-size: 28px;
                margin-bottom: 15px;
            }

            .start-btn {
                background: linear-gradient(45deg, #ff6b6b, #feca57);
                border: none;
                color: white;
                padding: 20px 40px;
                font-size: 22px;
                font-weight: bold;
                border-radius: 50px;
                box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                text-decoration: none;
                display: inline-block;
                position: relative;
                overflow: hidden;
            }

            .start-btn:before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
                transition: left 0.5s;
            }

            .start-btn:hover:before {
                left: 100%;
            }

            .start-btn:hover {
                transform: translateY(-5px) scale(1.05);
                box-shadow: 0 15px 40px rgba(255, 107, 107, 0.6);
                background: linear-gradient(45deg, #ff5252, #ffb300);
            }

            .start-btn:active {
                transform: translateY(-2px) scale(1.02);
            }

            .whatsapp-btn {
                background: linear-gradient(45deg, #25D366, #128C7E);
                border: none;
                color: white;
                padding: 20px 40px;
                font-size: 22px;
                font-weight: bold;
                border-radius: 50px;
                box-shadow: 0 10px 30px rgba(37, 211, 102, 0.4);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                text-decoration: none;
                display: inline-block;
                position: relative;
                overflow: hidden;
            }

            .whatsapp-btn:before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
                transition: left 0.5s;
            }

            .whatsapp-btn:hover:before {
                left: 100%;
            }

            .whatsapp-btn:hover {
                transform: translateY(-5px) scale(1.05);
                box-shadow: 0 15px 40px rgba(37, 211, 102, 0.6);
                background: linear-gradient(45deg, #20BA5A, #0F7C6C);
                color: white;
            }

            .whatsapp-btn:active {
                transform: translateY(-2px) scale(1.02);
            }

            .decorative-elements {
                position: absolute;
                width: 100%;
                height: 100%;
                pointer-events: none;
                overflow: hidden;
            }

            .floating-shape {
                position: absolute;
                opacity: 0.1;
                animation: float 6s ease-in-out infinite;
            }

            .shape1 {
                top: 10%;
                left: 10%;
                font-size: 60px;
                animation-delay: 0s;
            }

            .shape2 {
                top: 20%;
                right: 10%;
                font-size: 40px;
                animation-delay: 2s;
            }

            .shape3 {
                bottom: 20%;
                left: 15%;
                font-size: 50px;
                animation-delay: 4s;
            }

            .shape4 {
                bottom: 30%;
                right: 20%;
                font-size: 35px;
                animation-delay: 1s;
            }

            @keyframes float {

                0%,
                100% {
                    transform: translateY(0px) rotate(0deg);
                }

                50% {
                    transform: translateY(-20px) rotate(10deg);
                }
            }

            .stats-section {
                display: flex;
                justify-content: space-around;
                margin: 30px 0;
                flex-wrap: wrap;
                gap: 20px;
            }

            .stat-item {
                background: rgba(102, 126, 234, 0.1);
                padding: 15px 25px;
                border-radius: 15px;
                text-align: center;
                min-width: 120px;
            }

            .stat-number {
                font-size: 24px;
                font-weight: bold;
                color: #667eea;
            }

            .stat-label {
                font-size: 14px;
                color: #666;
                margin-top: 5px;
            }

            .guest-section {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border-radius: 30px;
                padding: 50px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
                text-align: center;
                border: 3px solid rgba(255, 255, 255, 0.3);
            }

            .guest-title {
                font-size: 42px;
                font-weight: bold;
                color: #333;
                margin-bottom: 20px;
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            }

            .guest-subtitle {
                font-size: 22px;
                color: #666;
                margin-bottom: 40px;
                line-height: 1.6;
            }

            @media (max-width: 768px) {

                .welcome-card,
                .guest-section {
                    padding: 30px 20px;
                    margin: 20px;
                }

                .welcome-title,
                .guest-title {
                    font-size: 36px;
                }

                .welcome-subtitle,
                .guest-subtitle {
                    font-size: 18px;
                }

                .start-btn,
                .whatsapp-btn {
                    padding: 15px 30px;
                    font-size: 18px;
                }

                .stats-section {
                    flex-direction: column;
                    align-items: center;
                }
            }
        </style>
        @php
            session()->forget(['levelOneScore', 'levelTwoScore', 'levelThreeScore', 'levelFourScore', 'levelfiveScore', 'levelsixScore', 'levelsevenScore', 'questionCount', 'trueQuestions', 'falseQuestions', 'quiz_end_time']);
        @endphp
        @if(Auth::check())
            <section class="welcome-section">
                <div class="decorative-elements">
                    <div class="floating-shape shape1">🎯</div>
                    <div class="floating-shape shape2">⭐</div>
                    <div class="floating-shape shape3">🎓</div>
                    <div class="floating-shape shape4">📚</div>
                </div>

                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-8">
                            <div class="welcome-card">
                                <h1 class="welcome-title">
                                    🌟 أهلاً وسهلاً
                                    <br>
                                    {{ Auth::user()->name }}! 🌟
                                </h1>

                                <p class="welcome-subtitle">
                                    مرحباً بك في عالم الرياضيات المثير!<br>
                                    استعد لرحلة تعليمية ممتعة مليئة بالتحديات والمكافآت
                                </p>

                                <div class="user-info">
                                    <div class="level-info">
                                        🎯 مستواك الحالي: المستوى {{ Auth::user()->level_id }}
                                    </div>
                                    <div>عدد الأساله: {{ Auth::user()->question_count }} </div>
                                    <div>الوقت: {{ Auth::user()->time }} دقائق</div>
                                </div>
                                @if(Auth::user()->level_id == 1)
                                    <a href="{{ route('mosabakat.startQuizOne') }}" class="start-btn">
                                        🚀 ابدأ رحلة التعلم الآن! 🚀
                                    </a>
                                @elseif(Auth::user()->level_id == 2)
                                    <a href="{{ route('mosabakat.startQuizTwo') }}" class="start-btn">
                                        🚀 ابدأ رحلة التعلم الآن! 🚀
                                    </a>
                                @elseif(Auth::user()->level_id == 3)
                                    <a href="{{ route('mosabakat.startQuizThree') }}" class="start-btn">
                                        🚀 ابدأ رحلة التعلم الآن! 🚀
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        @else
            <section class="welcome-section">
                <div class="decorative-elements">
                    <div class="floating-shape shape1">🎯</div>
                    <div class="floating-shape shape2">⭐</div>
                    <div class="floating-shape shape3">🎓</div>
                    <div class="floating-shape shape4">📚</div>
                </div>

                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-8">
                            <div class="guest-section">
                                <h1 class="guest-title">
                                    🌟 مرحباً بك في سوبر اكتيفيتي ماث! 🌟
                                </h1>

                                <p class="guest-subtitle">
                                    اكتشف عالم الرياضيات المثير والممتع!<br>
                                    للحصول على تجربة تعليمية مخصصة<br>
                                    تواصل معنا عبر واتساب
                                </p>

                                <a href="https://wa.me/963934584674" class="whatsapp-btn" target="_blank">
                                    📱 تواصل معنا عبر واتساب 📱
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </main>

    @include('layout.footer')
</body>

</html>