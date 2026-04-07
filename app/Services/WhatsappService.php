<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Modules\GlobalSetting\app\Models\Setting;
use Twilio\Rest\Client as TwilioClient;

class WhatsappService
{
    /**
     * Send WhatsApp message via Twilio
     *
     * @param string $to Phone number in format: whatsapp:+1234567890
     * @param string $message Message content
     * @param string|null $contentSid Optional Content SID for approved templates
     * @param array|null $contentVariables Optional variables for template
     * @return array
     */
    public function sendWhatsappMessage($to, $message, $contentSid = null, $contentVariables = null)
    {
        try {
            // Get WhatsApp gateway settings
            $settings = $this->getWhatsappSettings();

            // Check if WhatsApp is active
            if (($settings['whatsapp_status'] ?? 'inactive') !== 'active') {
                return [
                    'success' => false,
                    'message' => 'WhatsApp gateway is not active'
                ];
            }

            // Check provider
            $provider = $settings['whatsapp_gateway_provider'] ?? '';

            // Normalize some common provider aliases to avoid config mismatches
            $normalizedProvider = strtolower(trim($provider));

            if ($normalizedProvider === 'twilio') {
                return $this->sendViaTwilio($to, $message, $contentSid, $contentVariables, $settings);
            }

            // Treat several aliases as Meta WhatsApp Cloud API
            if (in_array($normalizedProvider, ['meta', 'whatsapp_business', 'whatsapp_cloud', 'meta_whatsapp'], true)) {
                return $this->sendViaMeta($to, $message, $settings);
            }

            return [
                'success' => false,
                'message' => 'Unsupported WhatsApp provider: ' . $provider . '. Allowed: twilio, meta (whatsapp_business / whatsapp_cloud).'
            ];

        } catch (\Exception $e) {
            Log::error('WhatsApp Send Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send WhatsApp message: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send WhatsApp message via Twilio
     * 
     * For production (sending to any number), you MUST use approved templates with Content SID
     * Sandbox only works with verified numbers
     */
    private function sendViaTwilio($to, $message, $contentSid, $contentVariables, $settings)
    {
        $accountSid = $settings['twilio_whatsapp_account_sid'] ?? '';
        $authToken = $settings['twilio_whatsapp_auth_token'] ?? '';
        $fromNumber = $settings['twilio_whatsapp_from_number'] ?? '';
        $defaultContentSid = $settings['twilio_whatsapp_content_sid'] ?? '';

        if (empty($accountSid) || empty($authToken) || empty($fromNumber)) {
            return [
                'success' => false,
                'message' => 'Twilio WhatsApp credentials are not configured'
            ];
        }

        // Format "From" number - ensure it has whatsapp: prefix
        $fromNumber = $this->formatWhatsappNumber($fromNumber);
        
        // Format "To" number - ensure it has whatsapp: prefix
        $to = $this->formatWhatsappNumber($to);

        try {
            $twilio = new TwilioClient($accountSid, $authToken);

            // Determine if we're using sandbox or production
            // Sandbox number is: whatsapp:+14155238886
            $isSandbox = strpos($fromNumber, 'whatsapp:+14155238886') !== false;

            // Use Content SID if provided, otherwise try default, otherwise use body (sandbox only)
            $useContentSid = $contentSid ?: $defaultContentSid;

            $messageParams = [
                'from' => $fromNumber,
            ];

            if (!empty($useContentSid)) {
                // Use approved template (works for production - any number)
                $messageParams['contentSid'] = $useContentSid;
                
                // If contentVariables provided, use them; otherwise create from message
                if (!empty($contentVariables)) {
                    $messageParams['contentVariables'] = is_string($contentVariables) 
                        ? $contentVariables 
                        : json_encode($contentVariables);
                } else {
                    // For simple messages, create basic variables
                    // Note: This depends on your template structure
                    $messageParams['contentVariables'] = json_encode([
                        '1' => $message // Adjust based on your template variables
                    ]);
                }
            } else {
                // Use body message (ONLY works in sandbox with verified numbers)
                if (!$isSandbox) {
                    return [
                        'success' => false,
                        'message' => 'To send to any number, you must use an approved template with Content SID. Please configure Content SID in settings or use template messaging.'
                    ];
                }
                $messageParams['body'] = $message;
            }

            $twilioMessage = $twilio->messages->create($to, $messageParams);

            return [
                'success' => true,
                'message' => 'WhatsApp message sent successfully',
                'message_sid' => $twilioMessage->sid,
                'status' => $twilioMessage->status,
                'mode' => $isSandbox ? 'sandbox' : 'production'
            ];

        } catch (\Exception $e) {
            Log::error('Twilio WhatsApp Send Error: ' . $e->getMessage());
            Log::error('Twilio Error Details: ' . json_encode([
                'to' => $to,
                'from' => $fromNumber,
                'hasContentSid' => !empty($useContentSid)
            ]));
            
            $errorMessage = $e->getMessage();
            
            // Provide helpful error messages
            if (strpos($errorMessage, 'Invalid From and To pair') !== false) {
                $errorMessage .= ' - Make sure both numbers use the same channel (both whatsapp: or both regular).';
            } elseif (strpos($errorMessage, 'not in your approved list') !== false) {
                $errorMessage .= ' - This number is not verified in sandbox. For production, use approved templates with Content SID.';
            }
            
            return [
                'success' => false,
                'message' => 'Twilio error: ' . $errorMessage
            ];
        }
    }

    /**
     * Format phone number to WhatsApp format (whatsapp:+1234567890)
     */
    private function formatWhatsappNumber($number)
    {
        // Remove any whitespace
        $number = trim($number);
        
        // If it already starts with whatsapp:, ensure it has the + sign
        if (strpos($number, 'whatsapp:') === 0) {
            // If it's whatsapp: but missing the +, add it
            if (strpos($number, 'whatsapp:+') !== 0) {
                $number = str_replace('whatsapp:', 'whatsapp:+', $number);
            }
            return $number;
        }
        
        // If it doesn't start with whatsapp:, add it
        // Remove any existing + sign and add whatsapp:+ prefix
        $number = ltrim($number, '+');
        $number = 'whatsapp:+' . $number;
        
        return $number;
    }

    /**
     * Send WhatsApp message via Meta WhatsApp Cloud API
     */
    private function sendViaMeta($to, $message, $settings)
    {
        try {
            $metaService = new MetaWhatsAppService();
            
            // Format phone number for Meta (remove whatsapp: prefix if present)
            $to = preg_replace('/^whatsapp:\+/', '', $to);
            $to = preg_replace('/^whatsapp:/', '', $to);
            
            // Send text message (non-template)
            // Note: This only works within 24-hour customer service window
            // For out-of-window messages, use template messages via MetaWhatsAppService directly
            $result = $metaService->sendTextMessage($to, $message);
            
            return [
                'success' => $result['success'],
                'message' => $result['message'],
                'message_id' => $result['message_id'] ?? null,
                'provider' => 'meta',
            ];
        } catch (\Exception $e) {
            Log::error('Meta WhatsApp Send Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Meta WhatsApp error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get WhatsApp gateway settings
     */
    private function getWhatsappSettings()
    {
        try {
            $settings = Setting::whereIn('key', [
                'whatsapp_gateway_provider',
                'whatsapp_status',
                'twilio_whatsapp_account_sid',
                'twilio_whatsapp_auth_token',
                'twilio_whatsapp_from_number',
                'twilio_whatsapp_content_sid',
                'meta_whatsapp_access_token',
                'meta_whatsapp_phone_number_id',
                'meta_whatsapp_business_account_id',
            ])->pluck('value', 'key')->toArray();

            return $settings;
        } catch (\Exception $e) {
            Log::error('Error fetching WhatsApp settings: ' . $e->getMessage());
            return [];
        }
    }
}

