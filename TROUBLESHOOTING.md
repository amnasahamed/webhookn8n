# 🔧 Troubleshooting Guide - Chat Widget Not Showing

## Quick Fixes (Try These First!)

### ✅ **Fix 1: Enable Floating Widget in Settings**

1. Go to WordPress Admin
2. Navigate to **Settings → N8N Chat Pro**
3. Scroll to "Behavior Settings"
4. **Check the box** for "Enable Floating Widget"
5. Click **Save Changes**
6. Refresh your website

---

### ✅ **Fix 2: Clear Browser Cache**

The widget might be cached. Try:
1. **Hard refresh** your browser:
   - Windows/Linux: `Ctrl + Shift + R`
   - Mac: `Cmd + Shift + R`
2. Or clear browser cache completely
3. Try in **Incognito/Private mode**

---

### ✅ **Fix 3: Check for JavaScript Errors**

1. Open your website
2. Press `F12` (or right-click → Inspect)
3. Go to **Console** tab
4. Look for red error messages
5. Share any errors you see

Common errors and fixes:
- **"EmojiButton is not defined"** → CDN blocked, see Fix 6
- **"n8nSettings is not defined"** → Script not loading, see Fix 5
- **No errors but no widget** → CSS conflict, see Fix 7

---

### ✅ **Fix 4: Verify Plugin is Activated**

1. Go to **Plugins** in WordPress admin
2. Find "N8N Chat Widget Pro"
3. Make sure it says **"Deactivate"** (meaning it's active)
4. If it says "Activate", click it

---

### ✅ **Fix 5: Check File Permissions**

Make sure WordPress can read the files:
```bash
# In your plugin directory
chmod 644 n8n-chat-widget.php
chmod 644 style.css
chmod 644 script.js
```

---

### ✅ **Fix 6: Test Without Emoji Picker**

The emoji picker loads from CDN. If CDN is blocked:

**Temporary fix:** Comment out emoji button in HTML
1. Open `n8n-chat-widget.php`
2. Find line ~355 (emoji button)
3. Add `<!--` before and `-->` after the button
4. Save and test

---

### ✅ **Fix 7: Check for Theme Conflicts**

Some themes have CSS that might hide the widget:

**Test:** Add this to your theme's Custom CSS:
```css
.n8n-floating-widget {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    z-index: 999999 !important;
}

.n8n-chat-toggle {
    display: flex !important;
}
```

---

### ✅ **Fix 8: Use Shortcode Instead**

If floating widget doesn't work, try the shortcode:

1. Create a new page
2. Add this shortcode:
   ```
   [n8n_chat]
   ```
3. Publish and view the page
4. You should see the chat box

---

## 🔍 Diagnostic Steps

### Step 1: Check if Files are Loading

1. Open your website
2. Press `F12` → **Network** tab
3. Refresh the page
4. Look for these files:
   - `style.css` (should be 200 OK)
   - `script.js` (should be 200 OK)
   - `emoji-button` (from CDN)

If any show **404**, the files aren't loading correctly.

---

### Step 2: Check HTML Output

1. Open your website
2. Press `F12` → **Elements** tab
3. Press `Ctrl+F` (or `Cmd+F`)
4. Search for: `n8n-floating-widget`

**If found:** Widget HTML is there, it's a CSS/JS issue
**If not found:** Widget isn't rendering, it's a PHP issue

---

### Step 3: Check Settings in Database

The floating widget might be disabled. Check:

**Option A: Via WordPress Admin**
- Settings → N8N Chat Pro
- Look for "Enable Floating Widget" checkbox
- Make sure it's **checked**

**Option B: Via Database** (advanced)
```sql
SELECT * FROM wp_options WHERE option_name LIKE 'n8n_%';
```
Look for `n8n_enable_floating` - should be `1`

---

## 🐛 Common Issues & Solutions

### Issue 1: "Nothing shows up at all"

**Cause:** Floating widget disabled or plugin not activated

**Solution:**
1. Check plugin is activated
2. Go to Settings → N8N Chat Pro
3. Enable "Floating Widget"
4. Save changes

---

### Issue 2: "I see HTML but no styling"

**Cause:** CSS file not loading

**Solution:**
1. Check file permissions (644)
2. Clear WordPress cache
3. Check theme doesn't block plugin CSS
4. Verify `style.css` exists in plugin folder

---

### Issue 3: "Widget appears but doesn't work"

**Cause:** JavaScript not loading or errors

**Solution:**
1. Check browser console for errors
2. Verify `script.js` loads (Network tab)
3. Check for JavaScript conflicts with other plugins
4. Try disabling other plugins temporarily

---

### Issue 4: "Widget shows on some pages but not others"

**Cause:** Theme or page builder conflict

**Solution:**
1. Check if page uses a page builder
2. Try adding shortcode `[n8n_chat]` instead
3. Contact theme support about footer hooks

---

### Issue 5: "Emoji picker doesn't work"

**Cause:** CDN blocked or script not loading

**Solution:**
1. Check if `emoji-button` CDN loads (Network tab)
2. Try different network (CDN might be blocked)
3. Can work without emoji picker - just remove button

---

## 🧪 Test Mode

Create a simple test to verify the plugin works:

### Test File: `test-chat.php`

Create this file in your theme folder:

```php
<?php
/*
Template Name: Chat Test
*/
get_header();
?>

<div style="padding: 50px; text-align: center;">
    <h1>Chat Widget Test Page</h1>
    <p>The chat widget should appear below:</p>
    
    <?php echo do_shortcode('[n8n_chat]'); ?>
    
    <hr>
    <p>And a floating widget should be in the bottom-right corner.</p>
</div>

<?php get_footer(); ?>
```

Then:
1. Create a new page
2. Select "Chat Test" template
3. Publish and view

---

## 📞 Still Not Working?

### Provide This Information:

1. **WordPress Version:** (Dashboard → Updates)
2. **PHP Version:** (Tools → Site Health)
3. **Active Theme:** 
4. **Other Active Plugins:**
5. **Browser Console Errors:** (F12 → Console)
6. **Network Tab Status:** (F12 → Network, look for 404s)

### Check These:

- [ ] Plugin is activated
- [ ] "Enable Floating Widget" is checked in settings
- [ ] Browser cache cleared
- [ ] No JavaScript errors in console
- [ ] Files exist in `/wp-content/plugins/n8nchatwidget/`
- [ ] File permissions are correct (644)
- [ ] Tried in incognito mode
- [ ] Tested shortcode `[n8n_chat]`

---

## 🚀 Quick Debug Mode

Add this to your theme's `functions.php` temporarily:

```php
// Debug: Force show chat widget
add_action('wp_footer', function() {
    if (class_exists('N8NChatPlugin')) {
        echo '<!-- N8N Chat Plugin is loaded -->';
        echo '<div style="position:fixed;bottom:20px;right:20px;background:red;color:white;padding:10px;z-index:999999;">CHAT PLUGIN ACTIVE</div>';
    } else {
        echo '<!-- N8N Chat Plugin NOT loaded -->';
    }
}, 999);
```

If you see the red box, the plugin is loading. If not, it's not activated or has an error.

---

## ✅ Expected Behavior

When working correctly, you should see:

1. **Purple chat bubble** in bottom-right corner
2. **Hover effect** when you move mouse over it
3. **Chat window opens** when you click it
4. **Welcome message** appears
5. **Input field** ready to type

---

## 🔧 Manual Activation

If nothing else works, manually activate the floating widget:

1. Go to WordPress database (phpMyAdmin)
2. Find `wp_options` table
3. Look for `option_name` = `n8n_enable_floating`
4. Set `option_value` = `1`
5. Save

Or run this SQL:
```sql
INSERT INTO wp_options (option_name, option_value) 
VALUES ('n8n_enable_floating', '1') 
ON DUPLICATE KEY UPDATE option_value = '1';
```

---

**Need more help? Check the browser console (F12) and share any error messages!**
