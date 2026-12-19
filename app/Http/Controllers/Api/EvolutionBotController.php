<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvolutionBotController extends Controller
{
    /**
     * Handle incoming webhook events from Evolution API.
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->all();
        $event = $payload['event'] ?? '';

        if ($event !== 'messages.upsert') {
            return response()->json(['status' => 'ignored', 'event' => $event]);
        }

        $data = $payload['data'] ?? [];
        $key = $data['key'] ?? [];

        // Ignore messages sent by the bot itself or group chats
        if (!empty($key['fromMe'])) {
            return response()->json(['status' => 'ignored_self']);
        }

        $remoteJid = $key['remoteJid'] ?? '';
        if (empty($remoteJid) || str_contains($remoteJid, '@g.us')) {
            return response()->json(['status' => 'ignored_group']);
        }

        // Extract text message
        $messageText = $data['message']['conversation']
            ?? $data['message']['extendedTextMessage']['text']
            ?? null;

        if (empty($messageText)) {
            return response()->json(['status' => 'ignored_empty']);
        }

        $phone = explode('@', $remoteJid)[0];

        // Look up live member/user info from database (Option B)
        $memberContext = $this->getMemberContext($phone);

        // Generate AI reply using Groq
        $reply = $this->askGroq($messageText, $memberContext);

        // Send reply back via Evolution API
        $this->sendEvolutionMessage($phone, $reply);

        return response()->json(['status' => 'replied']);
    }

    /**
     * Fetch live user & membership details by phone number.
     */
    private function getMemberContext(string $phone): string
    {
        $last10 = substr(preg_replace('/\D/', '', $phone), -10);
        if (strlen($last10) < 7) {
            return 'User is a guest (no phone match).';
        }

        $user = User::where('phone', 'LIKE', "%{$last10}%")->first();
        if (!$user) {
            return "Sender phone ({$phone}) is not registered as a member yet.";
        }

        $info = "Registered Member: {$user->name} | Email: {$user->email} | Account Status: {$user->status}";

        try {
            $sub = DB::table('subscription_histories')
                ->where('user_id', $user->id)
                ->orderByDesc('id')
                ->first();

            if ($sub) {
                $planName = $sub->plan_name ?? 'Standard Plan';
                $endDate = $sub->end_date ?? 'N/A';
                $subStatus = $sub->status ?? 'active';
                $info .= " | Latest Membership: {$planName} (Status: {$subStatus}, Expires: {$endDate})";
            } else {
                $info .= ' | No active membership plan found.';
            }
        } catch (\Throwable $e) {
            // Table may differ; continue with basic user info
        }

        return $info;
    }

    /**
     * Query Groq AI for a smart, concise response.
     */
    private function askGroq(string $userMessage, string $memberContext): string
    {
        $apiKey = env('GROQ_API_KEY');
        $model = env('GROQ_MODEL', 'openai/gpt-oss-20b');

        $systemPrompt = <<<PROMPT
You are the official AI Assistant for **OmniPulse OS** (AIoT-Powered Universal Business, POS & Biometric Access Platform), a Final Year Project at Khwaja Fareed University of Engineering & Information Technology (KFUEIT), Rahim Yar Khan (Institute of Computer & Software Engineering - ICSE, Batch 2023-2027).

Project Team:
- Muhammad Younus (Leader) - SWEN-231101002
- Murtaza Ali - SWEN-221101012
- Muhammad Shahjhan - SWEN-231101003

Key Features of OmniPulse OS:
1. Hikvision Facial Recognition Biometric Gate Access (auto-opens for active members, blocks expired users).
2. Smart Retail POS & Inventory Management + E-commerce Store.
3. AI-Powered Diet & Workout Planner + Member Churn Prediction.
4. 24/7 WhatsApp AI Bot & Automated Billing/Expiry Alerts.
5. Multi-Gateway Payments (Stripe, PayPal, Wallets).

Live Sender Database Context:
{$memberContext}

Instructions:
- Reply in a friendly, helpful, and concise manner (in English or Roman Urdu, matching the user's language).
- If the user asks about their membership/account, use the Live Sender Database Context above.
- Keep replies under 120 words so they read cleanly on WhatsApp.
PROMPT;

        try {
            $response = Http::withToken($apiKey)
                ->timeout(20)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userMessage],
                    ],
                    'temperature' => 0.6,
                    'max_tokens' => 300,
                ]);

            if ($response->successful()) {
                return $response->json('choices.0.message.content')
                    ?? 'Sorry, I could not generate a response right now.';
            }

            Log::error('Groq API Error', ['status' => $response->status(), 'body' => $response->body()]);
        } catch (\Throwable $e) {
            Log::error('Groq Exception', ['message' => $e->getMessage()]);
        }

        return 'Assalam-o-Alaikum! Welcome to OmniPulse OS. Please try again in a moment.';
    }

    /**
     * Send text message via Evolution API.
     */
    private function sendEvolutionMessage(string $phone, string $text): void
    {
        $baseUrl = rtrim(env('EVOLUTION_API_URL', 'http://145.241.106.128:8081'), '/');
        $apiKey = env('EVOLUTION_API_KEY');
        $instance = env('EVOLUTION_DEFAULT_INSTANCE', 'OmniPulse');

        try {
            Http::withHeaders([
                'apikey' => $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(15)->post("{$baseUrl}/message/sendText/{$instance}", [
                'number' => $phone,
                'text' => $text,
            ]);
        } catch (\Throwable $e) {
            Log::error('Evolution API Send Error', ['message' => $e->getMessage()]);
        }
    }

    /**
     * Show Admin WhatsApp Bot QR page with live Evolution API Link-Device QR.
     */
    public function adminQrPage()
    {
        $baseUrl = rtrim(env('EVOLUTION_API_URL', 'http://145.241.106.128:8081'), '/');
        $apiKey = env('EVOLUTION_API_KEY');
        $instance = env('EVOLUTION_DEFAULT_INSTANCE', 'OmniPulse');

        $connectionState = 'unknown';
        $evolutionQrBase64 = null;
        $errorMsg = null;

        try {
            $stateRes = Http::withHeaders(['apikey' => $apiKey])
                ->timeout(8)
                ->get("{$baseUrl}/instance/connectionState/{$instance}");

            if ($stateRes->successful()) {
                $connectionState = $stateRes->json('instance.state') ?? 'close';
            }

            if ($connectionState !== 'open') {
                $qrRes = Http::withHeaders(['apikey' => $apiKey])
                    ->timeout(10)
                    ->get("{$baseUrl}/instance/connect/{$instance}");

                if ($qrRes->status() === 404) {
                    // Instance doesn't exist yet — create it automatically
                    $createRes = Http::withHeaders([
                        'apikey' => $apiKey,
                        'Content-Type' => 'application/json',
                    ])->timeout(12)->post("{$baseUrl}/instance/create", [
                        'instanceName' => $instance,
                        'qrcode' => true,
                        'integration' => 'WHATSAPP-BAILEYS',
                    ]);

                    if ($createRes->successful()) {
                        $evolutionQrBase64 = $createRes->json('qrcode.base64')
                            ?? $createRes->json('base64');
                    } else {
                        $errorMsg = 'Could not create Evolution instance (' . $createRes->status() . ').';
                    }
                } elseif ($qrRes->successful()) {
                    $evolutionQrBase64 = $qrRes->json('base64');
                } else {
                    $errorMsg = 'Could not fetch QR from Evolution API (' . $qrRes->status() . ').';
                }
            }
        } catch (\Throwable $e) {
            $errorMsg = 'Evolution API unreachable: ' . $e->getMessage();
        }

        return view('admin.whatsapp-bot-qr', compact('connectionState', 'evolutionQrBase64', 'errorMsg', 'instance'));
    }
}
