<?php

namespace App\Services;

use App\Models\ApiConfiguration;
use App\Models\DietPlan;
use App\Models\Member;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DietPlanService
{
    /**
     * Generate diet plan using AI API
     */
    public function generateDietPlan(Member $member): array
    {
        try {
            // Get API configuration
            $apiConfig = ApiConfiguration::where('status', 'active')->first();
            
            if (!$apiConfig || !$apiConfig->api_key) {
                return [
                    'success' => false,
                    'message' => __('API configuration is not available or inactive')
                ];
            }

            // Build prompt with user information
            $prompt = $this->buildPrompt($member, $apiConfig->prompt);
            
            // Call AI API based on model
            $response = $this->callAIAPI($apiConfig, $prompt);
            
            if (!$response['success']) {
                return $response;
            }

            // Store diet plan in database
            $dietPlan = DietPlan::create([
                'member_id' => $member->id,
                'user_id' => $member->user_id,
                'plan_content' => $response['content'],
                'status' => 'pending',
            ]);

            return [
                'success' => true,
                'message' => __('Diet plan generated successfully. Pending admin approval.'),
                'diet_plan_id' => $dietPlan->id
            ];

        } catch (\Exception $e) {
            Log::error('Diet Plan Generation Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => __('Failed to generate diet plan: ') . $e->getMessage()
            ];
        }
    }

    /**
     * Generate plan content for an existing diet plan request (admin backend).
     * Only works when status is 'requested'. Updates plan_content and sets status to 'pending'.
     */
    public function generatePlanForRequest(DietPlan $dietPlan): array
    {
        if ($dietPlan->status !== 'requested') {
            return [
                'success' => false,
                'message' => __('Only requested diet plans can be generated.')
            ];
        }

        $member = $dietPlan->member;
        if (!$member) {
            return [
                'success' => false,
                'message' => __('Member not found.')
            ];
        }

        try {
            $apiConfig = ApiConfiguration::where('status', 'active')->first();
            if (!$apiConfig || !$apiConfig->api_key) {
                return [
                    'success' => false,
                    'message' => __('API configuration is not available or inactive')
                ];
            }

            $prompt = $this->buildPrompt($member, $apiConfig->prompt);
            $response = $this->callAIAPI($apiConfig, $prompt);

            if (!$response['success']) {
                return $response;
            }

            $dietPlan->update([
                'plan_content' => $response['content'],
                'status' => 'pending',
            ]);

            return [
                'success' => true,
                'message' => __('Diet plan generated. You can now edit, approve or reject.'),
                'diet_plan_id' => $dietPlan->id
            ];
        } catch (\Exception $e) {
            Log::error('Diet Plan Generate For Request Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => __('Failed to generate diet plan: ') . $e->getMessage()
            ];
        }
    }

    /**
     * Regenerate plan content for an existing diet plan (pending or approved).
     * Runs AI again and updates plan_content; sets status to 'pending' for re-review.
     */
    public function regeneratePlan(DietPlan $dietPlan): array
    {
        if (!in_array($dietPlan->status, ['pending', 'approved'], true)) {
            return [
                'success' => false,
                'message' => __('Only generated diet plans (pending or approved) can be regenerated.')
            ];
        }

        $member = $dietPlan->member;
        if (!$member) {
            return [
                'success' => false,
                'message' => __('Member not found.')
            ];
        }

        try {
            $apiConfig = ApiConfiguration::where('status', 'active')->first();
            if (!$apiConfig || !$apiConfig->api_key) {
                return [
                    'success' => false,
                    'message' => __('API configuration is not available or inactive')
                ];
            }

            $prompt = $this->buildPrompt($member, $apiConfig->prompt);
            $response = $this->callAIAPI($apiConfig, $prompt);

            if (!$response['success']) {
                return $response;
            }

            $dietPlan->update([
                'plan_content' => $response['content'],
                'status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
                'rejection_reason' => null,
            ]);

            return [
                'success' => true,
                'message' => __('Diet plan regenerated. You can now edit, approve or reject.'),
                'diet_plan_id' => $dietPlan->id
            ];
        } catch (\Exception $e) {
            Log::error('Diet Plan Regenerate Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => __('Failed to regenerate diet plan: ') . $e->getMessage()
            ];
        }
    }

    /**
     * Build prompt with user information
     */
    private function buildPrompt(Member $member, $basePrompt = null): string
    {
        $userInfo = [
            'name' => $member->user->name ?? 'User',
            'age' => $member->age ?? ($member->dob ? date_diff(date_create($member->dob), date_create('now'))->y : 'N/A'),
            'location' => $member->location ?? 'N/A',
            'marital_status' => $member->marital_status ? ucfirst(str_replace('_', ' ', $member->marital_status)) : 'N/A',
            'profession' => $member->profession ?? 'N/A',
            'height' => $member->height ? $member->height . ' cm' : 'N/A',
            'weight' => $member->weight ? $member->weight . ' kg' : 'N/A',
            'purpose' => $member->purpose ? ucfirst(str_replace('_', ' ', $member->purpose)) : 'N/A',
            'gender' => $member->gender ? ucfirst($member->gender) : 'N/A',
        ];

        // Use base prompt if available, otherwise use default
        if ($basePrompt) {
            $prompt = $basePrompt;
            // Replace placeholders
            $prompt = str_replace('{user_name}', $userInfo['name'], $prompt);
            $prompt = str_replace('{age}', $userInfo['age'], $prompt);
            $prompt = str_replace('{location}', $userInfo['location'], $prompt);
            $prompt = str_replace('{marital_status}', $userInfo['marital_status'], $prompt);
            $prompt = str_replace('{profession}', $userInfo['profession'], $prompt);
            $prompt = str_replace('{height}', $userInfo['height'], $prompt);
            $prompt = str_replace('{weight}', $userInfo['weight'], $prompt);
            $prompt = str_replace('{purpose}', $userInfo['purpose'], $prompt);
            $prompt = str_replace('{gender}', $userInfo['gender'], $prompt);
        } else {
            // Default prompt
            $prompt = "Create a detailed weekly diet plan for the following person:\n\n";
            $prompt .= "Name: {$userInfo['name']}\n";
            $prompt .= "Age: {$userInfo['age']}\n";
            $prompt .= "Gender: {$userInfo['gender']}\n";
            $prompt .= "Location: {$userInfo['location']}\n";
            $prompt .= "Marital Status: {$userInfo['marital_status']}\n";
            $prompt .= "Profession: {$userInfo['profession']}\n";
            $prompt .= "Height: {$userInfo['height']}\n";
            $prompt .= "Weight: {$userInfo['weight']}\n";
            $prompt .= "Fitness Purpose: {$userInfo['purpose']}\n\n";
            $prompt .= "Please provide a comprehensive weekly diet plan (7 days) with:\n";
            $prompt .= "- Breakfast, Lunch, Dinner, and Snacks for each day\n";
            $prompt .= "- Calorie counts and nutritional information\n";
            $prompt .= "- Meal timings\n";
            $prompt .= "- Specific recommendations based on their fitness purpose\n";
            $prompt .= "Format the response in a clear, organized structure.";
        }

        return $prompt;
    }

    /**
     * Call AI API based on configuration
     */
    private function callAIAPI(ApiConfiguration $apiConfig, string $prompt): array
    {
        try {
            $model = $apiConfig->model === 'custom' ? $apiConfig->custom_model_name : $apiConfig->model;
            
            // Determine API endpoint based on model
            if (str_contains($model, 'gpt')) {
                return $this->callOpenAI($apiConfig->api_key, $model, $prompt);
            } elseif (str_contains($model, 'claude')) {
                return $this->callAnthropic($apiConfig->api_key, $model, $prompt);
            } elseif (str_contains($model, 'gemini')) {
                return $this->callGoogle($apiConfig->api_key, $model, $prompt);
            } else {
                // Default to OpenAI format
                return $this->callOpenAI($apiConfig->api_key, $model, $prompt);
            }
        } catch (\Exception $e) {
            Log::error('AI API Call Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => __('Failed to call AI API: ') . $e->getMessage()
            ];
        }
    }

    /**
     * Call OpenAI API (or OpenAI-compatible API)
     */
    private function callOpenAI(string $apiKey, string $model, string $prompt): array
    {
        try {
            // Determine API endpoint - check if using Groq, custom API, or OpenAI
            $apiEndpoint = 'https://api.openai.com/v1/chat/completions';
            if (str_starts_with($apiKey, 'gsk_') || str_starts_with($model, 'openai/')) {
                $apiEndpoint = 'https://api.groq.com/openai/v1/chat/completions';
            } elseif (config('services.openai.endpoint')) {
                $apiEndpoint = config('services.openai.endpoint');
            }
            
            Log::info('Calling OpenAI API', [
                'model' => $model,
                'endpoint' => $apiEndpoint,
                'prompt_length' => strlen($prompt)
            ]);
            
            $response = Http::timeout(120)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post($apiEndpoint, [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => 4000, // Increased for longer responses
                'temperature' => 0.7,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['choices'][0]['message']['content'] ?? '';
                
                if (empty($content)) {
                    Log::error('OpenAI API returned empty content', ['response' => $data]);
                    return [
                        'success' => false,
                        'message' => __('AI API returned empty response. Please check the model configuration.')
                    ];
                }
                
                return [
                    'success' => true,
                    'content' => $content
                ];
            } else {
                $statusCode = $response->status();
                $error = $response->json();
                
                Log::error('OpenAI API Error', [
                    'status' => $statusCode,
                    'error' => $error,
                    'model' => $model
                ]);
                
                $errorMessage = __('API request failed');
                if (isset($error['error']['message'])) {
                    $errorMessage = $error['error']['message'];
                } elseif (isset($error['message'])) {
                    $errorMessage = $error['message'];
                } elseif ($response->body()) {
                    $errorMessage = __('API Error: ') . $response->body();
                }
                
                return [
                    'success' => false,
                    'message' => $errorMessage . ' (Status: ' . $statusCode . ')'
                ];
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('OpenAI API Connection Error', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => __('Connection timeout. Please check your internet connection and API endpoint.')
            ];
        } catch (\Exception $e) {
            Log::error('OpenAI API Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return [
                'success' => false,
                'message' => __('API Error: ') . $e->getMessage()
            ];
        }
    }

    /**
     * Call Anthropic (Claude) API
     */
    private function callAnthropic(string $apiKey, string $model, string $prompt): array
    {
        try {
            $response = Http::withHeaders([
                'x-api-key' => $apiKey,
                'anthropic-version' => '2023-06-01',
                'Content-Type' => 'application/json',
            ])->post('https://api.anthropic.com/v1/messages', [
                'model' => $model,
                'max_tokens' => 2000,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['content'][0]['text'] ?? '';
                
                return [
                    'success' => true,
                    'content' => $content
                ];
            } else {
                $error = $response->json();
                return [
                    'success' => false,
                    'message' => $error['error']['message'] ?? __('API request failed')
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Call Google Gemini API
     */
    private function callGoogle(string $apiKey, string $model, string $prompt): array
    {
        try {
            $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $prompt
                            ]
                        ]
                    ]
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                
                return [
                    'success' => true,
                    'content' => $content
                ];
            } else {
                $error = $response->json();
                return [
                    'success' => false,
                    'message' => $error['error']['message'] ?? __('API request failed')
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}

