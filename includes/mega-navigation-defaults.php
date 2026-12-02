<?php
/**
 * Default menu labels, groups, and destinations from the TADL website.
 *
 * @package TADL
 */

defined( 'ABSPATH' ) || exit;

/**
 * Provide the library menu structure for the optional mega navigation.
 *
 * @return array The default sections keyed by their permanent IDs.
 */
function tadl_mega_navigation_defaults() {
	return array(
		'borrow'   => array(
			'label'   => __( 'Borrow', 'tadl' ),
			'feature' => array( 'label' => __( 'Get a Card', 'tadl' ), 'url' => 'https://discover.tadl.org/getacard' ),
			'groups'  => array(
				array(
					'title' => __( 'Books & More', 'tadl' ),
					'links' => array(
						array( 'label' => __( 'Catalog Search', 'tadl' ), 'url' => 'https://catalog.tadl.org/' ),
						array( 'label' => __( 'Download & Stream', 'tadl' ), 'url' => 'https://www.tadl.org/download-stream' ),
						array( 'label' => __( 'Books, eBooks, & Audiobooks', 'tadl' ), 'url' => 'https://www.tadl.org/books' ),
						array( 'label' => __( 'Music', 'tadl' ), 'url' => 'https://www.tadl.org/music' ),
						array( 'label' => __( 'Movies & TV', 'tadl' ), 'url' => 'https://www.tadl.org/video' ),
						array( 'label' => __( 'Library of Things', 'tadl' ), 'url' => 'https://www.tadl.org/things' ),
					),
				),
				array(
					'title' => __( 'Borrower Resources', 'tadl' ),
					'links' => array(
						array( 'label' => __( 'Mobile Apps', 'tadl' ), 'url' => 'https://www.tadl.org/apps' ),
						array( 'label' => __( 'Talking Book Library', 'tadl' ), 'url' => 'https://www.tadl.org/borrow/talking-book-library' ),
						array( 'label' => __( 'Suggest an Item', 'tadl' ), 'url' => 'https://www.tadl.org/form/suggest-an-item' ),
						array( 'label' => __( 'Get Custom Reading Recommendations', 'tadl' ), 'url' => 'https://www.tadl.org/form/reading-recommendations' ),
						array( 'label' => __( 'Visitor Assistance', 'tadl' ), 'url' => 'https://www.tadl.org/assistance' ),
						array( 'label' => __( 'Lending Periods & Fines', 'tadl' ), 'url' => 'https://www.tadl.org/lending-periods-and-fines' ),
						array( 'label' => __( 'MeLCat & Interlibrary Loan', 'tadl' ), 'url' => 'https://www.tadl.org/melcat-interlibrary-loan' ),
					),
				),
			),
		),
		'events'   => array(
			'label'   => __( 'Events', 'tadl' ),
			'feature' => array( 'label' => __( 'View All Events', 'tadl' ), 'url' => 'https://www.tadl.org/events' ),
			'groups'  => array(
				array(
					'title' => __( 'By Age', 'tadl' ),
					'links' => array(
						array(
							'label' => __( 'Youth', 'tadl' ),
							'url'   => 'https://www.tadl.org/events/month?age_groups%5B389%5D=389&age_groups%5B47%5D=47&age_groups%5B157%5D=157&age_groups%5B48%5D=48&age_groups%5B102%5D=102',
						),
						array( 'label' => __( 'Teens', 'tadl' ), 'url' => 'https://www.tadl.org/events/month?age_groups%5B102%5D=102&age_groups%5B49%5D=49' ),
						array( 'label' => __( 'Adults', 'tadl' ), 'url' => 'https://www.tadl.org/events/month?age_groups%5B50%5D=50' ),
						array( 'label' => __( 'Seniors', 'tadl' ), 'url' => 'https://www.tadl.org/events/month?age_groups%5B158%5D=158' ),
					),
				),
				array(
					'title' => __( 'Featured Events', 'tadl' ),
					'links' => array(
						array( 'label' => __( 'Storytime', 'tadl' ), 'url' => 'https://www.tadl.org/events/month?program_types%5B103%5D=103' ),
						array( 'label' => __( 'Health & Wellness', 'tadl' ), 'url' => 'https://www.tadl.org/events/month?program_types%5B95%5D=95' ),
						array(
							'label' => __( 'Computers & STEAM', 'tadl' ),
							'url'   => 'https://events.tadl.org/events/month?program_types%5B116%5D=116&program_types%5B104%5D=104',
						),
					),
				),
			),
		),
		'research' => array(
			'label'   => __( 'Research', 'tadl' ),
			'feature' => array( 'label' => __( 'All Digital Resources', 'tadl' ), 'url' => 'https://www.tadl.org/research' ),
			'groups'  => array(
				array(
					'title' => __( 'By Subject', 'tadl' ),
					'links' => array(
						array( 'label' => __( 'Business', 'tadl' ), 'url' => 'https://www.tadl.org/research?title=&field_db_type_target_id%5B247%5D=247' ),
						array( 'label' => __( 'Education', 'tadl' ), 'url' => 'https://www.tadl.org/research?title=&field_db_type_target_id%5B241%5D=241' ),
						array( 'label' => __( 'Genealogy & History', 'tadl' ), 'url' => 'https://www.tadl.org/research?title=&field_db_type_target_id%5B238%5D=238' ),
						array( 'label' => __( 'Job Search', 'tadl' ), 'url' => 'https://www.tadl.org/research?title=&field_db_type_target_id%5B231%5D=231' ),
					),
				),
				array(
					'title' => __( 'Featured', 'tadl' ),
					'links' => array(
						array( 'label' => __( 'Be Info Savvy', 'tadl' ), 'url' => 'https://www.tadl.org/beinfosavvy' ),
						array( 'label' => __( 'Local History', 'tadl' ), 'url' => 'https://localhistory.tadl.org/' ),
						array( 'label' => __( 'Pride', 'tadl' ), 'url' => 'https://www.tadl.org/research/pride' ),
						array( 'label' => __( 'Racial and Social Equity', 'tadl' ), 'url' => 'https://www.tadl.org/research/racial-social-equity' ),
						array( 'label' => __( 'Women’s History', 'tadl' ), 'url' => 'https://www.tadl.org/research/womens-history' ),
					),
				),
			),
		),
		'services' => array(
			'label'   => __( 'Services', 'tadl' ),
			'feature' => array( 'label' => __( 'Meeting Rooms', 'tadl' ), 'url' => 'https://www.tadl.org/reserve-room' ),
			'groups'  => array(
				array(
					'title' => __( 'Services For', 'tadl' ),
					'links' => array(
						array( 'label' => __( 'Youth', 'tadl' ), 'url' => 'https://www.tadl.org/services/youth' ),
						array( 'label' => __( 'Teens', 'tadl' ), 'url' => 'https://www.tadl.org/teen' ),
						array( 'label' => __( 'Students', 'tadl' ), 'url' => 'https://www.tadl.org/homework-help-portal' ),
						array( 'label' => __( 'Adults', 'tadl' ), 'url' => 'https://www.tadl.org/adults' ),
					),
				),
				array(
					'title' => __( 'At the Library', 'tadl' ),
					'links' => array(
						array( 'label' => __( 'Computers & Technology', 'tadl' ), 'url' => 'https://www.tadl.org/services/computers-technology' ),
						array( 'label' => __( 'Curbside Pickup', 'tadl' ), 'url' => 'https://www.tadl.org/services/curbside-service' ),
						array( 'label' => __( 'Meeting Rooms', 'tadl' ), 'url' => 'https://www.tadl.org/reserve-room' ),
					),
				),
				array(
					'title' => __( 'Other Services', 'tadl' ),
					'links' => array(
						array( 'label' => __( '3D Printing', 'tadl' ), 'url' => 'https://www.tadl.org/services/3d-printing' ),
						array( 'label' => __( 'Bookmobile', 'tadl' ), 'url' => 'https://www.tadl.org/services/bookmobile' ),
						array( 'label' => __( 'Community Resources', 'tadl' ), 'url' => 'https://www.tadl.org/community-resources' ),
						array( 'label' => __( 'Seed Library', 'tadl' ), 'url' => 'https://www.tadl.org/seedlibrary' ),
					),
				),
			),
		),
		'about'    => array(
			'label'   => __( 'About', 'tadl' ),
			'feature' => array( 'label' => __( 'Contact Us', 'tadl' ), 'url' => 'https://www.tadl.org/comment' ),
			'groups'  => array(
				array(
					'title' => __( 'The Library', 'tadl' ),
					'links' => array(
						array( 'label' => __( 'Locations & Hours', 'tadl' ), 'url' => 'https://www.tadl.org/about/locations-hours' ),
						array( 'label' => __( 'About the Library', 'tadl' ), 'url' => 'https://www.tadl.org/about/the-library' ),
						array( 'label' => __( 'Strategic Plan', 'tadl' ), 'url' => 'https://www.tadl.org/strategic-plan' ),
						array( 'label' => __( 'Staff', 'tadl' ), 'url' => 'https://www.tadl.org/about/staff' ),
						array( 'label' => __( 'Board of Trustees', 'tadl' ), 'url' => 'https://www.tadl.org/TADLboard' ),
						array( 'label' => __( 'Finance & Reports', 'tadl' ), 'url' => 'https://www.tadl.org/finances' ),
						array( 'label' => __( 'Policies', 'tadl' ), 'url' => 'https://www.tadl.org/policies' ),
						array( 'label' => __( 'Interactive Library Map', 'tadl' ), 'url' => 'https://tadl.stackmap.com/explore/' ),
						array( 'label' => __( 'Live Video Streams', 'tadl' ), 'url' => 'https://www.tadl.org/live' ),
					),
				),
				array(
					'title' => __( 'Get Involved', 'tadl' ),
					'links' => array(
						array( 'label' => __( 'Donate', 'tadl' ), 'url' => 'https://www.tadl.org/about/donate' ),
						array( 'label' => __( 'Friends of TADL', 'tadl' ), 'url' => 'https://www.tadl.org/friends' ),
						array( 'label' => __( 'TADL Merch', 'tadl' ), 'url' => 'https://www.tadl.org/tadl-merch' ),
						array( 'label' => __( 'Job Openings', 'tadl' ), 'url' => 'https://www.tadl.org/jobs' ),
						array( 'label' => __( 'Contact Us', 'tadl' ), 'url' => 'https://www.tadl.org/comment' ),
					),
				),
				array(
					'title' => __( 'News & Notes', 'tadl' ),
					'links' => array(
						array( 'label' => __( 'Newsletters', 'tadl' ), 'url' => 'https://www.tadl.org/posts?field_bl_tags_target_id%5B304%5D=304' ),
						array( 'label' => __( 'Accessibility', 'tadl' ), 'url' => 'https://www.tadl.org/services/accessibility' ),
						array( 'label' => __( 'Library News', 'tadl' ), 'url' => 'https://www.tadl.org/posts?field_bl_type_target_id%5B294%5D=294' ),
						array( 'label' => __( 'Video Gallery', 'tadl' ), 'url' => 'https://www.tadl.org/videos' ),
						array( 'label' => __( 'Library Value Calculator', 'tadl' ), 'url' => 'https://www.tadl.org/new-library-value-calculator' ),
						array( 'label' => __( '2024 Millage Facts', 'tadl' ), 'url' => 'https://www.tadl.org/millage' ),
					),
				),
			),
		),
	);
}
