<?php
/**
 * Admin Settings Page Template
 *
 * @package N8N_Chat_Widget
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap n8n-admin-wrapper">
	<!-- Header -->
	<div class="n8n-admin-header">
		<h1><?php esc_html_e( 'N8N Chat Widget Pro', 'n8n-chat' ); ?></h1>
		<p class="n8n-admin-tagline"><?php esc_html_e( 'Create a stunning, feature-rich chat experience for your visitors', 'n8n-chat' ); ?></p>
	</div>

	<form method="post" action="options.php">
		<?php
		settings_fields( 'n8n_chat_options' );
		do_settings_sections( 'n8n_chat_options' );
		?>

		<!-- Tab Navigation -->
		<div class="n8n-tab-nav">
			<button type="button" class="n8n-tab-btn active" data-tab="tab-connection">
				<span class="dashicons dashicons-admin-plugins"></span> <?php esc_html_e( 'Connection', 'n8n-chat' ); ?>
			</button>
			<button type="button" class="n8n-tab-btn" data-tab="tab-appearance">
				<span class="dashicons dashicons-admin-appearance"></span> <?php esc_html_e( 'Appearance', 'n8n-chat' ); ?>
			</button>
			<button type="button" class="n8n-tab-btn" data-tab="tab-themes">
				<span class="dashicons dashicons-art"></span> <?php esc_html_e( 'Themes', 'n8n-chat' ); ?>
			</button>
			<button type="button" class="n8n-tab-btn" data-tab="tab-behavior">
				<span class="dashicons dashicons-admin-settings"></span> <?php esc_html_e( 'Behavior', 'n8n-chat' ); ?>
			</button>
			<button type="button" class="n8n-tab-btn" data-tab="tab-advanced">
				<span class="dashicons dashicons-admin-tools"></span> <?php esc_html_e( 'Advanced', 'n8n-chat' ); ?>
			</button>
		</div>

		<div class="n8n-content-grid">
			<div class="n8n-settings-panel">

				<!-- CONNECTION TAB -->
				<div id="tab-connection" class="n8n-tab-content active">
					<h2><?php esc_html_e( 'Connection Settings', 'n8n-chat' ); ?></h2>
					<p class="description"><?php esc_html_e( 'Connect your chat widget to your n8n webhook', 'n8n-chat' ); ?></p>

					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row">
									<label for="n8n_webhook_url"><?php esc_html_e( 'Webhook URL', 'n8n-chat' ); ?> <span class="required">*</span></label>
								</th>
								<td>
									<input type="url"
										   name="n8n_webhook_url"
										   id="n8n_webhook_url"
										   value="<?php echo esc_url( get_option( 'n8n_webhook_url' ) ); ?>"
										   class="regular-text"
										   placeholder="https://n8n.example.com/webhook/chat"
										   required
										   aria-required="true">
									<p class="description"><?php esc_html_e( 'Your n8n webhook endpoint URL', 'n8n-chat' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_api_key"><?php esc_html_e( 'Authorization Header (Optional)', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<input type="text"
										   name="n8n_api_key"
										   id="n8n_api_key"
										   value="<?php echo esc_attr( get_option( 'n8n_api_key' ) ); ?>"
										   class="regular-text"
										   placeholder="Bearer YOUR_API_KEY">
									<p class="description"><?php esc_html_e( 'If your webhook requires authentication', 'n8n-chat' ); ?></p>
								</td>
							</tr>
						</tbody>
					</table>

					<div class="notice notice-info inline">
						<p><strong><?php esc_html_e( 'Quick Tip:', 'n8n-chat' ); ?></strong> <?php esc_html_e( 'Test your webhook connection by sending a test message after saving these settings.', 'n8n-chat' ); ?></p>
					</div>
				</div>

				<!-- APPEARANCE TAB -->
				<div id="tab-appearance" class="n8n-tab-content">
					<h2><?php esc_html_e( 'Appearance Settings', 'n8n-chat' ); ?></h2>

					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row">
									<label for="n8n_widget_title"><?php esc_html_e( 'Widget Title', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<input type="text"
										   name="n8n_widget_title"
										   id="n8n_widget_title"
										   value="<?php echo esc_attr( get_option( 'n8n_widget_title', __( 'Chat with us', 'n8n-chat' ) ) ); ?>"
										   class="regular-text">
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_primary_color"><?php esc_html_e( 'Primary Brand Color', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<input type="color"
										   name="n8n_primary_color"
										   id="n8n_primary_color"
										   value="<?php echo esc_attr( get_option( 'n8n_primary_color', '#4F46E5' ) ); ?>">
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_widget_position"><?php esc_html_e( 'Widget Position', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<select name="n8n_widget_position" id="n8n_widget_position">
										<option value="bottom-right" <?php selected( get_option( 'n8n_widget_position', 'bottom-right' ), 'bottom-right' ); ?>>
											<?php esc_html_e( 'Bottom Right', 'n8n-chat' ); ?>
										</option>
										<option value="bottom-left" <?php selected( get_option( 'n8n_widget_position' ), 'bottom-left' ); ?>>
											<?php esc_html_e( 'Bottom Left', 'n8n-chat' ); ?>
										</option>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_font_family"><?php esc_html_e( 'Font Family', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<select name="n8n_font_family" id="n8n_font_family">
										<option value="Inter" <?php selected( get_option( 'n8n_font_family', 'Inter' ), 'Inter' ); ?>>Inter (<?php esc_html_e( 'Default', 'n8n-chat' ); ?>)</option>
										<option value="Roboto" <?php selected( get_option( 'n8n_font_family' ), 'Roboto' ); ?>>Roboto</option>
										<option value="Open Sans" <?php selected( get_option( 'n8n_font_family' ), 'Open Sans' ); ?>>Open Sans</option>
										<option value="Poppins" <?php selected( get_option( 'n8n_font_family' ), 'Poppins' ); ?>>Poppins</option>
										<option value="Lato" <?php selected( get_option( 'n8n_font_family' ), 'Lato' ); ?>>Lato</option>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_bubble_style"><?php esc_html_e( 'Message Bubble Style', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<select name="n8n_bubble_style" id="n8n_bubble_style">
										<option value="rounded" <?php selected( get_option( 'n8n_bubble_style', 'rounded' ), 'rounded' ); ?>>
											<?php esc_html_e( 'Rounded (Default)', 'n8n-chat' ); ?>
										</option>
										<option value="pill" <?php selected( get_option( 'n8n_bubble_style' ), 'pill' ); ?>>
											<?php esc_html_e( 'Pill', 'n8n-chat' ); ?>
										</option>
										<option value="square" <?php selected( get_option( 'n8n_bubble_style' ), 'square' ); ?>>
											<?php esc_html_e( 'Square', 'n8n-chat' ); ?>
										</option>
										<option value="sharp" <?php selected( get_option( 'n8n_bubble_style' ), 'sharp' ); ?>>
											<?php esc_html_e( 'Sharp', 'n8n-chat' ); ?>
										</option>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_launcher_style"><?php esc_html_e( 'Launcher Button Style', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<select name="n8n_launcher_style" id="n8n_launcher_style">
										<option value="" <?php selected( get_option( 'n8n_launcher_style' ), '' ); ?>><?php esc_html_e( 'Default', 'n8n-chat' ); ?></option>
										<option value="pulse" <?php selected( get_option( 'n8n_launcher_style' ), 'pulse' ); ?>><?php esc_html_e( 'Pulse Animation', 'n8n-chat' ); ?></option>
										<option value="bounce" <?php selected( get_option( 'n8n_launcher_style' ), 'bounce' ); ?>><?php esc_html_e( 'Bounce on Hover', 'n8n-chat' ); ?></option>
										<option value="rotate" <?php selected( get_option( 'n8n_launcher_style' ), 'rotate' ); ?>><?php esc_html_e( 'Rotate on Hover', 'n8n-chat' ); ?></option>
										<option value="glow" <?php selected( get_option( 'n8n_launcher_style' ), 'glow' ); ?>><?php esc_html_e( 'Glow Effect', 'n8n-chat' ); ?></option>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_agent_name"><?php esc_html_e( 'Agent Name', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<input type="text"
										   name="n8n_agent_name"
										   id="n8n_agent_name"
										   value="<?php echo esc_attr( get_option( 'n8n_agent_name', __( 'Support Agent', 'n8n-chat' ) ) ); ?>"
										   class="regular-text">
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_agent_avatar"><?php esc_html_e( 'Agent Avatar URL (Optional)', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<input type="url"
										   name="n8n_agent_avatar"
										   id="n8n_agent_avatar"
										   value="<?php echo esc_url( get_option( 'n8n_agent_avatar' ) ); ?>"
										   class="regular-text"
										   placeholder="https://example.com/avatar.jpg">
									<p class="description"><?php esc_html_e( 'Leave empty to use initials', 'n8n-chat' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_welcome_message"><?php esc_html_e( 'Welcome Message', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<textarea name="n8n_welcome_message"
											  id="n8n_welcome_message"
											  rows="3"
											  class="large-text"><?php echo esc_textarea( get_option( 'n8n_welcome_message', __( 'Hi! How can we help you today?', 'n8n-chat' ) ) ); ?></textarea>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_offline_message"><?php esc_html_e( 'Offline Message', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<textarea name="n8n_offline_message"
											  id="n8n_offline_message"
											  rows="3"
											  class="large-text"><?php echo esc_textarea( get_option( 'n8n_offline_message', __( 'We are currently offline. Please leave a message and we will get back to you.', 'n8n-chat' ) ) ); ?></textarea>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<!-- THEMES TAB -->
				<div id="tab-themes" class="n8n-tab-content">
					<h2><?php esc_html_e( 'Theme Presets', 'n8n-chat' ); ?></h2>
					<p class="description"><?php esc_html_e( 'Choose a pre-made theme or create your own custom style', 'n8n-chat' ); ?></p>

					<input type="hidden" name="n8n_theme_preset" id="theme-preset-input" value="<?php echo esc_attr( get_option( 'n8n_theme_preset', '' ) ); ?>">

					<div class="n8n-theme-gallery">
						<?php
						$themes = array(
							''              => __( 'Default Theme', 'n8n-chat' ),
							'glassmorphism' => __( 'Glassmorphism', 'n8n-chat' ),
							'vibrant'       => __( 'Vibrant', 'n8n-chat' ),
							'minimal'       => __( 'Minimal Clean', 'n8n-chat' ),
							'gradient'      => __( 'Gradient', 'n8n-chat' ),
							'dark'          => __( 'Dark Pro', 'n8n-chat' ),
							'ocean'         => __( 'Ocean Blue', 'n8n-chat' ),
							'sunset'        => __( 'Sunset', 'n8n-chat' ),
						);

						$current_theme = get_option( 'n8n_theme_preset', '' );

						foreach ( $themes as $theme_id => $theme_name ) {
							$selected = ( $current_theme === $theme_id ) ? 'selected' : '';
							$theme_class = $theme_id ? 'theme-' . $theme_id : '';
							?>
							<div class="n8n-theme-card <?php echo esc_attr( $selected ); ?>"
								 data-theme="<?php echo esc_attr( $theme_id ); ?>"
								 role="button"
								 tabindex="0"
								 aria-label="<?php echo esc_attr( $theme_name ); ?>">
								<div class="n8n-theme-preview <?php echo esc_attr( $theme_class ); ?>">
									<?php echo esc_html( $theme_name ); ?>
								</div>
								<div class="n8n-theme-name"><?php echo esc_html( $theme_name ); ?></div>
							</div>
							<?php
						}
						?>
					</div>
				</div>

				<!-- BEHAVIOR TAB -->
				<div id="tab-behavior" class="n8n-tab-content">
					<h2><?php esc_html_e( 'Behavior Settings', 'n8n-chat' ); ?></h2>

					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable Floating Widget', 'n8n-chat' ); ?></th>
								<td>
									<label>
										<input type="checkbox" name="n8n_enable_floating" value="1" <?php checked( get_option( 'n8n_enable_floating', 1 ), 1 ); ?>>
										<?php esc_html_e( 'Show chat widget on all pages automatically', 'n8n-chat' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable Sound Notifications', 'n8n-chat' ); ?></th>
								<td>
									<label>
										<input type="checkbox" name="n8n_enable_sound" value="1" <?php checked( get_option( 'n8n_enable_sound', 1 ), 1 ); ?>>
										<?php esc_html_e( 'Play sound when messages are received', 'n8n-chat' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable Proactive Chat', 'n8n-chat' ); ?></th>
								<td>
									<label>
										<input type="checkbox" name="n8n_enable_proactive" value="1" <?php checked( get_option( 'n8n_enable_proactive' ), 1 ); ?>>
										<?php esc_html_e( 'Automatically greet visitors after a delay', 'n8n-chat' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_proactive_delay"><?php esc_html_e( 'Proactive Chat Delay (seconds)', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<input type="number"
										   name="n8n_proactive_delay"
										   id="n8n_proactive_delay"
										   value="<?php echo esc_attr( get_option( 'n8n_proactive_delay', 10 ) ); ?>"
										   min="1"
										   max="120"
										   class="small-text">
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable Chat Rating', 'n8n-chat' ); ?></th>
								<td>
									<label>
										<input type="checkbox" name="n8n_enable_rating" value="1" <?php checked( get_option( 'n8n_enable_rating', 1 ), 1 ); ?>>
										<?php esc_html_e( 'Ask users to rate their chat experience', 'n8n-chat' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable Message Reactions', 'n8n-chat' ); ?></th>
								<td>
									<label>
										<input type="checkbox" name="n8n_enable_reactions" value="1" <?php checked( get_option( 'n8n_enable_reactions' ), 1 ); ?>>
										<?php esc_html_e( 'Allow users to react to messages with emojis', 'n8n-chat' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable GDPR Consent', 'n8n-chat' ); ?></th>
								<td>
									<label>
										<input type="checkbox" name="n8n_enable_gdpr" value="1" <?php checked( get_option( 'n8n_enable_gdpr' ), 1 ); ?>>
										<?php esc_html_e( 'Require users to accept privacy policy before chatting', 'n8n-chat' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_gdpr_message"><?php esc_html_e( 'GDPR Consent Message', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<textarea name="n8n_gdpr_message"
											  id="n8n_gdpr_message"
											  rows="2"
											  class="large-text"><?php echo esc_textarea( get_option( 'n8n_gdpr_message', __( 'By using this chat, you agree to our privacy policy.', 'n8n-chat' ) ) ); ?></textarea>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_canned_responses"><?php esc_html_e( 'Quick Replies (Canned Responses)', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<textarea name="n8n_canned_responses"
											  id="n8n_canned_responses"
											  rows="5"
											  class="large-text"
											  placeholder="<?php esc_attr_e( 'One response per line', 'n8n-chat' ); ?>"><?php echo esc_textarea( get_option( 'n8n_canned_responses', "I need help with...\nWhat are your hours?\nHow can I contact support?\nTell me about your services" ) ); ?></textarea>
									<p class="description"><?php esc_html_e( 'Enter one quick reply per line. These will appear as clickable buttons.', 'n8n-chat' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_typing_speed"><?php esc_html_e( 'Typing Animation Speed (milliseconds)', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<input type="number"
										   name="n8n_typing_speed"
										   id="n8n_typing_speed"
										   value="<?php echo esc_attr( get_option( 'n8n_typing_speed', 50 ) ); ?>"
										   min="10"
										   max="200"
										   class="small-text">
									<p class="description"><?php esc_html_e( 'Lower is faster (default: 50ms per character)', 'n8n-chat' ); ?></p>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<!-- ADVANCED TAB -->
				<div id="tab-advanced" class="n8n-tab-content">
					<h2><?php esc_html_e( 'Advanced Settings', 'n8n-chat' ); ?></h2>

					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable Chat History Export', 'n8n-chat' ); ?></th>
								<td>
									<label>
										<input type="checkbox" name="n8n_enable_chat_history" value="1" <?php checked( get_option( 'n8n_enable_chat_history', 1 ), 1 ); ?>>
										<?php esc_html_e( 'Allow users to download their conversation history', 'n8n-chat' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_custom_css"><?php esc_html_e( 'Custom CSS', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<textarea name="n8n_custom_css"
											  id="n8n_custom_css"
											  rows="8"
											  class="large-text code"
											  placeholder="/* <?php esc_attr_e( 'Your custom CSS here', 'n8n-chat' ); ?> */"><?php echo esc_textarea( get_option( 'n8n_custom_css' ) ); ?></textarea>
									<p class="description"><?php esc_html_e( 'Add your own custom CSS to override default styles', 'n8n-chat' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="n8n_business_hours"><?php esc_html_e( 'Business Hours (JSON Format - Optional)', 'n8n-chat' ); ?></label>
								</th>
								<td>
									<textarea name="n8n_business_hours"
											  id="n8n_business_hours"
											  rows="6"
											  class="large-text code"
											  placeholder='{"monday": {"start": "09:00", "end": "17:00"}, "tuesday": {"start": "09:00", "end": "17:00"}}'><?php echo esc_textarea( get_option( 'n8n_business_hours' ) ); ?></textarea>
									<p class="description"><?php esc_html_e( 'Define your business hours to show offline message automatically', 'n8n-chat' ); ?></p>
								</td>
							</tr>
						</tbody>
					</table>

					<div class="notice notice-warning inline">
						<p><strong><?php esc_html_e( 'Advanced:', 'n8n-chat' ); ?></strong> <?php esc_html_e( 'These settings require technical knowledge. Invalid JSON or CSS may break your chat widget.', 'n8n-chat' ); ?></p>
					</div>

					<div class="n8n-shortcode-info" style="margin-top: 32px; padding: 16px; background: #f9fafb; border-radius: 8px; border-left: 4px solid #4F46E5;">
						<h3><?php esc_html_e( 'Usage Instructions', 'n8n-chat' ); ?></h3>
						<p><strong><?php esc_html_e( 'Shortcode:', 'n8n-chat' ); ?></strong> <code>[n8n_chat]</code></p>
						<p><?php esc_html_e( 'Or enable "Floating Widget" to show on all pages automatically.', 'n8n-chat' ); ?></p>
					</div>
				</div>

				<!-- Save Button -->
				<?php submit_button( __( 'Save All Settings', 'n8n-chat' ), 'primary large', 'submit', true ); ?>
			</div>

			<!-- Live Preview Panel -->
			<div class="n8n-preview-panel">
				<h3><?php esc_html_e( 'Live Preview', 'n8n-chat' ); ?></h3>
				<iframe id="n8n-preview-frame" class="n8n-preview-frame" title="<?php esc_attr_e( 'Chat Widget Preview', 'n8n-chat' ); ?>"></iframe>
			</div>
		</div>
	</form>

	<!-- Footer -->
	<div class="n8n-admin-footer">
		<div class="n8n-footer-content">
			<div class="n8n-footer-left">
				<p><?php printf( esc_html__( 'Made with %s by', 'n8n-chat' ), '❤️' ); ?> <strong>Amnas Sahamed</strong></p>
				<p class="n8n-footer-version"><?php printf( esc_html__( 'N8N Chat Widget Pro v%s', 'n8n-chat' ), '2.1.0' ); ?></p>
			</div>
			<div class="n8n-footer-right">
				<a href="https://buymeacoffee.com/amnas" target="_blank" rel="noopener noreferrer" class="button button-secondary">
					<?php esc_html_e( 'Buy me a coffee', 'n8n-chat' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>
