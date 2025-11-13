<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class PingTest extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'mini:ping {--mode=ok}';

    /**
     * The console command description.
     */
    protected $description = 'Send a POST request to fake partner endpoint and process response';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get mode from option
        $mode = $this->option('mode');

        // 1. Construct base payload
        $payload = [
            'lead' => [
                'email' => 'john@example.com',
                'phone' => '5551112233'
            ],
            'send' => [
                'campaign' => 'TEST',
                'country' => 'mx'
            ]
        ];

        // 2. Make POST request to fake-partner endpoint
        $response = Http::timeout(10)
            ->withoutVerifying()
            ->asJson()
            ->withHeaders([
                'X-Trace' => 'mini'
            ])
            ->post(url('/fake-partner?mode=' . $mode));

        // 3. Parse response and determine STATE
        $state = 'invalid'; // Default state

        if ($response->status() === 204) {
            // 204 No Content = invalid
            $state = 'invalid';
        } else {
            // Parse JSON response
            $data = $response->json();

            if (isset($data['result']['status'])) {
                $status = $data['result']['status'];

                if ($status === 'accepted') {
                    $state = 'valid';

                    // Copy result.token to send.sessionId
                    if (isset($data['result']['token'])) {
                        $payload['send']['sessionId'] = $data['result']['token'];
                    }
                } elseif ($status === 'duplicate') {
                    $state = 'duplicate';
                } else {
                    $state = 'invalid';
                }
            }
        }

        // 4. Print STATE and final payload
        $this->line('STATE: ' . $state);
        $this->line(json_encode($payload, JSON_PRETTY_PRINT));

        return 0;
    }
}
