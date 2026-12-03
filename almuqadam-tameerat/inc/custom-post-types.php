<?php
/**
 * Custom Post Types & Taxonomies
 * Projects, Equipment/Fleet, Clients, Directors, Careers, and Inquiries
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function amt_register_post_types_and_taxonomies() {
	// 1. Projects CPT
	register_post_type(
		'amt_project',
		array(
			'labels'       => array(
				'name'          => __( 'Projects', 'almuqadam-tameerat' ),
				'singular_name' => __( 'Project', 'almuqadam-tameerat' ),
				'add_new_item'  => __( 'Add New Project', 'almuqadam-tameerat' ),
				'edit_item'     => __( 'Edit Project', 'almuqadam-tameerat' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'project' ),
			'menu_icon'    => 'dashicons-building',
			'menu_position'=> 21,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'amt_project_cat',
		'amt_project',
		array(
			'labels'            => array(
				'name'          => __( 'Project Categories', 'almuqadam-tameerat' ),
				'singular_name' => __( 'Project Category', 'almuqadam-tameerat' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'project-category' ),
		)
	);

	// 2. Heavy Equipment / Fleet CPT
	register_post_type(
		'amt_equipment',
		array(
			'labels'       => array(
				'name'          => __( 'Equipment & Fleet', 'almuqadam-tameerat' ),
				'singular_name' => __( 'Equipment Item', 'almuqadam-tameerat' ),
				'add_new_item'  => __( 'Add Equipment Item', 'almuqadam-tameerat' ),
				'edit_item'     => __( 'Edit Equipment Item', 'almuqadam-tameerat' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-hammer',
			'menu_position'=> 22,
			'supports'     => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'amt_equipment_cat',
		'amt_equipment',
		array(
			'labels'            => array(
				'name'          => __( 'Fleet Categories', 'almuqadam-tameerat' ),
				'singular_name' => __( 'Fleet Category', 'almuqadam-tameerat' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
		)
	);

	// 3. Trusted Clients CPT
	register_post_type(
		'amt_client',
		array(
			'labels'       => array(
				'name'          => __( 'Trusted Clients', 'almuqadam-tameerat' ),
				'singular_name' => __( 'Client', 'almuqadam-tameerat' ),
				'add_new_item'  => __( 'Add New Client', 'almuqadam-tameerat' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-awards',
			'menu_position'=> 23,
			'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	// 4. Board of Directors CPT
	register_post_type(
		'amt_director',
		array(
			'labels'       => array(
				'name'          => __( 'Board of Directors', 'almuqadam-tameerat' ),
				'singular_name' => __( 'Director', 'almuqadam-tameerat' ),
				'add_new_item'  => __( 'Add Director', 'almuqadam-tameerat' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-businessman',
			'menu_position'=> 24,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);

	// 5. Careers / Job Openings CPT
	register_post_type(
		'amt_career',
		array(
			'labels'       => array(
				'name'          => __( 'Careers / Jobs', 'almuqadam-tameerat' ),
				'singular_name' => __( 'Job Opening', 'almuqadam-tameerat' ),
				'add_new_item'  => __( 'Add Job Opening', 'almuqadam-tameerat' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'career' ),
			'menu_icon'    => 'dashicons-id-alt',
			'menu_position'=> 25,
			'supports'     => array( 'title', 'editor', 'excerpt', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	// 6. Inquiries CPT (Private Admin Lead Inbox)
	register_post_type(
		'amt_inquiry',
		array(
			'labels'       => array(
				'name'          => __( 'Inquiries & Leads', 'almuqadam-tameerat' ),
				'singular_name' => __( 'Inquiry', 'almuqadam-tameerat' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-email-alt',
			'menu_position'=> 26,
			'supports'     => array( 'title', 'editor' ),
			'capabilities' => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'amt_register_post_types_and_taxonomies' );

/**
 * Flush rewrite rules automatically on theme activation so /project/* URLs work immediately.
 */
function amt_activate_theme_rewrites() {
	amt_register_post_types_and_taxonomies();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'amt_activate_theme_rewrites' );

/**
 * Custom Admin Columns for Projects & Inquiries
 */
function amt_project_admin_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $val ) {
		$new[ $key ] = $val;
		if ( 'title' === $key ) {
			$new['amt_location'] = __( 'Location', 'almuqadam-tameerat' );
			$new['amt_featured'] = __( 'Homepage', 'almuqadam-tameerat' );
		}
	}
	return $new;
}
add_filter( 'manage_amt_project_posts_columns', 'amt_project_admin_columns' );

function amt_project_admin_column_content( $column, $post_id ) {
	if ( 'amt_location' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_amt_project_location', true ) ?: '—' );
	} elseif ( 'amt_featured' === $column ) {
		$featured = get_post_meta( $post_id, '_amt_project_featured', true );
		echo $featured ? '<strong style="color:#ea580c;">Featured</strong>' : 'Archive';
	}
}
add_action( 'manage_amt_project_posts_custom_column', 'amt_project_admin_column_content', 10, 2 );

function amt_equipment_admin_columns( $columns ) {
	return array(
		'cb'                        => $columns['cb'],
		'title'                     => __( 'Machine / Equipment', 'almuqadam-tameerat' ),
		'amt_make'                  => __( 'Make / Brand', 'almuqadam-tameerat' ),
		'taxonomy-amt_equipment_cat'=> __( 'Category', 'almuqadam-tameerat' ),
		'date'                      => $columns['date'],
	);
}
add_filter( 'manage_amt_equipment_posts_columns', 'amt_equipment_admin_columns' );

function amt_equipment_admin_column_content( $column, $post_id ) {
	if ( 'amt_make' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_amt_equipment_make', true ) ?: '—' );
	}
}
add_action( 'manage_amt_equipment_posts_custom_column', 'amt_equipment_admin_column_content', 10, 2 );

function amt_inquiry_admin_columns( $columns ) {
	$cols = array(
		'cb'          => $columns['cb'],
		'title'       => __( 'Subject / Sender', 'almuqadam-tameerat' ),
		'amt_source'  => __( 'Source', 'almuqadam-tameerat' ),
		'amt_contact' => __( 'Phone & Email', 'almuqadam-tameerat' ),
		'amt_file'    => __( 'Attachment', 'almuqadam-tameerat' ),
	);
	if ( amt_is_feature_enabled( 'enable_lead_crm' ) ) {
		$cols['amt_status'] = __( 'Lead Status', 'almuqadam-tameerat' );
	}
	$cols['date'] = __( 'Received', 'almuqadam-tameerat' );
	return $cols;
}
add_filter( 'manage_amt_inquiry_posts_columns', 'amt_inquiry_admin_columns' );

function amt_inquiry_admin_column_content( $column, $post_id ) {
	if ( 'amt_source' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_amt_inq_source', true ) ?: 'Website Form' );
	} elseif ( 'amt_contact' === $column ) {
		$phone = get_post_meta( $post_id, '_amt_inq_phone', true );
		$email = get_post_meta( $post_id, '_amt_inq_email', true );
		echo esc_html( trim( $phone . ' | ' . $email, ' |' ) );
	} elseif ( 'amt_file' === $column ) {
		$url  = get_post_meta( $post_id, '_amt_inq_file_url', true );
		$name = get_post_meta( $post_id, '_amt_inq_file_name', true );
		if ( $url ) {
			echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $name ?: 'Download' ) . ' ↗</a>';
		} else {
			echo '—';
		}
	} elseif ( 'amt_status' === $column ) {
		$status = get_post_meta( $post_id, '_amt_inq_status', true ) ?: 'new';
		$map    = array(
			'new'           => array( 'New', '#ea580c', '#fff7ed' ),
			'contacted'     => array( 'Contacted', '#2563eb', '#eff6ff' ),
			'proposal_sent' => array( 'Proposal Sent', '#7c3aed', '#f5f3ff' ),
			'won'           => array( 'Won', '#15803d', '#f0fdf4' ),
			'closed'        => array( 'Closed', '#52525b', '#f4f4f5' ),
		);
		$badge = isset( $map[ $status ] ) ? $map[ $status ] : $map['new'];
		printf(
			'<span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:600;color:%s;background:%s;border:1px solid %s33;">%s</span>',
			esc_attr( $badge[1] ),
			esc_attr( $badge[2] ),
			esc_attr( $badge[1] ),
			esc_html( $badge[0] )
		);
	}
}
add_action( 'manage_amt_inquiry_posts_custom_column', 'amt_inquiry_admin_column_content', 10, 2 );

/**
 * Add "Export Inquiries to CSV" button in Inquiries list toolbar (when Lead CRM enabled)
 */
function amt_inquiry_export_toolbar_button( $which ) {
	if ( 'top' !== $which || ! amt_is_feature_enabled( 'enable_lead_crm' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'amt_inquiry' !== $screen->post_type ) {
		return;
	}
	$export_url = wp_nonce_url( admin_url( 'admin-post.php?action=amt_export_inquiries_csv' ), 'amt_export_csv_nonce' );
	echo '<div class="alignleft actions"><a href="' . esc_url( $export_url ) . '" class="button button-primary">Export Inquiries to CSV</a></div>';
}
add_action( 'manage_posts_extra_tablenav', 'amt_inquiry_export_toolbar_button' );
