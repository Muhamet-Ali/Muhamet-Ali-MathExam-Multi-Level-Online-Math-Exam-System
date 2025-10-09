<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
        }


        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        input[type="tel"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.2);
        }

        .password-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
        }

        .generate-btn {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        .generate-btn:hover {
            background: linear-gradient(45deg, #218838, #1ba085);
            transform: translateY(-2px);
        }

        .password-display {
            background: white;
            border: 2px solid #28a745;
            padding: 15px;
            border-radius: 8px;
            font-size: 20px;
            font-weight: bold;
            color: #28a745;
            display: none;
            letter-spacing: 2px;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .submit-btn:hover {
            background: linear-gradient(45deg, #5a6fd8, #6a4190);
            transform: translateY(-2px);
        }

        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        .Cancel-btn {
            margin: 5px;
            width: 400px;
            font-weight: bold;
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>👨‍🎓 Add New Student</h2>

        <form action="{{ route('admin.insertStudent') }}" method="POST" id="studentForm">
            @csrf

            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" name="name" id="name" required>
            </div>

            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" name="age" id="age" min="1" max="100" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" name="phone" id="phone" required>
            </div>

            <!-- LEVEL SEÇİMİ (name="level" olmalı) -->
            <div class="form-group">
                <label for="level">Select Level:</label>
                <select name="level" id="level" required onchange="showExtraOptions()">
                    @foreach($levels as $level)
                        <option value="{{ $level->id }}">
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- TIME SEÇİMİ (name="time" olmalı) -->
            <div class="form-group">
                <label for="time">Select Time:</label>
                <select name="time" id="time" required>
                    <option value="5">5-دقائق</option>
                    <option value="6">6-دقائق</option>
                    <option value="7">7-دقائق</option>
                    <option value="8">8-دقائق</option>
                    <option value="9">9-دقائق</option>
                    <option value="10">10-دقائق</option>
                    <option value="11">11-دقائق</option>
                    <option value="12">12-دقيفه</option>
                </select>
            </div>

            <!-- QUESTION COUNT -->
            <div class="form-group" id="extraOptionsFive" style="margin-top:10px;">
                <label for="question-count">Select count question:</label>
                <select name="question_count" id="subLevel" required>
                    <option value="80">80</option>
                    <option value="100">100</option>
                    <option value="120">120</option>
                    <option value="150">150</option>
                </select>
            </div>

            <div class="password-section">
                <p style="margin-bottom: 15px; color: #666;">Generate unique 5-digit password:</p>
                <button type="button" class="generate-btn" onclick="generatePassword()">
                    🔐 Create Password
                </button>
                <div class="password-display" id="passwordDisplay"></div>
                <input type="hidden" name="password" id="hiddenPassword">
            </div>

            <button type="submit" class="submit-btn" id="submitBtn" disabled>
                ➕ Add Student
            </button>
            <a href="{{ route("admin.dashboard") }}" class="btn btn-danger Cancel-btn">Cancel</a>
        </form>
    </div>

    <script>
        function generatePassword() {
            // Generate random 5-digit number
            const password = Math.floor(10000 + Math.random() * 90000);

            // Display password
            const display = document.getElementById('passwordDisplay');
            const hiddenInput = document.getElementById('hiddenPassword');
            const submitBtn = document.getElementById('submitBtn');

            display.textContent = password;
            display.style.display = 'block';
            hiddenInput.value = password;

            // Enable submit button
            submitBtn.disabled = false;

            // Change button text
            document.querySelector('.generate-btn').textContent = '🔄 Generate New Password';
        }

    </script>
</body>

</html>