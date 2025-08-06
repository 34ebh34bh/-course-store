<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;

//use Illuminate\Auth\Access\Gate;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\course_user;
use App\Models\user;

class PurchasedController extends Controller
{
    public function bui(Course $course)
    {
        $user = auth()->user(); // мы получаем данные текушего пользователя

        auth()->user()->purchasedCourses()->syncWithoutDetaching([$course->id]); // тут опять типо проверка auth()->user() потом вызывается функция purchasedCourses потом syncWithoutDetaching берёт и добовляет в пивот таблицу id юзера и id кусра

        if ($user->role == 'user') { //тут добовляется если твоя роль юзер и при покупки меняется на студента
            $user->role = 'student';
        }

        $user->save();

        return redirect()->back()->with('success', 'Курс успешно куплен!');
    }
}
