<?php
/**
 * Native WordPress Meta Boxes for all Al-Muqadam Custom Post Types
 * Zero paid plugins required.
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function amt_register_meta_boxes() {
	add_meta_box( 'amt_project_details', __( 'Project Specifications & Gallery', 'almuqadam-tameerat' ), 'amt_render_project_meta_box', 'amt_project', 'normal', 'high' );
	add_meta_box( 'amt_equipment_details', __( 'Equipment Specifications', 'almuqadam-tameerat' ), 'amt_render_equipment_meta_box', 'amt_equipment', 'normal', 'high' );
	add_meta_box( 'amt_client_details', __( 'Client Details', 'almuqadam-tameerat' ), 'amt_render_client_meta_box', 'amt_client', 'normal', 'high' );
	add_meta_box( 'amt_director_details', __( 'Director Profile Details', 'almuqadam-tameerat' ), 'amt_render_director_meta_box', 'amt_director', 'normal', 'high' );
	add_meta_box( 'amt_career_details', __( 'Job Opening Details', 'almuqadam-tameerat' ), 'amt_render_career_meta_box', 'amt_career', 'normal', 'high' );
	add_meta_box( 'amt_inquiry_details', __( 'Sender & Submission Details', 'almuqadam-tameerat' ), 'amt_render_inquiry_meta_box', 'amt_inquiry', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'amt_register_meta_boxes' );

/**
 * 1. Project Meta Box
 */
function amt_render_project_meta_box( $post ) {
	wp_nonce_field( 'amt_save_meta_box', 'amt_meta_nonce' );
	$location = get_post_meta( $post->ID, '_amt_project_location', true );
	$specs    = get_post_meta( $post->ID, '_amt_project_specs', true );
	$client   = get_post_meta( $post->ID, '_amt_project_client', true );
	$featured = get_post_meta( $post->ID, '_amt_project_featured', true );
	$gallery      = get_post_meta( $post->ID, '_amt_project_gallery', true );
	$before_img   = get_post_meta( $post->ID, '_amt_project_before_img', true );
	$after_img    = get_post_meta( $post->ID, '_amt_project_after_img', true );
	$before_label = get_post_meta( $post->ID, '_amt_project_before_label', true ) ?: 'Before / Site Prep';
	$after_label  = get_post_meta( $post->ID, '_amt_project_after_label', true ) ?: 'After / Completed';
	$ids          = array_filter( array_map( 'absint', explode( ',', (string) $gallery ) ) );
	?>
	<div class="amt-meta-grid">
		<div class="amt-meta-field">
			<label for="amt_project_location">Project Location</label>
			<input type="text" id="amt_project_location" name="amt_project_location" value="<?php echo esc_attr( $location ); ?>" placeholder="e.g. Sector E-9, Islamabad" />
		</div>
		<div class="amt-meta-field">
			<label for="amt_project_client">Client / Authority</label>
			<input type="text" id="amt_project_client" name="amt_project_client" value="<?php echo esc_attr( $client ); ?>" placeholder="e.g. MES / PAFWA / Army Housing" />
		</div>
		<div class="amt-meta-field">
			<label for="amt_project_specs">Spec Tags (comma separated)</label>
			<input type="text" id="amt_project_specs" name="amt_project_specs" value="<?php echo esc_attr( $specs ); ?>" placeholder="e.g. Turnkey Civil, RCC Structure" />
		</div>
		<div class="amt-meta-field amt-meta-checkbox">
			<label>
				<input type="checkbox" name="amt_project_featured" value="1" <?php checked( $featured, '1' ); ?> />
				Feature in Homepage Signature Split Grid
			</label>
		</div>
	</div>

	<div class="amt-meta-field" style="margin-top:16px;padding-top:14px;border-top:1px solid #e5e5e5;">
		<label>Before / After Comparison Slider Photos (Optional — requires Before/After feature ON in AMT Settings)</label>
		<div class="amt-meta-grid" style="margin-top:8px;">
			<div class="amt-meta-field">
				<label for="amt_project_before_img">Before Photo URL</label>
				<div class="amt-image-picker">
					<input type="text" id="amt_project_before_img" name="amt_project_before_img" value="<?php echo esc_url( $before_img ); ?>" class="amt-image-url" />
					<button type="button" class="button amt-upload-image-btn">Select Image</button>
					<?php if ( $before_img ) : ?>
						<img src="<?php echo esc_url( $before_img ); ?>" alt="" class="amt-image-thumb" />
					<?php endif; ?>
				</div>
			</div>
			<div class="amt-meta-field">
				<label for="amt_project_after_img">After Photo URL</label>
				<div class="amt-image-picker">
					<input type="text" id="amt_project_after_img" name="amt_project_after_img" value="<?php echo esc_url( $after_img ); ?>" class="amt-image-url" />
					<button type="button" class="button amt-upload-image-btn">Select Image</button>
					<?php if ( $after_img ) : ?>
						<img src="<?php echo esc_url( $after_img ); ?>" alt="" class="amt-image-thumb" />
					<?php endif; ?>
				</div>
			</div>
			<div class="amt-meta-field">
				<label for="amt_project_before_label">Before Badge Label</label>
				<input type="text" id="amt_project_before_label" name="amt_project_before_label" value="<?php echo esc_attr( $before_label ); ?>" />
			</div>
			<div class="amt-meta-field">
				<label for="amt_project_after_label">After Badge Label</label>
				<input type="text" id="amt_project_after_label" name="amt_project_after_label" value="<?php echo esc_attr( $after_label ); ?>" />
			</div>
		</div>
	</div>

	<div class="amt-meta-field" style="margin-top:16px;padding-top:14px;border-top:1px solid #e5e5e5;">
		<label>Project Photo Gallery (Supports Full-Screen Lightbox)</label>
		<input type="hidden" id="amt_project_gallery" name="amt_project_gallery" value="<?php echo esc_attr( $gallery ); ?>" />
		<div class="amt-gallery-preview" id="amt-gallery-preview">
			<?php foreach ( $ids as $img_id ) : ?>
				<div class="amt-gallery-thumb" data-id="<?php echo esc_attr( $img_id ); ?>">
					<?php echo wp_get_attachment_image( $img_id, 'thumbnail' ); ?>
					<button type="button" class="amt-remove-gallery-img" aria-label="Remove">&times;</button>
				</div>
			<?php endforeach; ?>
		</div>
		<p>
			<button type="button" class="button amt-select-gallery-btn">Select / Add Gallery Images</button>
			<button type="button" class="button amt-clear-gallery-btn">Clear Gallery</button>
		</p>
	</div>
	<?php
}

/**
 * 2. Equipment Meta Box
 */
function amt_render_equipment_meta_box( $post ) {
	wp_nonce_field( 'amt_save_meta_box', 'amt_meta_nonce' );
	$make     = get_post_meta( $post->ID, '_amt_equipment_make', true );
	$capacity = get_post_meta( $post->ID, '_amt_equipment_capacity', true );
	$status   = get_post_meta( $post->ID, '_amt_equipment_status', true ) ?: 'Available';
	?>
	<div class="amt-meta-grid">
		<div class="amt-meta-field">
			<label for="amt_equipment_make">Make / Manufacturer</label>
			<input type="text" id="amt_equipment_make" name="amt_equipment_make" value="<?php echo esc_attr( $make ); ?>" placeholder="e.g. KOMATSU, CATERPILLAR, HITACHI" />
		</div>
		<div class="amt-meta-field">
			<label for="amt_equipment_capacity">Capacity / Spec Notes (Optional)</label>
			<input type="text" id="amt_equipment_capacity" name="amt_equipment_capacity" value="<?php echo esc_attr( $capacity ); ?>" placeholder="e.g. 8 Ton / Heavy Earthmoving" />
		</div>
		<div class="amt-meta-field">
			<label for="amt_equipment_status">Fleet Status</label>
			<select id="amt_equipment_status" name="amt_equipment_status">
				<?php foreach ( array( 'Available', 'On-Site / Deployed', 'Scheduled Maintenance' ) as $opt ) : ?>
					<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $status, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>
	<p class="description" style="margin-top:10px;">Upload a machine photograph via the <strong>Featured Image</strong> box on the right to display it in the Equipment Grid View.</p>
	<?php
}

/**
 * 3. Client Meta Box
 */
function amt_render_client_meta_box( $post ) {
	wp_nonce_field( 'amt_save_meta_box', 'amt_meta_nonce' );
	$sector = get_post_meta( $post->ID, '_amt_client_sector', true );
	?>
	<div class="amt-meta-field">
		<label for="amt_client_sector">Sector / Subtitle (shown below client name in marquee)</label>
		<input type="text" id="amt_client_sector" name="amt_client_sector" value="<?php echo esc_attr( $sector ); ?>" placeholder="e.g. Defense Engineering • MES" />
		<p class="description">Upload the official crest/logo using the <strong>Featured Image</strong> box on the right.</p>
	</div>
	<?php
}

/**
 * 4. Director Meta Box
 */
function amt_render_director_meta_box( $post ) {
	wp_nonce_field( 'amt_save_meta_box', 'amt_meta_nonce' );
	$designation = get_post_meta( $post->ID, '_amt_director_designation', true );
	$badge       = get_post_meta( $post->ID, '_amt_director_badge', true );
	?>
	<div class="amt-meta-grid">
		<div class="amt-meta-field">
			<label for="amt_director_designation">Full Designation</label>
			<input type="text" id="amt_director_designation" name="amt_director_designation" value="<?php echo esc_attr( $designation ); ?>" placeholder="e.g. Chief Executive Officer (CEO)" />
		</div>
		<div class="amt-meta-field">
			<label for="amt_director_badge">Short Role Pill Badge</label>
			<input type="text" id="amt_director_badge" name="amt_director_badge" value="<?php echo esc_attr( $badge ); ?>" placeholder="e.g. CEO or DIRECTOR" />
		</div>
	</div>
	<p class="description">Upload the headshot portrait using the <strong>Featured Image</strong> box on the right (automatically cropped into a circle).</p>
	<?php
}

/**
 * 5. Career Meta Box
 */
function amt_render_career_meta_box( $post ) {
	wp_nonce_field( 'amt_save_meta_box', 'amt_meta_nonce' );
	$dept     = get_post_meta( $post->ID, '_amt_career_dept', true );
	$location = get_post_meta( $post->ID, '_amt_career_location', true );
	$type     = get_post_meta( $post->ID, '_amt_career_type', true );
	$deadline = get_post_meta( $post->ID, '_amt_career_deadline', true );
	?>
	<div class="amt-meta-grid">
		<div class="amt-meta-field">
			<label for="amt_career_dept">Department</label>
			<input type="text" id="amt_career_dept" name="amt_career_dept" value="<?php echo esc_attr( $dept ); ?>" placeholder="e.g. Civil Engineering / Quantity Surveying" />
		</div>
		<div class="amt-meta-field">
			<label for="amt_career_location">Location</label>
			<input type="text" id="amt_career_location" name="amt_career_location" value="<?php echo esc_attr( $location ); ?>" placeholder="e.g. Islamabad / Rawalpindi" />
		</div>
		<div class="amt-meta-field">
			<label for="amt_career_type">Employment Type</label>
			<input type="text" id="amt_career_type" name="amt_career_type" value="<?php echo esc_attr( $type ); ?>" placeholder="e.g. Full-Time / Site Based" />
		</div>
		<div class="amt-meta-field">
			<label for="amt_career_deadline">Application Deadline (YYYY-MM-DD)</label>
			<input type="date" id="amt_career_deadline" name="amt_career_deadline" value="<?php echo esc_attr( $deadline ); ?>" />
		</div>
	</div>
	<?php
}

/**
 * 6. Inquiry Details, Attachment Link & Mini-CRM Lead Status Box
 */
function amt_render_inquiry_meta_box( $post ) {
	wp_nonce_field( 'amt_save_meta_box', 'amt_meta_nonce' );
	$file_url  = get_post_meta( $post->ID, '_amt_inq_file_url', true );
	$file_name = get_post_meta( $post->ID, '_amt_inq_file_name', true );
	$status    = get_post_meta( $post->ID, '_amt_inq_status', true ) ?: 'new';
	$notes     = get_post_meta( $post->ID, '_amt_inq_notes', true );

	$fields = array(
		'Source'   => get_post_meta( $post->ID, '_amt_inq_source', true ),
		'Name'     => get_post_meta( $post->ID, '_amt_inq_name', true ),
		'Phone'    => get_post_meta( $post->ID, '_amt_inq_phone', true ),
		'Email'    => get_post_meta( $post->ID, '_amt_inq_email', true ),
		'Category' => get_post_meta( $post->ID, '_amt_inq_sector', true ),
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $fields as $label => $value ) {
		echo '<tr><th style="width:160px;">' . esc_html( $label ) . '</th><td>' . esc_html( $value ?: '—' ) . '</td></tr>';
	}
	echo '<tr><th>Attachment</th><td>';
	if ( $file_url ) {
		echo '<a href="' . esc_url( $file_url ) . '" target="_blank" rel="noopener noreferrer" class="button button-secondary">Download ' . esc_html( $file_name ?: 'Attachment' ) . ' ↗</a>';
	} else {
		echo '—';
	}
	echo '</td></tr>';
	echo '</tbody></table>';

	if ( amt_is_feature_enabled( 'enable_lead_crm' ) ) :
		$statuses = array(
			'new'           => 'New Lead',
			'contacted'     => 'Contacted',
			'proposal_sent' => 'Proposal / BOQ Sent',
			'won'           => 'Won / Awarded',
			'closed'        => 'Closed / Archived',
		);
		?>
		<div class="amt-meta-grid" style="margin-top:16px;padding-top:14px;border-top:1px solid #e5e5e5;">
			<div class="amt-meta-field">
				<label for="amt_inq_status">Lead Status</label>
				<select id="amt_inq_status" name="amt_inq_status">
					<?php foreach ( $statuses as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $status, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="amt-meta-field">
				<label for="amt_inq_notes">Internal Follow-Up Notes</label>
				<textarea id="amt_inq_notes" name="amt_inq_notes" rows="3" style="width:100%;" placeholder="Add call summary, site visit date, or BOQ reference..."><?php echo esc_textarea( $notes ); ?></textarea>
			</div>
		</div>
		<?php
	endif;
}

/**
 * Save Meta Box Data Securely
 */
function amt_save_meta_boxes( $post_id ) {
	if ( ! isset( $_POST['amt_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amt_meta_nonce'] ) ), 'amt_save_meta_box' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$post_type = get_post_type( $post_id );

	if ( 'amt_project' === $post_type ) {
		update_post_meta( $post_id, '_amt_project_location', isset( $_POST['amt_project_location'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_project_location'] ) ) : '' );
		update_post_meta( $post_id, '_amt_project_client', isset( $_POST['amt_project_client'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_project_client'] ) ) : '' );
		update_post_meta( $post_id, '_amt_project_specs', isset( $_POST['amt_project_specs'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_project_specs'] ) ) : '' );
		update_post_meta( $post_id, '_amt_project_featured', isset( $_POST['amt_project_featured'] ) ? '1' : '0' );
		update_post_meta( $post_id, '_amt_project_gallery', isset( $_POST['amt_project_gallery'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_project_gallery'] ) ) : '' );
		update_post_meta( $post_id, '_amt_project_before_img', isset( $_POST['amt_project_before_img'] ) ? esc_url_raw( wp_unslash( $_POST['amt_project_before_img'] ) ) : '' );
		update_post_meta( $post_id, '_amt_project_after_img', isset( $_POST['amt_project_after_img'] ) ? esc_url_raw( wp_unslash( $_POST['amt_project_after_img'] ) ) : '' );
		update_post_meta( $post_id, '_amt_project_before_label', isset( $_POST['amt_project_before_label'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_project_before_label'] ) ) : '' );
		update_post_meta( $post_id, '_amt_project_after_label', isset( $_POST['amt_project_after_label'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_project_after_label'] ) ) : '' );
	} elseif ( 'amt_equipment' === $post_type ) {
		update_post_meta( $post_id, '_amt_equipment_make', isset( $_POST['amt_equipment_make'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_equipment_make'] ) ) : '' );
		update_post_meta( $post_id, '_amt_equipment_capacity', isset( $_POST['amt_equipment_capacity'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_equipment_capacity'] ) ) : '' );
		update_post_meta( $post_id, '_amt_equipment_status', isset( $_POST['amt_equipment_status'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_equipment_status'] ) ) : 'Available' );
	} elseif ( 'amt_client' === $post_type ) {
		update_post_meta( $post_id, '_amt_client_sector', isset( $_POST['amt_client_sector'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_client_sector'] ) ) : '' );
	} elseif ( 'amt_director' === $post_type ) {
		update_post_meta( $post_id, '_amt_director_designation', isset( $_POST['amt_director_designation'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_director_designation'] ) ) : '' );
		update_post_meta( $post_id, '_amt_director_badge', isset( $_POST['amt_director_badge'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_director_badge'] ) ) : '' );
	} elseif ( 'amt_career' === $post_type ) {
		update_post_meta( $post_id, '_amt_career_dept', isset( $_POST['amt_career_dept'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_career_dept'] ) ) : '' );
		update_post_meta( $post_id, '_amt_career_location', isset( $_POST['amt_career_location'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_career_location'] ) ) : '' );
		update_post_meta( $post_id, '_amt_career_type', isset( $_POST['amt_career_type'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_career_type'] ) ) : '' );
		update_post_meta( $post_id, '_amt_career_deadline', isset( $_POST['amt_career_deadline'] ) ? sanitize_text_field( wp_unslash( $_POST['amt_career_deadline'] ) ) : '' );
	} elseif ( 'amt_inquiry' === $post_type && amt_is_feature_enabled( 'enable_lead_crm' ) ) {
		if ( isset( $_POST['amt_inq_status'] ) ) {
			update_post_meta( $post_id, '_amt_inq_status', sanitize_key( wp_unslash( $_POST['amt_inq_status'] ) ) );
		}
		if ( isset( $_POST['amt_inq_notes'] ) ) {
			update_post_meta( $post_id, '_amt_inq_notes', sanitize_textarea_field( wp_unslash( $_POST['amt_inq_notes'] ) ) );
		}
	}
}
add_action( 'save_post', 'amt_save_meta_boxes' );
