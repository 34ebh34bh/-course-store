<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Events\eventnewcourse; // тут у нас event подключен
use App\Listeners\listnerenewcourse; // тут у нас listener подключён
use Illuminate\Console\Scheduling\Event;

class LessonCoursesController extends Controller
{
    public  function create(course $course) {
        if (Gate::denies('teacher')) {
            abort(403);
        }
        return view('coursses.create', compact("course"));
    }

    public  function store(Request $request, course $course) {
//        dd($request->toArray());
        if (Gate::denies('teacher')) {
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|integer',
            'ImageCourse' => 'required|image|mimes:jpeg,png,jpg|max:20048',
        ]);
        if ($request->hasFile('ImageCourse')) {
            $ImageCoursePath = $request->file('ImageCourse')->store('ImageCourse', 'public');
            $data['ImageCourse'] = "storage/{$ImageCoursePath}";
        }
        else{
            $data['ImageCourse'] = null;
        }
        $data['user_id'] = auth()->id();
        Course::create($data);

        event(new eventnewcourse(auth()->user(), $course)); // тут мы укащали то что это event т укащали гаващвание го и получили все данные получаемые через $data

        return redirect()->route('dashboard')->with('success', 'Courses Created Successfully');
    }

    public function show(course $course)
    {
        return view('coursses.show', compact('course'));
    }

    public function destroy(course $course) {
        if (Gate::denies('teacher_update')) {
            abort(403);
        }
        $course->delete();
        return redirect()->route('dashboard')->with('success', 'Course Deleted Successfully');
    }

    public function update(course $course) {
        if (Gate::denies('teacher_update')) {
            abort(403);
        }
        return view('coursses.update', compact('course'));
    }

    public function edit(Request $request, course $course)
    {
        if (Gate::denies('teacher_update')) {
            abort(403);
        }
        $data = $request->validate([
            'title' => 'string',
            'description' => 'string',
            'price' => 'integer',
            'ImageCourse' => 'image|mimes:jpeg,png,jpg|max:20048',
        ]);
        if ($request->hasFile('ImageCourse')) {
            $ImageCoursePath = $request->file('ImageCourse')->store('ImageCourse', 'public');
            $data['ImageCourse'] = "storage/{$ImageCoursePath}";
        }
        $data['user_id'] = auth()->id();
        $course->update($data);
        return redirect()->route('dashboard')->with('success', 'Courses Created Successfully');
    }

    public function CreateLessons(lesson $lesson)
    {
        if (Gate::denies('teacher')) {
            abort(403);
        }
        return view('coursses.LessonsCreate', compact('lesson'));
    }

    public function StoreLessons(Request $request, lesson $lesson, Course $course) {
        if (Gate::denies('teacher')) {
            abort(403);
        }
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'home_work' => 'string',
            'ImageCourse' => '|image|mimes:jpeg,png,jpg|max:20048',
            'VideoLessons' => '|mimes:mp4,mov,ogg,webm|max:20048',
        ]);

        if ($request->hasFile('ImageLessons')) {
            $ImageLessonsPath = $request->file('ImageLessons')->store('ImageLessons', 'public');
            $data['ImageLessons'] = "storage/{$ImageLessonsPath}";
        }

        if ($request->hasFile('VideoLessons')) {
            $VideoLessonsPath = $request->file('VideoLessons')->store('VideoLessons', 'public');
            $data['VideoLessons'] = "storage/{$VideoLessonsPath}";
        }
        $data['user_id'] = auth()->id();
        $data['course_id'] = $request->course_id; // тут просто сделать вот так черещ рекуест

        lesson::create($data);
        return redirect()->back()->with('success', 'Lessons Created Successfully');
    }

    public function my_course()
    {
//        if (Gate::denies('student_course')) {
//            abort(403);
//        }
        $courses = auth()->user()->purchasedCourses; // тут обрашаемся на свящь в таблицу и там смотри на id курса и id юзера
        return view('coursses.my_course', compact('courses'));
    }

    public function lesson_course(Course $course)
    {
        $lessons = $course->lessons; // что такое $course->lessons это свящь которая прорписана в модели там отношение то что в модели курс есть отношение с лессонс а тоесть япрошу вывести мне все уроки которые есть в этом курсе
        return view('coursses.lesson_course', compact('course', 'lessons')); //тут я беру и получа. id курса и также получа. все уроки от данного курса
    }

    public function lesson_show(lesson $lesson) {
        return view('coursses.lesson_show', compact('lesson'));
    }
}
