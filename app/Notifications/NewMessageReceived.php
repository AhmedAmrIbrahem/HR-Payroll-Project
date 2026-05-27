<?php

namespace App\Notifications;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMessageReceived extends Notification
{
    use Queueable;

    public $contact;
    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
    }


    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }


    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }


    public function toArray($notifiable)
    {
        return [
            'contact_id'   => $this->contact->id,
            'client_name'  => $this->contact->name,
            'service_type' => $this->contact->service_type,
            'title_ar'     => 'رسالة تواصل جديدة',
            'title_en'     => 'New Contact Message',
            'message'      => 'قام ' . $this->contact->name . ' بإرسال رسالة جديدة بخصوص ' . ($this->contact->service_type == 1 ? 'استشارات HR' : 'خدمات توظيف'),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'contact_id'   => $this->contact->id,
            'client_name'  => $this->contact->name,
            'message'      => $this->contact->message,
            'service_type' => $this->contact->service_type,
        ]);
    }
}
