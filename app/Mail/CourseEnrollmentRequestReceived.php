<?php

namespace App\Mail;

use App\Models\CourseEnrollmentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CourseEnrollmentRequestReceived extends Mailable
{
    use Queueable, SerializesModels;

    public CourseEnrollmentRequest $enrollmentRequest;

    /**
     * Create a new message instance.
     */
    public function __construct(CourseEnrollmentRequest $enrollmentRequest)
    {
        $this->enrollmentRequest = $enrollmentRequest;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvelle demande d\'inscription au cours: ' . $this->enrollmentRequest->course->title,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.course-enrollment-request-received',
            with: [
                'enrollmentRequest' => $this->enrollmentRequest,
                'student' => $this->enrollmentRequest->user,
                'course' => $this->enrollmentRequest->course,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
