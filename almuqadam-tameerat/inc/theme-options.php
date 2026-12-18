<?php
/**
 * Dedicated "AMT Settings" WordPress Admin Panel (7 Organized Tabs)
 * Full customization of every homepage & global element with zero paid plugins.
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function amt_register_settings_menu() {
	add_menu_page(
		__( 'AMT Theme Settings', 'almuqadam-tameerat' ),
		__( 'AMT Settings', 'almuqadam-tameerat' ),
		'manage_options',
		'amt-settings',
		'amt_render_settings_page',
		'dashicons-admin-generic',
		20
	);
}
add_action( 'admin_menu', 'amt_register_settings_menu' );

function amt_register_settings_option() {
	register_setting(
		'amt_theme_options_group',
		'amt_theme_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'amt_sanitize_theme_options',
			'default'           => amt_get_default_options(),
		)
	);
}
add_action( 'admin_init', 'amt_register_settings_option' );

/**
 * Sanitize & merge submitted options with existing saved options so saving one tab
 * never overwrites fields from other tabs.
 */
function amt_sanitize_theme_options( $input ) {
	$existing = get_option( 'amt_theme_options', amt_get_default_options() );
	if ( ! is_array( $existing ) ) {
		$existing = amt_get_default_options();
	}
	if ( ! is_array( $input ) ) {
		return $existing;
	}

	$toggle_keys = array(
		'enable_file_uploads',
		'enable_company_profile',
		'enable_whatsapp',
		'enable_project_lightbox',
		'enable_before_after',
		'enable_lead_crm',
		'enable_equipment_view_toggle',
		'use_local_vendor_js',
		'enable_smooth_scroll',
		'enable_preloader',
		'enable_opengraph',
		'use_custom_accent',
	);
	$valid_presets  = array_keys( amt_get_color_presets() );
	$valid_bg_types = array( 'image', 'video', 'youtube' );
	$url_keys       = array( 'linkedin_url', 'map_embed_url', 'hero_bg_image', 'hero_bg_video', 'about_image', 'service_1_image', 'service_2_image', 'service_3_image', 'service_4_image', 'cta_bg_image', 'company_profile_url', 'og_default_image' );
	$html_keys      = array( 'services_heading', 'cta_title', 'hero_subtitle', 'about_lead', 'about_body', 'hse_body', 'cta_copy', 'footer_tagline', 'office_address', 'services_intro', 'process_intro', 'sector_1_desc', 'sector_2_desc', 'sector_3_desc', 'sector_4_desc', 'service_1_desc', 'service_2_desc', 'service_3_desc', 'service_4_desc', 'step_1_desc', 'step_2_desc', 'step_3_desc', 'step_4_desc', 'whatsapp_message' );

	foreach ( $input as $key => $value ) {
		$clean_key = sanitize_key( $key );
		if ( in_array( $clean_key, $toggle_keys, true ) ) {
			$existing[ $clean_key ] = ( '1' === (string) $value ) ? '1' : '0';
		} elseif ( 'color_preset' === $clean_key ) {
			$clean_preset           = sanitize_key( $value );
			$existing[ $clean_key ] = in_array( $clean_preset, $valid_presets, true ) ? $clean_preset : 'amber';
		} elseif ( 'hero_bg_type' === $clean_key ) {
			$clean_bg               = sanitize_key( $value );
			$existing[ $clean_key ] = in_array( $clean_bg, $valid_bg_types, true ) ? $clean_bg : 'image';
		} elseif ( 'hero_overlay_opacity' === $clean_key ) {
			$existing[ $clean_key ] = (string) max( 0, min( 95, (int) $value ) );
		} elseif ( 'accent_color' === $clean_key ) {
			$existing[ $clean_key ] = sanitize_hex_color( $value ) ?: '#ea580c';
		} elseif ( in_array( $clean_key, $url_keys, true ) ) {
			$existing[ $clean_key ] = esc_url_raw( $value );
		} elseif ( in_array( $clean_key, $html_keys, true ) ) {
			$existing[ $clean_key ] = sanitize_textarea_field( $value );
		} else {
			$existing[ $clean_key ] = sanitize_text_field( $value );
		}
	}

	return $existing;
}

/**
 * Helper to render a clean ON/OFF switch row inside AMT Settings.
 */
function amt_settings_toggle_field( $key, $label, $desc = '' ) {
	$enabled = amt_is_feature_enabled( $key );
	$id      = 'amt_opt_' . esc_attr( $key );
	$name    = 'amt_theme_options[' . esc_attr( $key ) . ']';
	?>
	<div class="amt-opt-row amt-toggle-row">
		<label for="<?php echo $id; ?>"><?php echo esc_html( $label ); ?></label>
		<div class="amt-opt-control">
			<input type="hidden" name="<?php echo $name; ?>" value="0" />
			<label class="amt-switch">
				<input type="checkbox" id="<?php echo $id; ?>" name="<?php echo $name; ?>" value="1" <?php checked( $enabled, true ); ?> />
				<span class="amt-switch-slider"></span>
				<span class="amt-switch-state"><?php echo $enabled ? 'Enabled' : 'Disabled'; ?></span>
			</label>
			<?php if ( $desc ) : ?>
				<p class="description"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Helper to render a clean form input row inside AMT Settings.
 */
function amt_settings_field( $key, $label, $type = 'text', $desc = '' ) {
	$val = amt_get_option( $key );
	$id  = 'amt_opt_' . esc_attr( $key );
	$name = 'amt_theme_options[' . esc_attr( $key ) . ']';
	?>
	<div class="amt-opt-row">
		<label for="<?php echo $id; ?>"><?php echo esc_html( $label ); ?></label>
		<div class="amt-opt-control">
			<?php if ( 'textarea' === $type ) : ?>
				<textarea id="<?php echo $id; ?>" name="<?php echo $name; ?>" rows="3"><?php echo esc_textarea( $val ); ?></textarea>
			<?php elseif ( 'color' === $type ) : ?>
				<input type="text" id="<?php echo $id; ?>" name="<?php echo $name; ?>" value="<?php echo esc_attr( $val ); ?>" class="amt-color-picker" />
			<?php elseif ( 'image' === $type ) : ?>
				<div class="amt-image-picker">
					<input type="text" id="<?php echo $id; ?>" name="<?php echo $name; ?>" value="<?php echo esc_url( $val ); ?>" class="amt-image-url" />
					<button type="button" class="button amt-upload-image-btn">Select Image</button>
					<?php if ( $val ) : ?>
						<img src="<?php echo esc_url( $val ); ?>" alt="" class="amt-image-thumb" />
					<?php endif; ?>
				</div>
			<?php elseif ( 'file' === $type ) : ?>
				<div class="amt-image-picker">
					<input type="url" id="<?php echo $id; ?>" name="<?php echo $name; ?>" value="<?php echo esc_url( $val ); ?>" class="amt-image-url" placeholder="https://yoursite.com/wp-content/uploads/company-profile.pdf" />
					<button type="button" class="button amt-upload-file-btn">Upload / Select PDF</button>
				</div>
			<?php elseif ( 'video' === $type ) : ?>
				<div class="amt-image-picker">
					<input type="url" id="<?php echo $id; ?>" name="<?php echo $name; ?>" value="<?php echo esc_url( $val ); ?>" class="amt-image-url" placeholder="https://yoursite.com/wp-content/uploads/hero-reel.mp4" />
					<button type="button" class="button amt-upload-video-btn">Select / Upload Video</button>
					<button type="button" class="button amt-clear-media-btn">Clear</button>
				</div>
			<?php elseif ( 'range' === $type ) : ?>
				<?php $num_val = max( 0, min( 95, (int) $val ) ); ?>
				<div class="amt-range-wrap">
					<input type="range" id="<?php echo $id; ?>" name="<?php echo $name; ?>" min="0" max="95" step="5" value="<?php echo esc_attr( $num_val ); ?>" class="amt-range-input" />
					<span class="amt-range-val"><?php echo esc_html( $num_val ); ?>%</span>
				</div>
			<?php else : ?>
				<input type="<?php echo esc_attr( $type ); ?>" id="<?php echo $id; ?>" name="<?php echo $name; ?>" value="<?php echo esc_attr( $val ); ?>" />
			<?php endif; ?>
			<?php if ( $desc ) : ?>
				<p class="description"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Render Tabbed Settings Page
 */
function amt_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs = array(
		'features' => 'Features & Modules',
		'branding' => 'Branding & Colors',
		'hero'     => 'Hero Section',
		'about'    => 'About & Sectors',
		'services' => '4 Core Services',
		'process'  => 'Process & HSE',
		'contact'  => 'CTA & Office Info',
		'setup'    => '1-Click Demo Setup',
	);

	$active = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'features';
	if ( ! isset( $tabs[ $active ] ) ) {
		$active = 'features';
	}
	?>
	<div class="wrap amt-admin-wrap">
		<div class="amt-admin-header">
			<div>
				<h1>Al-Muqadam Tameerat — Theme Settings</h1>
				<p>Full visual &amp; content control for your website. Manage Projects, Fleet, Clients, Directors &amp; Careers directly from their sidebar menus.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="button button-secondary">View Live Site ↗</a>
		</div>

		<?php if ( isset( $_GET['amt_seeded'] ) && '1' === $_GET['amt_seeded'] ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><strong>Demo setup complete!</strong> All 13 Projects, 16 Equipment units, 6 Official Clients, 3 Directors, 8 Pages, and Navigation Menus have been created and assigned.</p>
			</div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper amt-nav-tabs">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=amt-settings&tab=' . $slug ) ); ?>" class="nav-tab <?php echo $active === $slug ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<?php if ( 'setup' === $active ) : ?>
			<div class="amt-settings-card">
				<h2>One-Click Al-Muqadam Content &amp; Pages Importer</h2>
				<p>Running this importer automatically sets up a complete production site ready to edit:</p>
				<ul class="amt-setup-list">
					<li>Imports all <strong>5 architectural/site photos</strong>, <strong>6 official client logos</strong>, and <strong>3 director headshots</strong> into your Media Library.</li>
					<li>Creates all <strong>13 Al-Muqadam Projects</strong> (4 featured on homepage) and <strong>16 Heavy Machinery</strong> records.</li>
					<li>Creates <strong>6 Trusted Clients</strong> and <strong>3 Board of Directors</strong> entries with portraits.</li>
					<li>Creates and assigns all <strong>8 Pages</strong> (<code>Home</code>, <code>About Us</code>, <code>Services</code>, <code>Projects</code>, <code>Equipments</code>, <code>Careers</code>, <code>Contact Us</code>, <code>Privacy Policy</code>), sets <code>Home</code> as your Static Front Page, and creates Primary &amp; Footer menus.</li>
				</ul>
				<p class="description">Safe to run — existing items with matching titles/slugs are skipped to avoid duplicates.</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:16px;">
					<input type="hidden" name="action" value="amt_run_demo_seeder" />
					<?php wp_nonce_field( 'amt_demo_seeder_nonce', 'amt_seeder_nonce' ); ?>
					<button type="submit" class="button button-primary button-hero">Run 1-Click Demo Setup Now</button>
				</form>
			</div>
		<?php else : ?>
			<form method="post" action="options.php" class="amt-settings-card">
				<?php settings_fields( 'amt_theme_options_group' ); ?>

				<?php if ( 'features' === $active ) : ?>
					<h2>Modular Features Control Center (Turn Any Feature ON / OFF)</h2>
					<p class="description" style="margin-bottom:16px;">Switch individual website capabilities on or off anytime. Disabled features cleanly remove their UI, scripts, and outputs.</p>

					<h3>Lead Capture &amp; Direct Communication</h3>
					<?php
					amt_settings_toggle_field( 'enable_file_uploads', 'BOQ / Tender & CV File Upload', 'Adds secure PDF / DOCX / XLSX attachment upload (max 5MB) to Quote Modal, Contact Page, and Careers forms.' );
					amt_settings_toggle_field( 'enable_company_profile', 'Downloadable Company Profile (PDF)', 'Displays the Company Profile download button in the CTA Tender Desk and Footer (requires PDF URL below).' );
					amt_settings_field( 'company_profile_url', 'Company Profile PDF File', 'file', 'Upload or paste the URL of your official Al-Muqadam Company Profile PDF.' );
					amt_settings_field( 'company_profile_label', 'Company Profile Button Text' );
					amt_settings_toggle_field( 'enable_whatsapp', 'Floating WhatsApp Direct Desk + Office Hours', 'Shows a subtle bottom-right WhatsApp button and displays Islamabad office hours in the CTA Desk & Contact page.' );
					amt_settings_field( 'whatsapp_number', 'WhatsApp Number (with country code)', 'text', 'Example: +923001234567 or +92516100022' );
					amt_settings_field( 'whatsapp_message', 'Pre-filled WhatsApp Greeting', 'textarea' );
					amt_settings_field( 'office_hours', 'Office Working Hours', 'text', 'Shown in CTA Desk and Contact page when enabled.' );
					?>

					<h3>Portfolio, Equipment &amp; Admin CRM</h3>
					<?php
					amt_settings_toggle_field( 'enable_project_lightbox', 'Project Full-Screen Gallery Lightbox', 'Allows visitors to click project gallery photos to open a keyboard-navigable full-screen lightbox.' );
					amt_settings_toggle_field( 'enable_before_after', 'Project Before / After Comparison Slider', 'Renders an interactive drag comparison slider on Single Project pages whenever Before & After photos are uploaded.' );
					amt_settings_toggle_field( 'enable_equipment_view_toggle', 'Equipment Grid / Table View Toggle + Photos', 'Enables Grid/Table switcher with machinery photographs & availability badges on the Equipments page.' );
					amt_settings_toggle_field( 'enable_lead_crm', 'Admin Lead Status Tracker & CSV Export', 'Enables status tags (New / Contacted / Proposal Sent / Won / Closed), internal notes, and 1-click CSV export in Inquiries & Leads.' );
					?>

					<h3>Performance, Animations &amp; Social Sharing</h3>
					<?php
					amt_settings_toggle_field( 'enable_preloader', 'Architectural 4-Pillar Preloader', 'Displays the crisp 4-column obsidian curtain + white logo reveal (~0.9s), then removes itself from DOM for zero scroll overhead.' );
					$pl_mode = amt_get_option( 'preloader_mode', 'session' );
					?>
					<div class="amt-opt-row">
						<label for="amt_opt_preloader_mode">Preloader Frequency</label>
						<div class="amt-opt-control">
							<select id="amt_opt_preloader_mode" name="amt_theme_options[preloader_mode]">
								<option value="session" <?php selected( $pl_mode, 'session' ); ?>>First Visit Per Session (Recommended)</option>
								<option value="homepage" <?php selected( $pl_mode, 'homepage' ); ?>>Every Homepage Load</option>
								<option value="always" <?php selected( $pl_mode, 'always' ); ?>>Every Page Load</option>
							</select>
							<p class="description">Choose whether visitors see the preloader once per browser session, every homepage load, or on all pages.</p>
						</div>
					</div>
					<?php
					amt_settings_toggle_field( 'use_local_vendor_js', 'Locally Bundled GSAP & Lenis (Zero CDN)', 'Loads minified GSAP, ScrollTrigger, and Lenis directly from your server for maximum speed & reliability.' );
					amt_settings_toggle_field( 'enable_smooth_scroll', 'Lenis Smooth Momentum Scrolling', 'Turn off to revert to standard browser native scrolling while keeping GSAP reveal animations.' );
					amt_settings_toggle_field( 'enable_opengraph', 'WhatsApp & LinkedIn Rich Previews (OpenGraph)', 'Outputs og:title, og:description, og:image, and Twitter/LinkedIn preview cards automatically on every page.' );
					amt_settings_field( 'og_default_image', 'Default Share Preview Image (1200×630 recommended)', 'image', 'Used when sharing Home or pages without a Featured Image on WhatsApp/LinkedIn.' );
					?>

				<?php elseif ( 'branding' === $active ) : ?>
					<h2>Theme Color Preset (1-Click Palette Switcher)</h2>
					<p class="description" style="margin-bottom:14px;">Choose any of the 3 curated balanced-light corporate palettes below. Every surface, heading, button, and anchor automatically adapts.</p>
					<?php
					$presets       = amt_get_color_presets();
					$active_preset = amt_get_option( 'color_preset', 'amber' );
					?>
					<div class="amt-preset-grid">
						<?php foreach ( $presets as $slug => $preset ) : ?>
							<label class="amt-preset-card <?php echo $active_preset === $slug ? 'is-selected' : ''; ?>">
								<input type="radio" name="amt_theme_options[color_preset]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $active_preset, $slug ); ?> />
								<div class="amt-preset-swatches">
									<?php foreach ( $preset['swatches'] as $hex ) : ?>
										<span class="amt-swatch-dot" style="background:<?php echo esc_attr( $hex ); ?>;" title="<?php echo esc_attr( $hex ); ?>"></span>
									<?php endforeach; ?>
								</div>
								<strong><?php echo esc_html( $preset['label'] ); ?></strong>
								<p><?php echo esc_html( $preset['desc'] ); ?></p>
							</label>
						<?php endforeach; ?>
					</div>

					<h3>Optional Custom Accent Override</h3>
					<?php
					amt_settings_toggle_field( 'use_custom_accent', 'Override Preset Accent Color', 'Turn ON only if you want a custom hex accent color instead of the selected preset accent.' );
					amt_settings_field( 'accent_color', 'Custom Accent Hex Color', 'color', 'Used when Override Preset Accent Color is enabled.' );
					?>

					<h3>Brand Identity &amp; Footer Copy</h3>
					<?php
					amt_settings_field( 'company_name', 'Header Brand Title', 'text', 'Shown next to logo if no custom logo image is uploaded in Customize → Site Identity.' );
					amt_settings_field( 'company_sub', 'Header Brand Subtitle' );
					amt_settings_field( 'company_full', 'Full Registered Legal Name' );
					amt_settings_field( 'tagline', 'Company Tagline' );
					amt_settings_field( 'header_cta_text', 'Header CTA Button Label' );
					amt_settings_field( 'footer_tagline', 'Footer Company Summary', 'textarea' );
					amt_settings_field( 'footer_watermark', 'Footer Edge-to-Edge Watermark Text' );
					amt_settings_field( 'copyright_text', 'Footer Copyright Text' );
					?>

				<?php elseif ( 'hero' === $active ) : ?>
					<h2>Homepage Hero Section</h2>
					<?php
					amt_settings_field( 'hero_eyebrow_left', 'Top Left Tag' );
					amt_settings_field( 'hero_eyebrow_right', 'Top Right Tag' );
					amt_settings_field( 'hero_line_1', 'Hero Headline — Line 1' );
					amt_settings_field( 'hero_line_2', 'Hero Headline — Line 2 (Accent)' );
					amt_settings_field( 'hero_subtitle', 'Hero Subtitle', 'textarea' );
					amt_settings_field( 'hero_primary_cta', 'Primary Button Label' );
					amt_settings_field( 'hero_secondary_cta', 'Secondary Button Label (Links to Contact Page)' );
					?>

					<h3>Hero Background Media &amp; Overlay Opacity</h3>
					<?php $hero_bg_type = amt_get_option( 'hero_bg_type', 'image' ); ?>
					<div class="amt-opt-row">
						<label for="amt_opt_hero_bg_type">Background Type</label>
						<div class="amt-opt-control">
							<select id="amt_opt_hero_bg_type" name="amt_theme_options[hero_bg_type]">
								<option value="image" <?php selected( $hero_bg_type, 'image' ); ?>>Static Background Image</option>
								<option value="video" <?php selected( $hero_bg_type, 'video' ); ?>>Media Library Video (MP4 / WebM)</option>
								<option value="youtube" <?php selected( $hero_bg_type, 'youtube' ); ?>>YouTube Video Link</option>
							</select>
							<p class="description">Choose an image, self-hosted MP4/WebM video from your Media Library, or a muted auto-looping YouTube background video.</p>
						</div>
					</div>
					<?php amt_settings_field( 'hero_bg_image', 'Background Image / Video Poster', 'image', 'Used as the background in Image mode, and as instant poster fallback while Video or YouTube loads.' ); ?>
					<div class="amt-hero-bg-field" data-bg-mode="video">
						<?php amt_settings_field( 'hero_bg_video', 'Hero Video (Media Library MP4 / WebM)', 'video', 'Recommended: short 10–25s compressed MP4 (under 10MB) for instant playback.' ); ?>
					</div>
					<div class="amt-hero-bg-field" data-bg-mode="youtube">
						<?php amt_settings_field( 'hero_bg_youtube', 'YouTube Video URL or ID', 'text', 'Paste any YouTube link (e.g. https://www.youtube.com/watch?v=... or https://youtu.be/...) or 11-character video ID. Plays muted & looped automatically.' ); ?>
					</div>
					<?php amt_settings_field( 'hero_overlay_opacity', 'Hero Dark Overlay Opacity', 'range', '0% = completely bright & unobstructed photo/video. 55% = balanced readability (default). 85–95% = deep moody contrast.' ); ?>

				<?php elseif ( 'about' === $active ) : ?>
					<h2>Company Profile &amp; Manifesto</h2>
					<?php
					amt_settings_field( 'about_manifesto_pre', 'Manifesto Part 1' );
					amt_settings_field( 'about_manifesto_hi', 'Manifesto Highlighted Words (Accent)' );
					amt_settings_field( 'about_manifesto_post', 'Manifesto Part 3' );
					amt_settings_field( 'about_image', 'Company Profile Side Photo', 'image' );
					amt_settings_field( 'about_badge_label', 'Photo Badge Label' );
					amt_settings_field( 'about_badge_title', 'Photo Badge Title' );
					amt_settings_field( 'about_lead', 'Lead Paragraph', 'textarea' );
					amt_settings_field( 'about_body', 'Second Paragraph', 'textarea' );
					?>
					<h3>Interactive Sector Tabs (01–04)</h3>
					<?php
					for ( $i = 1; $i <= 4; $i++ ) {
						amt_settings_field( "sector_{$i}_title", "Sector {$i} Tab Title" );
						amt_settings_field( "sector_{$i}_desc", "Sector {$i} Description", 'textarea' );
					}
					?>
					<h3>Animated Stat Counters</h3>
					<?php
					for ( $i = 1; $i <= 4; $i++ ) {
						amt_settings_field( "about_stat_{$i}_val", "Stat {$i} Number" );
						amt_settings_field( "about_stat_{$i}_suffix", "Stat {$i} Suffix" );
						amt_settings_field( "about_stat_{$i}_label", "Stat {$i} Label" );
					}
					?>

				<?php elseif ( 'services' === $active ) : ?>
					<h2>Core Services Section (01–04 Pillars)</h2>
					<?php
					amt_settings_field( 'services_heading', 'Section Heading (use newline for break)', 'textarea' );
					amt_settings_field( 'services_intro', 'Section Intro Paragraph', 'textarea' );
					for ( $i = 1; $i <= 4; $i++ ) {
						echo '<h3>Service Pillar 0' . esc_html( $i ) . '</h3>';
						amt_settings_field( "service_{$i}_title", "Service {$i} Title" );
						amt_settings_field( "service_{$i}_tag", "Stepped Pillar Short Label (e.g. RESIDENTIAL)" );
						amt_settings_field( "service_{$i}_desc", "Service {$i} Description", 'textarea' );
						amt_settings_field( "service_{$i}_chips", "Service {$i} Tags (comma separated)" );
						amt_settings_field( "service_{$i}_image", "Service {$i} Preview Photo", 'image' );
					}
					?>

				<?php elseif ( 'process' === $active ) : ?>
					<h2>Execution Process &amp; H.S.E Policy</h2>
					<?php
					amt_settings_field( 'process_heading', 'Process Section Heading' );
					amt_settings_field( 'process_intro', 'Process Intro', 'textarea' );
					for ( $i = 1; $i <= 4; $i++ ) {
						amt_settings_field( "step_{$i}_title", "Step 0{$i} Title" );
						amt_settings_field( "step_{$i}_desc", "Step 0{$i} Description", 'textarea' );
					}
					?>
					<h3>H.S.E Policy Spotlight</h3>
					<?php
					amt_settings_field( 'hse_heading', 'HSE Panel Heading' );
					amt_settings_field( 'hse_body', 'HSE Policy Commitment Text', 'textarea' );
					amt_settings_field( 'hse_badges', 'HSE Badges (comma separated)' );
					?>

				<?php elseif ( 'contact' === $active ) : ?>
					<h2>Split CTA Banner &amp; Global Office Contact</h2>
					<?php
					amt_settings_field( 'cta_eyebrow', 'CTA Eyebrow Label' );
					amt_settings_field( 'cta_title', 'CTA Headline (use newline for break)', 'textarea' );
					amt_settings_field( 'cta_copy', 'CTA Description', 'textarea' );
					amt_settings_field( 'cta_bg_image', 'CTA Background Image', 'image' );
					amt_settings_field( 'cta_primary_btn', 'CTA Button Label' );
					amt_settings_field( 'cta_desk_eyebrow', 'Right Card Eyebrow' );
					amt_settings_field( 'cta_desk_tags', 'Right Card Tags (comma separated)' );
					?>
					<h3>Headquarters &amp; Contact Details</h3>
					<?php
					amt_settings_field( 'office_title', 'Office Heading' );
					amt_settings_field( 'office_address', 'Full Street Address', 'textarea' );
					amt_settings_field( 'office_phone', 'Telephone Number' );
					amt_settings_field( 'office_email', 'General / Tender Email' );
					amt_settings_field( 'hr_email', 'Careers / HR Email' );
					amt_settings_field( 'linkedin_url', 'LinkedIn Company URL', 'url' );
					amt_settings_field( 'service_regions', 'Service Regions Line' );
					amt_settings_field( 'map_embed_url', 'Google Maps Embed URL (iframe src)', 'url' );
					?>
				<?php endif; ?>

				<?php submit_button( __( 'Save Theme Settings', 'almuqadam-tameerat' ) ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}
