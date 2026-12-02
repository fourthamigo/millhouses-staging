<?php
/**
 * Plugin Name: Millhouses Schema
 * Description: Adds the business (AccountingService), its founder and the training company to Yoast's schema graph, using Yoast's own @id values. Edit the facts in millhouses_schema_facts().
 * Version: 0.1.0
 * Author: Seven Creative
 * Requires PHP: 8.1
 * License: GPL-2.0-or-later
 *
 * @package millhouses-schema
 */

defined( 'ABSPATH' ) || exit;

/**
 * The business facts. Keep these identical to the footer, Contact page and
 * Google Business Profile. Leave a value empty ('' or array()) to omit it.
 */
function millhouses_schema_facts() {
	return array(
		'name'          => 'Millhouses Accountancy',
		'legal_name'    => '', // Registered company name: to confirm with the client.
		'company_no'    => '07870715',
		'vat_id'        => 'GB156854575',
		'founded'       => '2011-12',
		'description'   => 'Accountancy, bookkeeping and Xero training for small and medium-sized businesses, based in Sheffield with meetings in Nottingham and London by appointment.',
		'telephone'     => '+44 114 345 0960',
		'email'         => 'info@millhouses-accountancy.co.uk',
		'logo'          => '/wp-content/uploads/2020/01/ma-logo-v1-233.png',
		'address'       => array(
			'streetAddress'   => 'Millhouses Business Centre, 2-4 Abbeydale Road South',
			'addressLocality' => 'Sheffield',
			'postalCode'      => 'S7 2QN',
			'addressCountry'  => 'GB',
		),
		'meeting_places' => array(
			array(
				'name'    => 'Millhouses Accountancy, Nottingham (by appointment)',
				'url'     => '/nottingham/',
				'address' => array(
					'streetAddress'   => 'The Office, Gothic House, Barker Gate, The Lace Market',
					'addressLocality' => 'Nottingham',
					'postalCode'      => 'NG1 1JU',
					'addressCountry'  => 'GB',
				),
			),
			array(
				'name'    => 'Millhouses Accountancy, London (by appointment)',
				'url'     => '/london/',
				'address' => array(
					'streetAddress'   => 'Level 30, The Leadenhall Building, 122 Leadenhall Street',
					'addressLocality' => 'London',
					'postalCode'      => 'EC3V 1LR',
					'addressCountry'  => 'GB',
				),
			),
		),
		'knows_about'   => array( 'Accountancy', 'Bookkeeping', 'Xero', 'VAT returns', 'Self Assessment', 'Payroll', 'Construction Industry Scheme' ),
		'same_as'       => array(), // Confirmed social and directory profiles only: to confirm with the client.
		'founder'       => array(
			'name'      => 'Jason Scholey',
			'job_title' => 'Director',
			'image'     => '/wp-content/uploads/2020/06/jason-scholey-1.jpg',
			'url'       => '/about-us/',
		),
		'training_company' => array(
			'name' => 'Millhouses Accountancy Training and Development Ltd',
			'url'  => '/training/',
		),
	);
}

/**
 * Absolute URL for a site-relative path.
 */
function millhouses_schema_url( $path ) {
	return str_starts_with( $path, 'http' ) ? $path : home_url( $path );
}

/**
 * PostalAddress node from an address array.
 */
function millhouses_schema_address( array $address ) {
	return array_merge( array( '@type' => 'PostalAddress' ), $address );
}

/**
 * Build the organisation, founder and training-company nodes.
 */
function millhouses_schema_nodes() {
	$f        = millhouses_schema_facts();
	$org_id   = home_url( '/#organization' );
	$logo_id  = home_url( '/#/schema/logo/image/' );
	$jason_id = home_url( '/#/schema/person/jason-scholey' );
	$train_id = home_url( '/#/schema/organization/training' );

	$org = array(
		'@type'       => 'AccountingService',
		'@id'         => $org_id,
		'name'        => $f['name'],
		'url'         => home_url( '/' ),
		'description' => $f['description'],
		'telephone'   => $f['telephone'],
		'email'       => $f['email'],
		'address'     => millhouses_schema_address( $f['address'] ),
		'logo'        => array(
			'@type'      => 'ImageObject',
			'@id'        => $logo_id,
			'url'        => millhouses_schema_url( $f['logo'] ),
			'contentUrl' => millhouses_schema_url( $f['logo'] ),
			'caption'    => $f['name'],
		),
		'image'       => array( '@id' => $logo_id ),
		'foundingDate' => $f['founded'],
		'founder'     => array( '@id' => $jason_id ),
		'knowsAbout'  => $f['knows_about'],
		'subOrganization' => array( '@id' => $train_id ),
	);

	if ( $f['legal_name'] ) {
		$org['legalName'] = $f['legal_name'];
	}
	if ( $f['vat_id'] ) {
		$org['vatID'] = $f['vat_id'];
	}
	if ( $f['company_no'] ) {
		$org['identifier'] = array(
			'@type'      => 'PropertyValue',
			'propertyID' => 'Companies House company number',
			'value'      => $f['company_no'],
		);
	}
	if ( $f['same_as'] ) {
		$org['sameAs'] = array_values( $f['same_as'] );
	}
	if ( $f['meeting_places'] ) {
		$org['location'] = array();
		foreach ( $f['meeting_places'] as $place ) {
			$org['location'][] = array(
				'@type'   => 'Place',
				'name'    => $place['name'],
				'url'     => millhouses_schema_url( $place['url'] ),
				'address' => millhouses_schema_address( $place['address'] ),
			);
		}
	}

	$jason = array(
		'@type'    => 'Person',
		'@id'      => $jason_id,
		'name'     => $f['founder']['name'],
		'jobTitle' => $f['founder']['job_title'],
		'url'      => millhouses_schema_url( $f['founder']['url'] ),
		'image'    => array(
			'@type' => 'ImageObject',
			'url'   => millhouses_schema_url( $f['founder']['image'] ),
		),
		'worksFor' => array( '@id' => $org_id ),
	);

	$training = array(
		'@type'              => 'Organization',
		'@id'                => $train_id,
		'name'               => $f['training_company']['name'],
		'url'                => millhouses_schema_url( $f['training_company']['url'] ),
		'parentOrganization' => array( '@id' => $org_id ),
	);

	return array( $org, $jason, $training );
}

/**
 * Add our nodes to Yoast's graph, replacing any node with the same @id, and
 * link the WebSite and WebPage nodes to the organisation.
 */
function millhouses_schema_graph( $graph ) {
	if ( ! is_array( $graph ) ) {
		return $graph;
	}

	$ours = millhouses_schema_nodes();
	$ids  = wp_list_pluck( $ours, '@id' );
	$org  = array( '@id' => home_url( '/#organization' ) );

	foreach ( $graph as $i => $node ) {
		if ( isset( $node['@id'] ) && in_array( $node['@id'], $ids, true ) ) {
			unset( $graph[ $i ] );
			continue;
		}
		$type = isset( $node['@type'] ) ? (array) $node['@type'] : array();

		if ( in_array( 'WebSite', $type, true ) ) {
			$graph[ $i ]['publisher'] = $org;
		}
		if ( in_array( 'WebPage', $type, true ) && is_front_page() ) {
			$graph[ $i ]['about'] = $org;
		}
		// The homepage breadcrumb should be a single "Home" item, not two.
		if ( in_array( 'BreadcrumbList', $type, true ) && is_front_page() && ! empty( $node['itemListElement'] ) ) {
			$graph[ $i ]['itemListElement'] = array_slice( $node['itemListElement'], 0, 1 );
		}
	}

	return array_merge( array_values( $graph ), $ours );
}
add_filter( 'wpseo_schema_graph', 'millhouses_schema_graph', 20 );
