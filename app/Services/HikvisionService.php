<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class HikvisionService
{
    private $ip;
    private $username;
    private $password;
    private $port;
    private $baseUrl;

    public function __construct($device)
    {
        if (!$device) {
            throw new \Exception('Device is required');
        }

        $this->ip = $device->ip_address;
        $this->username = $device->username;
        $this->password = $device->password;
        $this->port = $device->port ?? 80;
        
        // Determine protocol based on port
        // Port 80 = HTTP, Port 443 = HTTPS, or if port is not 80/443, use HTTP by default
        if ($this->port == 443) {
            $protocol = 'https';
        } elseif ($this->port == 80) {
            $protocol = 'http';
        } else {
            // For other ports, default to HTTP unless explicitly HTTPS
            $protocol = 'http';
        }
        
        // Always include port in URL for clarity
        $this->baseUrl = "{$protocol}://{$this->ip}:{$this->port}";
        
        Log::info("HikvisionService initialized", [
            'ip' => $this->ip,
            'port' => $this->port,
            'baseUrl' => $this->baseUrl,
            'username' => $this->username,
        ]);
    }

    /**
     * Make HTTP request to Hikvision device
     *
     * @param string $url
     * @param string $method
     * @param mixed $data
     * @param array $headers
     * @return array
     */
    private function request($url, $method = 'GET', $data = null, $headers = [])
    {
        $ch = curl_init("{$this->baseUrl}{$url}");

        $defaultHeaders = [
            'Accept: */*',
            'Content-Type: application/json',
        ];

        // If we have data, add Content-Length header
        if ($data && in_array($method, ['POST', 'PUT'])) {
            $defaultHeaders[] = 'Content-Length: ' . strlen($data);
        }

        $finalHeaders = array_merge($defaultHeaders, $headers);

        $curlOptions = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPAUTH => CURLAUTH_DIGEST, // Digest Authentication (required for Hikvision ISAPI)
            CURLOPT_USERPWD => "{$this->username}:{$this->password}",
            CURLOPT_HTTPHEADER => $finalHeaders,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_VERBOSE => false,
            CURLOPT_ENCODING => '', // Disable automatic encoding
            CURLOPT_USERAGENT => 'curl/7.61.1', // Match successful CLI curl
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4, // Force IPv4 to avoid resolution delays
        ];

        // Only set SSL options if using HTTPS
        if (strpos($this->baseUrl, 'https://') === 0) {
            $curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
            $curlOptions[CURLOPT_SSL_VERIFYHOST] = false;
        }

        curl_setopt_array($ch, $curlOptions);

        if ($data && in_array($method, ['POST', 'PUT'])) {
            // Send data as raw string for XML
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            // Don't set CURLOPT_POST when using CURLOPT_CUSTOMREQUEST
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        $curlInfo = curl_getinfo($ch);
        curl_close($ch);

        // Log the full request details for debugging
        Log::info("Hikvision Request", [
            'url' => "{$this->baseUrl}{$url}",
            'method' => $method,
            'http_code' => $httpCode,
            'error' => $error,
            'ip' => $this->ip,
            'port' => $this->port,
            'username' => $this->username,
            'auth_method' => 'Digest Authentication',
        ]);

        if ($error) {
            $errorDetails = "Curl Error: {$error}";
            if ($httpCode == 0) {
                $errorDetails .= " | Connection timeout or device unreachable";
            }
            Log::error("Hikvision API Error: {$error} | URL: {$this->baseUrl}{$url} | HTTP Code: {$httpCode}");
            return [
                'success' => false,
                'error' => $errorDetails,
                'http_code' => $httpCode,
                'url' => "{$this->baseUrl}{$url}",
                'details' => "Failed to connect to {$this->ip}:{$this->port}. {$error}",
            ];
        }

        // Log if HTTP code indicates an error
        if ($httpCode < 200 || $httpCode >= 300) {
            $errorMsg = "HTTP Error: Code {$httpCode}";
            if ($httpCode == 401) {
                $errorMsg .= " - Authentication failed. Check username and password.";
            } elseif ($httpCode == 404) {
                $errorMsg .= " - Endpoint not found.";
            } elseif ($httpCode == 400) {
                $errorMsg .= " - Bad Request. Check request data.";
            }
            Log::warning("Hikvision API HTTP Error: {$errorMsg} | URL: {$this->baseUrl}{$url} | Response: " . substr($response, 0, 500));
        }

        // Parse JSON or XML error response if available
        $errorDetail = null;
        if ($httpCode >= 400 && !empty($response)) {
            // Try JSON first
            $jsonResponse = @json_decode($response, true);
            if ($jsonResponse && isset($jsonResponse['statusString'])) {
                $errorDetail = $jsonResponse['statusString'];
                if (isset($jsonResponse['errorMsg'])) {
                    $errorDetail .= ' - ' . $jsonResponse['errorMsg'];
                }
            } elseif (strpos($response, '<?xml') !== false) {
                // Fallback to XML parsing
                $xml = @simplexml_load_string($response);
                if ($xml) {
                    if (isset($xml->statusString)) {
                        $errorDetail = (string)$xml->statusString;
                    } elseif (isset($xml->statusValue)) {
                        $errorDetail = "Error Code: " . (string)$xml->statusValue;
                    }
                }
            }
        }

        return [
            'success' => $httpCode >= 200 && $httpCode < 300,
            'data' => $response,
            'http_code' => $httpCode,
            'url' => "{$this->baseUrl}{$url}",
            'error' => $errorDetail ?? (($httpCode == 401) ? 'Authentication failed. Please verify username and password.' : null),
        ];
    }

    /**
     * Get device information
     *
     * @return array
     */
    public function deviceInfo()
    {
        return $this->request('/ISAPI/System/deviceInfo');
    }

    /**
     * Test device connection without authentication (basic connectivity test)
     *
     * @return array
     */
    public function testConnectionWithoutAuth()
    {
        // Test direct access to root URL without authentication
        $ch = curl_init("{$this->baseUrl}/");
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_NOBODY => false, // Get full response to see what we get
        ]);

        // Only set SSL options if using HTTPS
        if (strpos($this->baseUrl, 'https://') === 0) {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        Log::info("Hikvision Direct Access Test", [
            'url' => "{$this->baseUrl}/",
            'http_code' => $httpCode,
            'error' => $error,
        ]);

        if ($error) {
            return [
                'success' => false,
                'message' => "Connection error: {$error}",
                'http_code' => 0,
                'error' => $error,
            ];
        }

        return [
            'success' => $httpCode > 0 && $httpCode < 500,
            'message' => $httpCode > 0 ? "Device is reachable (HTTP {$httpCode})" : "Device not reachable",
            'http_code' => $httpCode,
            'data' => substr($response, 0, 500), // First 500 chars of response
        ];
    }

    /**
     * Test device connection
     *
     * @return array
     */
    public function testConnection()
    {
        // Test with authentication (Digest Auth) - this is what we need for ISAPI
        $result = $this->deviceInfo();
        
        if ($result['success']) {
            return [
                'success' => true,
                'message' => 'Device connection successful with authentication',
                'data' => $result['data'],
            ];
        }

        // Provide more detailed error message
        $errorMessage = 'Failed to connect to device';
        
        if (isset($result['error']) && !empty($result['error'])) {
            $errorMessage .= ': ' . $result['error'];
        } elseif (isset($result['http_code'])) {
            if ($result['http_code'] == 0) {
                $errorMessage .= ": Unable to reach device. Check IP address ({$this->ip}), port ({$this->port}), and network connectivity.";
            } elseif ($result['http_code'] == 401) {
                $errorMessage .= ': Authentication failed. Check username (admin) and password.';
            } elseif ($result['http_code'] == 404) {
                $errorMessage .= ': Endpoint not found. Check device model and firmware version.';
            } elseif ($result['http_code'] >= 500) {
                $errorMessage .= ': Server error (HTTP ' . $result['http_code'] . '). Device may be offline or unreachable.';
            } else {
                $errorMessage .= ': HTTP ' . $result['http_code'];
            }
        } else {
            $errorMessage .= ': No response from device. Check network connectivity and device status.';
        }

        // Log the detailed error for debugging
        Log::error("Hikvision Connection Failed", [
            'error' => $result['error'] ?? null,
            'http_code' => $result['http_code'] ?? null,
            'url' => $result['url'] ?? null,
            'baseUrl' => $this->baseUrl,
            'ip' => $this->ip,
            'port' => $this->port,
        ]);

        return [
            'success' => false,
            'message' => $errorMessage,
            'error' => $result['error'] ?? 'No response from device',
            'http_code' => $result['http_code'] ?? 0,
            'url' => $result['url'] ?? "{$this->baseUrl}/ISAPI/System/deviceInfo",
        ];
    }

    /**
     * Get device time to ensure time synchronization
     *
     * @return array
     */
    public function getDeviceTime()
    {
        return $this->request('/ISAPI/System/time?format=json', 'GET');
    }

    /**
     * Create user on device
     *
     * @param string $employeeNo
     * @param string $name
     * @param string $startTime
     * @param string $endTime
     * @param string $doorRightId Door right ID (default: "1" for basic access)
     * @return array
     */
    public function createUser($employeeNo, $name, $startTime = null, $endTime = null, $doorRightId = '1')
    {
        // Use exact format that works in Postman: fixed dates to avoid clock drift issues
        // beginTime: Fixed to 2024-01-01T00:00:00 (significantly in the past to avoid "not yet active" errors)
        // endTime: Fixed to 2035-12-31T23:59:59 (safe limit, avoids 2037 problem)
        if ($startTime === null) {
            $startTime = '2024-01-01T00:00:00';
        }
        if ($endTime === null) {
            $endTime = '2035-12-31T23:59:59';
        }
        
        // Ensure format is correct (no milliseconds, no Z, must have T separator)
        $startTime = preg_replace('/\.\d+/', '', $startTime); // Remove milliseconds if present
        $startTime = str_replace('Z', '', $startTime); // Remove Z if present
        $startTime = str_replace(' ', 'T', $startTime); // Replace space with T if present
        
        $endTime = preg_replace('/\.\d+/', '', $endTime); // Remove milliseconds if present
        $endTime = str_replace('Z', '', $endTime); // Remove Z if present
        $endTime = str_replace(' ', 'T', $endTime); // Replace space with T if present

        // Hikvision ISAPI JSON format (confirmed working in Postman)
        // This exact format works: includes RightPlan and userVerifyMode
        $jsonData = [
            'UserInfo' => [
                'employeeNo' => $employeeNo,
                'name' => $name,
                'userType' => 'normal',
                'Valid' => [
                    'enable' => true,
                    'beginTime' => $startTime,
                    'endTime' => $endTime,
                ],
                'doorRight' => $doorRightId,
                'RightPlan' => [
                    [
                        'doorNo' => 1,
                        'planTemplateNo' => '1',
                    ],
                ],
                'userVerifyMode' => 'faceOrFpOrCardOrPw',
            ],
        ];

        $jsonString = json_encode($jsonData, JSON_UNESCAPED_UNICODE);

        Log::info("Creating user on device", [
            'employeeNo' => $employeeNo,
            'name' => $name,
            'doorRightId' => $doorRightId,
            'json_data' => $jsonString,
        ]);

        // Override default Content-Type for this specific request
        $result = $this->request(
            '/ISAPI/AccessControl/UserInfo/Record?format=json',
            'POST',
            $jsonString,
            [] // Let default Content-Type: application/json be used
        );

        // Log full response for debugging
        if (!$result['success']) {
            Log::error("Create user failed", [
                'employeeNo' => $employeeNo,
                'http_code' => $result['http_code'],
                'response' => substr($result['data'] ?? '', 0, 500),
                'error' => $result['error'] ?? null,
            ]);
        }

        return $result;
    }

    /**
     * Update user on device
     *
     * @param string $employeeNo
     * @param string $name
     * @param string $startTime
     * @param string $endTime
     * @param string $doorRightId Door right ID (default: "1" for basic access)
     * @return array
     */
    public function updateUser($employeeNo, $name, $startTime = null, $endTime = null, $doorRightId = '1')
    {
        // Use exact format that works in Postman: fixed dates to avoid clock drift issues
        // beginTime: Fixed to 2024-01-01T00:00:00 (significantly in the past to avoid "not yet active" errors)
        // endTime: Fixed to 2035-12-31T23:59:59 (safe limit, avoids 2037 problem)
        if ($startTime === null) {
            $startTime = '2024-01-01T00:00:00';
        }
        if ($endTime === null) {
            $endTime = '2035-12-31T23:59:59';
        }
        
        // Ensure format is correct (no milliseconds, no Z, must have T separator)
        $startTime = preg_replace('/\.\d+/', '', $startTime); // Remove milliseconds if present
        $startTime = str_replace('Z', '', $startTime); // Remove Z if present
        $startTime = str_replace(' ', 'T', $startTime); // Replace space with T if present
        
        $endTime = preg_replace('/\.\d+/', '', $endTime); // Remove milliseconds if present
        $endTime = str_replace('Z', '', $endTime); // Remove Z if present
        $endTime = str_replace(' ', 'T', $endTime); // Replace space with T if present

        // Hikvision ISAPI JSON format (confirmed working in Postman)
        // This exact format works: includes RightPlan and userVerifyMode
        $jsonData = [
            'UserInfo' => [
                'employeeNo' => $employeeNo,
                'name' => $name,
                'userType' => 'normal',
                'Valid' => [
                    'enable' => true,
                    'beginTime' => $startTime,
                    'endTime' => $endTime,
                ],
                'doorRight' => $doorRightId,
                'RightPlan' => [
                    [
                        'doorNo' => 1,
                        'planTemplateNo' => '1',
                    ],
                ],
                'userVerifyMode' => 'faceOrFpOrCardOrPw',
            ],
        ];

        // Use PUT with Modify endpoint for existing users
        return $this->request(
            '/ISAPI/AccessControl/UserInfo/Modify?format=json',
            'PUT',
            json_encode($jsonData, JSON_UNESCAPED_UNICODE),
            []
        );
    }

    /**
     * Modify user info on device (PUT request to set validity period)
     * This fixes "Time Duration Failed" errors by ensuring validity period is properly set
     *
     * @param string $employeeNo
     * @param string $name
     * @param string $startTime
     * @param string $endTime
     * @param string $doorRightId Door right ID (default: "1" for basic access)
     * @return array
     */
    public function modifyUserInfo($employeeNo, $name, $startTime = null, $endTime = null, $doorRightId = '1')
    {
        // Use exact format that works in Postman: fixed dates to avoid clock drift issues
        // This method uses PUT to /ISAPI/AccessControl/UserInfo/Modify?format=json
        // beginTime: Fixed to 2024-01-01T00:00:00 (significantly in the past to avoid "not yet active" errors)
        // endTime: Fixed to 2035-12-31T23:59:59 (safe limit, avoids 2037 problem)
        if ($startTime === null) {
            $startTime = '2024-01-01T00:00:00';
        }
        if ($endTime === null) {
            $endTime = '2035-12-31T23:59:59';
        }
        
        // Ensure format is correct (no milliseconds, no Z, must have T separator)
        $startTime = preg_replace('/\.\d+/', '', $startTime); // Remove milliseconds if present
        $startTime = str_replace('Z', '', $startTime); // Remove Z if present
        $startTime = str_replace(' ', 'T', $startTime); // Replace space with T if present
        
        $endTime = preg_replace('/\.\d+/', '', $endTime); // Remove milliseconds if present
        $endTime = str_replace('Z', '', $endTime); // Remove Z if present
        $endTime = str_replace(' ', 'T', $endTime); // Replace space with T if present

        // Hikvision ISAPI JSON format (confirmed working in Postman)
        // This exact format works: includes RightPlan and userVerifyMode
        $jsonData = [
            'UserInfo' => [
                'employeeNo' => $employeeNo,
                'name' => $name,
                'userType' => 'normal',
                'Valid' => [
                    'enable' => true,
                    'beginTime' => $startTime,
                    'endTime' => $endTime,
                ],
                'doorRight' => $doorRightId,
                'RightPlan' => [
                    [
                        'doorNo' => 1,
                        'planTemplateNo' => '1',
                    ],
                ],
                'userVerifyMode' => 'faceOrFpOrCardOrPw',
            ],
        ];

        Log::info("Modifying user info on device", [
            'employeeNo' => $employeeNo,
            'name' => $name,
            'doorRightId' => $doorRightId,
            'userVerifyMode' => 'face',
            'beginTime' => $startTime,
            'endTime' => $endTime,
        ]);

        return $this->request(
            '/ISAPI/AccessControl/UserInfo/Modify?format=json',
            'PUT',
            json_encode($jsonData, JSON_UNESCAPED_UNICODE),
            []
        );
    }

    /**
     * Set user permission/access group
     * This fixes "Permission Denied" errors by linking user to an access group
     * 
     * Note: Hikvision devices may use different permission formats. This method tries multiple approaches.
     *
     * @param string $employeeNo
     * @param string $doorNo Door/device number (default: "1")
     * @param string $scheduleId Schedule ID (default: "1" for "All Day" schedule)
     * @return array
     */
    public function setUserPermission($employeeNo, $doorNo = '1', $scheduleId = '1')
    {
        // Try Method 1: Permission Setup API (standard format)
        $jsonData1 = [
            'Permission' => [
                'employeeNo' => $employeeNo,
                'doorNo' => $doorNo,
                'schedule' => [
                    'scheduleID' => $scheduleId,
                ],
            ],
        ];

        Log::info("Setting user permission (Method 1)", [
            'employeeNo' => $employeeNo,
            'doorNo' => $doorNo,
            'scheduleId' => $scheduleId,
        ]);

        $result = $this->request(
            '/ISAPI/AccessControl/Permission/SetUp?format=json',
            'POST',
            json_encode($jsonData1, JSON_UNESCAPED_UNICODE),
            []
        );

        // If Method 1 fails, try Method 2: Alternative format
        if (!$result['success']) {
            Log::info("Permission Method 1 failed, trying Method 2", [
                'employeeNo' => $employeeNo,
                'error' => $result['error'] ?? null,
            ]);

            // Method 2: Alternative format without nested schedule
            $jsonData2 = [
                'Permission' => [
                    'employeeNo' => $employeeNo,
                    'doorNo' => $doorNo,
                    'scheduleID' => $scheduleId,
                ],
            ];

            $result = $this->request(
                '/ISAPI/AccessControl/Permission/SetUp?format=json',
                'POST',
                json_encode($jsonData2, JSON_UNESCAPED_UNICODE),
                []
            );
        }

        // If Method 2 also fails, try Method 3: Using AccessGroup format
        if (!$result['success']) {
            Log::info("Permission Method 2 failed, trying Method 3 (AccessGroup)", [
                'employeeNo' => $employeeNo,
                'error' => $result['error'] ?? null,
            ]);

            // Method 3: Try AccessGroup format
            $jsonData3 = [
                'AccessGroup' => [
                    'employeeNo' => $employeeNo,
                    'doorNo' => $doorNo,
                    'scheduleID' => $scheduleId,
                ],
            ];

            $result = $this->request(
                '/ISAPI/AccessControl/AccessGroup/SetUp?format=json',
                'POST',
                json_encode($jsonData3, JSON_UNESCAPED_UNICODE),
                []
            );
        }

        if (!$result['success']) {
            Log::error("All permission methods failed", [
                'employeeNo' => $employeeNo,
                'http_code' => $result['http_code'],
                'response' => substr($result['data'] ?? '', 0, 500),
                'error' => $result['error'] ?? null,
            ]);
        } else {
            Log::info("User permission set successfully", [
                'employeeNo' => $employeeNo,
                'method' => 'successful',
            ]);
        }

        return $result;
    }

    /**
     * Set user authentication type to "Same as Device"
     * This ensures users use device authentication settings instead of custom
     *
     * @param string $employeeNo
     * @return array
     */
    public function setAuthenticationType($employeeNo)
    {
        // Try different authentication type formats that Hikvision might accept
        $formats = [
            // Format 1: authenticationType as string
            [
                'UserInfo' => [
                    'employeeNo' => $employeeNo,
                    'authenticationType' => 'device',
                ],
            ],
            // Format 2: authType as string
            [
                'UserInfo' => [
                    'employeeNo' => $employeeNo,
                    'authType' => 'device',
                ],
            ],
            // Format 3: authenticationType as number (0 = device, 1 = custom)
            [
                'UserInfo' => [
                    'employeeNo' => $employeeNo,
                    'authenticationType' => 0,
                ],
            ],
            // Format 4: authType as number
            [
                'UserInfo' => [
                    'employeeNo' => $employeeNo,
                    'authType' => 0,
                ],
            ],
        ];

        foreach ($formats as $index => $jsonData) {
            Log::info("Setting authentication type (Format " . ($index + 1) . ")", [
                'employeeNo' => $employeeNo,
                'format' => $jsonData,
            ]);

            $result = $this->request(
                '/ISAPI/AccessControl/UserInfo/Modify?format=json',
                'PUT',
                json_encode($jsonData, JSON_UNESCAPED_UNICODE),
                []
            );

            if ($result['success']) {
                Log::info("Authentication type set successfully", [
                    'employeeNo' => $employeeNo,
                    'format_used' => $index + 1,
                ]);
                return $result;
            }
        }

        Log::warning("All authentication type formats failed", [
            'employeeNo' => $employeeNo,
        ]);

        return $result ?? ['success' => false, 'error' => 'Failed to set authentication type'];
    }

    /**
     * Enable user on device
     *
     * @param string $employeeNo
     * @return array
     */
    public function enableUser($employeeNo)
    {
        // Use PUT to update user validity (for fee renewal)
        $jsonData = [
            'UserInfo' => [
                'employeeNo' => $employeeNo,
                'Valid' => [
                    'enable' => true,
                ],
            ],
        ];

        return $this->request(
            '/ISAPI/AccessControl/UserInfo/Record?format=json',
            'PUT',
            json_encode($jsonData, JSON_UNESCAPED_UNICODE),
            []
        );
    }

    /**
     * Disable user on device
     *
     * @param string $employeeNo
     * @return array
     */
    public function disableUser($employeeNo)
    {
        $jsonData = [
            'UserInfo' => [
                'employeeNo' => $employeeNo,
                'Valid' => [
                    'enable' => false,
                ],
            ],
        ];

        return $this->request(
            '/ISAPI/AccessControl/UserInfo/Record?format=json',
            'PUT',
            json_encode($jsonData, JSON_UNESCAPED_UNICODE),
            ['Content-Type: application/json']
        );
    }

    /**
     * Delete user from device
     *
     * @param string $employeeNo
     * @return array
     */
    public function deleteUser($employeeNo)
    {
        // Hikvision delete API using JSON body (confirmed working in Postman)
        // Method: PUT
        // URL: /ISAPI/AccessControl/UserInfo/Delete?format=json
        // Body:
        // {
        //   "UserInfoDelCond": {
        //     "mode": "byEmployeeNo",
        //     "EmployeeNoList": [
        //       { "employeeNo": "4" }
        //     ]
        //   }
        // }

        // Ensure employeeNo is a string
        $employeeNo = (string)$employeeNo;

        $jsonData = [
            'UserInfoDelCond' => [
                'mode' => 'byEmployeeNo',
                'EmployeeNoList' => [
                    [
                        'employeeNo' => $employeeNo,
                    ],
                ],
            ],
        ];

        $jsonString = json_encode($jsonData, JSON_UNESCAPED_UNICODE);

        Log::info('Deleting user from Hikvision device', [
            'employeeNo' => $employeeNo,
            'json_data' => $jsonString,
        ]);

        $result = $this->request(
            '/ISAPI/AccessControl/UserInfo/Delete?format=json',
            'PUT',
            $jsonString,
            [] // use default Content-Type: application/json
        );

        // Optionally parse JSON to surface Hikvision statusCode/statusString
        if (!empty($result['data'])) {
            $decoded = @json_decode($result['data'], true);
            if (is_array($decoded) && isset($decoded['statusCode'])) {
                $result['hikvision_status'] = $decoded['statusCode'] ?? null;
                $result['hikvision_statusString'] = $decoded['statusString'] ?? null;
                $result['hikvision_subStatusCode'] = $decoded['subStatusCode'] ?? null;
            }
        }

        return $result;
    }

    /**
     * Upload face image to device
     *
     * @param string $employeeNo
     * @param string $imagePath Full path to image file
     * @param string $faceLibType Face library type (default: "blackFD")
     * @param string $fdid Face library ID (default: "1")
     * @return array
     */
    public function uploadFace($employeeNo, $imagePath, $faceLibType = 'blackFD', $fdid = '1')
    {
        if (!file_exists($imagePath)) {
            return [
                'success' => false,
                'error' => 'Image file not found',
            ];
        }

        // Ensure employeeNo is a string (this will be used as FPID)
        $employeeNoStr = (string)$employeeNo;
        
        // Build JSON data according to Hikvision ISAPI format (confirmed working in Postman)
        // Exact format that works: FaceDataRecord as simple JSON object (no featurePointType)
        // {
        //     "faceLibType": "blackFD",
        //     "FDID": "1",
        //     "FPID": "4"  // This is the employeeNo
        // }
        $faceDataRecord = [
            'faceLibType' => $faceLibType,
            'FDID' => $fdid,
            'FPID' => $employeeNoStr,
        ];
        $jsonData = json_encode($faceDataRecord, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
        $ch = curl_init("{$this->baseUrl}/ISAPI/Intelligent/FDLib/FaceDataRecord?format=json");
        
        $boundary = '----WebKitFormBoundary' . uniqid();
        $imageContent = file_get_contents($imagePath);
        $imageName = basename($imagePath);
        
        // Detect image MIME type
        $imageInfo = @getimagesize($imagePath);
        $imageMimeType = 'image/jpeg'; // Default
        if ($imageInfo && isset($imageInfo['mime'])) {
            $imageMimeType = $imageInfo['mime'];
            // Hikvision typically supports JPEG, convert others if needed
            if (!in_array($imageMimeType, ['image/jpeg', 'image/jpg'])) {
                Log::warning("Image is not JPEG format: {$imageMimeType}. Hikvision may require JPEG.");
            }
        }
        
        // Build multipart form data manually with proper line endings
        // Format: FaceDataRecord (JSON) + FaceImage (binary)
        $eol = "\r\n";
        $payload = "--{$boundary}{$eol}";
        $payload .= "Content-Disposition: form-data; name=\"FaceDataRecord\"{$eol}";
        $payload .= "Content-Type: application/json{$eol}";
        $payload .= "{$eol}";
        $payload .= $jsonData . $eol;
        $payload .= "--{$boundary}{$eol}";
        $payload .= "Content-Disposition: form-data; name=\"FaceImage\"; filename=\"{$imageName}\"{$eol}";
        $payload .= "Content-Type: {$imageMimeType}{$eol}";
        $payload .= "{$eol}";
        $payload .= $imageContent;
        $payload .= "{$eol}--{$boundary}--{$eol}";
        
        Log::debug("Face upload payload info", [
            'employeeNo' => $employeeNoStr,
            'FPID' => $employeeNoStr,
            'faceLibType' => $faceLibType,
            'FDID' => $fdid,
            'imageName' => $imageName,
            'imageSize' => strlen($imageContent),
            'boundary' => $boundary,
            'jsonData' => $jsonData,
        ]);

        $curlOptions = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPAUTH => CURLAUTH_DIGEST,
            CURLOPT_USERPWD => "{$this->username}:{$this->password}",
            CURLOPT_HTTPHEADER => [
                "Content-Type: multipart/form-data; boundary={$boundary}",
            ],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_ENCODING => '', // Disable automatic encoding
        ];

        // Only set SSL options if using HTTPS
        if (strpos($this->baseUrl, 'https://') === 0) {
            $curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
            $curlOptions[CURLOPT_SSL_VERIFYHOST] = false;
        }

        curl_setopt_array($ch, $curlOptions);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        Log::info("Face upload request", [
            'employeeNo' => $employeeNo,
            'imagePath' => $imagePath,
            'imageSize' => filesize($imagePath),
            'http_code' => $httpCode,
            'error' => $error,
            'response_preview' => substr($response, 0, 500),
        ]);

        if ($error) {
            return [
                'success' => false,
                'error' => "Curl Error: {$error}",
                'http_code' => $httpCode,
            ];
        }

        // Parse JSON response
        $jsonResponse = @json_decode($response, true);
        $errorDetail = null;
        
        if ($httpCode >= 200 && $httpCode < 300) {
            if ($jsonResponse && isset($jsonResponse['statusCode']) && $jsonResponse['statusCode'] == 1) {
                Log::info("Face upload successful", [
                    'employeeNo' => $employeeNo,
                    'response' => $jsonResponse,
                ]);
                return [
                    'success' => true,
                    'data' => $jsonResponse,
                    'http_code' => $httpCode,
                ];
            }
        }
        
        // Check for "face already exists" error - this might be acceptable for updates
        if ($jsonResponse && isset($jsonResponse['subStatusCode'])) {
            if ($jsonResponse['subStatusCode'] === 'deviceUserAlreadyExistFace') {
                Log::warning("Face already exists for employee {$employeeNo}", [
                    'response' => $jsonResponse,
                ]);
                // Return as success with a note that face already exists
                return [
                    'success' => true,
                    'data' => $jsonResponse,
                    'http_code' => $httpCode,
                    'message' => 'Face already exists for this user',
                ];
            }
        }
        
        // Parse error response
        if ($jsonResponse) {
            if (isset($jsonResponse['statusString'])) {
                $errorDetail = $jsonResponse['statusString'];
                if (isset($jsonResponse['errorMsg'])) {
                    $errorDetail .= ' - ' . $jsonResponse['errorMsg'];
                } elseif (isset($jsonResponse['subStatusCode'])) {
                    $errorDetail .= ' - ' . $jsonResponse['subStatusCode'];
                }
            }
        } elseif (!empty($response)) {
            // Try to extract error from XML if JSON parsing failed
            if (strpos($response, '<?xml') !== false) {
                $xml = @simplexml_load_string($response);
                if ($xml && isset($xml->statusString)) {
                    $errorDetail = (string)$xml->statusString;
                }
            } else {
                $errorDetail = substr($response, 0, 200);
            }
        }

        Log::error("Face upload failed", [
            'employeeNo' => $employeeNo,
            'http_code' => $httpCode,
            'error' => $errorDetail,
            'response' => substr($response, 0, 500),
        ]);

        return [
            'success' => false,
            'error' => $errorDetail ?? 'Face upload failed',
            'http_code' => $httpCode,
            'data' => $response,
        ];
    }

    /**
     * Get user info from device
     *
     * @param string $employeeNo
     * @return array
     */
    public function getUserInfo($employeeNo)
    {
        // Use JSON format for consistency
        return $this->request(
            "/ISAPI/AccessControl/UserInfo/Record?format=json&employeeNo=" . urlencode($employeeNo),
            'GET'
        );
    }

    /**
     * Verify and fix user validity period
     * This method retrieves user info, checks validity period, and fixes it if needed
     *
     * @param string $employeeNo
     * @param string $name
     * @return array
     */
    public function verifyAndFixUserValidity($employeeNo, $name)
    {
        // Get current user info to check validity period
        $userInfo = $this->getUserInfo($employeeNo);
        
        if ($userInfo['success']) {
            $data = json_decode($userInfo['data'], true);
            
            if (isset($data['UserInfo']['Valid'])) {
                $valid = $data['UserInfo']['Valid'];
                $beginTime = $valid['beginTime'] ?? null;
                $endTime = $valid['endTime'] ?? null;
                
                Log::info("Current user validity period", [
                    'employeeNo' => $employeeNo,
                    'beginTime' => $beginTime,
                    'endTime' => $endTime,
                    'enable' => $valid['enable'] ?? false,
                ]);
                
                // Check if validity period needs fixing
                $needsFix = false;
                // Set to at least 24 hours in the past (use 2 days to be safe)
                $newBeginTime = now()->subDays(2)->format('Y-m-d\TH:i:s');
                // Safe bet: Use 2035-12-31T23:59:59 (do not exceed 2037)
                $newEndTime = '2035-12-31T23:59:59';
                
                // Ensure format is correct (no milliseconds, no Z, must have T separator)
                $newBeginTime = preg_replace('/\.\d+/', '', $newBeginTime);
                $newBeginTime = str_replace('Z', '', $newBeginTime);
                $newBeginTime = str_replace(' ', 'T', $newBeginTime);
                
                $newEndTime = preg_replace('/\.\d+/', '', $newEndTime);
                $newEndTime = str_replace('Z', '', $newEndTime);
                $newEndTime = str_replace(' ', 'T', $newEndTime);
                
                // If beginTime is null, in the past (before 2020), or endTime is null/invalid, fix it
                if (empty($beginTime) || 
                    (strtotime($beginTime) < strtotime('2020-01-01')) ||
                    empty($endTime) ||
                    (strtotime($endTime) < strtotime('2020-01-01')) ||
                    (strtotime($endTime) > strtotime('2035-12-31'))) {
                    $needsFix = true;
                }
                
                if ($needsFix) {
                    Log::info("Fixing user validity period", [
                        'employeeNo' => $employeeNo,
                        'old_beginTime' => $beginTime,
                        'old_endTime' => $endTime,
                        'new_beginTime' => $newBeginTime,
                        'new_endTime' => $newEndTime,
                    ]);
                    
                    return $this->modifyUserInfo($employeeNo, $name, $newBeginTime, $newEndTime);
                }
            }
        }
        
        return $userInfo;
    }
}

