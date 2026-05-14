<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Client;
use App\Models\Policy;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with(['client', 'policy', 'sender'])
            ->latest()
            ->paginate(20);

        return view('message.index', compact('messages'));
    }

    public function create()
    {
        $clients = Client::all();
        $policies = Policy::where('status', 'active')->get();
        return view('message.create', compact('clients', 'policies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'policy_id' => 'nullable|exists:policies,id',
            'message_type' => 'required|in:renewal_reminder,payment_reminder,custom',
            'content' => 'required|string',
            'sent_via' => 'required|in:whatsapp,sms,phone',
        ]);

        $validated['sent_by'] = auth()->id();
        $validated['sent_at'] = now();
        $validated['status'] = 'sent';

        Message::create($validated);

        return redirect()->route('messages.index')->with('success', __('تم إرسال الرسالة بنجاح'));
    }

    public function show(Message $message)
    {
        return view('messages.show', compact('message'));
    }

    public function edit(Message $message)
    {
        $clients = Client::all();
        $policies = Policy::all();
        return view('messages.edit', compact('message', 'clients', 'policies'));
    }

    public function update(Request $request, Message $message)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'policy_id' => 'nullable|exists:policies,id',
            'message_type' => 'required|in:renewal_reminder,payment_reminder,custom',
            'content' => 'required|string',
            'sent_via' => 'required|in:whatsapp,sms,phone',
            'status' => 'required|in:sent,delivered,failed',
        ]);

        $message->update($validated);

        return redirect()->route('messages.index')->with('success', __('تم تحديث الرسالة بنجاح'));
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('messages.index')->with('success', __('تم حذف الرسالة بنجاح'));
    }
}
