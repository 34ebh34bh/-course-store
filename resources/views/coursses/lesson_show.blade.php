<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $lesson->title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f9f9f9;
        }
        .lesson-container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        img {
            max-width: 100%;
            margin: 15px 0;
        }
        video {
            width: 100%;
            margin: 15px 0;
        }
    </style>
</head>
<body>
<div class="lesson-container">
    <h1>{{ $lesson->title }}</h1>
    <p><strong>Описание:</strong> {{ $lesson->description }}</p>

    @if($lesson->home_work)
        <p><strong>Домашнее задание:</strong> {{ $lesson->home_work }}</p>
    @endif

    @if($lesson->ImageLessons)
        <div>
            <strong>Изображение урока:</strong><br>
            <img src="{{ asset($lesson->ImageLessons) }}" alt="Изображение урока">
        </div>
    @endif

    @if($lesson->VideoLessons)
        <div>
            <strong>Видео урока:</strong><br>
            <video controls>
                <source src="{{ asset($lesson->VideoLessons) }}" type="video/mp4">
                Ваш браузер не поддерживает видео.
            </video>
        </div>
    @endif
</div>
</body>
</html>
