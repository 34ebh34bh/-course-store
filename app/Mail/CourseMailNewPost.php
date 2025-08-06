<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Models\Course;

class CourseMailNewPost extends Mailable
{
    use Queueable, SerializesModels;

    public $course; // ← ВАЖНО: это нужно, чтобы view получил переменную

    /**
     * Create a new message instance.
     */
    public function __construct($course)
    {
        $this->course = $course;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Course Mail New Post',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.mail_course_new_post',
            with: ['course' => $this->course]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
