<?php
defined( 'ABSPATH' ) || exit;

	/* ****************** */
	function cbo_schema_address( $value ) {
		$value   = trim( (string) $value );
		$address = array( '@type' => 'PostalAddress' );

		if ( preg_match( '/^(?:(.*?)[,\s]+)?(\d{5})\s+(.+)$/u', $value, $m ) ) {
			$address += array_filter( array(
				'streetAddress'   => trim( $m[1] ),
				'postalCode'      => $m[2],
				'addressLocality' => trim( $m[3] ),
			) );
		} elseif ( $value ) {
			$address['addressLocality'] = $value;
		}
		$address['addressCountry'] = 'FR';

		return $address;
	}

	function cbo_schema_phone( $value ) {
		$digits = preg_replace( '/\D/', '', (string) $value );
		return strlen( $digits ) === 10 && $digits[0] === '0' ? '+33' . substr( $digits, 1 ) : trim( (string) $value );
	}

	/* ****************** */
	/* Offre d'emploi : JobPosting (Google for Jobs), rattaché à l'Organization de Yoast. */
	function cbo_schema_offre( $graph, $context ) {
		if ( ! is_singular( 'offre' ) ) return $graph;

		$id       = get_queried_object_id();
		$contract = (string) get_field( 'offre_contract', $id );
		$place    = get_field( 'offre_place', $id );
		$types    = array(
			'cdi'        => 'FULL_TIME',
			'cdd'        => 'TEMPORARY',
			'intérim'    => 'TEMPORARY',
			'stage'      => 'INTERN',
			'alternance' => 'INTERN',
			'freelance'  => 'CONTRACTOR',
			'partiel'    => 'PART_TIME',
		);

		$employment = '';
		foreach ( $types as $needle => $type ) {
			if ( mb_stripos( $contract, $needle ) !== false ) { $employment = $type; break; }
		}

		$content = apply_filters( 'the_content', get_post_field( 'post_content', $id ) );

		$graph[] = array_filter( array(
			'@type'              => 'JobPosting',
			'@id'                => get_permalink( $id ) . '#jobposting',
			'title'              => get_the_title( $id ),
			'description'        => wp_kses_post( $content ?: get_field( 'offre_text', $id ) ),
			'datePosted'         => get_the_date( 'c', $id ),
			'employmentType'     => $employment,
			'url'                => get_permalink( $id ),
			'hiringOrganization' => array( '@id' => $context->site_url . '#organization' ),
			'jobLocation'        => $place ? array(
				'@type'   => 'Place',
				'address' => cbo_schema_address( $place ),
			) : null,
		) );

		return $graph;
	}
	add_filter( 'wpseo_schema_graph', 'cbo_schema_offre', 20, 2 );


	/* ****************** */
	/* Microdonnées de la page contact */
	function cbo_schema_agency_data( $post_id ) {
		if ( ! function_exists( 'acf_setup_meta' ) ) return null;

		foreach ( parse_blocks( get_post_field( 'post_content', $post_id ) ) as $block ) {
			if ( $block['blockName'] !== 'acf/adress' || empty( $block['attrs']['data'] ) ) continue;

			$block_id = $block['attrs']['id'] ?? 'cbo-schema-adress';
			acf_setup_meta( $block['attrs']['data'], $block_id, true );
			$data = array(
				'rows'    => (array) get_field( 'contact_agency_rows' ),
				'picture' => get_field( 'contact_agency_picture' ),
				'buttons' => array_filter( array( get_field( 'contact_agency_button' ), get_field( 'contact_agency_button2' ) ) ),
			);
			acf_reset_meta( $block_id );

			return $data;
		}

		return null;
	}

	function cbo_schema_days( $label ) {
		$days = array( 'lundi' => 'Monday', 'mardi' => 'Tuesday', 'mercredi' => 'Wednesday', 'jeudi' => 'Thursday', 'vendredi' => 'Friday', 'samedi' => 'Saturday', 'dimanche' => 'Sunday' );
		$keys = array_keys( $days );

		preg_match_all( '/' . implode( '|', $keys ) . '/u', mb_strtolower( $label ), $found );
		$found = $found[0];
		if ( ! $found ) return array();

		if ( count( $found ) === 2 && preg_match( '/[–—-]|\bau\b/u', $label ) ) {
			$found = array_slice( $keys, array_search( $found[0], $keys ), array_search( $found[1], $keys ) - array_search( $found[0], $keys ) + 1 );
		}

		return array_map( function( $day ) use ( $days ) { return $days[ $day ]; }, $found );
	}

	function cbo_schema_hours( $value ) {
		preg_match_all( '/(\d{1,2})\s*h\s*(\d{2})?\s*[–—-]\s*(\d{1,2})\s*h\s*(\d{2})?/u', $value, $matches, PREG_SET_ORDER );

		return array_map( function( $m ) {
			return array(
				sprintf( '%02d:%02d', $m[1], $m[2] ?? 0 ),
				sprintf( '%02d:%02d', $m[3], $m[4] ?? 0 ),
			);
		}, $matches );
	}

	function cbo_schema_agency( $graph, $context ) {
		if ( ! is_singular() && ! is_front_page() ) return $graph;

		/* Sur la home, l'agence est reprise du bloc « Adresse » de la page Contact (SEO local) */
		$contact = is_front_page() ? get_page_by_path( 'contact' ) : null;
		$id      = $contact ? $contact->ID : get_queried_object_id();
		$data    = cbo_schema_agency_data( $id );
		if ( ! $data ) return $graph;

		$agency = array(
			'@type'              => 'RealEstateAgent',
			'@id'                => $context->site_url . '#agency',
			'name'               => get_bloginfo( 'name' ),
			'url'                => $context->site_url,
			'parentOrganization' => array( '@id' => $context->site_url . '#organization' ),
		);
		$hours = array();

		foreach ( $data['rows'] as $row ) {
			$label = trim( (string) ( $row['label'] ?? '' ) );
			$value = trim( (string) ( $row['value'] ?? '' ) );
			if ( ! $label || ! $value ) continue;

			$key = mb_strtolower( $label );

			if ( strpos( $key, 'adresse' ) !== false ) {
				$agency['address'] = cbo_schema_address( $value );
			} elseif ( preg_match( '/t[ée]l/u', $key ) ) {
				$agency['telephone'] = cbo_schema_phone( $value );
			} elseif ( strpos( $key, 'mail' ) !== false && is_email( $value ) ) {
				$agency['email'] = $value;
			} elseif ( $days = cbo_schema_days( $label ) ) {
				foreach ( cbo_schema_hours( $value ) as $slot ) {
					$hours[] = array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $days, 'opens' => $slot[0], 'closes' => $slot[1] );
				}
			}
		}

		if ( $hours ) $agency['openingHoursSpecification'] = $hours;

		/* E-mail du bouton « mailto: » si aucune ligne ne le donne */
		foreach ( $data['buttons'] as $button ) {
			$url = (string) ( $button['url'] ?? '' );
			if ( empty( $agency['email'] ) && stripos( $url, 'mailto:' ) === 0 && is_email( $mail = substr( strtok( $url, '?' ), 7 ) ) ) {
				$agency['email'] = $mail;
			}
			if ( preg_match( '#google\.[a-z.]+/maps|maps\.app\.goo\.gl|goo\.gl/maps#', $url ) ) {
				$agency['hasMap'] = $url;
				if ( preg_match( '/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $url, $m ) || preg_match( '/@(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $m ) ) {
					$agency['geo'] = array( '@type' => 'GeoCoordinates', 'latitude' => (float) $m[1], 'longitude' => (float) $m[2] );
				}
			}
		}

		if ( ! empty( $data['picture']['url'] ) ) $agency['image'] = $data['picture']['url'];

		if ( empty( $agency['address'] ) ) return $graph;

		$graph[] = $agency;

		foreach ( $graph as &$node ) {
			$types = (array) ( $node['@type'] ?? array() );
			if ( in_array( 'WebPage', $types, true ) && ( $node['@id'] ?? '' ) === get_permalink( $id ) ) {
				$node['about'] = array( '@id' => $agency['@id'] );
			}
		}
		unset( $node );

		return $graph;
	}
	add_filter( 'wpseo_schema_graph', 'cbo_schema_agency', 20, 2 );

	/* ****************** */
	/* Organisation (toutes les pages) : date de création, description, et adresse + téléphone repris du bloc « Adresse » de la page Contact */
	function cbo_schema_organization( $data, $context ) {
		$data['foundingDate'] = '1950';
		$data['description']  = 'Administrateur de biens indépendant à Lyon depuis 1950 : syndic de copropriété et gestion locative.';
		$data['areaServed']   = array( '@type' => 'City', 'name' => 'Lyon' );

		$contact = get_page_by_path( 'contact' );
		$agency  = $contact ? cbo_schema_agency_data( $contact->ID ) : null;

		foreach ( (array) ( $agency['rows'] ?? array() ) as $row ) {
			$key   = mb_strtolower( trim( (string) ( $row['label'] ?? '' ) ) );
			$value = trim( (string) ( $row['value'] ?? '' ) );
			if ( ! $value ) continue;

			if ( strpos( $key, 'adresse' ) !== false && empty( $data['address'] ) ) {
				$data['address'] = cbo_schema_address( $value );
			} elseif ( preg_match( '/t[ée]l/u', $key ) && empty( $data['telephone'] ) ) {
				$data['telephone'] = cbo_schema_phone( $value );
			}
		}

		return $data;
	}
	add_filter( 'wpseo_schema_organization', 'cbo_schema_organization', 10, 2 );

	/* Page « À propos » (type choisi dans l'onglet Schéma de Yoast) : elle parle de l'organisation */
	function cbo_schema_aboutpage( $data, $context ) {
		if ( in_array( 'AboutPage', (array) ( $data['@type'] ?? array() ), true ) && empty( $data['about'] ) ) {
			$data['about'] = array( '@id' => $context->site_url . '#organization' );
		}
		return $data;
	}
	add_filter( 'wpseo_schema_webpage', 'cbo_schema_aboutpage', 10, 2 );

	/* ****************** */
	/* Page avec un bloc FAQ : la page devient aussi une FAQPage, avec ses questions / réponses visibles.
	   Mêmes questions que l'affichage : toutes (FAQ par catégorie) ou la sélection du bloc (Questions fréquentes). */
	function cbo_schema_faq_items( $post_id ) {
		if ( ! function_exists( 'cbo_faq_items' ) || ! function_exists( 'acf_setup_meta' ) ) return array();

		$items = array();
		foreach ( parse_blocks( get_post_field( 'post_content', $post_id ) ) as $block ) {
			if ( $block['blockName'] === 'acf/faqlist' ) {
				foreach ( cbo_faq_by_category() as $group ) {
					$items = array_merge( $items, $group['items'] );
				}
			} elseif ( $block['blockName'] === 'acf/faqselection' ) {
				$block_id = $block['attrs']['id'] ?? 'cbo-schema-faqselection';
				acf_setup_meta( $block['attrs']['data'] ?? array(), $block_id, true );
				$items = array_merge( $items, cbo_faq_selection( get_field( 'faqselection_mode' ), get_field( 'faqselection_items' ), 5 ) );
				acf_reset_meta( $block_id );
			}
		}

		// Une question présente dans deux blocs n'est déclarée qu'une fois
		$unique = array();
		foreach ( $items as $item ) $unique[ $item['id'] ] = $item;
		return array_values( $unique );
	}

	function cbo_schema_faqpage( $data, $context ) {
		if ( ! is_singular() ) return $data;

		$items = cbo_schema_faq_items( get_queried_object_id() );
		if ( ! $items ) return $data;

		$types = (array) ( $data['@type'] ?? 'WebPage' );
		if ( ! in_array( 'FAQPage', $types, true ) ) $types[] = 'FAQPage';
		$data['@type'] = $types;

		$data['mainEntity'] = array_map( function( $item ) {
			return array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $item['question'] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => trim( wp_kses( $item['answer'], array( 'p' => array(), 'br' => array(), 'strong' => array(), 'b' => array(), 'em' => array(), 'i' => array(), 'ul' => array(), 'ol' => array(), 'li' => array(), 'a' => array( 'href' => array() ) ) ) ),
				),
			);
		}, $items );

		return $data;
	}
	add_filter( 'wpseo_schema_webpage', 'cbo_schema_faqpage', 10, 2 );

?>
