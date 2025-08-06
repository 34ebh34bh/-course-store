<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Уроки курса: {{ $course->title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .lesson-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .lesson-title {
            font-size: 18px;
            font-weight: bold;
        }

        .view-button {
            background-color: #4CAF50;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .view-button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Уроки курса: {{ $course->title }}</h2>
    <p>{{ $course->description }}</p>

    @forelse($lessons as $lesson)
        <div class="lesson-card">
            <div class="lesson-title">{{ $lesson->title }}</div>
            <a href="{{ route('lesson.show', $lesson->id) }}" class="view-button">Перейти</a>
        </div>
    @empty
        <p>Уроков в этом курсе пока нет.</p>
    @endforelse
</div>
</body>
</html>
