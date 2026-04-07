<?php

namespace App\Console\Commands;

use App\Models\WhatsappMessage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendWhatsAppCampaign extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'whatsapp:send-campaign {id : The WhatsApp campaign ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a WhatsApp message campaign by ID (for use with cron)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $id = $this->argument('id');
        $campaign = WhatsappMessage::find($id);

        if (!$campaign) {
            $this->error("Campaign not found: {$id}");
            Log::warning("WhatsApp campaign not found: {$id}");
            return self::FAILURE;
        }

        if (!in_array($campaign->status, ['pending', 'active'], true)) {
            $this->warn("Campaign {$id} is not sendable (status: {$campaign->status}). Skipping.");
            return self::SUCCESS;
        }

        // Placeholder: Add your send logic here (e.g. dispatch job, call service).
        // Example: dispatch(new SendWhatsAppCampaignJob($campaign));
        $this->info("Campaign {$id} ({$campaign->name}) triggered. Implement send logic in SendWhatsAppCampaign command.");
        Log::info("WhatsApp campaign triggered via cron", ['campaign_id' => $id, 'name' => $campaign->name]);

        return self::SUCCESS;
    }
}
