<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\CourseRegistration;

class CourseRegistrationStatusUpdate extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
      public $registration;
    public $oldStatus;

    public function __construct(CourseRegistration $registration, $oldStatus = null)
    {
        $this->registration = $registration;
        $this->oldStatus = $oldStatus;
    }

    public function build()
    {
        return $this->subject('Course Registration Status Update - ' . config('app.name'))
                    ->markdown('emails.course-registration-status-update')
                    ->with([
                        'registration' => $this->registration,
                        'statuses' => CourseRegistration::getStatusOptions()
                    ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Course Registration Status Update',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'view.name',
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
