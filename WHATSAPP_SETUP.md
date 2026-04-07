# Meta WhatsApp Cloud API Integration Setup Guide

This guide will help you set up the Meta WhatsApp Cloud API integration in your Laravel application.

## Prerequisites

- Meta Developer Account
- WhatsApp Business Account
- Access to your Laravel application's `.env` file

## Step 1: Configure Environment Variables

Add the following variables to your `.env` file:

```env
# Meta WhatsApp Cloud API Configuration
META_WHATSAPP_ACCESS_TOKEN=EAAMGpNBpQvQBQRj8rCeyM6gwpOCV7TPkbVm2ZAL1UHchneR9VmpW8csZCrKhAZB7OD9L0vUBLG9ZAg20AjBiirejCA86xwng9oeOU3sflNN7yQ224K5VOOTAWPVYaKHUgIZBL6hAsg6GQ7agrY8NX0PKfWtVLW9pydATjHw8nEkq7llAczL1IpyXIZCi34ZBQZDZD
META_WHATSAPP_PHONE_NUMBER_ID=846432435229623
META_WHATSAPP_BUSINESS_ACCOUNT_ID=1560596341929456
META_WHATSAPP_VERIFY_TOKEN=your_custom_verify_token_here
META_WHATSAPP_API_VERSION=v23.0
```

**Important:** 
- Replace `your_custom_verify_token_here` with a secure random string (you'll use this when configuring the webhook in Meta)
- The access token may expire. You'll need to regenerate it if it expires.

## Step 2: Set Up Webhook in Meta

1. Go to your Meta App Dashboard: https://developers.facebook.com/apps/
2. Select your app
3. Navigate to **WhatsApp > Configuration**
4. Under **Webhook**, click **Edit**
5. Enter your webhook URL: `https://yourdomain.com/api/whatsapp/webhook`
6. Enter your Verify Token (same as `META_WHATSAPP_VERIFY_TOKEN` in your `.env`)
7. Subscribe to the following webhook fields:
   - `messages` - For receiving incoming messages
   - `message_status` - For receiving message status updates (sent, delivered, read)

## Step 3: Test the Integration

### Test Webhook Verification

Visit: `https://yourdomain.com/api/whatsapp/webhook?hub.mode=subscribe&hub.verify_token=your_verify_token&hub.challenge=test123`

You should see `test123` as the response.

### Test Sending a Message

#### Using cURL:

```bash
curl -X POST https://yourdomain.com/api/whatsapp/test \
  -H "Content-Type: application/json" \
  -d '{
    "to": "+93267073002",
    "message": "Hello from WhatsApp Cloud API!"
  }'
```

#### Using the API Endpoint:

**Send Template Message:**
```bash
curl -X POST https://yourdomain.com/api/whatsapp/send/template \
  -H "Content-Type: application/json" \
  -d '{
    "to": "1234567890",
    "template_name": "jaspers_market_plain_text_v1",
    "language_code": "en_US"
  }'
```

**Send Text Message (within 24-hour window):**
```bash
curl -X POST https://yourdomain.com/api/whatsapp/send/text \
  -H "Content-Type: application/json" \
  -d '{
    "to": "1234567890",
    "message": "Hello! This is a test message."
  }'
```

## Step 4: Using the Service in Your Code

### Direct Usage

```php
use App\Services\MetaWhatsAppService;

$whatsapp = new MetaWhatsAppService();

// Send template message
$result = $whatsapp->sendTemplateMessage(
    '1234567890', // Phone number (with country code, no +)
    'jaspers_market_plain_text_v1', // Template name
    'en_US' // Language code
);

// Send text message (within 24-hour window)
$result = $whatsapp->sendTextMessage(
    '1234567890', // Phone number
    'Hello! This is a test message.' // Message text
);

if ($result['success']) {
    echo "Message sent! ID: " . $result['message_id'];
} else {
    echo "Error: " . $result['message'];
}
```

### Using the Unified WhatsappService

```php
use App\Services\WhatsappService;

$whatsapp = new WhatsappService();

// This will use Meta if configured in settings
$result = $whatsapp->sendWhatsappMessage(
    '1234567890', // Phone number
    'Hello from WhatsApp!' // Message
);
```

## API Endpoints

### Webhook Endpoints

- `GET /api/whatsapp/webhook` - Webhook verification (used by Meta)
- `POST /api/whatsapp/webhook` - Webhook handler (receives events from Meta)

### Message Endpoints

- `POST /api/whatsapp/send/template` - Send template message
  ```json
  {
    "to": "1234567890",
    "template_name": "template_name",
    "language_code": "en_US",
    "components": [] // Optional
  }
  ```

- `POST /api/whatsapp/send/text` - Send text message
  ```json
  {
    "to": "1234567890",
    "message": "Your message text"
  }
  ```

- `POST /api/whatsapp/test` - Test endpoint
  ```json
  {
    "to": "1234567890",
    "message": "Test message" // Optional
  }
  ```

## Important Notes

1. **24-Hour Window**: Text messages can only be sent within 24 hours of receiving a message from a user. Outside this window, you must use template messages.

2. **Template Messages**: Template messages must be approved by Meta before use. Create templates in Meta Business Manager.

3. **Phone Number Format**: Phone numbers should be in E.164 format without the `+` sign (e.g., `1234567890` instead of `+1234567890`).

4. **Access Token Expiration**: Access tokens may expire. Regenerate them in Meta Business Settings > System Users.

5. **Webhook Security**: In production, implement webhook signature verification for security.

## Troubleshooting

### Webhook Not Receiving Messages

1. Verify the webhook URL is accessible from the internet
2. Check that the verify token matches in both Meta and your `.env`
3. Ensure SSL certificate is valid (HTTPS required)
4. Check Laravel logs: `storage/logs/laravel.log`

### Messages Not Sending

1. Verify access token is valid and not expired
2. Check phone number format (should be without `+`)
3. For text messages, ensure you're within the 24-hour window
4. For template messages, ensure template is approved
5. Check API response in logs for specific error messages

### Common Errors

- **401 Unauthorized**: Access token is invalid or expired
- **400 Bad Request**: Check phone number format and message content
- **403 Forbidden**: Webhook verification failed (check verify token)
- **429 Too Many Requests**: Rate limit exceeded (wait before retrying)
- **131030 Recipient phone number not in allowed list**: Phone number not added to recipient list (development mode restriction)

### Error 131030: Recipient Phone Number Not in Allowed List

This error occurs when your WhatsApp Business API is in **development/test mode**. Meta restricts sending messages to only phone numbers that are registered in your allowed recipient list.

#### How to Add Phone Numbers to Allowed List:

1. Go to [Meta Business Manager](https://business.facebook.com/)
2. Navigate to **WhatsApp Manager** (or go directly to your app in [Meta Developers](https://developers.facebook.com/apps/))
3. Select your WhatsApp Business Account
4. Go to **API Setup** or **Configuration** tab
5. Scroll down to **"To" field** or **"Phone numbers"** section
6. Click **"Manage phone number list"** or **"Add phone number"**
7. Enter the phone number in international format (e.g., `923154529114` without `+`)
8. Click **"Add"** or **"Save"**
9. Wait a few minutes for the change to take effect

**Alternative Method:**
- Go to: `https://developers.facebook.com/apps/{YOUR_APP_ID}/whatsapp-business/wa-dev-console/`
- Click on **"Add phone number"** in the recipient list section
- Add the phone number and save

#### Important Notes:

- **Development Mode**: Only allows sending to numbers in the recipient list (up to 5 numbers typically)
- **Production Mode**: After your app is approved and moved to production, you can send to any number (subject to WhatsApp's messaging policies)
- **Template Messages**: In production, you can send approved template messages to any number without adding them to the list
- **24-Hour Window**: For non-template messages, the recipient must have messaged you within the last 24 hours

#### To Move to Production:

1. Complete Meta Business Verification
2. Submit your app for review
3. Get approved templates for your use case
4. Request production access in Meta Business Manager

## Files Created/Modified

- `app/Services/MetaWhatsAppService.php` - Main service for Meta WhatsApp API
- `app/Http/Controllers/WhatsAppController.php` - Webhook and API endpoints controller
- `app/Services/WhatsappService.php` - Updated to support Meta provider
- `config/services.php` - Added Meta WhatsApp configuration
- `routes/api.php` - Added WhatsApp routes

## Next Steps

1. Implement message storage in database
2. Add webhook signature verification
3. Create admin interface for managing templates
4. Add message queuing for bulk sends
5. Implement message status tracking

