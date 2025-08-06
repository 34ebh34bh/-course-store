<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создание курса</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">
<a href="{{route('dashboard')}}">назад</a>
<div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-xl">
    <h1 class="text-2xl font-bold mb-6 text-center">Создать урок</h1>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('store.lessons') }}" method="post" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label for="title" class="block font-medium text-gray-700">id курса</label>
            <input type="text" name="course_id" id="title" required
                   class="mt-1 w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
            <label for="title" class="block font-medium text-gray-700">Название урока</label>
            <input type="text" name="title" id="title" required
                   class="mt-1 w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
            <label for="description" class="block font-medium text-gray-700">Описание</label>
            <textarea name="description" id="description" rows="4" required
                      class="mt-1 w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
        </div>

        <div>
            <label for="description" class="block font-medium text-gray-700">Домашнее задание</label>
            <textarea name="home_work" id="description" rows="4" required
                      class="mt-1 w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
        </div>

        <div>
            <label for="image" class="block font-medium text-gray-700">Изображение к уроку</label>
            <input type="file" name="ImageLessons" id="image"
                   class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0
                              file:text-sm file:font-semibold
                              file:bg-blue-50 file:text-blue-700
                              hover:file:bg-blue-100">
        </div>

        <div>
            <label for="image" class="block font-medium text-gray-700">Видео к уроку</label>
            <input type="file" name="VideoLessons" id="image"
                   class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0
                              file:text-sm file:font-semibold
                              file:bg-blue-50 file:text-blue-700
                              hover:file:bg-blue-100">
        </div>

        <button type="submit"
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
            Создать курс
        </button>
    </form>
</div>

</body>
</html>
