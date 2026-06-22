<?php

namespace App\Mail;

use App\Models\Quiz;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuizInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Quiz $quiz,
        public readonly User $user,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "You've been invited to take: {$this->quiz->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.quiz-invitation',
            with: [
                'quiz'     => $this->quiz,
                'user'     => $this->user,
                'quizUrl'  => rtrim(config('app.frontend_url', 'http://localhost:5173'), '/') . '/quiz/' . $this->quiz->id,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
