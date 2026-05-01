<?php

use Modules\GlobalSetting\app\Models\WhatsappTemplate;

// Load Laravel
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$templates = [
    [
        'name' => 'subscription_notification',
        'message' => 'Hello {{user_name}}, your plan {{plan_name}} has been activated successfully. You received a discount of {{discount_amount}} ({{discount_percentage}}%). Total amount: {{total_amount}}. Thank you!'
    ],
    [
        'name' => 'fee_notification',
        'message' => 'Hello {{user_name}}, this is a notification regarding your fees. {{message}}. Bank Account Details: {{account_details}}. Please proceed with the payment.'
    ]
];

foreach ($templates as $template) {
    WhatsappTemplate::updateOrCreate(['name' => $template['name']], $template);
}

echo "WhatsApp templates inserted successfully.\n";
