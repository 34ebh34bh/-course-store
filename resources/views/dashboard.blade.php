<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Курсы') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="p-6 text-gray-900 dark:text-gray-100">

                        @if($Courses->isEmpty())
                            <div class="text-gray-500 dark:text-gray-400">Курсов пока что нет</div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($Courses as $course)
                                    <div class="bg-white rounded-2xl shadow-md overflow-hidden dark:bg-gray-800">
                                        <div class="aspect-w-16 aspect-h-9">
                                            <img src="{{ asset($course->ImageCourse) }}" alt="{{ $course->title }}" class="object-cover w-full h-full rounded-t-xl">
                                        </div>

                                        <div class="p-4 space-y-2">
                                            <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ $course->title }}</h2>
                                            <p class="text-gray-600 dark:text-gray-300 text-sm">{{ Str::limit($course->description, 100) }}</p>
                                            <div class="text-lg font-semibold text-blue-600 dark:text-blue-400">
                                                {{ number_format($course->price, 2, ',', ' ') }} ₽
                                            </div>

                                            <a href="{{ route('show.courses', $course->id) }}" class="inline-block mt-2 text-sm text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg">
                                                Подробнее
                                            </a>

                                            @can('teacher_update')
                                            <a href="{{ route('update.courses', $course->id) }}" class="inline-block mt-2 text-sm text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg">
                                                Редактировать
                                            </a>
                                            @endcan

                                            @can('teacher_delete')
                                            <form action="{{ route('destroy.courses', $course->id) }}" method="post" class="inline-block mt-2">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="text-sm text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg">
                                                    Удалить
                                                </button>
                                            </form>
                                            @endcan

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
