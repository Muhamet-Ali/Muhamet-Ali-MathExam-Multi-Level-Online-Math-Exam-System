<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            direction: rtl;
            padding: 20px;
        }

        .main-title {
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }

        .main-title h1 {
            font-size: 42px;
            font-weight: bold;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .main-title p {
            font-size: 20px;
            opacity: 0.9;
            font-weight: 300;
        }

        .dashboard-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            max-width: 800px;
            width: 100%;
            padding: 20px;
        }

        .button-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .button-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            border-color: #3498db;
        }

        .student-login .button-card {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
        }

        .show-students .button-card {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
        }

        .button-card .icon {
            font-size: 50px;
            margin-bottom: 20px;
            display: block;
        }

        .button-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .button-card p {
            font-size: 16px;
            line-height: 1.6;
            opacity: 0.9;
            margin-bottom: 25px;
        }

        .button-card a {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 25px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            display: inline-block;
        }

        .button-card a:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.8);
            transform: scale(1.05);
        }

        .student-login .button-card a:hover {
            background: rgba(255, 255, 255, 1);
            color: #2980b9;
        }

        .show-students .button-card a:hover {
            background: rgba(255, 255, 255, 1);
            color: #229954;
        }

        @media (max-width: 768px) {
            .main-title h1 {
                font-size: 32px;
            }

            .main-title p {
                font-size: 16px;
            }

            .dashboard-container {
                grid-template-columns: 1fr;
                gap: 30px;
                padding: 15px;
            }

            .button-card {
                padding: 30px 20px;
            }

            .button-card .icon {
                font-size: 40px;
            }

            .button-card h3 {
                font-size: 20px;
            }

            .button-card p {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <div class="main-title">
        <h1>لوحة التحكم الإدارية</h1>
        <p>نظام إدارة الطلاب والمسابقات</p>
    </div>

    <div class="dashboard-container">

        <div class="student-login">
            <div class="button-card">
                <span class="icon">👨‍🎓</span>
                <h3>دخول الطلاب</h3>
                <p>الوصول إلى نظام تسجيل دخول الطلاب وإدارة الحسابات الطلابية</p>
                <a href="{{ route('admin.studentAdd') }}">تسجيل دخول الطلاب</a>
            </div>
        </div>

        <div class="show-students">
            <div class="button-card">
                <span class="icon">👥</span>
                <h3>عرض الطلاب</h3>
                <p>مشاهدة قائمة جميع الطلاب المسجلين وإدارة بياناتهم الشخصية</p>
                <a href="{{ route('admin.studentsShow') }}">عرض قائمة الطلاب</a>
            </div>
        </div>
        <div class="show-students">
            <div class="button-card">
                <span class="icon">❓</span>
                <h3>عرض الاسأله</h3>
                <p>مشاهدة قائمة جميع الاساله وتعديلهم واضافه اساله جديده</p>
                <a href="{{ route('admin.questionShow') }}">عرض قائمة الاساله</a>
            </div>
        </div>
    </div>
</body>

</html>