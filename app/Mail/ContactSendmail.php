<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactSendmail extends Mailable
{
    use Queueable, SerializesModels;

    private $name;
    private $email;
    private $title;
    private $body;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($contacts)
    {
        $this->name = $contacts['name'];
        $this->email = $contacts['email'];
        $this->title = $contacts['title'];
        $this->body = $contacts['body'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            //->from('example@gmail.com')
            ->from('m08034069419@gmail.com')
            ->subject('自動送信メール')
            ->view('contact.send')
            ->with([
                'name' => $this->name,
                'email' => $this->email,
                'title' => $this->title,
                'body' => $this->body,
            ]);
    }
}
