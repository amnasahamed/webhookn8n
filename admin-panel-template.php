<?php
// This is the new settings_page_html method content
// It will replace the existing method in n8n-chat-widget.php
?>
<!-- Enqueue admin styles -->
<link rel="stylesheet" href="<?php echo plugins_url('admin-styles.css', __FILE__); ?>">
<script>
    window.n8nAdminData = {
        styleUrl: '<?php echo plugins_url('style.css', __FILE__); ?>',
        themesUrl: '<?php echo plugins_url('themes.css', __FILE__); ?>'
    };
</script>

<div class="n8n-admin-wrapper">
    <!-- Header -->
    <div class="n8n-admin-header">
        <h1>🚀 N8N Chat Widget Pro</h1>
        <p class="n8n-admin-tagline">Create a stunning, feature-rich chat experience for your visitors</p>
    </div>

    <form method="post" action="options.php">
        <?php settings_fields('n8n_chat_options'); ?>

        <!-- Tab Navigation -->
        <div class="n8n-tab-nav">
            <button type="button" class="n8n-tab-btn active" data-tab="tab-connection">⚡ Connection</button>
            <button type="button" class="n8n-tab-btn" data-tab="tab-appearance">🎨 Appearance</button>
            <button type="button" class="n8n-tab-btn" data-tab="tab-themes">✨ Themes</button>
            <button type="button" class="n8n-tab-btn" data-tab="tab-behavior">⚙️ Behavior</button>
            <button type="button" class="n8n-tab-btn" data-tab="tab-advanced">🔧 Advanced</button>
        </div>

        <div class="n8n-content-grid">
            <div class="n8n-settings-panel">

                <!-- CONNECTION TAB -->
                <div id="tab-connection" class="n8n-tab-content active">
                    <h2>Connection Settings</h2>
                    <p style="color: #6B7280; margin-bottom: 24px;">Connect your chat widget to your n8n webhook</p>

                    <div class="n8n-form-group">
                        <label>Webhook URL *</label>
                        <input type="url" name="n8n_webhook_url" class="n8n-input"
                            value="<?php echo esc_attr(get_option('n8n_webhook_url')); ?>"
                            placeholder="https://n8n.themelon.in/webhook-test/chat-endpoint" required>
                        <p class="description">Your n8n webhook endpoint URL</p>
                    </div>

                    <div class="n8n-form-group">
                        <label>Authorization Header (Optional)</label>
                        <input type="text" name="n8n_api_key" class="n8n-input"
                            value="<?php echo esc_attr(get_option('n8n_api_key')); ?>"
                            placeholder="Bearer YOUR_API_KEY">
                        <p class="description">If your webhook requires authentication</p>
                    </div>

                    <div class="n8n-alert n8n-alert-info">
                        <strong>💡 Quick Tip:</strong> Test your webhook connection by sending a test message after
                        saving these settings.
                    </div>
                </div>

                <!-- APPEARANCE TAB -->
                <div id="tab-appearance" class="n8n-tab-content">
                    <h2>Appearance Settings</h2>

                    <div class="n8n-form-group">
                        <label>Widget Title</label>
                        <input type="text" name="n8n_widget_title" class="n8n-input"
                            value="<?php echo esc_attr(get_option('n8n_widget_title', 'Chat with us')); ?>">
                    </div>

                    <div class="n8n-form-group">
                        <label>Primary Brand Color</label>
                        <div class="n8n-color-picker-wrapper">
                            <input type="color" name="n8n_primary_color" class="n8n-color-input"
                                value="<?php echo esc_attr(get_option('n8n_primary_color', '#4F46E5')); ?>">
                            <div class="n8n-color-presets">
                                <div class="n8n-color-preset" style="background: #4F46E5;" data-color="#4F46E5"></div>
                                <div class="n8n-color-preset" style="background: #EC4899;" data-color="#EC4899"></div>
                                <div class="n8n-color-preset" style="background: #10B981;" data-color="#10B981"></div>
                                <div class="n8n-color-preset" style="background: #F59E0B;" data-color="#F59E0B"></div>
                                <div class="n8n-color-preset" style="background: #0284c7;" data-color="#0284c7"></div>
                                <div class="n8n-color-preset" style="background: #8B5CF6;" data-color="#8B5CF6"></div>
                            </div>
                        </div>
                    </div>

                    <div class="n8n-form-group">
                        <label>Widget Position</label>
                        <select name="n8n_widget_position" class="n8n-select">
                            <option value="bottom-right" <?php selected(get_option('n8n_widget_position', 'bottom-right'), 'bottom-right'); ?>>Bottom Right</option>
                            <option value="bottom-left" <?php selected(get_option('n8n_widget_position'), 'bottom-left'); ?>>Bottom Left</option>
                        </select>
                    </div>

                    <div class="n8n-form-group">
                        <label>Font Family</label>
                        <select name="n8n_font_family" class="n8n-select">
                            <option value="Inter" <?php selected(get_option('n8n_font_family', 'Inter'), 'Inter'); ?>>
                                Inter (Default)</option>
                            <option value="Roboto" <?php selected(get_option('n8n_font_family'), 'Roboto'); ?>>Roboto
                            </option>
                            <option value="Open Sans" <?php selected(get_option('n8n_font_family'), 'Open Sans'); ?>>
                                Open Sans</option>
                            <option value="Poppins" <?php selected(get_option('n8n_font_family'), 'Poppins'); ?>>Poppins
                            </option>
                            <option value="Lato" <?php selected(get_option('n8n_font_family'), 'Lato'); ?>>Lato</option>
                        </select>
                    </div>

                    <div class="n8n-form-group">
                        <label>Message Bubble Style</label>
                        <select name="n8n_bubble_style" class="n8n-select">
                            <option value="rounded" <?php selected(get_option('n8n_bubble_style', 'rounded'), 'rounded'); ?>>Rounded (Default)</option>
                            <option value="pill" <?php selected(get_option('n8n_bubble_style'), 'pill'); ?>>Pill
                            </option>
                            <option value="square" <?php selected(get_option('n8n_bubble_style'), 'square'); ?>>Square
                            </option>
                            <option value="sharp" <?php selected(get_option('n8n_bubble_style'), 'sharp'); ?>>Sharp
                            </option>
                        </select>
                    </div>

                    <div class="n8n-form-group">
                        <label>Launcher Button Style</label>
                        <select name="n8n_launcher_style" class="n8n-select">
                            <option value="" <?php selected(get_option('n8n_launcher_style'), ''); ?>>Default</option>
                            <option value="pulse" <?php selected(get_option('n8n_launcher_style'), 'pulse'); ?>>Pulse
                                Animation</option>
                            <option value="bounce" <?php selected(get_option('n8n_launcher_style'), 'bounce'); ?>>Bounce
                                on Hover</option>
                            <option value="rotate" <?php selected(get_option('n8n_launcher_style'), 'rotate'); ?>>Rotate
                                on Hover</option>
                            <option value="glow" <?php selected(get_option('n8n_launcher_style'), 'glow'); ?>>Glow
                                Effect</option>
                        </select>
                    </div>

                    <div class="n8n-form-group">
                        <label>Agent Name</label>
                        <input type="text" name="n8n_agent_name" class="n8n-input"
                            value="<?php echo esc_attr(get_option('n8n_agent_name', 'Support Agent')); ?>">
                    </div>

                    <div class="n8n-form-group">
                        <label>Agent Avatar URL (Optional)</label>
                        <input type="url" name="n8n_agent_avatar" class="n8n-input"
                            value="<?php echo esc_attr(get_option('n8n_agent_avatar')); ?>"
                            placeholder="https://example.com/avatar.jpg">
                        <p class="description">Leave empty to use initials</p>
                    </div>

                    <div class="n8n-form-group">
                        <label>Welcome Message</label>
                        <textarea name="n8n_welcome_message"
                            class="n8n-textarea"><?php echo esc_textarea(get_option('n8n_welcome_message', 'Hi! How can we help you today?')); ?></textarea>
                    </div>

                    <div class="n8n-form-group">
                        <label>Offline Message</label>
                        <textarea name="n8n_offline_message"
                            class="n8n-textarea"><?php echo esc_textarea(get_option('n8n_offline_message', 'We are currently offline. Please leave a message and we will get back to you.')); ?></textarea>
                    </div>
                </div>

                <!-- THEMES TAB -->
                <div id="tab-themes" class="n8n-tab-content">
                    <h2>Theme Presets</h2>
                    <p style="color: #6B7280; margin-bottom: 24px;">Choose a pre-made theme or create your own custom
                        style</p>

                    <input type="hidden" name="n8n_theme_preset" id="theme-preset-input"
                        value="<?php echo esc_attr(get_option('n8n_theme_preset', '')); ?>">

                    <div class="n8n-theme-gallery">
                        <div class="n8n-theme-card <?php echo get_option('n8n_theme_preset') === '' ? 'selected' : ''; ?>"
                            data-theme="">
                            <div class="n8n-theme-preview"
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                Default
                            </div>
                            <div class="n8n-theme-name">Default Theme</div>
                        </div>

                        <div class="n8n-theme-card <?php echo get_option('n8n_theme_preset') === 'glassmorphism' ? 'selected' : ''; ?>"
                            data-theme="glassmorphism">
                            <div class="n8n-theme-preview theme-glassmorphism">
                                Glass
                            </div>
                            <div class="n8n-theme-name">Glassmorphism</div>
                        </div>

                        <div class="n8n-theme-card <?php echo get_option('n8n_theme_preset') === 'vibrant' ? 'selected' : ''; ?>"
                            data-theme="vibrant">
                            <div class="n8n-theme-preview theme-vibrant">
                                Vibrant
                            </div>
                            <div class="n8n-theme-name">Vibrant</div>
                        </div>

                        <div class="n8n-theme-card <?php echo get_option('n8n_theme_preset') === 'minimal' ? 'selected' : ''; ?>"
                            data-theme="minimal">
                            <div class="n8n-theme-preview theme-minimal">
                                Minimal
                            </div>
                            <div class="n8n-theme-name">Minimal Clean</div>
                        </div>

                        <div class="n8n-theme-card <?php echo get_option('n8n_theme_preset') === 'gradient' ? 'selected' : ''; ?>"
                            data-theme="gradient">
                            <div class="n8n-theme-preview theme-gradient">
                                Gradient
                            </div>
                            <div class="n8n-theme-name">Gradient</div>
                        </div>

                        <div class="n8n-theme-card <?php echo get_option('n8n_theme_preset') === 'dark' ? 'selected' : ''; ?>"
                            data-theme="dark">
                            <div class="n8n-theme-preview theme-dark">
                                Dark Pro
                            </div>
                            <div class="n8n-theme-name">Dark Pro</div>
                        </div>

                        <div class="n8n-theme-card <?php echo get_option('n8n_theme_preset') === 'ocean' ? 'selected' : ''; ?>"
                            data-theme="ocean">
                            <div class="n8n-theme-preview theme-ocean">
                                Ocean
                            </div>
                            <div class="n8n-theme-name">Ocean Blue</div>
                        </div>

                        <div class="n8n-theme-card <?php echo get_option('n8n_theme_preset') === 'sunset' ? 'selected' : ''; ?>"
                            data-theme="sunset">
                            <div class="n8n-theme-preview theme-sunset">
                                Sunset
                            </div>
                            <div class="n8n-theme-name">Sunset</div>
                        </div>
                    </div>
                </div>

                <!-- BEHAVIOR TAB -->
                <div id="tab-behavior" class="n8n-tab-content">
                    <h2>Behavior Settings</h2>

                    <div class="n8n-form-group">
                        <div class="n8n-toggle-wrapper">
                            <label class="n8n-toggle">
                                <input type="checkbox" name="n8n_enable_floating" value="1" <?php checked(get_option('n8n_enable_floating', 1), 1); ?>>
                                <span class="n8n-toggle-slider"></span>
                            </label>
                            <span class="n8n-toggle-label">Enable Floating Widget</span>
                        </div>
                        <p class="description">Show chat widget on all pages automatically</p>
                    </div>

                    <div class="n8n-form-group">
                        <div class="n8n-toggle-wrapper">
                            <label class="n8n-toggle">
                                <input type="checkbox" name="n8n_enable_sound" value="1" <?php checked(get_option('n8n_enable_sound', 1), 1); ?>>
                                <span class="n8n-toggle-slider"></span>
                            </label>
                            <span class="n8n-toggle-label">Enable Sound Notifications</span>
                        </div>
                    </div>

                    <div class="n8n-form-group">
                        <div class="n8n-toggle-wrapper">
                            <label class="n8n-toggle">
                                <input type="checkbox" name="n8n_enable_proactive" value="1" <?php checked(get_option('n8n_enable_proactive'), 1); ?>>
                                <span class="n8n-toggle-slider"></span>
                            </label>
                            <span class="n8n-toggle-label">Enable Proactive Chat</span>
                        </div>
                        <p class="description">Automatically greet visitors after a delay</p>
                    </div>

                    <div class="n8n-form-group">
                        <label>Proactive Chat Delay (seconds)</label>
                        <input type="number" name="n8n_proactive_delay" class="n8n-input"
                            value="<?php echo esc_attr(get_option('n8n_proactive_delay', 10)); ?>" min="1" max="120">
                    </div>

                    <div class="n8n-form-group">
                        <div class="n8n-toggle-wrapper">
                            <label class="n8n-toggle">
                                <input type="checkbox" name="n8n_enable_rating" value="1" <?php checked(get_option('n8n_enable_rating', 1), 1); ?>>
                                <span class="n8n-toggle-slider"></span>
                            </label>
                            <span class="n8n-toggle-label">Enable Chat Rating</span>
                        </div>
                        <p class="description">Ask users to rate their chat experience</p>
                    </div>

                    <div class="n8n-form-group">
                        <div class="n8n-toggle-wrapper">
                            <label class="n8n-toggle">
                                <input type="checkbox" name="n8n_enable_reactions" value="1" <?php checked(get_option('n8n_enable_reactions'), 1); ?>>
                                <span class="n8n-toggle-slider"></span>
                            </label>
                            <span class="n8n-toggle-label">Enable Message Reactions</span>
                        </div>
                        <p class="description">Allow users to react to messages with emojis</p>
                    </div>

                    <div class="n8n-form-group">
                        <div class="n8n-toggle-wrapper">
                            <label class="n8n-toggle">
                                <input type="checkbox" name="n8n_enable_gdpr" value="1" <?php checked(get_option('n8n_enable_gdpr'), 1); ?>>
                                <span class="n8n-toggle-slider"></span>
                            </label>
                            <span class="n8n-toggle-label">Enable GDPR Consent</span>
                        </div>
                    </div>

                    <div class="n8n-form-group">
                        <label>GDPR Consent Message</label>
                        <textarea name="n8n_gdpr_message"
                            class="n8n-textarea"><?php echo esc_textarea(get_option('n8n_gdpr_message', 'By using this chat, you agree to our privacy policy.')); ?></textarea>
                    </div>

                    <div class="n8n-form-group">
                        <label>Quick Replies (Canned Responses)</label>
                        <textarea name="n8n_canned_responses" class="n8n-textarea" rows="5"
                            placeholder="One response per line"><?php echo esc_textarea(get_option('n8n_canned_responses', "I need help with...\nWhat are your hours?\nHow can I contact support?\nTell me about your services")); ?></textarea>
                        <p class="description">Enter one quick reply per line. These will appear as clickable buttons.
                        </p>
                    </div>

                    <div class="n8n-form-group">
                        <label>Typing Animation Speed (milliseconds)</label>
                        <input type="number" name="n8n_typing_speed" class="n8n-input"
                            value="<?php echo esc_attr(get_option('n8n_typing_speed', 50)); ?>" min="10" max="200"
                            placeholder="50">
                        <p class="description">Lower is faster (default: 50ms per character)</p>
                    </div>
                </div>

                <!-- ADVANCED TAB -->
                <div id="tab-advanced" class="n8n-tab-content">
                    <h2>Advanced Settings</h2>

                    <div class="n8n-form-group">
                        <div class="n8n-toggle-wrapper">
                            <label class="n8n-toggle">
                                <input type="checkbox" name="n8n_enable_chat_history" value="1" <?php checked(get_option('n8n_enable_chat_history', 1), 1); ?>>
                                <span class="n8n-toggle-slider"></span>
                            </label>
                            <span class="n8n-toggle-label">Enable Chat History Export</span>
                        </div>
                        <p class="description">Allow users to download their conversation history</p>
                    </div>

                    <div class="n8n-form-group">
                        <label>Custom CSS</label>
                        <textarea name="n8n_custom_css" class="n8n-textarea" rows="8"
                            placeholder="/* Your custom CSS here */"><?php echo esc_textarea(get_option('n8n_custom_css')); ?></textarea>
                        <p class="description">Add your own custom CSS to override default styles</p>
                    </div>

                    <div class="n8n-form-group">
                        <label>Business Hours (JSON Format - Optional)</label>
                        <textarea name="n8n_business_hours" class="n8n-textarea" rows="6"
                            placeholder='{"monday": {"start": "09:00", "end": "17:00"}, "tuesday": {"start": "09:00", "end": "17:00"}}'><?php echo esc_textarea(get_option('n8n_business_hours')); ?></textarea>
                        <p class="description">Define your business hours to show offline message automatically</p>
                    </div>

                    <div class="n8n-alert n8n-alert-warning">
                        <strong>⚠️ Advanced:</strong> These settings require technical knowledge. Invalid JSON or CSS
                        may break your chat widget.
                    </div>

                    <div class="n8n-stats-grid" style="margin-top: 32px;">
                        <div class="n8n-stat-card">
                            <div class="n8n-stat-value">15+</div>
                            <div class="n8n-stat-label">Features</div>
                        </div>
                        <div class="n8n-stat-card">
                            <div class="n8n-stat-value">7</div>
                            <div class="n8n-stat-label">Theme Presets</div>
                        </div>
                        <div class="n8n-stat-card">
                            <div class="n8n-stat-value">100%</div>
                            <div class="n8n-stat-label">Customizable</div>
                        </div>
                    </div>

                    <div style="margin-top: 24px;">
                        <h3>Export/Import Settings</h3>
                        <div style="display: flex; gap: 12px; margin-top: 16px;">
                            <button type="button" id="n8n-export-settings" class="n8n-btn n8n-btn-secondary">
                                📥 Export Settings
                            </button>
                            <button type="button" id="n8n-import-settings" class="n8n-btn n8n-btn-secondary">
                                📤 Import Settings
                            </button>
                            <input type="file" id="n8n-import-file" accept=".json" style="display: none;">
                        </div>
                    </div>
                </div>

                <!-- Sticky Save Button Section -->
                <div class="n8n-save-section">
                    <div class="n8n-save-hint">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Remember to save your changes before leaving this page</span>
                    </div>
                    <button type="submit" class="n8n-btn n8n-btn-primary">
                        💾 Save All Settings
                    </button>
                </div>
            </div>

            <!-- Live Preview Panel -->
            <div class="n8n-preview-panel">
                <h3>🎭 Live Preview</h3>
                <iframe id="n8n-preview-frame" class="n8n-preview-frame"></iframe>

                <div style="margin-top: 16px; padding: 12px; background: #F9FAFB; border-radius: 8px;">
                    <p style="margin: 0; font-size: 13px; color: #6B7280;">
                        <strong>Usage:</strong><br>
                        Shortcode: <code
                            style="background: #E5E7EB; padding: 2px 6px; border-radius: 4px;">[n8n_chat]</code><br>
                        Or enable "Floating Widget" to show on all pages
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="<?php echo plugins_url('admin-preview.js', __FILE__); ?>"></script>