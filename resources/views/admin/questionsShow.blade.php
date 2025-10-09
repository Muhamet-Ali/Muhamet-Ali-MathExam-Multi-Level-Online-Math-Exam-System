<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الأسئلة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }

        .container {
            max-width: 1200px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            color: #2c3e50;
            font-weight: 600;
            margin: 0;
        }

        .buttons-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .level-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .level-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .level-btn.active {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            transform: translateY(-2px);
        }

        .level-content {
            display: none;
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .level-content.active {
            display: block;
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .add-question-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .add-question-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .table-container {
            max-height: 500px;
            overflow-y: auto;
            overflow-x: hidden;
            border-radius: 10px;
            border: 1px solid #e9ecef;
        }

        .table {
            width: 100%;
            table-layout: fixed;
            word-wrap: break-word;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            position: sticky;
            top: 0;
            background: #667eea;
            color: white;
            padding: 12px;
            z-index: 5;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }


        .table thead th:first-child {
            border-top-right-radius: 10px;
        }

        .table thead th:last-child {
            border-top-left-radius: 10px;
        }

        .table tbody tr {
            transition: background-color 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .btn-edit {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border: none;
            color: #8b4513;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .btn-edit:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            color: #8b4513;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            border: none;
            color: #dc3545;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            color: #dc3545;
        }

        .empty-message {
            text-align: center;
            color: #6c757d;
            padding: 40px;
            font-style: italic;
        }

        .table-container::-webkit-scrollbar {
            width: 8px;
        }

        .table-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }

        .table-container::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }

        /* --- Mobile Responsive Table CSS --- */
        @media (max-width: 768px) {
            .table-container {
                border: none;
                /* remove container border on mobile */
            }

            .table {
                width: 100%;
                border: none;
                /* remove table border */
            }

            .table thead {
                display: none;
                /* hide the table header */
            }

            .table tbody,
            .table tr,
            .table td {
                display: block;
                /* make all parts of the row stack vertically */
                width: 100%;
                box-sizing: border-box;
                /* ensure padding/border don't cause overflow */
            }

            .table tr {
                margin-bottom: 1rem;
                border: 1px solid #ccc;
                /* add a border to each "card" */
                border-radius: 10px;
                padding: 10px;
                background-color: white;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            }

            .table td {
                text-align: right;
                /* right-align the data for Arabic */
                border-bottom: none;
                /* remove border between data points */
                padding: 5px 0;
                position: relative;
                padding-right: 120px;
                /* space for the label */
            }

            .table td::before {
                content: attr(data-label);
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
                font-weight: bold;
                color: #555;
            }

            /* Assign labels to each cell */
            .table tr td:nth-of-type(1)::before {
                content: "ألرقم";
            }

            .table tr td:nth-of-type(2)::before {
                content: "السؤال";
            }

            .table tr td:nth-of-type(3)::before {
                content: "الإجابة";
            }

            .table tr td:nth-of-type(4)::before {
                content: "رقم القاعدة";
            }

            .table tr td:nth-of-type(5)::before {
                content: "الإجراءات";
            }

            .action-buttons {
                justify-content: flex-start;
                /* align buttons to the right for Arabic */
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-question-circle me-3"></i>نظام إدارة الأسئلة</h1>
        </div>

        <div class="buttons-container">
            <button class="level-btn" onclick="showLevel(1, this)">أسئلة المستوى الأول</button>
            <button class="level-btn" onclick="showLevel(2, this)">أسئلة المستوى الثاني</button>
            <button class="level-btn" onclick="showLevel(3, this)">أسئلة المستوى الثالث</button>
            <button class="level-btn" onclick="showLevel(4, this)">أسئلة المستوى الرابع</button>
            <button class="level-btn" onclick="showLevel(5, this)">أسئلة المستوى الخامس</button>
            <button class="level-btn" onclick="showLevel(6, this)">أسئلة المستوى السادس</button>
            <button class="level-btn" onclick="showLevel(7, this)">أسئلة المستوى السابع</button>
        </div>

        <div id="level1" class="level-content">
            <a href="#">
                <button class="btn add-question-btn">
                    <i class="fas fa-plus me-2"></i>إضافة سؤال جديد
                </button>
            </a>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 40%;">ألرقم</th>
                            <th style="width: 40%;">السؤال</th>
                            <th style="width: 30%;">الإجابة</th>
                            <th style="width: 15%;">رقم القاعدة</th>
                            <th style="width: 15%;">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($one as $o)
                            <tr>
                                <td>{{ $o->id }}</td>
                                <td>{{ $o->question }}</td>
                                <td>{{ $o->answer }}</td>
                                <td>{{ $o->question_id}}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.edit', ['level' => $o->level_id, 'id' => $o->id]) }}"
                                            class="btn-edit">Edit</a>
                                        <a href="{{ route('admin.delete', ['level' => $o->level_id, 'id' => $o->id]) }}"
                                            class="btn-delete">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div id="level2" class="level-content">
            <a href="#">
                <button class="btn add-question-btn">
                    <i class="fas fa-plus me-2"></i>إضافة سؤال جديد
                </button>
            </a>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 40%;">ألرقم</th>
                            <th style="width: 40%;">السؤال</th>
                            <th style="width: 30%;">الإجابة</th>
                            <th style="width: 15%;">رقم القاعدة</th>
                            <th style="width: 15%;">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($two as $o)
                            <tr>
                                <td>{{ $o->id }}</td>
                                <td>{{ $o->question }}</td>
                                <td>{{ $o->answer }}</td>
                                <td>{{ $o->question_id}}</td>
                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('admin.delete', ['level' => $o->level_id, 'id' => $o->id]) }}"
                                            class="btn-delete">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

      
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showLevel(levelNum, button) {
            // Hide all level contents
            const allLevels = document.querySelectorAll('.level-content');
            allLevels.forEach(level => {
                level.classList.remove('active');
            });

            // Remove active class from all buttons
            const allButtons = document.querySelectorAll('.level-btn');
            allButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected level
            const selectedLevel = document.getElementById('level' + levelNum);
            if (selectedLevel) {
                selectedLevel.classList.add('active');
                button.classList.add('active');
            }
        }
    </script>
</body>

</html>