<?php

namespace App\Http\Controllers;

use App\Services\MetaWhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class WhatsAppController extends Controller
{
    private $whatsappService;
    private $verifyToken;

    public function __construct()
    {
        $this->whatsappService = new MetaWhatsAppService();
        // Set your webhook verify token (should match what you configured in Meta)
        $this->verifyToken = config('services.meta_whatsapp.verify_token', 'your_verify_token_here');
    }

    /**
     * Webhook verification (GET request)
     * Meta sends a GET request to verify your webhook endpoint
     */
    public function webhookVerify(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        Log::info('Webhook verification request', [
            'mode' => $mode,
            'token_received' => $token,
            'challenge' => $challenge,
        ]);

        $challengeResponse = $this->whatsappService->verifyWebhook(
            $mode,
            $token,
            $challenge,
            $this->verifyToken
        );

        if ($challengeResponse) {
            return response($challengeResponse, 200)->header('Content-Type', 'text/plain');
        }

        return response('Forbidden', 403);
    }

    /**
     * Webhook handler (POST request)
     * Meta sends POST requests when events occur (messages, status updates, etc.)
     */
    public function webhook(Request $request)
    {
        try {
            $data = $request->all();

            Log::info('WhatsApp webhook received', [
                'data' => $data,
            ]);

            // Verify webhook signature (optional but recommended for production)
            // You can implement signature verification here

            if (isset($data['object']) && $data['object'] === 'whatsapp_business_account') {
                $entries = $data['entry'] ?? [];

                foreach ($entries as $entry) {
                    $changes = $entry['changes'] ?? [];

                    foreach ($changes as $change) {
                        $value = $change['value'] ?? [];
                        $field = $change['field'] ?? '';

                        if ($field === 'messages') {
                            $this->handleMessage($value);
                        } elseif ($field === 'message_status') {
                            $this->handleMessageStatus($value);
                        }
                    }
                }
            }

            // Always return 200 OK to acknowledge receipt
            return response()->json(['status' => 'success'], 200);
        } catch (\Exception $e) {
            Log::error('Webhook processing error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Still return 200 to prevent Meta from retrying
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 200);
        }
    }

    /**
     * Handle incoming messages
     */
    private function handleMessage($value)
    {
        $messages = $value['messages'] ?? [];
        $contacts = $value['contacts'] ?? [];
        $metadata = $value['metadata'] ?? [];

        foreach ($messages as $message) {
            $from = $message['from'] ?? null;
            $messageId = $message['id'] ?? null;
            $timestamp = $message['timestamp'] ?? null;
            $type = $message['type'] ?? null;

            Log::info('Incoming WhatsApp message', [
                'from' => $from,
                'message_id' => $messageId,
                'type' => $type,
                'timestamp' => $timestamp,
            ]);

            // Handle different message types
            switch ($type) {
                case 'text':
                    $text = $message['text']['body'] ?? '';
                    $this->processTextMessage($from, $text, $messageId);
                    break;

                case 'image':
                    $image = $message['image'] ?? [];
                    $this->processImageMessage($from, $image, $messageId);
                    break;

                case 'document':
                    $document = $message['document'] ?? [];
                    $this->processDocumentMessage($from, $document, $messageId);
                    break;

                case 'audio':
                    $audio = $message['audio'] ?? [];
                    $this->processAudioMessage($from, $audio, $messageId);
                    break;

                case 'video':
                    $video = $message['video'] ?? [];
                    $this->processVideoMessage($from, $video, $messageId);
                    break;

                default:
                    Log::info('Unhandled message type', ['type' => $type]);
            }
        }
    }

    /**
     * Handle message status updates (sent, delivered, read, etc.)
     */
    private function handleMessageStatus($value)
    {
        $statuses = $value['statuses'] ?? [];

        foreach ($statuses as $status) {
            $messageId = $status['id'] ?? null;
            $recipientId = $status['recipient_id'] ?? null;
            $statusType = $status['status'] ?? null;
            $timestamp = $status['timestamp'] ?? null;

            Log::info('Message status update', [
                'message_id' => $messageId,
                'recipient_id' => $recipientId,
                'status' => $statusType,
                'timestamp' => $timestamp,
            ]);

            // Handle status updates (you can update database, send notifications, etc.)
            // Example: Update message status in database
            // MessageStatus::updateOrCreate(
            //     ['message_id' => $messageId],
            //     ['status' => $statusType, 'updated_at' => now()]
            // );
        }
    }

    /**
     * Process incoming text message
     */
    private function processTextMessage($from, $text, $messageId)
    {
        Log::info('Processing text message', [
            'from' => $from,
            'text' => $text,
            'message_id' => $messageId,
        ]);

        // Add your business logic here
        // Example: Auto-reply, save to database, trigger workflows, etc.

        // Example auto-reply
        // $this->whatsappService->sendTextMessage($from, "Thank you for your message: {$text}");
    }

    /**
     * Process incoming image message
     */
    private function processImageMessage($from, $image, $messageId)
    {
        Log::info('Processing image message', [
            'from' => $from,
            'image_id' => $image['id'] ?? null,
            'message_id' => $messageId,
        ]);
    }

    /**
     * Process incoming document message
     */
    private function processDocumentMessage($from, $document, $messageId)
    {
        Log::info('Processing document message', [
            'from' => $from,
            'document_id' => $document['id'] ?? null,
            'message_id' => $messageId,
        ]);
    }

    /**
     * Process incoming audio message
     */
    private function processAudioMessage($from, $audio, $messageId)
    {
        Log::info('Processing audio message', [
            'from' => $from,
            'audio_id' => $audio['id'] ?? null,
            'message_id' => $messageId,
        ]);
    }

    /**
     * Process incoming video message
     */
    private function processVideoMessage($from, $video, $messageId)
    {
        Log::info('Processing video message', [
            'from' => $from,
            'video_id' => $video['id'] ?? null,
            'message_id' => $messageId,
        ]);
    }

    /**
     * Send a template message (API endpoint)
     */
    public function sendTemplate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'to' => 'required|string',
            'template_name' => 'required|string',
            'language_code' => 'nullable|string|max:10',
            'components' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $result = $this->whatsappService->sendTemplateMessage(
            $request->to,
            $request->template_name,
            $request->language_code ?? 'en_US',
            $request->components
        );

        if ($result['success']) {
            return response()->json($result, 200);
        }

        return response()->json($result, $result['http_code'] ?? 400);
    }

    /**
     * Send a text message (API endpoint)
     */
    public function sendText(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'to' => 'required|string',
            'message' => 'required|string|max:4096',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $result = $this->whatsappService->sendTextMessage(
            $request->to,
            $request->message
        );

        if ($result['success']) {
            return response()->json($result, 200);
        }

        return response()->json($result, $result['http_code'] ?? 400);
    }

    /**
     * Test endpoint to send a message
     */
    public function testSend(Request $request)
    {
        $to = $request->input('to');
        $message = $request->input('message', 'Hello! This is a test message from WhatsApp Cloud API.');

        if (!$to) {
            return response()->json([
                'success' => false,
                'message' => 'Phone number (to) is required',
            ], 422);
        }

        $result = $this->whatsappService->sendTextMessage($to, $message);

        return response()->json($result, $result['success'] ? 200 : 400);
    }
}

