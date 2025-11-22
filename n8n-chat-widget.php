<?php
/**
 * Plugin Name: N8N Chat Widget Pro
 * Plugin URI: https://github.com/amnasahamed/webhookn8n
 * Description: A premium chat interface connected to an n8n Webhook with all professional features. Use shortcode [n8n_chat] to display.
 * Version: 2.1.0
 * Author: Amnas Sahamed
 * Author URI: https://buymeacoffee.com/amnas
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: n8n-chat
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.2
 *
 * @package N8N_Chat_Widget
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class N8NChatPlugin {

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	const VERSION = '2.1.0';

	/**
	 * Constructor.
	 */
	public function __construct() {
		// Add admin menu for settings.
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

		// Register shortcode.
		add_shortcode( 'n8n_chat', array( $this, 'render_shortcode' ) );

		// Enqueue scripts and styles.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'init', array( $this, 'init_rest' ) );

		// Add floating widget to footer if enabled.
		add_action( 'wp_footer', array( $this, 'render_floating_widget' ) );

		// Load plugin textdomain.
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
	}

	/**
	 * Load plugin textdomain for translations.
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'n8n-chat', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

	/**
	 * Add admin menu page.
	 */
	public function add_admin_menu() {
		add_options_page(
			__( 'N8N Chat Settings', 'n8n-chat' ),
			__( 'N8N Chat Pro', 'n8n-chat' ),
			'manage_options',
			'n8n-chat',
			array( $this, 'settings_page_html' )
		);
	}

	/**
	 * Register plugin settings.
	 */
	public function register_settings() {
		// Connection Settings.
		register_setting(
			'n8n_chat_options',
			'n8n_webhook_url',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'esc_url_raw',
				'default'           => '',
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_api_key',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			)
		);

		// Appearance Settings.
		register_setting(
			'n8n_chat_options',
			'n8n_theme_preset',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_primary_color',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_hex_color',
				'default'           => '#4F46E5',
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_widget_position',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => 'bottom-right',
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_widget_title',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => __( 'Chat with us', 'n8n-chat' ),
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_welcome_message',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'default'           => __( 'Hi! How can we help you today?', 'n8n-chat' ),
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_agent_name',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => __( 'Support Agent', 'n8n-chat' ),
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_agent_avatar',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'esc_url_raw',
				'default'           => '',
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_offline_message',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'default'           => __( 'We are currently offline. Please leave a message and we will get back to you.', 'n8n-chat' ),
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_font_family',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => 'Inter',
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_bubble_style',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => 'rounded',
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_launcher_style',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_launcher_icon',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			)
		);

		// Behavior Settings.
		register_setting(
			'n8n_chat_options',
			'n8n_enable_floating',
			array(
				'type'              => 'boolean',
				'sanitize_callback' => 'absint',
				'default'           => 1,
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_enable_sound',
			array(
				'type'              => 'boolean',
				'sanitize_callback' => 'absint',
				'default'           => 1,
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_enable_proactive',
			array(
				'type'              => 'boolean',
				'sanitize_callback' => 'absint',
				'default'           => 0,
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_proactive_delay',
			array(
				'type'              => 'integer',
				'sanitize_callback' => 'absint',
				'default'           => 10,
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_enable_rating',
			array(
				'type'              => 'boolean',
				'sanitize_callback' => 'absint',
				'default'           => 1,
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_enable_gdpr',
			array(
				'type'              => 'boolean',
				'sanitize_callback' => 'absint',
				'default'           => 0,
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_gdpr_message',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'default'           => __( 'By using this chat, you agree to our privacy policy.', 'n8n-chat' ),
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_enable_reactions',
			array(
				'type'              => 'boolean',
				'sanitize_callback' => 'absint',
				'default'           => 0,
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_typing_speed',
			array(
				'type'              => 'integer',
				'sanitize_callback' => 'absint',
				'default'           => 50,
			)
		);

		// Canned Responses.
		register_setting(
			'n8n_chat_options',
			'n8n_canned_responses',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'default'           => "I need help with...\nWhat are your hours?\nHow can I contact support?\nTell me about your services",
			)
		);

		// Advanced Settings.
		register_setting(
			'n8n_chat_options',
			'n8n_custom_css',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_css' ),
				'default'           => '',
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_business_hours',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'default'           => '',
			)
		);
		register_setting(
			'n8n_chat_options',
			'n8n_enable_chat_history',
			array(
				'type'              => 'boolean',
				'sanitize_callback' => 'absint',
				'default'           => 1,
			)
		);
	}

	/**
	 * Sanitize CSS input.
	 *
	 * @param string $css The CSS to sanitize.
	 * @return string Sanitized CSS.
	 */
	public function sanitize_css( $css ) {
		return wp_strip_all_tags( $css );
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @param string $hook The current admin page hook.
	 */
	public function enqueue_admin_assets( $hook ) {
		// Only load on our settings page.
		if ( 'settings_page_n8n-chat' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'n8n-chat-admin',
			plugins_url( 'admin-styles.css', __FILE__ ),
			array(),
			self::VERSION
		);

		wp_enqueue_script(
			'n8n-chat-admin',
			plugins_url( 'admin-preview.js', __FILE__ ),
			array(),
			self::VERSION,
			true
		);

		wp_localize_script(
			'n8n-chat-admin',
			'n8nAdminData',
			array(
				'styleUrl'  => plugins_url( 'style.css', __FILE__ ),
				'themesUrl' => plugins_url( 'themes.css', __FILE__ ),
				'nonce'     => wp_create_nonce( 'n8n_chat_admin' ),
			)
		);
	}

	/**
	 * Display settings page HTML.
	 */
	public function settings_page_html() {
		// Check user capabilities.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'n8n-chat' ) );
		}

		// Show success message if settings were saved.
		if ( isset( $_GET['settings-updated'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			add_settings_error(
				'n8n_chat_messages',
				'n8n_chat_message',
				__( 'Settings saved successfully!', 'n8n-chat' ),
				'success'
			);
		}

		settings_errors( 'n8n_chat_messages' );

		// Include the admin template.
		require_once plugin_dir_path( __FILE__ ) . 'admin-settings.php';
	}

	/**
	 * Enqueue frontend assets.
	 */
	public function enqueue_assets() {
		wp_register_style(
			'n8n-chat-style',
			plugins_url( 'style.css', __FILE__ ),
			array(),
			self::VERSION
		);
		wp_register_style(
			'n8n-chat-themes',
			plugins_url( 'themes.css', __FILE__ ),
			array( 'n8n-chat-style' ),
			self::VERSION
		);
		wp_register_script(
			'n8n-chat-script',
			plugins_url( 'script.js', __FILE__ ),
			array(),
			self::VERSION,
			true
		);

		// Enqueue EmojiButton from CDN.
		wp_register_script(
			'emoji-button',
			'https://cdn.jsdelivr.net/npm/@joeattardi/emoji-button@4.6.2/dist/index.min.js',
			array(),
			'4.6.2',
			true
		);

		// Pass PHP settings to JS.
		wp_localize_script(
			'n8n-chat-script',
			'n8nSettings',
			array(
				'webhookUrl'         => esc_url( get_option( 'n8n_webhook_url' ) ),
				'apiKey'             => sanitize_text_field( get_option( 'n8n_api_key' ) ),
				'themePreset'        => sanitize_text_field( get_option( 'n8n_theme_preset', '' ) ),
				'primaryColor'       => sanitize_hex_color( get_option( 'n8n_primary_color', '#4F46E5' ) ),
				'fontFamily'         => sanitize_text_field( get_option( 'n8n_font_family', 'Inter' ) ),
				'bubbleStyle'        => sanitize_text_field( get_option( 'n8n_bubble_style', 'rounded' ) ),
				'launcherStyle'      => sanitize_text_field( get_option( 'n8n_launcher_style', '' ) ),
				'widgetTitle'        => sanitize_text_field( get_option( 'n8n_widget_title', __( 'Chat with us', 'n8n-chat' ) ) ),
				'welcomeMessage'     => sanitize_text_field( get_option( 'n8n_welcome_message', __( 'Hi! How can we help you today?', 'n8n-chat' ) ) ),
				'offlineMessage'     => sanitize_text_field( get_option( 'n8n_offline_message', __( 'We are currently offline. Please leave a message.', 'n8n-chat' ) ) ),
				'agentName'          => sanitize_text_field( get_option( 'n8n_agent_name', __( 'Support Agent', 'n8n-chat' ) ) ),
				'agentAvatar'        => esc_url( get_option( 'n8n_agent_avatar', '' ) ),
				'enableSound'        => (bool) get_option( 'n8n_enable_sound', 1 ),
				'enableProactive'    => (bool) get_option( 'n8n_enable_proactive', 0 ),
				'proactiveDelay'     => absint( get_option( 'n8n_proactive_delay', 10 ) ),
				'enableRating'       => (bool) get_option( 'n8n_enable_rating', 1 ),
				'enableReactions'    => (bool) get_option( 'n8n_enable_reactions', 0 ),
				'enableGdpr'         => (bool) get_option( 'n8n_enable_gdpr', 0 ),
				'gdprMessage'        => sanitize_text_field( get_option( 'n8n_gdpr_message', __( 'By using this chat, you agree to our privacy policy.', 'n8n-chat' ) ) ),
				'cannedResponses'    => array_map( 'sanitize_text_field', explode( "\n", get_option( 'n8n_canned_responses', "I need help with...\nWhat are your hours?\nHow can I contact support?\nTell me about your services" ) ) ),
				'typingSpeed'        => absint( get_option( 'n8n_typing_speed', 50 ) ),
				'enableChatHistory'  => (bool) get_option( 'n8n_enable_chat_history', 1 ),
				'customCSS'          => wp_strip_all_tags( get_option( 'n8n_custom_css', '' ) ),
				'pluginUrl'          => plugins_url( '', __FILE__ ),
			)
		);
	}

	/**
	 * Render shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string Widget HTML.
	 */
	public function render_shortcode( $atts ) {
		wp_enqueue_style( 'n8n-chat-style' );
		wp_enqueue_style( 'n8n-chat-themes' );
		wp_enqueue_script( 'emoji-button' );
		wp_enqueue_script( 'n8n-chat-script' );

		ob_start();
		$this->render_chat_widget( false );
		return ob_get_clean();
	}

	/**
	 * Render floating widget.
	 */
	public function render_floating_widget() {
		if ( ! get_option( 'n8n_enable_floating', 1 ) ) {
			return;
		}

		wp_enqueue_style( 'n8n-chat-style' );
		wp_enqueue_style( 'n8n-chat-themes' );
		wp_enqueue_script( 'emoji-button' );
		wp_enqueue_script( 'n8n-chat-script' );

		$position = get_option( 'n8n_widget_position', 'bottom-right' );
		?>
		<div class="n8n-floating-widget" data-position="<?php echo esc_attr( $position ); ?>">
			<?php $this->render_chat_widget( true ); ?>
		</div>
		<?php
	}

	/**
	 * Render chat widget HTML.
	 *
	 * @param bool $is_floating Whether this is the floating widget.
	 */
	private function render_chat_widget( $is_floating = false ) {
		$widget_class = $is_floating ? 'n8n-chat-wrapper floating' : 'n8n-chat-wrapper';

		// Apply theme class if set.
		$theme_preset = get_option( 'n8n_theme_preset', '' );
		if ( $theme_preset ) {
			$widget_class .= ' theme-' . sanitize_html_class( $theme_preset );
		}

		// Apply bubble style class if set.
		$bubble_style = get_option( 'n8n_bubble_style', 'rounded' );
		if ( $bubble_style ) {
			$widget_class .= ' bubble-' . sanitize_html_class( $bubble_style );
		}

		// Apply launcher style class if set.
		$launcher_style = get_option( 'n8n_launcher_style', '' );
		$launcher_class = $launcher_style ? 'launcher-' . sanitize_html_class( $launcher_style ) : '';

		?>
		<div class="<?php echo esc_attr( $widget_class ); ?>" id="n8n-chat-widget">
			<!-- Chat Toggle Button (for floating widget) -->
			<?php if ( $is_floating ) : ?>
				<button class="n8n-chat-toggle <?php echo esc_attr( $launcher_class ); ?>" id="n8n-chat-toggle" aria-label="<?php esc_attr_e( 'Toggle chat', 'n8n-chat' ); ?>">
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

	/**
	 * Register REST API routes.
	 */
	public function register_rest_routes() {
		register_rest_route(
			'n8n-chat/v1',
			'/message',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_message' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'conversation_id' => array(
						'required'          => false,
						'sanitize_callback' => 'sanitize_text_field',
					),
					'user_id'         => array(
						'required'          => false,
						'sanitize_callback' => 'sanitize_text_field',
					),
					'message'         => array(
						'required'          => true,
						'sanitize_callback' => 'sanitize_text_field',
					),
				),
			)
		);

		register_rest_route(
			'n8n-chat/v1',
			'/rating',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_rating' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'rating'          => array(
						'required'          => true,
						'validate_callback' => function( $param ) {
							return is_numeric( $param ) && $param >= 1 && $param <= 5;
						},
						'sanitize_callback' => 'absint',
					),
					'conversation_id' => array(
						'required'          => false,
						'sanitize_callback' => 'sanitize_text_field',
					),
				),
			)
		);
	}

	/**
	 * Handle incoming chat messages and forward to webhook.
	 *
	 * @param WP_REST_Request $request REST request object.
	 * @return WP_REST_Response|WP_Error Response or error.
	 */
	public function handle_message( WP_REST_Request $request ) {
		$body    = $request->get_body();
		$webhook = get_option( 'n8n_webhook_url' );
		$api_key = get_option( 'n8n_api_key' );

		if ( empty( $webhook ) ) {
			return new WP_Error(
				'no_webhook',
				__( 'Webhook URL not configured', 'n8n-chat' ),
				array( 'status' => 400 )
			);
		}

		$args = array(
			'body'    => $body,
			'headers' => array(
				'Content-Type' => 'application/json',
			),
			'timeout' => 15,
		);

		if ( ! empty( $api_key ) ) {
			$args['headers']['Authorization'] = 'Bearer ' . $api_key;
		}

		$response = wp_remote_post( $webhook, $args );

		if ( is_wp_error( $response ) ) {
			return new WP_Error(
				'n8n_error',
				$response->get_error_message(),
				array( 'status' => 500 )
			);
		}

		$body = wp_remote_retrieve_body( $response );

		return rest_ensure_response( $body );
	}

	/**
	 * Handle chat rating.
	 *
	 * @param WP_REST_Request $request REST request object.
	 * @return WP_REST_Response Response.
	 */
	public function handle_rating( WP_REST_Request $request ) {
		$data            = $request->get_json_params();
		$rating          = isset( $data['rating'] ) ? absint( $data['rating'] ) : 0;
		$conversation_id = isset( $data['conversation_id'] ) ? sanitize_text_field( $data['conversation_id'] ) : '';

		// Store rating in database or send to webhook.
		// For now, we'll just return success.
		return rest_ensure_response(
			array(
				'success' => true,
				'message' => __( 'Thank you for your feedback!', 'n8n-chat' ),
			)
		);
	}

	/**
	 * Initialize REST API.
	 */
	public function init_rest() {
		add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
	}
}

new N8NChatPlugin();