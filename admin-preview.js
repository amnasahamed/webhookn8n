/**
 * N8N Chat Widget Pro - Admin Live Preview
 * Real-time preview updates for admin panel
 */

(function () {
    'use strict';

    // Wait for DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAdminPreview);
    } else {
        initAdminPreview();
    }

    function initAdminPreview() {
        const previewFrame = document.getElementById('n8n-preview-frame');
        if (!previewFrame) return;

        // Initialize preview with current settings
        updatePreview();

        // Listen to all form changes
        const form = document.querySelector('.n8n-admin-wrapper form');
        if (form) {
            form.addEventListener('change', debounce(updatePreview, 300));
            form.addEventListener('input', debounce(updatePreview, 500));
        }

        // Theme preset selection
        const themeCards = document.querySelectorAll('.n8n-theme-card');
        themeCards.forEach(card => {
            card.addEventListener('click', function () {
                themeCards.forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');

                const themeName = this.dataset.theme;
                document.querySelector('input[name="n8n_theme_preset"]').value = themeName;
                updatePreview();
            });
        });

        // Color preset selection
        const colorPresets = document.querySelectorAll('.n8n-color-preset');
        colorPresets.forEach(preset => {
            preset.addEventListener('click', function () {
                const color = this.dataset.color;
                const targetInput = this.closest('.n8n-color-picker-wrapper').querySelector('.n8n-color-input');
                if (targetInput) {
                    targetInput.value = color;
                    updatePreview();
                }
            });
        });
    }

    function updatePreview() {
        const previewFrame = document.getElementById('n8n-preview-frame');
        if (!previewFrame) return;

        // Get current settings
        const settings = {
            themePreset: getInputValue('n8n_theme_preset'),
            primaryColor: getInputValue('n8n_primary_color'),
            widgetTitle: getInputValue('n8n_widget_title'),
            agentName: getInputValue('n8n_agent_name'),
            welcomeMessage: getInputValue('n8n_welcome_message'),
            bubbleStyle: getInputValue('n8n_bubble_style'),
            fontFamily: getInputValue('n8n_font_family'),
            launcherStyle: getInputValue('n8n_launcher_style'),
            enableDarkMode: getCheckboxValue('n8n_theme_dark_mode'),
            customCSS: getInputValue('n8n_custom_css')
        };

        // Generate preview HTML
        const previewHTML = generatePreviewHTML(settings);

        // Update iframe
        const iframeDoc = previewFrame.contentDocument || previewFrame.contentWindow.document;
        iframeDoc.open();
        iframeDoc.write(previewHTML);
        iframeDoc.close();
    }

    function generatePreviewHTML(settings) {
        const themeClass = settings.themePreset ? `theme-${settings.themePreset}` : '';
        const bubbleClass = settings.bubbleStyle ? `bubble-${settings.bubbleStyle}` : '';
        const launcherClass = settings.launcherStyle ? `launcher-${settings.launcherStyle}` : '';

        return `
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="${window.n8nAdminData?.styleUrl || '../style.css'}">
    <link rel="stylesheet" href="${window.n8nAdminData?.themesUrl || '../themes.css'}">
    <style>
        body {
            margin: 0;
            padding: 20px;
            background: #F3F4F6;
            font-family: ${settings.fontFamily || 'Inter, sans-serif'};
        }
        :root {
            --n8n-primary: ${settings.primaryColor || '#4F46E5'};
        }
        ${settings.customCSS || ''}
    </style>
</head>
<body>
    <div class="n8n-chat-wrapper ${themeClass} ${bubbleClass}" style="position: relative;">
        <button class="n8n-chat-toggle ${launcherClass}" style="position: relative; margin-bottom: 20px;">
            <svg class="chat-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
        </button>

        <div class="chat-container" style="position: relative; width: 100%; max-width: none; height: 500px; display: flex;">
            <div class="chat-header">
                <div class="agent-info">
                    <div class="agent-avatar">${(settings.agentName || 'SA').split(' ').map(n => n[0]).join('').toUpperCase()}</div>
                    <div class="agent-details">
                        <div class="agent-name">${settings.agentName || 'Support Agent'}</div>
                        <div class="agent-status">
                            <span class="status-dot"></span>
                            <span class="status-text">Online</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="messages" style="flex: 1; overflow-y: auto; padding: 20px;">
                <div class="msg welcome">
                    ${settings.welcomeMessage || 'Welcome! How can we help you today?'}
                </div>
                
                <div class="msg user">
                    <div>Hello! I need some help with my order.</div>
                    <div class="meta"><small>2:30 PM</small></div>
                </div>
                
                <div class="msg assistant">
                    <div>Of course! I'd be happy to help you with your order. Could you please provide your order number?</div>
                    <div class="meta"><small>2:31 PM</small></div>
                </div>

                <div class="msg user">
                    <div>Sure, it's #12345</div>
                    <div class="meta"><small>2:32 PM</small></div>
                </div>
            </div>

            <div class="input-area">
                <div class="input-row">
                    <button class="icon-btn">😊</button>
                    <button class="icon-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                        </svg>
                    </button>
                    <input type="text" placeholder="Type your message..." disabled />
                    <button class="send-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactivity to preview
        document.querySelector('.n8n-chat-toggle').addEventListener('click', function(e) {
            e.preventDefault();
            const container = document.querySelector('.chat-container');
            container.style.display = container.style.display === 'none' ? 'flex' : 'none';
        });
    </script>
</body>
</html>
        `;
    }

    function getInputValue(name) {
        const input = document.querySelector(`[name="${name}"]`);
        return input ? input.value : '';
    }

    function getCheckboxValue(name) {
        const checkbox = document.querySelector(`[name="${name}"]`);
        return checkbox ? checkbox.checked : false;
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Tab switching
    const tabBtns = document.querySelectorAll('.n8n-tab-btn');
    const tabContents = document.querySelectorAll('.n8n-tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const targetTab = this.dataset.tab;

            // Remove active class from all
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));

            // Add active class to clicked
            this.classList.add('active');
            const targetContent = document.getElementById(targetTab);
            if (targetContent) {
                targetContent.classList.add('active');
            }
        });
    });

    // Export settings
    const exportBtn = document.getElementById('n8n-export-settings');
    if (exportBtn) {
        exportBtn.addEventListener('click', function () {
            const settings = {};
            const inputs = document.querySelectorAll('[name^="n8n_"]');

            inputs.forEach(input => {
                if (input.type === 'checkbox') {
                    settings[input.name] = input.checked;
                } else {
                    settings[input.name] = input.value;
                }
            });

            const dataStr = JSON.stringify(settings, null, 2);
            const dataBlob = new Blob([dataStr], { type: 'application/json' });
            const url = URL.createObjectURL(dataBlob);

            const link = document.createElement('a');
            link.href = url;
            link.download = 'n8n-chat-settings-' + Date.now() + '.json';
            link.click();

            URL.revokeObjectURL(url);
        });
    }

    // Import settings
    const importBtn = document.getElementById('n8n-import-settings');
    const importFile = document.getElementById('n8n-import-file');

    if (importBtn && importFile) {
        importBtn.addEventListener('click', () => importFile.click());

        importFile.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (event) {
                try {
                    const settings = JSON.parse(event.target.result);

                    // Apply imported settings
                    Object.keys(settings).forEach(key => {
                        const input = document.querySelector(`[name="${key}"]`);
                        if (input) {
                            if (input.type === 'checkbox') {
                                input.checked = settings[key];
                            } else {
                                input.value = settings[key];
                            }
                        }
                    });

                    updatePreview();
                    alert('Settings imported successfully!');
                } catch (error) {
                    alert('Error importing settings: ' + error.message);
                }
            };
            reader.readAsText(file);
        });
    }

    // Expose for global access
    window.n8nAdminPreview = {
        updatePreview
    };
})();
