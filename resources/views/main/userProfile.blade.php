<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .bigContainer {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .profile-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        h2 {
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .user-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: left;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 10px;
            background: white;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .info-label {
            font-weight: bold;
            color: #333;
        }

        .info-value {
            color: #667eea;
            font-weight: bold;
        }

        .back-btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .back-btn:hover {
            background: linear-gradient(45deg, #5a6fd8, #6a4190);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        @media (max-width: 480px) {
            .profile-container {
                padding: 30px 20px;
            }

            .info-row {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>

<body>
    @include('layout.header')
    <div class="bigContainer">
        <div class="profile-container">
            <h2>👤 User Profile</h2>

            <div class="user-info">
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ $user->name }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Age:</span>
                    <span class="info-value">{{ $user->age }} years old</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $user->phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">level:</span>
                    <span class="info-value">{{ $user->level_id }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $user->question_count }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Password:</span>
                    <span class="info-value">{{ $user->plain_password }}</span>
                </div>
            </div>

            <a href="{{ route('main.home') }}" class="back-btn">
                🏠 Back to Home
            </a>
        </div>
    </div>
    @include('layout.footer')
</body>

</html>