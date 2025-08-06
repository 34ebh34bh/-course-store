<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои курсы</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .course {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            padding: 15px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h1>Мои курсы</h1>

@forelse($courses as $course)
    <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;">
        <h3>{{ $course->title }}</h3>
        <p>{{ $course->description }}</p>

        <form action="{{ route('course.lessons', $course->id) }}" method="GET">
            <button type="submit">Перейти к урокам</button>
        </form>
    </div>
@empty
    <p>Вы ещё не приобрели ни одного курса.</p>
@endforelse

</body>
</html>
