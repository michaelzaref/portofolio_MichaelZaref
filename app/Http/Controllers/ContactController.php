<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMessage;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $this->persistSubmission($validated, $request->ip());

        $recipients = collect([
            config('portfolio.notification_email'),
            config('portfolio.email'),
        ])->filter()->map(fn ($email) => strtolower(trim($email)))->unique()->values()->all();

        if ($recipients === []) {
            $recipients = [config('portfolio.email')];
        }

        try {
            Mail::to($recipients)->send(new ContactFormMessage(
                $validated['name'],
                $validated['email'],
                $validated['message'],
            ));
        } catch (Throwable $e) {
            Log::error('Contact form email failed', [
                'error' => $e->getMessage(),
                'to' => $recipients,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Sorry, your message could not be sent. Please email me directly at '.config('portfolio.email').'.');
        }

        return back()
            ->with('success', 'Thanks for reaching out! I\'ll get back to you soon.')
            ->with('ga_events', [[
                'name' => 'generate_lead',
                'params' => ['method' => 'contact_form'],
            ]]);
    }

    private function persistSubmission(array $validated, ?string $ip): void
    {
        try {
            ContactMessage::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'message' => $validated['message'],
                'ip_address' => $ip,
            ]);
        } catch (Throwable $e) {
            Log::warning('Contact form DB persistence failed', [
                'error' => $e->getMessage(),
            ]);
        }

        try {
            $line = json_encode([
                'at' => now()->toIso8601String(),
                'ip' => $ip,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'message' => $validated['message'],
            ], JSON_UNESCAPED_UNICODE);

            Storage::disk('local')->append('contact-submissions.jsonl', $line);
        } catch (Throwable $e) {
            Log::warning('Contact form file persistence failed', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
