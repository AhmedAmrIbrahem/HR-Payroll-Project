<?php

namespace App\Http\Controllers\dashboard\Contact;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactReplyMail;
use App\Models\Contact;
use App\Services\dashboard\Contact\ContactService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{


    protected $contact;

    public function __construct(ContactService $contact)
    {
        $this->contact = $contact;
    }

    public function index()
    {
        $messages = $this->contact->getAllMessages();
        return view('dashboard.contacts.index', compact('messages'));
    }


    public function create()
    {
        //
    }


//    public function store(StoreContactRequest $request)
//    {
//        return $this->contact->store($request);
//    }

    public function store(StoreContactRequest $request)
    {
        $this->contact->store($request->validated());
        toastr()->success(__('messages.send'));
        return back();
    }


    public function show($id)
    {
        $message =  $this->contact->show($id);
        return view('dashboard.contacts.show', compact('message'));
    }


    public function edit(Contact $contact)
    {
        //
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string|min:5'
        ]);

        $message = $this->contact->updateReply($id, $request->only('reply'));
        Mail::to($message->email)->send(new ContactReplyMail($message, $request->reply));

        toastr()->success(app()->getLocale() == 'ar' ? 'تم حفظ الرد وإرساله لإيميل العميل بنجاح!' : 'Reply saved and emailed successfully.');
        return redirect()->route('contacts.index');
    }

    public function destroy(Contact $contact)
    {
        //
    }
}
