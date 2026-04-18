<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentSubmitted;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class AppointmentController extends Controller
{
    public function create(): View
    {
        return view('pages.appointment');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:200'],
            'phone' => ['nullable', 'string', 'max:30'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $appointment = Appointment::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'phone' => $validated['phone'] ?? null,
            'date' => $validated['date'],
            'time' => $validated['time'],
            'message' => $validated['message'],
        ]);

        try {
            Mail::to('support@fit2wellness.in')->send(new AppointmentSubmitted($appointment));
        } catch (Throwable $exception) {
            Log::warning('Appointment notification email failed.', [
                'appointment_id' => $appointment->id,
                'message' => $exception->getMessage(),
            ]);
        }

        return redirect()->route('appointment')->with('success', true);
    }
}
