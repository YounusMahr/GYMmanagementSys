<?php

namespace Modules\GlobalSetting\database\seeders;

use Illuminate\Database\Seeder;
use Modules\GlobalSetting\app\Models\WhatsappTemplate;

class WhatsappTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'membership_expire',
                'message' => 'Hi {{user_name}}, Your membership will expire on {{expiry_date}}. Please renew to continue enjoying our services. - {{app_name}}',
            ],
            [
                'name' => 'membership_expired',
                'message' => 'Hi {{user_name}}, Your membership has expired on {{expiry_date}}. Please renew to continue. - {{app_name}}',
            ],
            [
                'name' => 'notify',
                'message' => 'Hi {{user_name}}, {{notification_message}}. - {{app_name}}',
            ],
            [
                'name' => 'member_registration',
                'message' => 'Hi {{user_name}}, Welcome! Your registration is complete. Member ID: {{member_id}}. - {{app_name}}',
            ],
            [
                'name' => 'subscription_success',
                'message' => 'Hi {{user_name}}, Your subscription is active. Start: {{subscription_start_date}}, End: {{subscription_end_date}}. - {{app_name}}',
            ],
            [
                'name' => 'subscription_expire',
                'message' => 'Hi {{user_name}}, Your subscription expires on {{subscription_end_date}}. Please renew soon. - {{app_name}}',
            ],
            [
                'name' => 'trial_subscription',
                'message' => 'Hi {{user_name}}, Your trial started. Start: {{subscription_start_date}}, End: {{subscription_end_date}}. - {{app_name}}',
            ],
            [
                'name' => 'assign_locker',
                'message' => 'Hi {{user_name}}, Locker {{locker_no}} has been assigned to you. - {{app_name}}',
            ],
            [
                'name' => 'remove_assign_locker',
                'message' => 'Hi {{user_name}}, Locker {{locker_no}} has been removed from your account. - {{app_name}}',
            ],
            [
                'name' => 'workout_enrolled',
                'message' => 'Hi {{user_name}}, You enrolled in {{workout_name}} on {{workout_date}} at {{workout_time}}. - {{app_name}}',
            ],
            [
                'name' => 'password_reset',
                'message' => 'Hi {{user_name}}, Your password reset code is {{reset_code}}. Valid for 10 minutes. - {{app_name}}',
            ],
            [
                'name' => 'payment_success',
                'message' => 'Hi {{user_name}}, Payment of {{total_amount}} via {{payment_method}} received. Thank you! - {{app_name}}',
            ],
            [
                'name' => 'order_success',
                'message' => 'Hi {{user_name}}, Order placed successfully. Amount: {{total_amount}}, Status: {{order_status}}. - {{app_name}}',
            ],
            [
                'name' => 'attendance_marked',
                'message' => 'Hi {{user_name}}, Your attendance has been marked for {{attendance_date}} at {{attendance_time}}. - {{app_name}}',
            ],
        ];

        foreach ($templates as $template) {
            WhatsappTemplate::updateOrCreate(
                ['name' => $template['name']],
                ['message' => $template['message']]
            );
        }
    }
}

