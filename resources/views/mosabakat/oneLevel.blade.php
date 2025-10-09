<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: 'Amiri', 'Times New Roman', serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* YENİ - Üst bilgi çubuğu */
        .info-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(45deg, #a29bfe, #6c5ce7);
            color: white;
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            font-size: 16px;
            font-weight: bold;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .info-label {
            font-size: 12px;
            opacity: 0.8;
            margin-bottom: 3px;
        }

        .info-value {
            font-size: 18px;
            font-weight: bold;
        }

        /* YENİ - Zamanlayıcı özel stil */
        .timer {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 12px;
            border-radius: 10px;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .timer.warning {
            background: rgba(255, 107, 107, 0.9);
            border-color: #ff6b6b;
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        h4 {
            color: #333;
            font-size: 24px;
            text-align: center;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 18px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 15px;
            font-size: 18px;
            border: 3px solid #667eea;
            border-radius: 15px;
            box-sizing: border-box;
            font-family: 'Amiri', 'Times New Roman', serif;
            text-align: right;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .submit-btn {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 20px;
            border-radius: 25px;
            cursor: pointer;
            font-family: 'Amiri', 'Times New Roman', serif;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s;
        }

        .cancel-btn {
            background: linear-gradient(45deg, #74b9ff, #0984e3);
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 20px;
            border-radius: 25px;
            cursor: pointer;
            font-family: 'Amiri', 'Times New Roman', serif;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .submit-btn:hover,
        .cancel-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- YENİ - Bilgi çubuğu -->
        <div class="info-bar">
            <div class="info-item">
                <div class="info-label">السؤال</div>
                <div class="info-value">{{ session('questionCount') }}/{{ $count }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">الصحيح</div>
                <div class="info-value">{{ session('levelOneScore', 0) }}</div>
            </div>
            <!-- YENİ - BUNU YENİ EKLEDİK DİYE ZAMAN İÇİN DİYE -->
            <div class="info-item">
                <div class="info-label">الوقت المتبقي</div>
                <div class="info-value timer" id="timer"></div>
            </div>

        </div>
        <h4>
            @foreach(explode('|', $question->question) as $line)
                {{ $line }} <br>
            @endforeach
        </h4>

        <form method="POST" action="{{ route('mosabakat.nextQuestionOne', $question->id) }}" id="questionForm">
            @csrf
            <div class="form-group">

                <input type="text" name="answer" id="answer" inputmode="numeric" pattern="[0-9]*"
                    placeholder="اكتب إجابتك هنا..." required>
            </div>

            <div class="buttons">
                <button type="submit" class="submit-btn">إرسال الإجابة 🚀</button>

            </div>
        </form>
    </div>


    <script>
        @php
            use App\Models\User;
            $user = User::findOrFail(Auth()->user()->id);
            $count = $user->question_count;
            $time = $user->time;
        @endphp

        @if(session('reset_timer'))
            localStorage.removeItem("examEndTime");
        @endif

        let minutesAllowed = {{ $time }}; // Örn: 7
        let endTime = localStorage.getItem("examEndTime");

        // Eğer daha önce yoksa, yeni süre başlat
        if (!endTime) {
            endTime = new Date().getTime() + minutesAllowed * 60 * 1000;
            localStorage.setItem("examEndTime", endTime);
        } else {
            endTime = parseInt(endTime);
        }

        let timerElem = document.getElementById('timer');

        let timerInterval = setInterval(() => {
            let now = new Date().getTime();
            let distance = endTime - now;

            if (distance <= 0) {
                clearInterval(timerInterval); timerElem.innerText = "00:00";
                localStorage.removeItem("examEndTime"); // süre bittiğinde temizle
                window.location.href = "{{ route('mosabakat.levelOneFinish') }}"; return;
            } let minutes = Math.floor(distance /
                (1000 * 60)); let seconds = Math.floor((distance % (1000 * 60)) / 1000);
            timerElem.innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }, 1000);
    </script>
</body>

</html>