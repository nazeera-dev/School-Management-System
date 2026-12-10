<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentAttendanceAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $studentName;
    public $attendanceType;
    public $attendanceDate;
    public $className;
    public $teacherName;

    public function __construct($studentName, $attendanceType, $attendanceDate, $className, $teacherName)
    {
        $this->studentName = $studentName;
        $this->attendanceType = $attendanceType;
        $this->attendanceDate = $attendanceDate;
        $this->className = $className;
        $this->teacherName = $teacherName;
    }


    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Attendance Alert for ' . $this->studentName,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.attendance_alert',
            with: [
                'studentName' => $this->studentName,
                'attendanceType' => $this->attendanceType,
                'attendanceDate' => $this->attendanceDate,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
