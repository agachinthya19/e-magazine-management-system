<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ArticleStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $article;
    public $status;
    public $feedback;

    public function __construct($article, $status, $feedback = null)
    {
        $this->article = $article;
        $this->status = $status;
        $this->feedback = $feedback;
    }

    public function build()
    {
        $subject = $this->status === 'approved' 
            ? 'Article Approved: ' . $this->article->title 
            : 'Update on Submission: ' . $this->article->title;

        return $this->subject($subject)->view('emails.article_status');
    }
}