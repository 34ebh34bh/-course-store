<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <style>
        .email-container {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            color: #333;
        }

        h1 {
            color: #007bff;
        }

        .cta {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .cta:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
<div class="email-container">
    <h1>🎉 Вышел новый курс!</h1>

    <p>Появился новый курс: <strong>{{ $course->title }}</strong></p>

    @if (!empty($course->description))
        <p><em>{{ $course->description }}</em></p>
    @endif

    <a href="{{ url("/course/show/{$course->id}") }}" class="cta">📘 Посмотреть курс</a>

    <p style="margin-top: 30px; font-size: 0.9em;">Не пропустите новые знания!</p>
</div>
</body>
</html>
