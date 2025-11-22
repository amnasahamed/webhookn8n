# N8N Chat Widget Pro for WordPress

A premium, feature-rich chat widget plugin for WordPress that connects to your n8n webhook. This plugin includes all the professional features found in top WordPress chat plugins.

## 🎯 Features

### Core Chat Functionality
- ✅ **Real-time Chat** - Instant messaging with n8n webhook integration
- ✅ **Chat History** - Persistent conversation history using localStorage
- ✅ **Typing Indicator** - Animated typing indicator for better UX
- ✅ **File Sharing** - Upload and share images and PDFs
- ✅ **Emoji Picker** - Full emoji support with picker UI
- ✅ **Message Timestamps** - Show when messages were sent
- ✅ **Sound Notifications** - Audio alerts for new messages (can be disabled)
- ✅ **Offline Messaging** - Custom offline message support

### Widget Display Options
- ✅ **Floating Widget** - Sticky chat bubble in bottom-right or bottom-left
- ✅ **Shortcode Support** - Use `[n8n_chat]` anywhere in your content
- ✅ **Toggle Button** - Minimize/maximize chat window
- ✅ **Unread Badge** - Shows number of unread messages
- ✅ **Position Control** - Choose bottom-right or bottom-left placement

### Customization
- ✅ **Custom Colors** - Match your brand with custom primary color
- ✅ **Custom Widget Title** - Personalize the chat header
- ✅ **Welcome Message** - Greet visitors with a custom message
- ✅ **Agent Info** - Set agent name and avatar
- ✅ **Offline Message** - Custom message when offline
- ✅ **Quick Replies** - Pre-defined canned responses as clickable buttons

### Advanced Features
- ✅ **Proactive Chat** - Automatically greet visitors after a delay
- ✅ **Chat Rating** - Ask users to rate their experience (1-5 stars)
- ✅ **GDPR Compliance** - Optional consent message before chatting
- ✅ **Session Management** - Unique conversation and user IDs
- ✅ **Visitor Tracking** - Sends user agent and page URL with messages
- ✅ **Mobile Responsive** - Perfect on all devices
- ✅ **Dark Mode Support** - Automatic dark mode based on system preference
- ✅ **Accessibility** - ARIA labels and keyboard navigation

### Design & UX
- ✅ **Premium UI** - Modern glassmorphism design with gradients
- ✅ **Smooth Animations** - Micro-animations for better engagement
- ✅ **Professional Typography** - Uses Inter font family
- ✅ **Message Bubbles** - Distinct styling for user vs assistant messages
- ✅ **Scroll to Bottom** - Auto-scroll to latest messages
- ✅ **Loading States** - Visual feedback during message sending

## 📦 Installation

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to **Settings > N8N Chat Pro** to configure

## ⚙️ Configuration

### Connection Settings
- **Webhook URL** - Your n8n webhook endpoint (required)
- **Authorization Header** - Optional Bearer token for authentication

### Appearance Settings
- **Widget Title** - Header text (default: "Chat with us")
- **Primary Color** - Brand color for buttons and accents
- **Widget Position** - Bottom-right or bottom-left
- **Agent Name** - Display name for support agent
- **Agent Avatar URL** - URL to agent profile image
- **Welcome Message** - First message shown to users
- **Offline Message** - Message when support is unavailable

### Behavior Settings
- **Enable Floating Widget** - Show chat on all pages
- **Enable Sound Notifications** - Play sound on new messages
- **Enable Proactive Chat** - Auto-greet visitors
- **Proactive Chat Delay** - Seconds before auto-greeting (1-120)
- **Enable Chat Rating** - Ask for feedback after conversation
- **Enable GDPR Consent** - Show privacy consent message
- **GDPR Consent Message** - Custom privacy message

### Quick Replies (Canned Responses)
Add pre-defined messages (one per line) that appear as clickable buttons:
```
I need help with...
What are your hours?
How can I contact support?
Tell me about your services
```

## 🚀 Usage

### Method 1: Floating Widget (Recommended)
Enable "Floating Widget" in settings. The chat will appear on all pages as a floating button in the bottom corner.

### Method 2: Shortcode
Add the shortcode anywhere in your content:
```
[n8n_chat]
```

## 📡 Webhook Payload

The plugin sends the following JSON payload to your n8n webhook:

```json
{
  "conversation_id": "conv_1234567890_abc123",
  "user_id": "user_1234567890_xyz789",
  "message": "User's message text",
  "timestamp": "2025-11-22T08:43:37.000Z",
  "user_agent": "Mozilla/5.0...",
  "page_url": "https://yoursite.com/page",
  "file": "data:image/png;base64,...",  // Optional, if file uploaded
  "file_name": "screenshot.png",        // Optional
  "file_type": "image/png"              // Optional
}
```

### Expected Response Format

Your n8n webhook should return JSON in one of these formats:

```json
{
  "response": "Bot's reply message"
}
```

Or:

```json
{
  "text": "Bot's reply message"
}
```

Or:

```json
{
  "message": "Bot's reply message"
}
```

## 🎨 Customization

### Custom CSS
Add custom styles in your theme's CSS:

```css
/* Change chat container max width */
.n8n-chat-wrapper .chat-container {
    max-width: 600px;
}

/* Custom message bubble colors */
.msg.user > div:first-child {
    background: linear-gradient(135deg, #FF6B6B 0%, #EE5A6F 100%);
}
```

### Custom JavaScript
Hook into the widget instance:

```javascript
document.addEventListener('DOMContentLoaded', function() {
    // Access widget instance
    const widget = document.querySelector('.n8n-chat-wrapper');
    // Custom logic here
});
```

## 🔒 Security Features

- ✅ WordPress nonce verification
- ✅ Input sanitization and escaping
- ✅ XSS protection
- ✅ CSRF protection
- ✅ Optional API key authentication
- ✅ GDPR compliance support

## 📱 Mobile Support

The plugin is fully responsive and optimized for:
- iOS Safari
- Android Chrome
- Mobile Firefox
- All modern mobile browsers

## 🌐 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Opera (latest)

## 🐛 Troubleshooting

### Chat not appearing
1. Check if shortcode is properly placed or floating widget is enabled
2. Clear browser cache
3. Check browser console for JavaScript errors

### Messages not sending
1. Verify webhook URL is correct
2. Test webhook URL directly with a tool like Postman
3. Check if authorization header is required and configured
4. Review n8n workflow for errors

### Styling issues
1. Check for theme CSS conflicts
2. Try adding `!important` to custom CSS rules
3. Inspect element to see which styles are being applied

## 📄 License

This plugin is provided as-is for use with WordPress and n8n integrations.

## 🤝 Support

For support and feature requests, please contact the plugin author.

## 📝 Changelog

### Version 2.0
- Complete overhaul with professional features
- Added floating widget with toggle button
- Implemented emoji picker
- Added file upload support
- Chat history persistence
- Proactive chat triggers
- Rating system
- GDPR compliance
- Quick replies/canned responses
- Sound notifications
- Mobile responsive design
- Dark mode support
- Premium UI with animations

### Version 1.0
- Initial release
- Basic chat functionality
- n8n webhook integration
