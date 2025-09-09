<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobApplicationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;

    public function __construct(JobApplication $application)
    {
        $this->application = $application;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Job Application: ' . $this->application->name);
        
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'email.job_application',
            with: [
                'name'    => $this->application['name'] ?? '',
                'email'   => $this->application['email'] ?? '',
                'phone'   => $this->application['phone'] ?? '',
                'cv' => $this->application['cv'] ?? '',
                
            ]
        );
    }

    public function build()
    {
        return $this->from($this->application->email);
           
    }
}
