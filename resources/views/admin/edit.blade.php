<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"],
        input[type="tel"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="tel"]:focus,
        select:focus {
            outline: none;
            border-color: #4CAF50;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-save {
            background-color: #4CAF50;
            color: white;
        }

        .btn-save:hover {
            background-color: #45a049;
        }

        .btn-cancel {
            background-color: #f44336;
            color: white;
        }

        .btn-cancel:hover {
            background-color: #da190b;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Edit Student Information</h1>

        <form action="{{ route('admin.updateStudent', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" value="{{ $user->name }}" required>
            </div>

            <div class="form-group">
                <label for="age">Age:</label>
                <input type="text" id="age" name="age" value="{{ $user->age }}" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" value="{{ $user->phone }}" required>
            </div>

            <div class="form-group">
                <label for="level_id">Level:</label>
                <select id="level_id" name="level_id" required>
                    <option value="">Select Level</option>
                    @foreach($levels as $level)
                        <option value="{{ $level->id }}" {{ $user->level_id == $level->id ? 'selected' : '' }}>
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="time">Select Time:</label>
                <select name="time" id="time" required>
                    <option value="{{ $user->time }}">{{ $user->time }}-دقائق</option>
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
                    <option value="{{ $user->question_count }}">{{ $user->question_count }}</option>
                    <option value="80">80</option>
                    <option value="100">100</option>
                    <option value="120">120</option>
                    <option value="150">150</option>
                </select>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="window.history.back()">Cancel</button>
            </div>
        </form>
    </div>
</body>

</html>