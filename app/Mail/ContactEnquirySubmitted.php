<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactEnquirySubmitted extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param  array{
     *     full_name: string,
     *     email: string,
     *     whatsapp: string,
     *     location: string,
     *     project_type?: ?string,
     *     property_type?: ?string,
     *     space_size?: ?string,
     *     budget?: ?string,
     *     commencement_date?: ?string,
     *     consultation_type: string,
     *     vision: string
     * }  $enquiry
     * @param  array<int, UploadedFile>  $uploadedFiles
     */
    public function __construct(
        public array $enquiry,
        public array $uploadedFiles = [],
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [
                new Address($this->enquiry['email'], $this->enquiry['full_name']),
            ],
            subject: 'New Project Consultation Enquiry — '.$this->enquiry['full_name'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-enquiry',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $mailAttachments = [];

        foreach ($this->uploadedFiles as $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $mailAttachments[] = Attachment::fromPath($file->getRealPath())
                    ->as($file->getClientOriginalName())
                    ->withMime($file->getClientMimeType());
            }
        }

        return $mailAttachments;
    }
}
