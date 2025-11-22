# N8N Chat Widget Pro - Quick Start Guide

## Installation Steps

1. **Upload Plugin**
   - Upload the entire `n8nchatwidget` folder to `/wp-content/plugins/`
   - Or zip the folder and upload via WordPress admin

2. **Activate Plugin**
   - Go to WordPress Admin > Plugins
   - Find "N8N Chat Widget Pro"
   - Click "Activate"

3. **Configure Settings**
   - Go to Settings > N8N Chat Pro
   - Enter your n8n webhook URL (required)
   - Customize appearance and behavior
   - Save changes

4. **Test the Chat**
   - Visit your website
   - You should see a purple chat bubble in the bottom-right corner
   - Click it to open the chat
   - Send a test message

## Quick Configuration

### Minimum Required Settings
```
Webhook URL: https://your-n8n-instance.com/webhook/chat
```

### Recommended Settings
```
Widget Title: Chat with us
Primary Color: #4F46E5 (or your brand color)
Agent Name: Support Team
Welcome Message: Hi! How can we help you today?
Enable Floating Widget: ✓ Checked
Enable Sound Notifications: ✓ Checked
```

## Display Options

### Option 1: Floating Widget (Automatic)
- Enable "Floating Widget" in settings
- Chat appears on ALL pages automatically
- Users can toggle it open/closed

### Option 2: Shortcode (Manual Placement)
Add this shortcode to any page/post:
```
[n8n_chat]
```

## N8N Webhook Setup

### 1. Create Webhook in n8n
- Add a "Webhook" node to your workflow
- Set Method to "POST"
- Copy the webhook URL

### 2. Process the Data
The webhook receives:
```json
{
  "conversation_id": "conv_xxx",
  "user_id": "user_xxx",
  "message": "User's message",
  "timestamp": "2025-11-22T08:43:37.000Z",
  "user_agent": "Mozilla/5.0...",
  "page_url": "https://yoursite.com"
}
```

### 3. Return Response
Your workflow must return JSON:
```json
{
  "response": "Your bot's reply here"
}
```

## Example n8n Workflow

```
1. Webhook (Trigger)
   ↓
2. Function (Process message)
   ↓
3. HTTP Request (Call AI API / Database)
   ↓
4. Respond to Webhook (Return response)
```

## Testing Checklist

- [ ] Chat bubble appears on website
- [ ] Chat opens when clicked
- [ ] Can type and send messages
- [ ] Messages appear in chat
- [ ] Webhook receives data in n8n
- [ ] Bot responses appear in chat
- [ ] Emoji picker works
- [ ] File upload works (optional)
- [ ] Mobile view looks good
- [ ] Quick replies appear and work

## Common Issues

### Chat not appearing
✓ Check if plugin is activated
✓ Check if "Enable Floating Widget" is checked
✓ Clear browser cache
✓ Check browser console for errors

### Messages not sending
✓ Verify webhook URL is correct
✓ Test webhook URL in n8n
✓ Check if webhook is active
✓ Verify response format is correct

### Styling issues
✓ Check for theme conflicts
✓ Try different primary color
✓ Inspect element to debug CSS

## Support

For issues or questions:
1. Check the README.md file
2. Review n8n workflow logs
3. Check browser console for errors
4. Test webhook URL directly

## Next Steps

1. Customize colors to match your brand
2. Add quick replies for common questions
3. Set up proactive chat to greet visitors
4. Enable GDPR consent if needed
5. Configure chat rating for feedback
6. Add your agent avatar image

---

**That's it! Your chat widget is ready to use! 🎉**
