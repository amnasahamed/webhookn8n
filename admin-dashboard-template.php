<?php
/**
 * N8N Chat Widget Pro - Dashboard Template
 * Main dashboard with stats, quick actions, and overview
 */
?>
<div class="n8n-dashboard-wrapper">
    <!-- Dashboard Header with Navigation -->
    <div class="n8n-dashboard-header">
        <div class="n8n-header-content">
            <h1>🚀 N8N Chat Widget Pro</h1>
            <p class="n8n-dashboard-tagline">Manage your chat widget and monitor conversations</p>
        </div>
        <div class="n8n-header-nav">
            <a href="?page=n8n-chat&view=dashboard" class="n8n-nav-btn <?php echo (!isset($_GET['view']) || $_GET['view'] === 'dashboard') ? 'active' : ''; ?>">
                📊 Dashboard
            </a>
            <a href="?page=n8n-chat&view=settings" class="n8n-nav-btn <?php echo (isset($_GET['view']) && $_GET['view'] === 'settings') ? 'active' : ''; ?>">
                ⚙️ Settings
            </a>
        </div>
    </div>

    <!-- Quick Actions Panel -->
    <div class="n8n-quick-actions">
        <h2>⚡ Quick Actions</h2>
        <div class="n8n-actions-grid">
            <!-- Enable/Disable Widget Card -->
            <div class="n8n-action-card n8n-action-primary">
                <div class="n8n-action-header">
                    <div class="n8n-action-icon">
                        <?php if (get_option('n8n_enable_floating', 1)): ?>
                            <span class="n8n-status-indicator active"></span>
                            <span style="font-size: 32px;">🟢</span>
                        <?php else: ?>
                            <span class="n8n-status-indicator inactive"></span>
                            <span style="font-size: 32px;">⚫</span>
                        <?php endif; ?>
                    </div>
                    <div class="n8n-action-info">
                        <h3>Widget Status</h3>
                        <p class="n8n-action-status">
                            <?php echo get_option('n8n_enable_floating', 1) ? 'Active & Visible' : 'Disabled'; ?>
                        </p>
                    </div>
                </div>
                <form method="post" action="options.php" class="n8n-inline-form">
                    <?php settings_fields('n8n_chat_options'); ?>
                    <input type="hidden" name="n8n_enable_floating" value="<?php echo get_option('n8n_enable_floating', 1) ? '0' : '1'; ?>">
                    <button type="submit" class="n8n-btn <?php echo get_option('n8n_enable_floating', 1) ? 'n8n-btn-danger' : 'n8n-btn-success'; ?>">
                        <?php echo get_option('n8n_enable_floating', 1) ? '🛑 Disable Widget' : '✅ Enable Widget'; ?>
                    </button>
                </form>
            </div>

            <!-- Test Connection Card -->
            <div class="n8n-action-card">
                <div class="n8n-action-header">
                    <div class="n8n-action-icon">
                        <span style="font-size: 32px;">🔌</span>
                    </div>
                    <div class="n8n-action-info">
                        <h3>Test Connection</h3>
                        <p class="n8n-action-status">Verify webhook endpoint</p>
                    </div>
                </div>
                <button type="button" id="n8n-test-connection" class="n8n-btn n8n-btn-secondary">
                    🧪 Test Webhook
                </button>
                <div id="n8n-test-result" class="n8n-test-result"></div>
            </div>

            <!-- Go to Settings Card -->
            <div class="n8n-action-card">
                <div class="n8n-action-header">
                    <div class="n8n-action-icon">
                        <span style="font-size: 32px;">⚙️</span>
                    </div>
                    <div class="n8n-action-info">
                        <h3>Configure Widget</h3>
                        <p class="n8n-action-status">Customize appearance & behavior</p>
                    </div>
                </div>
                <a href="?page=n8n-chat&view=settings" class="n8n-btn n8n-btn-secondary">
                    🎨 Open Settings
                </a>
            </div>

            <!-- View on Site Card -->
            <div class="n8n-action-card">
                <div class="n8n-action-header">
                    <div class="n8n-action-icon">
                        <span style="font-size: 32px;">🌐</span>
                    </div>
                    <div class="n8n-action-info">
                        <h3>Preview Widget</h3>
                        <p class="n8n-action-status">See it live on your site</p>
                    </div>
                </div>
                <a href="<?php echo home_url(); ?>" target="_blank" class="n8n-btn n8n-btn-secondary">
                    👁️ View Site
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="n8n-stats-overview">
        <h2>📈 Overview</h2>
        <div class="n8n-stats-grid-dashboard">
            <div class="n8n-stat-card-dashboard">
                <div class="n8n-stat-icon">💬</div>
                <div class="n8n-stat-content">
                    <div class="n8n-stat-value">
                        <?php
                        // In a real implementation, fetch from database
                        echo get_option('n8n_total_messages', 0);
                        ?>
                    </div>
                    <div class="n8n-stat-label">Total Messages</div>
                    <div class="n8n-stat-trend">📊 All time</div>
                </div>
            </div>

            <div class="n8n-stat-card-dashboard">
                <div class="n8n-stat-icon">👥</div>
                <div class="n8n-stat-content">
                    <div class="n8n-stat-value">
                        <?php echo get_option('n8n_total_conversations', 0); ?>
                    </div>
                    <div class="n8n-stat-label">Conversations</div>
                    <div class="n8n-stat-trend">📊 All time</div>
                </div>
            </div>

            <div class="n8n-stat-card-dashboard">
                <div class="n8n-stat-icon">⭐</div>
                <div class="n8n-stat-content">
                    <div class="n8n-stat-value">
                        <?php
                        $avg_rating = get_option('n8n_avg_rating', 0);
                        echo $avg_rating ? number_format($avg_rating, 1) . '/5' : 'N/A';
                        ?>
                    </div>
                    <div class="n8n-stat-label">Average Rating</div>
                    <div class="n8n-stat-trend">
                        <?php echo get_option('n8n_enable_rating', 1) ? '✅ Enabled' : '⚠️ Disabled'; ?>
                    </div>
                </div>
            </div>

            <div class="n8n-stat-card-dashboard">
                <div class="n8n-stat-icon">🎨</div>
                <div class="n8n-stat-content">
                    <div class="n8n-stat-value">
                        <?php
                        $theme = get_option('n8n_theme_preset', 'Default');
                        echo $theme ? ucfirst($theme) : 'Default';
                        ?>
                    </div>
                    <div class="n8n-stat-label">Active Theme</div>
                    <div class="n8n-stat-trend">🎭 Current style</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Configuration Summary -->
    <div class="n8n-config-summary">
        <div class="n8n-summary-left">
            <h2>🔧 Current Configuration</h2>
            <div class="n8n-config-grid">
                <div class="n8n-config-item">
                    <span class="n8n-config-label">Webhook URL:</span>
                    <span class="n8n-config-value">
                        <?php
                        $webhook = get_option('n8n_webhook_url');
                        echo $webhook ? '<code>' . esc_html(substr($webhook, 0, 50)) . '...</code>' : '<span class="n8n-warning">⚠️ Not configured</span>';
                        ?>
                    </span>
                </div>
                <div class="n8n-config-item">
                    <span class="n8n-config-label">Widget Position:</span>
                    <span class="n8n-config-value">
                        <code><?php echo ucfirst(str_replace('-', ' ', get_option('n8n_widget_position', 'bottom-right'))); ?></code>
                    </span>
                </div>
                <div class="n8n-config-item">
                    <span class="n8n-config-label">Primary Color:</span>
                    <span class="n8n-config-value">
                        <span class="n8n-color-swatch" style="background: <?php echo esc_attr(get_option('n8n_primary_color', '#4F46E5')); ?>"></span>
                        <code><?php echo esc_html(get_option('n8n_primary_color', '#4F46E5')); ?></code>
                    </span>
                </div>
                <div class="n8n-config-item">
                    <span class="n8n-config-label">Sound Notifications:</span>
                    <span class="n8n-config-value">
                        <?php echo get_option('n8n_enable_sound', 1) ? '✅ Enabled' : '❌ Disabled'; ?>
                    </span>
                </div>
                <div class="n8n-config-item">
                    <span class="n8n-config-label">Proactive Chat:</span>
                    <span class="n8n-config-value">
                        <?php echo get_option('n8n_enable_proactive') ? '✅ Enabled (' . get_option('n8n_proactive_delay', 10) . 's)' : '❌ Disabled'; ?>
                    </span>
                </div>
                <div class="n8n-config-item">
                    <span class="n8n-config-label">Chat Rating:</span>
                    <span class="n8n-config-value">
                        <?php echo get_option('n8n_enable_rating', 1) ? '✅ Enabled' : '❌ Disabled'; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="n8n-summary-right">
            <h2>📋 Quick Info</h2>
            <div class="n8n-info-box">
                <div class="n8n-info-item">
                    <strong>Shortcode Usage:</strong>
                    <div class="n8n-code-snippet">
                        <code>[n8n_chat]</code>
                        <button class="n8n-copy-btn" data-copy="[n8n_chat]">📋 Copy</button>
                    </div>
                    <p class="n8n-info-desc">Add this shortcode to any page or post to display the chat widget</p>
                </div>

                <div class="n8n-info-item">
                    <strong>Floating Widget:</strong>
                    <p class="n8n-info-desc">
                        <?php if (get_option('n8n_enable_floating', 1)): ?>
                            ✅ The widget appears automatically on all pages as a floating button
                        <?php else: ?>
                            ⚠️ Floating widget is disabled. Use the shortcode to display the chat
                        <?php endif; ?>
                    </p>
                </div>

                <div class="n8n-info-item">
                    <strong>Need Help?</strong>
                    <p class="n8n-info-desc">
                        Check the <a href="?page=n8n-chat&view=settings&tab=connection" class="n8n-link">Connection Settings</a>
                        to configure your n8n webhook endpoint
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Help & Documentation -->
    <div class="n8n-help-section">
        <h2>💡 Getting Started</h2>
        <div class="n8n-help-grid">
            <div class="n8n-help-card">
                <div class="n8n-help-icon">1️⃣</div>
                <h3>Configure Webhook</h3>
                <p>Set up your n8n webhook URL in the connection settings to start receiving messages</p>
                <a href="?page=n8n-chat&view=settings&tab=connection" class="n8n-help-link">Setup Connection →</a>
            </div>

            <div class="n8n-help-card">
                <div class="n8n-help-icon">2️⃣</div>
                <h3>Customize Appearance</h3>
                <p>Choose from 7+ themes or customize colors, fonts, and styles to match your brand</p>
                <a href="?page=n8n-chat&view=settings&tab=appearance" class="n8n-help-link">Customize Design →</a>
            </div>

            <div class="n8n-help-card">
                <div class="n8n-help-icon">3️⃣</div>
                <h3>Enable & Test</h3>
                <p>Enable the floating widget and test the connection to ensure everything works perfectly</p>
                <a href="?page=n8n-chat&view=dashboard" class="n8n-help-link">Test Now →</a>
            </div>
        </div>
    </div>
</div>

<!-- Test Connection Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Test Connection
    const testBtn = document.getElementById('n8n-test-connection');
    const testResult = document.getElementById('n8n-test-result');

    if (testBtn) {
        testBtn.addEventListener('click', async function() {
            testBtn.disabled = true;
            testBtn.innerHTML = '⏳ Testing...';
            testResult.innerHTML = '';

            try {
                const response = await fetch('<?php echo rest_url('n8n-chat/v1/message'); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': '<?php echo wp_create_nonce('wp_rest'); ?>'
                    },
                    body: JSON.stringify({
                        message: 'Test connection from WordPress admin',
                        test: true
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    testResult.innerHTML = '<div class="n8n-success">✅ Connection successful! Webhook is responding.</div>';
                } else {
                    testResult.innerHTML = '<div class="n8n-error">❌ Connection failed. Check your webhook URL and try again.</div>';
                }
            } catch (error) {
                testResult.innerHTML = '<div class="n8n-error">❌ Error: ' + error.message + '</div>';
            } finally {
                testBtn.disabled = false;
                testBtn.innerHTML = '🧪 Test Webhook';
            }
        });
    }

    // Copy to clipboard
    document.querySelectorAll('.n8n-copy-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const text = this.dataset.copy;
            navigator.clipboard.writeText(text).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '✅ Copied!';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            });
        });
    });
});
</script>
