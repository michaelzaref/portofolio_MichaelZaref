<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@michaelzaref.online');
        $password = env('ADMIN_PASSWORD', 'ChangeMeNow!');
        $name = env('ADMIN_NAME', 'Michael Zaref');

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );

        $this->importLegacyContactSubmissions();
    }

    private function importLegacyContactSubmissions(): void
    {
        try {
            if (! Storage::disk('local')->exists('contact-submissions.jsonl')) {
                return;
            }

            $lines = preg_split('/\r\n|\r|\n/', Storage::disk('local')->get('contact-submissions.jsonl')) ?: [];

            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }

                $payload = json_decode($line, true);
                if (! is_array($payload)) {
                    continue;
                }

                $email = $payload['email'] ?? null;
                $message = $payload['message'] ?? null;
                $at = $payload['at'] ?? null;

                if (! is_string($email) || ! is_string($message)) {
                    continue;
                }

                $exists = ContactMessage::query()
                    ->where('email', $email)
                    ->where('message', $message)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $record = new ContactMessage([
                    'name' => is_string($payload['name'] ?? null) ? $payload['name'] : 'Unknown',
                    'email' => $email,
                    'message' => $message,
                    'ip_address' => is_string($payload['ip'] ?? null) ? $payload['ip'] : null,
                    'read_at' => now(),
                ]);

                if (is_string($at)) {
                    $record->created_at = $at;
                    $record->updated_at = $at;
                }

                $record->save();
            }
        } catch (Throwable $e) {
            $this->command?->warn('Skipped legacy contact import: '.$e->getMessage());
        }
    }
}
