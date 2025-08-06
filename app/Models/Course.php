<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';
    protected $guarded = false;

    public function lessons() {
        return $this->hasMany(Lesson::class);
    }
    public function user() {
        return $this->belongsTo(User::class);
    }
    public function students() { // тут укащывается модель и пивот таблица для отнощшений многоу ко многим
        return $this->belongsToMany(User::class, 'course_users', 'course_id', 'user_id');
    }
}
