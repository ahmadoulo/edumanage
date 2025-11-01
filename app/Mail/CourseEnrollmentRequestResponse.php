<?php

namespace App\Mail;

use App\Models\CourseEnrollmentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CourseEnrollmentRequestResponse extends Mailable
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
        $status = $this->enrollmentRequest->isApproved() ? 'approuvée' : 'rejetée';
        
        return new Envelope(
            subject: 'Votre demande d\'inscription au cours "' . $this->enrollmentRequest->course->title . '" a été ' . $status,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.course-enrollment-request-response',
            with: [
                'enrollmentRequest' => $this->enrollmentRequest,
                'student' => $this->enrollmentRequest->user,
                'course' => $this->enrollmentRequest->course,
                'isApproved' => $this->enrollmentRequest->isApproved(),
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
