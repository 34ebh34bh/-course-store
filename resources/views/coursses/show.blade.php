<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <title>{{ $course->title }} — Курс</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

<div class="bg-white rounded-2xl shadow-lg max-w-4xl w-full overflow-hidden">
    <img src="{{ asset($course->ImageCourse) }}" alt="{{ $course->title }}" class="object-cover w-full h-64 rounded-t-xl">
    <div class="p-8">
        <h1 class="text-3xl font-bold mb-4 text-gray-900">{{ $course->title }}</h1>
        <p class="text-gray-700 mb-6 whitespace-pre-line">{{ $course->description }}</p>
        <div class="text-2xl font-semibold text-blue-600 mb-8">
            {{ number_format($course->price, 2, ',', ' ') }} ₽
        </div>

        <div class="flex gap-4">
            <a href="{{ route('dashboard') }}" class="inline-block bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded transition">
                ← Назад к курсам
            </a>
            @auth
                @unless(auth()->user()->purchasedCourses->contains($course->id))
                    <form action="{{ route('purchase', $course->id) }}" method="GET">
                        <button type="submit">Купить курс</button>
                    </form>
                @else
                    <p>Вы уже приобрели этот курс.</p>
                @endunless
            @else
                <a href="{{ route('login') }}">Войдите, чтобы купить курс</a>
            @endauth
{{--            <a href="{{'#'}}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded transition">--}}
{{--                Купить--}}
{{--            </a>--}}
        </div>

        <h2 class="text-2xl font-bold mt-10 mb-4 text-gray-800">Уроки курса</h2>
        @forelse($course->lessons as $lesson)
            <div class="mb-4 p-4 bg-gray-50 rounded-xl shadow-inner border border-gray-200">
                <div class="text-lg font-semibold text-gray-900">{{ $lesson->title }}</div>
                <div class="text-sm text-blue-600 mt-1">+ ДЗ </div>
            </div>
        @empty
            <p class="text-gray-500">Уроков пока нет.</p>
        @endforelse
    </div>
</div>



</body>
</html>
