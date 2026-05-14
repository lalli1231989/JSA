<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\Policy;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function index()
    {
        $reminders = Reminder::with(['policy', 'policy.client', 'notifiedByUser'])
            ->when(request('type'), function($query, $type) {
                $query->where('reminder_type', $type);
            })
            ->when(request('status') === 'pending', function($query) {
                $query->where('is_notified', false)->where('is_hidden', false);
            })
            ->when(request('status') === 'notified', function($query) {
                $query->where('is_notified', true);
            })
            ->latest()
            ->paginate(20);

        return view('reminders.index', compact('reminders'));
    }

    public function create()
    {
        $policies = Policy::where('status', 'active')->get();
        return view('reminders.create', compact('policies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'policy_id' => 'required|exists:policies,id',
            'reminder_type' => 'required|in:renewal,payment',
            'reminder_date' => 'required|date',
            'message' => 'nullable|string',
        ]);

        $validated['is_notified'] = false;
        $validated['is_hidden'] = false;

        Reminder::create($validated);

        return redirect()->route('reminders.index')->with('success', __('تم إضافة التذكير بنجاح'));
    }

    public function show(Reminder $reminder)
    {
        return view('reminders.show', compact('reminder'));
    }

    public function edit(Reminder $reminder)
    {
        $policies = Policy::all();
        return view('reminders.edit', compact('reminder', 'policies'));
    }

    public function update(Request $request, Reminder $reminder)
    {
        $validated = $request->validate([
            'policy_id' => 'required|exists:policies,id',
            'reminder_type' => 'required|in:renewal,payment',
            'reminder_date' => 'required|date',
            'message' => 'nullable|string',
            'is_notified' => 'boolean',
            'notified_by' => 'nullable|in:phone,sms',
        ]);

        if ($request->has('is_notified') && $request->is_notified) {
            $validated['notified_at'] = now();
            $validated['notified_by_user'] = auth()->id();
        }

        $reminder->update($validated);

        return redirect()->route('reminders.index')->with('success', __('تم تحديث التذكير بنجاح'));
    }

    public function destroy(Reminder $reminder)
    {
        $reminder->delete();
        return redirect()->route('reminders.index')->with('success', __('تم حذف التذكير بنجاح'));
    }
}
