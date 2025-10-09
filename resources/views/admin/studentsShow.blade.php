<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>

<body style="background-color:#d9d9d9;">

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Students Management</h2>
            <a href="{{ route('admin.studentAdd') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add New Student
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-danger">
                Cancel
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr style="height: 55px;">
                        <th style="font-size: 1.1rem; padding: 15px;">Student Name</th>
                        <th style="font-size: 1.1rem; padding: 15px;">Age</th>
                        <th style="font-size: 1.1rem; padding: 15px;">Current Level</th>
                        <th style="font-size: 1.1rem; padding: 15px;">Password</th>
                        <th style="font-size: 1.1rem; padding: 15px;">Scores & Levels</th>
                        <th style="font-size: 1.1rem; padding: 15px;">Question Count</th>
                        <th style="font-size: 1.1rem; padding: 15px;">Time</th>
                        <th style="font-size: 1.1rem; padding: 15px;">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $user)
                        <tr style="height: 60px;">
                            <td style="font-size: 1.1rem; padding: 20px 15px; font-weight: 500;">
                                {{ $user->name }}
                            </td>
                            <td style="font-size: 1rem; padding: 20px 15px;">
                                {{ $user->age }}
                            </td>
                            <td style="font-size: 1rem; padding: 20px 15px;">
                                {{ $user->Level->name ?? 'N/A' }}
                            </td>
                            <td style="font-size: 1rem; padding: 20px 15px;">
                                {{ $user->plain_password }}
                            </td>
                            <td style="font-size: 1rem; padding: 20px 15px;">
                                @foreach($user->Score as $score)
                                    <span class="badge bg-primary me-2"
                                        style="padding: 10px 12px; display: inline-block; margin-bottom: 3px;">
                                        {{ $score->score }} (Level {{ $score->Level->name ?? 'N/A' }})
                                    </span>
                                @endforeach
                            </td>
                            <td style="font-size: 1rem; padding: 20px 15px;">
                                {{ $user->question_count }}
                            </td>
                            <td style="font-size: 1rem; padding: 20px 15px;">
                                {{ $user->time }}
                            </td>
                            <td style="padding: 20px 15px;" class="otd">
                                <a href="{{ route('admin.deleteStudent', $user->id) }}" class="btn btn-danger me-2"
                                    style="padding: 8px 12px;"
                                    onclick="return confirm('هل أنت متأكد من رغبتك في حذف هذا الطالب؟')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>

                                <a href="{{ route('admin.editStudent', $user->id) }}" class="btn btn-warning"
                                    style="padding: 8px 12px;">
                                    <i class="fa-solid fa-user-pen"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>