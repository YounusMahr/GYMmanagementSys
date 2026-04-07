<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MetaWhatsAppService
{
    private $accessToken;
    private $phoneNumberId;
    private $businessAccountId;
    private $apiVersion;
    private $baseUrl;

    public function __construct($accessToken = null, $phoneNumberId = null, $businessAccountId = null, $apiVersion = 'v23.0')
    {
        // Get from config or parameters
        $this->accessToken = $accessToken ?? config('services.meta_whatsapp.access_token');
        $this->phoneNumberId = $phoneNumberId ?? config('services.meta_whatsapp.phone_number_id');
        $this->businessAccountId = $businessAccountId ?? config('services.meta_whatsapp.business_account_id');
        $this->apiVersion = $apiVersion;
        $this->baseUrl = "https://graph.facebook.com/{$this->apiVersion}";

        if (empty($this->accessToken) || empty($this->phoneNumberId)) {
            Log::warning('Meta WhatsApp credentials not configured');
        }
    }

    /**
     * Send a template message
     *
     * @param string $to Phone number (with country code, no + sign)
     * @param string $templateName Template name (e.g., "jaspers_market_plain_text_v1")
     * @param string $languageCode Language code (e.g., "en_US")
     * @param array|null $components Optional template components/parameters
     * @return array
     */
    public function sendTemplateMessage($to, $templateName, $languageCode = 'en_US', $components = null)
    {
        try {
            $to = $this->formatPhoneNumber($to);

            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => [
                        'code' => $languageCode,
                    ],
                ],
            ];

            // Add components if provided (for dynamic template parameters)
            if ($components !== null) {
                $payload['template']['components'] = $components;
            }

            $url = "{$this->baseUrl}/{$this->phoneNumberId}/messages";

            Log::info('Sending WhatsApp template message', [
                'to' => $to,
                'template' => $templateName,
                'url' => $url,
            ]);

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

            $responseData = $response->json();
            $httpCode = $response->status();

            if ($httpCode >= 200 && $httpCode < 300) {
                Log::info('WhatsApp template message sent successfully', [
                    'to' => $to,
                    'message_id' => $responseData['messages'][0]['id'] ?? null,
                ]);

                return [
                    'success' => true,
                    'message' => 'Template message sent successfully',
                    'data' => $responseData,
                    'message_id' => $responseData['messages'][0]['id'] ?? null,
                ];
            } else {
                $errorMessage = $this->extractErrorMessage($responseData);
                Log::error('WhatsApp template message failed', [
                    'to' => $to,
                    'http_code' => $httpCode,
                    'error' => $errorMessage,
                    'response' => $responseData,
                ]);

                return [
                    'success' => false,
                    'message' => $errorMessage,
                    'http_code' => $httpCode,
                    'error' => $responseData,
                ];
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp template message exception', [
                'to' => $to ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send template message: ' . $e->getMessage(),
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send a non-template (text) message
     * Note: Can only be sent within 24-hour customer service window
     *
     * @param string $to Phone number (with country code, no + sign)
     * @param string $message Message text
     * @param string $recipientType Recipient type (default: "individual")
     * @return array
     */
    public function sendTextMessage($to, $message, $recipientType = 'individual')
    {
        try {
            $to = $this->formatPhoneNumber($to);

            $payload = [
                'messaging_product' => 'whatsapp',
                'recipient_type' => $recipientType,
                'to' => $to,
                'type' => 'text',
                'text' => [
                    'body' => $message,
                ],
            ];

            $url = "{$this->baseUrl}/{$this->phoneNumberId}/messages";

            Log::info('Sending WhatsApp text message', [
                'to' => $to,
                'url' => $url,
            ]);

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

            $responseData = $response->json();
            $httpCode = $response->status();

            if ($httpCode >= 200 && $httpCode < 300) {
                Log::info('WhatsApp text message sent successfully', [
                    'to' => $to,
                    'message_id' => $responseData['messages'][0]['id'] ?? null,
                ]);

                return [
                    'success' => true,
                    'message' => 'Text message sent successfully',
                    'data' => $responseData,
                    'message_id' => $responseData['messages'][0]['id'] ?? null,
                ];
            } else {
                $errorMessage = $this->extractErrorMessage($responseData);
                Log::error('WhatsApp text message failed', [
                    'to' => $to,
                    'http_code' => $httpCode,
                    'error' => $errorMessage,
                    'response' => $responseData,
                ]);

                return [
                    'success' => false,
                    'message' => $errorMessage,
                    'http_code' => $httpCode,
                    'error' => $responseData,
                ];
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp text message exception', [
                'to' => $to ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send text message: ' . $e->getMessage(),
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send media message (image, document, etc.)
     *
     * @param string $to Phone number
     * @param string $mediaType Type: image, document, audio, video
     * @param string $mediaUrl URL of the media file
     * @param string|null $caption Optional caption for image/video
     * @return array
     */
    public function sendMediaMessage($to, $mediaType, $mediaUrl, $caption = null)
    {
        try {
            $to = $this->formatPhoneNumber($to);

            $payload = [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $to,
                'type' => $mediaType,
                $mediaType => [
                    'link' => $mediaUrl,
                ],
            ];

            if ($caption && in_array($mediaType, ['image', 'video'])) {
                $payload[$mediaType]['caption'] = $caption;
            }

            $url = "{$this->baseUrl}/{$this->phoneNumberId}/messages";

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

            $responseData = $response->json();
            $httpCode = $response->status();

            if ($httpCode >= 200 && $httpCode < 300) {
                return [
                    'success' => true,
                    'message' => 'Media message sent successfully',
                    'data' => $responseData,
                    'message_id' => $responseData['messages'][0]['id'] ?? null,
                ];
            } else {
                $errorMessage = $this->extractErrorMessage($responseData);
                return [
                    'success' => false,
                    'message' => $errorMessage,
                    'http_code' => $httpCode,
                    'error' => $responseData,
                ];
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp media message exception', [
                'to' => $to ?? null,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send media message: ' . $e->getMessage(),
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Verify webhook challenge (for webhook setup)
     *
     * @param string $mode Mode from query parameter
     * @param string $token Token from query parameter
     * @param string $challenge Challenge from query parameter
     * @param string $verifyToken Your verify token
     * @return string|null
     */
    public function verifyWebhook($mode, $token, $challenge, $verifyToken)
    {
        if ($mode === 'subscribe' && $token === $verifyToken) {
            Log::info('Webhook verified successfully');
            return $challenge;
        }

        Log::warning('Webhook verification failed', [
            'mode' => $mode,
            'token_match' => $token === $verifyToken,
        ]);

        return null;
    }

    /**
     * Format phone number (remove + and spaces, ensure proper format)
     *
     * @param string $phoneNumber
     * @return string
     */
    private function formatPhoneNumber($phoneNumber)
    {
        // Remove whitespace and + sign
        $phoneNumber = preg_replace('/[\s\+]/', '', $phoneNumber);
        return $phoneNumber;
    }

    /**
     * Extract error message from API response
     *
     * @param array $responseData
     * @return string
     */
    private function extractErrorMessage($responseData)
    {
        if (isset($responseData['error'])) {
            $error = $responseData['error'];
            $message = $error['message'] ?? 'Unknown error';
            
            if (isset($error['error_subcode'])) {
                $message .= ' (Subcode: ' . $error['error_subcode'] . ')';
            }
            
            if (isset($error['error_user_title'])) {
                $message .= ' - ' . $error['error_user_title'];
            }
            
            return $message;
        }

        return 'Unknown error occurred';
    }

    /**
     * Get message status
     *
     * @param string $messageId
     * @return array
     */
    public function getMessageStatus($messageId)
    {
        try {
            $url = "{$this->baseUrl}/{$messageId}";

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->accessToken}",
            ])->get($url);

            $responseData = $response->json();
            $httpCode = $response->status();

            if ($httpCode >= 200 && $httpCode < 300) {
                return [
                    'success' => true,
                    'data' => $responseData,
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $responseData,
                ];
            }
        } catch (\Exception $e) {
            Log::error('Get message status exception', [
                'message_id' => $messageId,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}

