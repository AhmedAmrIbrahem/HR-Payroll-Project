<?php
namespace App\Services\dashboard\Contact;


use App\Models\Contact;
use App\Models\User;
use App\Notifications\NewMessageReceived;
use Illuminate\Support\Facades\Notification;

class ContactService
{

    public function getAllMessages()
    {
        return Contact::latest()->paginate(10);
    }


    public function store(array $data)
    {
        $contact = Contact::create($data);

        $admin = User::first();

        Notification::send($admin, new NewMessageReceived($contact));

        return $contact;
    }


    public function show($id)
    {
        return Contact::findorFail($id);
    }

    public function updateReply($id, array $data)
    {
        $message = Contact::findOrFail($id);

        $message->update([
            'reply'  => $data['reply'],
            'status' => 'replied'
        ]);
        return $message;
    }

}

