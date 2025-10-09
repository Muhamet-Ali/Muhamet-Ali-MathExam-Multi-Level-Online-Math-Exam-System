<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتيجة المسابقة</title>
    <style>
        body {
            font-family: 'Amiri', 'Times New Roman', serif;
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .trophy {
            font-size: 80px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-10px);
            }

            60% {
                transform: translateY(-5px);
            }
        }

        h1 {
            color: #ff6b6b;
            font-size: 36px;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .score-box {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin: 30px 0;
            font-size: 24px;
            font-weight: bold;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 25px;
            font-size: 18px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-family: 'Amiri', 'Times New Roman', serif;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-home {
            background: linear-gradient(45deg, #74b9ff, #0984e3);
            color: white;
        }

        .btn-replay {
            background: linear-gradient(45deg, #55a3ff, #003d82);
            color: white;
        }

        .btn-errors {
            background: linear-gradient(45deg, #ff7675, #d63031);
            color: white;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .errors-panel {
            display: none;
            background: #fff5f5;
            border: 2px solid #ff7675;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            text-align: right;
        }

        .errors-panel h3 {
            color: #d63031;
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }

        .error-question {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 10px;
            border-right: 4px solid #ff7675;
            line-height: 1.6;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }

        .stat-item {
            background: linear-gradient(45deg, #fdcb6e, #e17055);
            color: white;
            padding: 20px;
            border-radius: 15px;
            font-size: 16px;
            font-weight: bold;
        }

        .fireworks {
            position: absolute;
            top: 20%;
            left: 10%;
            font-size: 30px;
            animation: twinkle 1.5s infinite;
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: 0;
                transform: scale(0.5);
            }

            50% {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>

<body>
    <div class="fireworks">✨</div>
    <div class="fireworks" style="top: 60%; left: 20%; animation-delay: 1s;">⭐</div>

    <div class="container">
        <div class="trophy">🏆</div>
        <h1>أحسنت! لقد أنهيت المسابقة</h1>

        <div class="score-box">
            <div>نتيجتك النهائية</div>
            <div style="font-size: 36px; margin-top: 10px;">
                {{ $score ?? 0 }}
                من 120 نقطة
            </div>
        </div>

        <div class="stats">
            <div class="stat-item">
                <div>الأسئلة المجابة</div>
                <div style="font-size: 20px;">
                    {{ $questionCount ?? 0 }}
                </div>
            </div>
            <div class="stat-item">
                <div>الإجابات الصحيحة</div>
                <div style="font-size: 20px;">
                    {{ $score ?? 0 }}
                </div>
            </div>
            <div class="stat-item">
                <div>الإجابات الخاطئة</div>
                <div style="font-size: 20px;">
                    {{ count($falseQuestions ?? []) }}
                </div>
            </div>
        </div>

        <div class="buttons">
            <a href="{{ route('main.home') }}" class="btn btn-home">🏠 العودة للقائمة الرئيسية</a>
            <a href="{{ route('mosabakat.startQuizThree') }}" class="btn btn-replay">🔄 لعب مرة أخرى</a>
            <button class="btn btn-errors" onclick="toggleErrors()">❌ عرض الأخطاء</button>
        </div>

        @if(isset($falseQuestions) && count($falseQuestions) > 0)
            <div id="errorsPanel" class="errors-panel">
                <h3>الأسئلة التي أخطأت فيها:</h3>
                @foreach($falseQuestions as $falseQuestion)
                    <div class="error-question">
                        @foreach(explode('|', $falseQuestion) as $line)
                            {{ $line }} <br>
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        function toggleErrors() {
            const panel = document.getElementById('errorsPanel');
            if (panel.style.display === 'none' || panel.style.display === '') {
                panel.style.display = 'block';
            } else {
                panel.style.display = 'none';
            }
        }
    </script>
</body>

</html>