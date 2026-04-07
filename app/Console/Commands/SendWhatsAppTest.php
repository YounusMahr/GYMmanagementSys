<?php

namespace App\Console\Commands;

use App\Services\MetaWhatsAppService;
use Illuminate\Console\Command;

class SendWhatsAppTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'whatsapp:test {phone : The phone number to send the test message to} {--message= : Custom message text}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test WhatsApp message to a phone number';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $message = $this->option('message') ?? 'Hello! This is a test message from your WhatsApp Cloud API integration.';

        $this->info("Sending test message to: {$phone}");
        $this->info("Message: {$message}");

        $whatsappService = new MetaWhatsAppService();
        $result = $whatsappService->sendTextMessage($phone, $message);

        if ($result['success']) {
            $this->info('✓ Message sent successfully!');
            $this->info('Message ID: ' . ($result['message_id'] ?? 'N/A'));
            return Command::SUCCESS;
        } else {
            $this->error('✗ Failed to send message');
            $this->error('Error: ' . ($result['message'] ?? 'Unknown error'));
            if (isset($result['error'])) {
                $this->error('Details: ' . json_encode($result['error'], JSON_PRETTY_PRINT));
            }
            return Command::FAILURE;
        }
    }
}
