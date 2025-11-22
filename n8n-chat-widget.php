<?php
/*
Plugin Name: N8N Chat Widget Pro
Description: A premium chat interface connected to an n8n Webhook with all professional features. Use shortcode [n8n_chat] to display.
Version: 2.0
Author: Your Name
Text Domain: n8n-chat
*/

if (!defined('ABSPATH'))
    exit;

class N8NChatPlugin
{

    public function __construct()
    {
        // Add admin menu for settings
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));

        // Register shortcode
        add_shortcode('n8n_chat', array($this, 'render_shortcode'));

        // Enqueue scripts and styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('init', array($this, 'init_rest'));

        // Add floating widget to footer if enabled
        add_action('wp_footer', array($this, 'render_floating_widget'));
    }

    public function add_admin_menu()
    {
        add_options_page('N8N Chat Settings', 'N8N Chat Pro', 'manage_options', 'n8n-chat', array($this, 'settings_page_html'));
    }

    public function register_settings()
    {
        // Connection Settings
        register_setting('n8n_chat_options', 'n8n_webhook_url');
        register_setting('n8n_chat_options', 'n8n_api_key');

        // Appearance Settings
        register_setting('n8n_chat_options', 'n8n_theme_preset');
        register_setting('n8n_chat_options', 'n8n_primary_color');
        register_setting('n8n_chat_options', 'n8n_widget_position');
        register_setting('n8n_chat_options', 'n8n_widget_title');
        register_setting('n8n_chat_options', 'n8n_welcome_message');
        register_setting('n8n_chat_options', 'n8n_agent_name');
        register_setting('n8n_chat_options', 'n8n_agent_avatar');
        register_setting('n8n_chat_options', 'n8n_offline_message');
        register_setting('n8n_chat_options', 'n8n_font_family');
        register_setting('n8n_chat_options', 'n8n_bubble_style');
        register_setting('n8n_chat_options', 'n8n_launcher_style');
        register_setting('n8n_chat_options', 'n8n_launcher_icon');

        // Behavior Settings
        register_setting('n8n_chat_options', 'n8n_enable_floating');
        register_setting('n8n_chat_options', 'n8n_enable_sound');
        register_setting('n8n_chat_options', 'n8n_enable_proactive');
        register_setting('n8n_chat_options', 'n8n_proactive_delay');
        register_setting('n8n_chat_options', 'n8n_enable_rating');
        register_setting('n8n_chat_options', 'n8n_enable_gdpr');
        register_setting('n8n_chat_options', 'n8n_gdpr_message');
        register_setting('n8n_chat_options', 'n8n_enable_reactions');
        register_setting('n8n_chat_options', 'n8n_typing_speed');

        // Canned Responses
        register_setting('n8n_chat_options', 'n8n_canned_responses');

        // Advanced Settings
        register_setting('n8n_chat_options', 'n8n_custom_css');
        register_setting('n8n_chat_options', 'n8n_business_hours');
        register_setting('n8n_chat_options', 'n8n_enable_chat_history');
    }

    public function settings_page_html()
    {
        // Determine which view to show (dashboard or settings)
        $current_view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';
        $current_tab = isset($_GET['tab']) ? $_GET['tab'] : 'connection';

        // Enqueue appropriate styles
        if ($current_view === 'dashboard') {
            ?>
            <link rel="stylesheet" href="<?php echo plugins_url('admin-dashboard-styles.css', __FILE__); ?>">
            <?php
            include(plugin_dir_path(__FILE__) . 'admin-dashboard-template.php');
        } else {
            ?>
            <!-- Enqueue admin styles -->
            <link rel="stylesheet" href="<?php echo plugins_url('admin-styles.css', __FILE__); ?>">
            <script>
                window.n8nAdminData = {
                    styleUrl: '<?php echo plugins_url('style.css', __FILE__); ?>',
                    themesUrl: '<?php echo plugins_url('themes.css', __FILE__); ?>',
                    currentTab: '<?php echo esc_js($current_tab); ?>'
                };
            </script>

            <div class="n8n-admin-wrapper">
                <!-- Header with Navigation -->
                <div class="n8n-admin-header">
                    <div class="n8n-header-content">
                        <h1>🚀 N8N Chat Widget Pro</h1>
                        <p class="n8n-admin-tagline">Create a stunning, feature-rich chat experience for your visitors</p>
                    </div>
                    <div class="n8n-header-nav">
                        <a href="?page=n8n-chat&view=dashboard" class="n8n-nav-btn">
                            📊 Dashboard
                        </a>
                        <a href="?page=n8n-chat&view=settings" class="n8n-nav-btn active">
                            ⚙️ Settings
                        </a>
                    </div>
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

                        <!-- Save Button -->
                        <div style="margin-top: 32px; padding-top: 24px; border-top: 2px solid #E5E7EB;">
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
                </div>
                </form>

                <!-- Footer with Support Link -->
                <div class="n8n-admin-footer">
                    <div class="n8n-footer-content">
                        <div class="n8n-footer-left">
                            <p>Made with ❤️ by <strong>Amnas</strong></p>
                            <p class="n8n-footer-version">N8N Chat Widget Pro v2.1</p>
                        </div>
                        <div class="n8n-footer-right">
                            <a href="https://buymeacoffee.com/amnas" target="_blank" class="n8n-coffee-btn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M20.216 6.415l-.132-.666c-.119-.598-.388-1.163-1.001-1.379-.197-.069-.42-.098-.57-.241-.152-.143-.196-.366-.231-.572-.065-.378-.125-.756-.192-1.133-.057-.325-.102-.69-.25-.987-.195-.4-.597-.634-.996-.788a5.723 5.723 0 00-.626-.194c-1-.263-2.05-.36-3.077-.416a25.834 25.834 0 00-3.7.062c-.915.083-1.88.184-2.75.5-.318.116-.646.256-.888.501-.297.302-.393.77-.177 1.146.154.267.415.456.692.58.36.162.737.284 1.123.366 1.075.238 2.189.331 3.287.37 1.218.05 2.437.01 3.65-.118.299-.033.598-.073.896-.119.352-.054.578-.513.474-.834-.124-.383-.457-.531-.834-.473-.466.074-.96.108-1.382.146-1.177.08-2.358.082-3.536.006a22.228 22.228 0 01-1.157-.107c-.086-.01-.18-.025-.258-.036-.243-.036-.484-.08-.724-.13-.111-.027-.111-.185 0-.212h.005c.277-.06.557-.108.838-.147h.002c.131-.009.263-.032.394-.048a25.076 25.076 0 013.426-.12c.674.019 1.347.067 2.017.144l.228.031c.267.04.533.088.798.145.392.085.895.113 1.07.542.055.137.08.288.111.431l.319 1.484a.237.237 0 01-.199.284h-.003c-.037.006-.075.01-.112.015a36.704 36.704 0 01-4.743.295 37.059 37.059 0 01-4.699-.304c-.14-.017-.293-.042-.417-.06-.326-.048-.649-.108-.973-.161-.393-.065-.768-.032-1.123.161-.29.16-.527.404-.675.701-.154.316-.199.66-.267 1-.069.34-.176.707-.135 1.056.087.753.613 1.365 1.37 1.502a39.69 39.69 0 0011.343.376.483.483 0 01.535.53l-.071.697-1.018 9.907c-.041.41-.047.832-.125 1.237-.122.637-.553 1.028-1.182 1.171-.577.131-1.165.2-1.756.205-.656.004-1.31-.025-1.966-.022-.699.004-1.556-.06-2.095-.58-.475-.458-.54-1.174-.605-1.793l-.731-7.013-.322-3.094c-.037-.351-.286-.695-.678-.678-.336.015-.718.3-.678.679l.228 2.185.949 9.112c.147 1.344 1.174 2.068 2.446 2.272.742.12 1.503.144 2.257.156.966.016 1.942.053 2.892-.122 1.408-.258 2.465-1.198 2.616-2.657.34-3.332.683-6.663 1.024-9.995l.215-2.087a.484.484 0 01.39-.426c.402-.078.787-.212 1.074-.518.455-.488.546-1.124.385-1.766zm-1.478.772c-.145.137-.363.201-.578.233-2.416.359-4.866.54-7.308.46-1.748-.06-3.477-.254-5.207-.498-.17-.024-.353-.055-.47-.18-.22-.236-.111-.71-.054-.995.052-.26.152-.609.463-.646.484-.057 1.046.148 1.526.22.577.088 1.156.159 1.737.212 2.48.226 5.002.19 7.472-.14.45-.06.899-.13 1.345-.21.399-.072.84-.206 1.08.206.166.281.188.657.162.974a.544.544 0 01-.169.364zm-6.159 3.9c-.862.37-1.84.788-3.109.788a5.884 5.884 0 01-1.569-.217l.877 9.004c.065.78.717 1.38 1.5 1.38 0 0 1.243.065 1.658.065.447 0 1.786-.065 1.786-.065.783 0 1.434-.6 1.499-1.38l.94-9.95a3.996 3.996 0 00-1.322-.238c-.826 0-1.491.284-2.26.613z"
                                        fill="currentColor" />
                                </svg>
                                <span>Buy me a coffee</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <script src="<?php echo plugins_url('admin-preview.js', __FILE__); ?>"></script>
            <?php
        } // End else block for settings view
    }

    public function enqueue_assets()
    {
        wp_register_style('n8n-chat-style', plugins_url('style.css', __FILE__), array(), '2.1');
        wp_register_style('n8n-chat-themes', plugins_url('themes.css', __FILE__), array('n8n-chat-style'), '2.1');
        wp_register_script('n8n-chat-script', plugins_url('script.js', __FILE__), array(), '2.1', true);

        // Enqueue EmojiButton from CDN
        wp_register_script('emoji-button', 'https://cdn.jsdelivr.net/npm/@joeattardi/emoji-button@4.6.2/dist/index.min.js', array(), null, true);

        // Pass PHP settings to JS
        wp_localize_script('n8n-chat-script', 'n8nSettings', array(
            'webhookUrl' => get_option('n8n_webhook_url'),
            'apiKey' => get_option('n8n_api_key'),
            'themePreset' => get_option('n8n_theme_preset', ''),
            'primaryColor' => get_option('n8n_primary_color', '#4F46E5'),
            'fontFamily' => get_option('n8n_font_family', 'Inter'),
            'bubbleStyle' => get_option('n8n_bubble_style', 'rounded'),
            'launcherStyle' => get_option('n8n_launcher_style', ''),
            'widgetTitle' => get_option('n8n_widget_title', 'Chat with us'),
            'welcomeMessage' => get_option('n8n_welcome_message', 'Hi! How can we help you today?'),
            'offlineMessage' => get_option('n8n_offline_message', 'We are currently offline. Please leave a message.'),
            'agentName' => get_option('n8n_agent_name', 'Support Agent'),
            'agentAvatar' => get_option('n8n_agent_avatar', ''),
            'enableSound' => get_option('n8n_enable_sound', 1),
            'enableProactive' => get_option('n8n_enable_proactive', 0),
            'proactiveDelay' => get_option('n8n_proactive_delay', 10),
            'enableRating' => get_option('n8n_enable_rating', 1),
            'enableReactions' => get_option('n8n_enable_reactions', 0),
            'enableGdpr' => get_option('n8n_enable_gdpr', 0),
            'gdprMessage' => get_option('n8n_gdpr_message', 'By using this chat, you agree to our privacy policy.'),
            'cannedResponses' => explode("\n", get_option('n8n_canned_responses', "I need help with...\nWhat are your hours?\nHow can I contact support?\nTell me about your services")),
            'typingSpeed' => get_option('n8n_typing_speed', 50),
            'enableChatHistory' => get_option('n8n_enable_chat_history', 1),
            'customCSS' => get_option('n8n_custom_css', ''),
            'pluginUrl' => plugins_url('', __FILE__)
        ));
    }

    public function render_shortcode($atts)
    {
        wp_enqueue_style('n8n-chat-style');
        wp_enqueue_style('n8n-chat-themes');
        wp_enqueue_script('emoji-button');
        wp_enqueue_script('n8n-chat-script');

        ob_start();
        $this->render_chat_widget(false);
        return ob_get_clean();
    }

    public function render_floating_widget()
    {
        if (!get_option('n8n_enable_floating', 1)) {
            return;
        }

        wp_enqueue_style('n8n-chat-style');
        wp_enqueue_style('n8n-chat-themes');
        wp_enqueue_script('emoji-button');
        wp_enqueue_script('n8n-chat-script');

        $position = get_option('n8n_widget_position', 'bottom-right');
        ?>
        <div class="n8n-floating-widget" data-position="<?php echo esc_attr($position); ?>">
            <?php $this->render_chat_widget(true); ?>
        </div>
        <?php
    }

    private function render_chat_widget($is_floating = false)
    {
        $widget_class = $is_floating ? 'n8n-chat-wrapper floating' : 'n8n-chat-wrapper';
        ?>
        <div class="<?php echo esc_attr($widget_class); ?>" id="n8n-chat-widget">
            <!-- Chat Toggle Button (for floating widget) -->
            <?php if ($is_floating): ?>
                <button class="n8n-chat-toggle" id="n8n-chat-toggle" aria-label="Toggle chat">
                    <svg class="chat-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <svg class="close-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span class="n8n-unread-badge" id="n8n-unread-badge" style="display:none;">0</span>
                </button>
            <?php endif; ?>

            <!-- Chat Container -->
            <div class="chat-container" id="n8n-chat-container">
                <!-- Chat Header -->
                <div class="chat-header">
                    <div class="agent-info">
                        <div class="agent-avatar" id="n8n-agent-avatar"></div>
                        <div class="agent-details">
                            <div class="agent-name" id="n8n-agent-name"></div>
                            <div class="agent-status">
                                <span class="status-dot"></span>
                                <span class="status-text">Online</span>
                            </div>
                        </div>
                    </div>
                    <div class="chat-actions">
                        <?php if ($is_floating): ?>
                            <button class="minimize-btn" id="n8n-minimize-btn" aria-label="Minimize chat">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- GDPR Consent (if enabled) -->
                <div class="gdpr-consent" id="n8n-gdpr-consent" style="display:none;">
                    <p id="n8n-gdpr-text"></p>
                    <button class="gdpr-accept-btn" id="n8n-gdpr-accept">Accept</button>
                </div>

                <!-- Messages Area -->
                <div class="messages" id="n8n-messages"></div>

                <!-- Typing Indicator -->
                <div class="typing-indicator" id="n8n-typing" style="display:none;">
                    <span></span><span></span><span></span>
                </div>

                <!-- Quick Replies -->
                <div class="quick-replies" id="n8n-quick-replies" style="display:none;"></div>

                <!-- Input Area -->
                <div class="input-area">
                    <div class="input-row">
                        <button id="n8n-emoji-btn" type="button" class="icon-btn" title="Add Emoji" aria-label="Add emoji">
                            😊
                        </button>
                        <button id="n8n-attach-btn" type="button" class="icon-btn" title="Attach File" aria-label="Attach file">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                            </svg>
                        </button>
                        <input id="n8n-file-input" type="file" accept="image/*,application/pdf" style="display:none;" />
                        <input id="n8n-text-input" type="text" placeholder="Type your message..." autocomplete="off" />
                        <button id="n8n-send-btn" type="button" class="send-btn" aria-label="Send message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Rating Widget -->
                <div class="rating-widget" id="n8n-rating-widget" style="display:none;">
                    <p>How was your experience?</p>
                    <div class="rating-stars">
                        <button class="star-btn" data-rating="1">⭐</button>
                        <button class="star-btn" data-rating="2">⭐</button>
                        <button class="star-btn" data-rating="3">⭐</button>
                        <button class="star-btn" data-rating="4">⭐</button>
                        <button class="star-btn" data-rating="5">⭐</button>
                    </div>
                </div>

                <!-- Powered By -->
                <div class="powered-by">
                    <small>Powered by N8N Chat Pro</small>
                </div>
            </div>
        </div>
        <?php
    }

    // Register REST API endpoint
    public function register_rest_routes()
    {
        register_rest_route('n8n-chat/v1', '/message', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_message'),
            'permission_callback' => '__return_true',
        ));

        register_rest_route('n8n-chat/v1', '/rating', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_rating'),
            'permission_callback' => '__return_true',
        ));
    }

    // Handle incoming chat messages and forward to webhook
    public function handle_message(WP_REST_Request $request)
    {
        $body = $request->get_body();
        $webhook = get_option('n8n_webhook_url');
        $api_key = get_option('n8n_api_key');

        if (empty($webhook)) {
            return new WP_Error('no_webhook', 'Webhook URL not configured', array('status' => 400));
        }

        $args = array(
            'body' => $body,
            'headers' => array(
                'Content-Type' => 'application/json',
                'Authorization' => $api_key ? 'Bearer ' . $api_key : ''
            ),
            'timeout' => 15,
        );

        $response = wp_remote_post($webhook, $args);

        if (is_wp_error($response)) {
            return new WP_Error('n8n_error', $response->get_error_message(), array('status' => 500));
        }

        return rest_ensure_response(wp_remote_retrieve_body($response));
    }

    // Handle chat rating
    public function handle_rating(WP_REST_Request $request)
    {
        $data = $request->get_json_params();
        $rating = isset($data['rating']) ? intval($data['rating']) : 0;
        $conversation_id = isset($data['conversation_id']) ? sanitize_text_field($data['conversation_id']) : '';

        // Store rating in database or send to webhook
        // For now, we'll just return success
        return rest_ensure_response(array(
            'success' => true,
            'message' => 'Thank you for your feedback!'
        ));
    }

    // Hook into rest_api_init to register routes
    public function init_rest()
    {
        add_action('rest_api_init', array($this, 'register_rest_routes'));
    }
}

new N8NChatPlugin();