<?php

namespace App\Listeners;

use App\Events\eventnewcourse;
use App\Jobs\emailpusher;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Mail;
use App\Mail\CourseMailNewPost;
class listnerenewcourse
{
    public function handle(eventnewcourse $event): void
    {
        $user = $event->user;
        $course = $event->course;

        Mail::to($user->email)->send(new CourseMailNewPost($course));
    }
}
