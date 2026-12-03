<?php
/**
 * One-Click Demo Content & Media Seeder
 * Seeds all 13 Projects, 16 Machinery items, 6 Official Clients, 3 Directors,
 * 8 Pages with Templates, Navigation Menus, and Static Front Page setting.
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Canonical 13 Real Client Projects Dataset with exact original client photography.
 */
function amt_get_seed_projects_data() {
	return array(
		array(
			'name'      => 'Construction of PAFWA Skills Development Centre (PSDC) in E-9, Islamabad',
			'old_title' => 'Construction of PAFWA Skills Development Centre (PSDC)',
			'location'  => 'Sector E-9, Islamabad',
			'category'  => 'Buildings',
			'specs'     => 'Turnkey Civil, Institutional',
			'featured'  => true,
			'image'     => 'projects/p01-1.jpg',
			'gallery'   => array( 'projects/p01-1.jpg', 'projects/p01-2.jpg', 'projects/p01-3.jpg', 'projects/p01-4.jpg' ),
			'summary'   => 'Full civil construction, architectural finishing, and MEP integration for the PAFWA Skills Development Centre (PSDC) in Sector E-9, Islamabad.',
		),
		array(
			'name'      => 'Construction of Roads in Residential Colony of Westridge, Rawalpindi',
			'old_title' => 'Construction of Roads in Residential Colony of Westridge',
			'location'  => 'Westridge, Rawalpindi',
			'category'  => 'Roads & Civil',
			'specs'     => 'Premix Surfacing, Heavy Compaction',
			'featured'  => true,
			'image'     => 'projects/p02-1.jpg',
			'gallery'   => array( 'projects/p02-1.jpg', 'projects/p02-2.jpg' ),
			'summary'   => 'Heavy earthwork, sub-base compaction, and machine-laid premix asphalt road network constructed across Westridge Residential Colony, Rawalpindi.',
		),
		array(
			'name'      => 'Laying of Premix Roads in Office Area E-9, Islamabad',
			'old_title' => 'Laying of Premix Roads in Office Area E-9',
			'location'  => 'Sector E-9, Islamabad',
			'category'  => 'Roads & Civil',
			'specs'     => 'Premix Asphalt, Road Marking',
			'featured'  => false,
			'image'     => 'projects/p03-1.jpg',
			'gallery'   => array( 'projects/p03-1.jpg', 'projects/p03-2.jpg', 'projects/p03-3.jpg' ),
			'summary'   => 'Precision machine-laid premix asphalt surfacing and curb work throughout the office zone in Sector E-9, Islamabad.',
		),
		array(
			'name'      => 'Laying of Premix Roads in Residential Area E-9, Islamabad',
			'old_title' => 'Laying of Premix Roads in Residential Area E-9',
			'location'  => 'Sector E-9, Islamabad',
			'category'  => 'Roads & Civil',
			'specs'     => 'Premix Asphalt, Colony Access',
			'featured'  => false,
			'image'     => 'projects/p04-1.jpg',
			'gallery'   => array( 'projects/p04-1.jpg', 'projects/p04-2.jpg', 'projects/p04-3.jpg', 'projects/p04-4.jpg' ),
			'summary'   => 'Complete resurfacing and sub-base strengthening of residential sector roadways in Sector E-9, Islamabad.',
		),
		array(
			'name'      => 'Laying of Premix Roads in Javed Sultan Shaheed Colony, Rawalpindi',
			'old_title' => 'Laying of Premix Roads in Javed Sultan Shaheed Colony',
			'location'  => 'Rawalpindi',
			'category'  => 'Roads & Civil',
			'specs'     => 'Colony Network, Compaction',
			'featured'  => false,
			'image'     => 'projects/p05-1.jpg',
			'gallery'   => array( 'projects/p05-1.jpg', 'projects/p05-2.jpg', 'projects/p05-3.jpg', 'projects/p05-4.jpg' ),
			'summary'   => 'Durable asphalt premix road network engineered for residential traffic in Javed Sultan Shaheed Colony, Rawalpindi.',
		),
		array(
			'name'      => 'Laying of 3KM, 4" GI Pipe Line in Murree',
			'old_title' => 'Laying of 3KM, 4" GI Pipe Line',
			'location'  => 'Murree',
			'category'  => 'Water & Power',
			'specs'     => '3KM GI Line, Mountain Terrain',
			'featured'  => false,
			'image'     => 'projects/p06-1.jpg',
			'gallery'   => array( 'projects/p06-1.jpg', 'projects/p06-2.jpg', 'projects/p06-3.jpg', 'projects/p06-4.jpg' ),
			'summary'   => 'Excavation, trenching, and pressure-tested installation of 3 kilometers of 4-inch galvanized iron water supply pipeline in Murree.',
		),
		array(
			'name'      => 'Laying of 4KM, 8" HDPE Water Supply Pipe in Rawalpindi',
			'old_title' => 'Laying of 4KM, 8" HDPE Water Supply Pipe',
			'location'  => 'Rawalpindi',
			'category'  => 'Water & Power',
			'specs'     => '4KM HDPE Line, Pressure Tested',
			'featured'  => false,
			'image'     => 'projects/p07-1.jpg',
			'gallery'   => array( 'projects/p07-1.jpg', 'projects/p07-2.jpg', 'projects/p07-3.jpg' ),
			'summary'   => '4-kilometer high-density polyethylene (8-inch) municipal water supply main laid and commissioned in Rawalpindi.',
		),
		array(
			'name'      => 'Construction of 100,000 Gallons Water Tank in EME College, Rawalpindi',
			'old_title' => 'Construction of 100,000 Gallons Water Tank',
			'location'  => 'EME College, Rawalpindi',
			'category'  => 'Water & Power',
			'specs'     => '100K Gal Reservoir, Waterproofed RCC',
			'featured'  => true,
			'image'     => 'projects/p08-1.jpg',
			'gallery'   => array( 'projects/p08-1.jpg', 'projects/p08-2.jpg' ),
			'summary'   => 'Engineered 100,000-gallon RCC water storage tank and allied hydraulic connections serving EME College, Rawalpindi.',
		),
		array(
			'name'      => 'Installation of Water Supply Pumps (40HP) at Various Locations in Rawalpindi',
			'old_title' => 'Installation of Water Supply Pumps (40HP) at Various Locations',
			'location'  => 'Rawalpindi',
			'category'  => 'Water & Power',
			'specs'     => '40HP Pumping, Electro-Mechanical',
			'featured'  => false,
			'image'     => 'projects/p09-1.jpg',
			'gallery'   => array( 'projects/p09-1.jpg' ),
			'summary'   => 'Supply, electro-mechanical installation, and commissioning of heavy-duty 40HP water supply pumping units across Rawalpindi.',
		),
		array(
			'name'      => 'Construction of 02 × MOQs at Sialkot',
			'old_title' => 'Construction of 02 × Married Officers Quarters (MOQs)',
			'location'  => 'Sialkot',
			'category'  => 'Buildings',
			'specs'     => 'Defense Housing, Turnkey Finishes',
			'featured'  => false,
			'image'     => 'projects/p10-1.jpg',
			'gallery'   => array( 'projects/p10-1.jpg', 'projects/p10-2.jpg', 'projects/p10-3.jpg' ),
			'summary'   => 'Turnkey residential construction of two Married Officers Quarters (MOQs) delivered to defense housing standards in Sialkot.',
		),
		array(
			'name'      => 'Improvement & Replacement of HT Cable in E-9, Islamabad',
			'old_title' => 'Improvement & Replacement of HT Cable',
			'location'  => 'Sector E-9, Islamabad',
			'category'  => 'Water & Power',
			'specs'     => 'HT Cabling, Electrical Safety',
			'featured'  => false,
			'image'     => 'projects/p11-1.jpg',
			'gallery'   => array( 'projects/p11-1.jpg', 'projects/p11-2.jpg', 'projects/p11-3.jpg' ),
			'summary'   => 'Upgradation, trenching, and safe replacement of High-Tension (HT) underground power distribution cables in Sector E-9, Islamabad.',
		),
		array(
			'name'      => 'Construction of 192 Men Barrack Chaklala Garrison, Rawalpindi',
			'old_title' => 'Construction of 192-Men Barrack',
			'location'  => 'Chaklala Garrison, Rawalpindi',
			'category'  => 'Buildings',
			'specs'     => 'Defense Spec, RCC Structure',
			'featured'  => true,
			'image'     => 'projects/p12-1.jpg',
			'gallery'   => array( 'projects/p12-1.jpg', 'projects/p12-2.jpg' ),
			'summary'   => 'High-capacity reinforced concrete barrack accommodation delivered to defense engineering specifications at Chaklala Garrison, Rawalpindi.',
		),
		array(
			'name'      => 'Construction of Girls Hostel in E-9, Islamabad',
			'old_title' => 'Construction of Girls Hostel',
			'location'  => 'Sector E-9, Islamabad',
			'category'  => 'Buildings',
			'specs'     => 'Institutional, Multi-Story RCC',
			'featured'  => false,
			'image'     => 'projects/p13-1.jpg',
			'gallery'   => array( 'projects/p13-1.jpg', 'projects/p13-2.jpg', 'projects/p13-3.jpg' ),
			'summary'   => 'Modern multi-story residential hostel facility constructed with complete civil, plumbing, and electrical systems in Sector E-9, Islamabad.',
		),
	);
}

/**
 * Canonical 16 Heavy Machinery & Equipment Dataset (exact official client inventory + matched visuals)
 */
function amt_get_seed_equipment_data() {
	return array(
		array( 'name' => 'DOZER D-85', 'make' => 'KOMATSU', 'category' => 'Earthmoving', 'photo' => 'equipment/equip-dozer.jpg' ),
		array( 'name' => 'DOZER D-4', 'make' => 'CATERPILLAR', 'category' => 'Earthmoving', 'photo' => 'equipment/equip-dozer.jpg' ),
		array( 'name' => 'EXCAVATOR EX-200', 'make' => 'HITACHI', 'category' => 'Excavation', 'photo' => 'excavator-site.jpg' ),
		array( 'name' => 'EXCAVATOR EX-100', 'make' => 'DAEWOO', 'category' => 'Excavation', 'photo' => 'excavator-site.jpg' ),
		array( 'name' => 'FRONT END LOADER-996', 'make' => 'CATERPILLAR', 'category' => 'Earthmoving', 'photo' => 'equipment/equip-loader.jpg' ),
		array( 'name' => 'MOTOR GRADER 500', 'make' => 'KOMATSU', 'category' => 'Paving & Compaction', 'photo' => 'equipment/equip-loader.jpg' ),
		array( 'name' => 'ROAD ROLLER 8 TON', 'make' => 'KAWASAKI', 'category' => 'Paving & Compaction', 'photo' => 'equipment/equip-roller.jpg' ),
		array( 'name' => 'SHEEP FOOT ROLLER', 'make' => 'LOCAL WITH TRACTOR', 'category' => 'Paving & Compaction', 'photo' => 'equipment/equip-roller.jpg' ),
		array( 'name' => 'TANDEM ROLLER', 'make' => 'DYNAPAC', 'category' => 'Paving & Compaction', 'photo' => 'equipment/equip-roller.jpg' ),
		array( 'name' => 'CONCRETE MIXER MACHINE', 'make' => 'LOCAL', 'category' => 'Haulage & Concrete', 'photo' => 'tower-crane-site.jpg' ),
		array( 'name' => 'SCRAPER', 'make' => 'LOCAL', 'category' => 'Earthmoving', 'photo' => 'equipment/equip-dozer.jpg' ),
		array( 'name' => 'TRUCK', 'make' => 'LOCAL', 'category' => 'Haulage & Concrete', 'photo' => 'project-infrastructure.jpg' ),
		array( 'name' => 'DUMPERS', 'make' => 'HINO & NISSAN', 'category' => 'Haulage & Concrete', 'photo' => 'project-infrastructure.jpg' ),
		array( 'name' => 'TRACTOR WITH TROLLEY', 'make' => 'BELARUS', 'category' => 'Haulage & Concrete', 'photo' => 'equipment/equip-loader.jpg' ),
		array( 'name' => 'TRACTOR WITH BLADE', 'make' => 'BELARUS', 'category' => 'Earthmoving', 'photo' => 'equipment/equip-dozer.jpg' ),
		array( 'name' => 'SHUTTERING PLATES', 'make' => 'LOCAL', 'category' => 'Haulage & Concrete', 'photo' => 'tower-crane-site.jpg' ),
	);
}

/**
 * Canonical 6 Official Clients Dataset
 */
function amt_get_seed_clients_data() {
	return array(
		array( 'name' => 'Military Engineering Services', 'sector' => 'Defense Engineering • MES', 'logo' => 'clients/mes-logo.png' ),
		array( 'name' => 'Fauji Foundation Rawalpindi', 'sector' => 'Institutional & Welfare', 'logo' => 'clients/ff-logo.png' ),
		array( 'name' => 'Army Housing Directorate', 'sector' => 'Defense Housing • GHQ', 'logo' => 'clients/ahd-logo.png' ),
		array( 'name' => 'Askari Colonies Management', 'sector' => 'Residential Colonies', 'logo' => 'clients/ahs-logo.png' ),
		array( 'name' => 'Mari Petroleum Company Ltd', 'sector' => 'Energy & Corporate • MPCL', 'logo' => 'clients/mpcl-logo.png' ),
		array( 'name' => 'Parliament House Islamabad', 'sector' => 'Federal Legislative • PIPS', 'logo' => 'clients/pips-logo.png' ),
	);
}

/**
 * Canonical 3 Board of Directors Dataset
 */
function amt_get_seed_directors_data() {
	return array(
		array(
			'name'        => 'Lt Col (Retd) Abdul Rehman',
			'designation' => 'Chief Executive Officer (CEO)',
			'badge'       => 'CEO',
			'photo'       => 'directors/abdul-rehman.png',
			'bio'         => 'Leading Al-Muqadam Tameerat (Pvt) Ltd with military discipline, engineering accountability, and decades of infrastructure delivery experience.',
		),
		array(
			'name'        => 'Mrs. Kanwal Rehman',
			'designation' => 'Board of Directors',
			'badge'       => 'DIRECTOR',
			'photo'       => 'directors/kanwal-rehman.png',
			'bio'         => 'Directing corporate governance, strategic growth, and client relations across residential and institutional developments.',
		),
		array(
			'name'        => 'Miss Mishal Khan',
			'designation' => 'Board of Directors',
			'badge'       => 'DIRECTOR',
			'photo'       => 'directors/mishal-khan.png',
			'bio'         => 'Overseeing business operations, vendor coordination, and modern project delivery standards.',
		),
	);
}

/**
 * Helper: Import a bundled theme image into WordPress Media Library (idempotent).
 */
function amt_import_bundled_image( $relative_path ) {
	$source = AMT_THEME_DIR . '/assets/images/' . ltrim( $relative_path, '/' );
	if ( ! file_exists( $source ) ) {
		return 0;
	}

	$filename = basename( $source );
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'posts_per_page' => 1,
			'meta_key'       => '_amt_seed_file',
			'meta_value'     => $relative_path,
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$contents = file_get_contents( $source );
	if ( false === $contents ) {
		return 0;
	}

	$upload = wp_upload_bits( $filename, null, $contents );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$filetype      = wp_check_filetype( $filename, null );
	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => $filetype['type'],
			'post_title'     => sanitize_file_name( pathinfo( $filename, PATHINFO_FILENAME ) ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$upload['file']
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
	wp_update_attachment_metadata( $attachment_id, $metadata );
	update_post_meta( $attachment_id, '_amt_seed_file', $relative_path );

	return (int) $attachment_id;
}

/**
 * Helper: Check if a post with exact title & post_type already exists.
 */
function amt_find_post_by_title( $title, $post_type ) {
	$posts = get_posts(
		array(
			'post_type'      => $post_type,
			'title'          => $title,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return ! empty( $posts ) ? (int) $posts[0] : 0;
}

/**
 * Execute 1-Click Demo Seeder
 */
function amt_run_demo_seeder_action() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized action.', 'almuqadam-tameerat' ) );
	}
	check_admin_referer( 'amt_demo_seeder_nonce', 'amt_seeder_nonce' );

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 );
	}

	// Ensure CPTs & taxonomies are registered
	amt_register_post_types_and_taxonomies();

	// 1. Seed / Update all 13 Real Client Projects with Exact Original Client Photos
	foreach ( amt_get_seed_projects_data() as $idx => $proj ) {
		$pid = amt_find_post_by_title( $proj['name'], 'amt_project' );
		if ( ! $pid && ! empty( $proj['old_title'] ) ) {
			$pid = amt_find_post_by_title( $proj['old_title'], 'amt_project' );
			if ( $pid ) {
				wp_update_post(
					array(
						'ID'         => $pid,
						'post_title' => $proj['name'],
						'menu_order' => $idx + 1,
					)
				);
			}
		}
		if ( ! $pid ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'amt_project',
					'post_status'  => 'publish',
					'post_title'   => $proj['name'],
					'post_excerpt' => $proj['summary'],
					'post_content' => '<p>' . esc_html( $proj['summary'] ) . '</p>',
					'menu_order'   => $idx + 1,
				)
			);
		}
		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, '_amt_project_location', $proj['location'] );
			update_post_meta( $pid, '_amt_project_specs', $proj['specs'] );
			update_post_meta( $pid, '_amt_project_featured', $proj['featured'] ? '1' : '0' );
			wp_set_object_terms( $pid, array( $proj['category'] ), 'amt_project_cat' );

			$thumb_id = amt_import_bundled_image( $proj['image'] );
			if ( $thumb_id ) {
				set_post_thumbnail( $pid, $thumb_id );
			}

			// Import exact original client gallery photos for every project
			$gallery_files = ! empty( $proj['gallery'] ) ? $proj['gallery'] : array( $proj['image'] );
			$gallery_ids   = array();
			foreach ( $gallery_files as $g_file ) {
				$gid = amt_import_bundled_image( $g_file );
				if ( $gid ) {
					$gallery_ids[] = $gid;
				}
			}
			if ( ! empty( $gallery_ids ) ) {
				update_post_meta( $pid, '_amt_project_gallery', implode( ',', array_unique( $gallery_ids ) ) );
			}

			// Pre-populate Before/After slider on Westridge Road project using its 2 real site photos
			if ( 1 === $idx && count( $gallery_ids ) >= 2 ) {
				update_post_meta( $pid, '_amt_project_before_img', wp_get_attachment_url( $gallery_ids[1] ) );
				update_post_meta( $pid, '_amt_project_after_img', wp_get_attachment_url( $gallery_ids[0] ) );
				update_post_meta( $pid, '_amt_project_before_label', 'Site Progress' );
				update_post_meta( $pid, '_amt_project_after_label', 'Completed Premix Road' );
			}
		}
	}

	// 2. Seed 16 Official Equipment Items (with matched theme-colored machinery photos)
	foreach ( amt_get_seed_equipment_data() as $idx => $eq ) {
		$eid = amt_find_post_by_title( $eq['name'], 'amt_equipment' );
		if ( ! $eid ) {
			$eid = wp_insert_post(
				array(
					'post_type'   => 'amt_equipment',
					'post_status' => 'publish',
					'post_title'  => $eq['name'],
					'menu_order'  => $idx + 1,
				)
			);
		}
		if ( $eid && ! is_wp_error( $eid ) ) {
			update_post_meta( $eid, '_amt_equipment_make', $eq['make'] );
			update_post_meta( $eid, '_amt_equipment_status', 'Available' );
			wp_set_object_terms( $eid, array( $eq['category'] ), 'amt_equipment_cat' );
			$eq_img_file = ! empty( $eq['photo'] ) ? $eq['photo'] : 'equipment/equip-dozer.jpg';
			$eq_img_id   = amt_import_bundled_image( $eq_img_file );
			if ( $eq_img_id ) {
				set_post_thumbnail( $eid, $eq_img_id );
			}
		}
	}

	// 3. Seed 6 Trusted Clients
	foreach ( amt_get_seed_clients_data() as $idx => $client ) {
		$cid = amt_find_post_by_title( $client['name'], 'amt_client' );
		if ( ! $cid ) {
			$cid = wp_insert_post(
				array(
					'post_type'   => 'amt_client',
					'post_status' => 'publish',
					'post_title'  => $client['name'],
					'menu_order'  => $idx + 1,
				)
			);
		}
		if ( $cid && ! is_wp_error( $cid ) ) {
			update_post_meta( $cid, '_amt_client_sector', $client['sector'] );
			$logo_id = amt_import_bundled_image( $client['logo'] );
			if ( $logo_id ) {
				set_post_thumbnail( $cid, $logo_id );
			}
		}
	}

	// 4. Seed 3 Board of Directors
	foreach ( amt_get_seed_directors_data() as $idx => $dir ) {
		$did = amt_find_post_by_title( $dir['name'], 'amt_director' );
		if ( ! $did ) {
			$did = wp_insert_post(
				array(
					'post_type'    => 'amt_director',
					'post_status'  => 'publish',
					'post_title'   => $dir['name'],
					'post_content' => '<p>' . esc_html( $dir['bio'] ) . '</p>',
					'menu_order'   => $idx + 1,
				)
			);
		}
		if ( $did && ! is_wp_error( $did ) ) {
			update_post_meta( $did, '_amt_director_designation', $dir['designation'] );
			update_post_meta( $did, '_amt_director_badge', $dir['badge'] );
			$photo_id = amt_import_bundled_image( $dir['photo'] );
			if ( $photo_id ) {
				set_post_thumbnail( $did, $photo_id );
			}
		}
	}

	// 5. Create Core Pages & Assign Custom Templates
	$pages = array(
		'home'           => array( 'title' => 'Home', 'template' => '' ),
		'about-us'       => array( 'title' => 'About Us', 'template' => 'page-templates/template-about.php' ),
		'services'       => array( 'title' => 'Services', 'template' => 'page-templates/template-services.php' ),
		'projects'       => array( 'title' => 'Projects', 'template' => 'page-templates/template-projects.php' ),
		'equipments'     => array( 'title' => 'Equipments', 'template' => 'page-templates/template-equipments.php' ),
		'careers'        => array( 'title' => 'Careers', 'template' => 'page-templates/template-careers.php' ),
		'contact-us'     => array( 'title' => 'Contact Us', 'template' => 'page-templates/template-contact.php' ),
		'privacy-policy' => array( 'title' => 'Privacy Policy', 'template' => 'page-templates/template-privacy.php' ),
	);

	$page_ids = array();
	foreach ( $pages as $slug => $cfg ) {
		$existing_page = get_page_by_path( $slug );
		if ( $existing_page ) {
			$page_id = $existing_page->ID;
		} else {
			$page_id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_name'   => $slug,
					'post_title'  => $cfg['title'],
				)
			);
		}
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			if ( ! empty( $cfg['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $cfg['template'] );
			}
			$page_ids[ $slug ] = $page_id;
		}
	}

	// Set Static Front Page
	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}

	// 6. Create Primary & Footer Navigation Menus
	$menu_name = 'AMT Primary Menu';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	$menu_id   = $menu_obj ? $menu_obj->term_id : wp_create_nav_menu( $menu_name );

	if ( $menu_id && ! is_wp_error( $menu_id ) ) {
		$existing_items = wp_get_nav_menu_items( $menu_id );
		if ( empty( $existing_items ) ) {
			$nav_order = array( 'about-us', 'services', 'projects', 'equipments', 'careers', 'contact-us' );
			foreach ( $nav_order as $slug ) {
				if ( ! empty( $page_ids[ $slug ] ) ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-object-id' => $page_ids[ $slug ],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						)
					);
				}
			}
		}

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	flush_rewrite_rules();

	wp_safe_redirect( admin_url( 'admin.php?page=amt-settings&tab=setup&amt_seeded=1' ) );
	exit;
}
add_action( 'admin_post_amt_run_demo_seeder', 'amt_run_demo_seeder_action' );
