<?php
/**
 * Secure Native AJAX Form Handler + File Upload (BOQ / CV) + Inquiries CSV Export
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle AJAX Form Submission (Quote Modal, Contact Us Page, Careers Page)
 */
function amt_handle_ajax_inquiry() {
	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'amt_form_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh and try again.', 'almuqadam-tameerat' ) ), 403 );
	}

	// Honeypot anti-spam check
	$honeypot = isset( $_POST['website_hp'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['website_hp'] ) ) ) : '';
	if ( '' !== $honeypot ) {
		wp_send_json_success( array( 'message' => __( 'Thank you. Your inquiry has been received.', 'almuqadam-tameerat' ) ) );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$sector  = isset( $_POST['sector'] ) ? sanitize_text_field( wp_unslash( $_POST['sector'] ) ) : 'General Inquiry';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$source  = isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : 'Website Form';

	if ( empty( $name ) || empty( $email ) || ! is_email( $email ) || empty( $message ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in your name, a valid email address, and project/message details.', 'almuqadam-tameerat' ) ), 400 );
	}

	// Optional BOQ / Tender / CV File Upload (only processed when feature is enabled)
	$uploaded_url  = '';
	$uploaded_name = '';
	$mail_files    = array();

	if ( amt_is_feature_enabled( 'enable_file_uploads' ) && ! empty( $_FILES['attachment']['name'] ) ) {
		$file = $_FILES['attachment'];

		if ( ! empty( $file['error'] ) && UPLOAD_ERR_OK !== (int) $file['error'] ) {
			wp_send_json_error( array( 'message' => __( 'File upload failed. Please ensure your file is under 5MB.', 'almuqadam-tameerat' ) ), 400 );
		}

		$max_bytes = 5 * 1024 * 1024;
		if ( (int) $file['size'] > $max_bytes ) {
			wp_send_json_error( array( 'message' => __( 'Attachment exceeds the 5MB maximum file size limit.', 'almuqadam-tameerat' ) ), 400 );
		}

		$allowed_mimes = array(
			'pdf'  => 'application/pdf',
			'doc'  => 'application/msword',
			'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'xls'  => 'application/vnd.ms-excel',
			'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
		);

		$check = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], $allowed_mimes );
		if ( empty( $check['ext'] ) || empty( $check['type'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Only PDF, DOC, DOCX, XLS, and XLSX documents are allowed.', 'almuqadam-tameerat' ) ), 400 );
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		$handled = wp_handle_upload(
			$file,
			array(
				'test_form' => false,
				'mimes'     => $allowed_mimes,
			)
		);

		if ( isset( $handled['error'] ) ) {
			wp_send_json_error( array( 'message' => sanitize_text_field( $handled['error'] ) ), 400 );
		}

		$uploaded_url  = esc_url_raw( $handled['url'] );
		$uploaded_name = sanitize_file_name( basename( $handled['file'] ) );
		$mail_files[]  = $handled['file'];
	}

	// 1. Log Lead inside WP Admin ("Inquiries & Leads" CPT)
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'amt_inquiry',
			'post_status'  => 'publish',
			'post_title'   => sprintf( '%s — %s', $name, $sector ),
			'post_content' => $message,
		)
	);

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_amt_inq_name', $name );
		update_post_meta( $post_id, '_amt_inq_phone', $phone );
		update_post_meta( $post_id, '_amt_inq_email', $email );
		update_post_meta( $post_id, '_amt_inq_sector', $sector );
		update_post_meta( $post_id, '_amt_inq_source', $source );
		update_post_meta( $post_id, '_amt_inq_status', 'new' );
		if ( $uploaded_url ) {
			update_post_meta( $post_id, '_amt_inq_file_url', $uploaded_url );
			update_post_meta( $post_id, '_amt_inq_file_name', $uploaded_name );
		}
	}

	// 2. Dispatch Email Notification (with uploaded file attached)
	$is_career = ( false !== stripos( $source, 'career' ) );
	$to_email  = $is_career ? amt_get_option( 'hr_email' ) : amt_get_option( 'office_email' );
	if ( ! is_email( $to_email ) ) {
		$to_email = get_option( 'admin_email' );
	}

	$subject = sprintf( '[%s] %s from %s', amt_get_option( 'company_full' ), $source, $name );
	$body    = "New submission received via Al-Muqadam Tameerat website:\n\n"
		. "Source: {$source}\n"
		. "Name: {$name}\n"
		. "Phone: {$phone}\n"
		. "Email: {$email}\n"
		. "Category / Role: {$sector}\n"
		. ( $uploaded_url ? "Attachment: {$uploaded_url}\n" : '' )
		. "\nMessage:\n{$message}\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	wp_mail( $to_email, $subject, $body, $headers, $mail_files );

	wp_send_json_success(
		array(
			'message' => sprintf(
				/* translators: 1: sender name, 2: phone, 3: email */
				__( 'Thank you, %1$s! Your submission has been logged for our team. For urgent inquiries, call %2$s or email %3$s.', 'almuqadam-tameerat' ),
				$name,
				amt_get_option( 'office_phone' ),
				$to_email
			),
		)
	);
}
add_action( 'wp_ajax_amt_submit_inquiry', 'amt_handle_ajax_inquiry' );
add_action( 'wp_ajax_nopriv_amt_submit_inquiry', 'amt_handle_ajax_inquiry' );

/**
 * Prevent CSV formula injection when exporting user-submitted text.
 */
function amt_csv_safe_cell( $value ) {
	$str = (string) $value;
	if ( '' !== $str && in_array( $str[0], array( '=', '+', '-', '@' ), true ) ) {
		return "'" . $str;
	}
	return $str;
}

/**
 * Export all Inquiries & Leads to CSV (Admin Only, Nonce Protected)
 */
function amt_export_inquiries_csv_handler() {
	if ( ! current_user_can( 'manage_options' ) || ! amt_is_feature_enabled( 'enable_lead_crm' ) ) {
		wp_die( esc_html__( 'Unauthorized or feature disabled.', 'almuqadam-tameerat' ) );
	}
	check_admin_referer( 'amt_export_csv_nonce' );

	$inquiries = get_posts(
		array(
			'post_type'      => 'amt_inquiry',
			'posts_per_page' => -1,
			'post_status'    => 'any',
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$filename = 'almuqadam-inquiries-' . gmdate( 'Y-m-d' ) . '.csv';
	if ( ob_get_length() ) {
		ob_end_clean();
	}
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=' . $filename );

	$out = fopen( 'php://output', 'w' );
	// UTF-8 BOM for clean Excel opening
	fwrite( $out, "\xEF\xBB\xBF" );
	fputcsv( $out, array( 'Date', 'Status', 'Source', 'Name', 'Phone', 'Email', 'Category / Role', 'Attachment URL', 'Internal Notes', 'Message' ) );

	foreach ( $inquiries as $inq ) {
		fputcsv(
			$out,
			array(
				$inq->post_date,
				amt_csv_safe_cell( get_post_meta( $inq->ID, '_amt_inq_status', true ) ?: 'new' ),
				amt_csv_safe_cell( get_post_meta( $inq->ID, '_amt_inq_source', true ) ),
				amt_csv_safe_cell( get_post_meta( $inq->ID, '_amt_inq_name', true ) ),
				amt_csv_safe_cell( get_post_meta( $inq->ID, '_amt_inq_phone', true ) ),
				amt_csv_safe_cell( get_post_meta( $inq->ID, '_amt_inq_email', true ) ),
				amt_csv_safe_cell( get_post_meta( $inq->ID, '_amt_inq_sector', true ) ),
				amt_csv_safe_cell( get_post_meta( $inq->ID, '_amt_inq_file_url', true ) ),
				amt_csv_safe_cell( get_post_meta( $inq->ID, '_amt_inq_notes', true ) ),
				amt_csv_safe_cell( wp_strip_all_tags( $inq->post_content ) ),
			)
		);
	}

	fclose( $out );
	exit;
}
add_action( 'admin_post_amt_export_inquiries_csv', 'amt_export_inquiries_csv_handler' );
