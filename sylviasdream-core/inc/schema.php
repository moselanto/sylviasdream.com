<?php
/**
 * Structured data (0.5.0): one connected graph for Sylvia Suhr (Person),
 * Sylvia's Dream (Organization, publisher), Heaven on Earth Ministries
 * (Organization), every book (Book + Product, with offer, audiobook edition,
 * Amazon listing, genre and audience), a breadcrumb trail on book pages and
 * the book lists on the shop and category pages (ItemList).
 *
 * When Rank Math is active the nodes are merged into Rank Math's own graph
 * (filter rank_math/json_ld), so every page carries ONE consistent graph:
 * Rank Math's Product node is replaced by the Book node, the WordPress user
 * card ("mosemqute") is removed outside author archives, articles are
 * credited to Sylvia, and HTML entities in names are decoded. Without Rank
 * Math the same nodes are printed on their own.
 *
 * Only facts already published on the site are used. Everything is
 * filterable so it can be corrected without template changes.
 *
 * @package SylviasDreamCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plain text for schema: no tags, entities decoded, no non-breaking spaces.
 *
 * @param string $text Text or HTML.
 * @param int    $max  Maximum length in characters (0 = no limit).
 * @return string
 */
function sd_core_schema_clean( $text, $max = 600 ) {
	$text = html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = str_replace( "\xC2\xA0", ' ', $text );
	$text = trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
	if ( $max > 0 && function_exists( 'mb_strlen' ) && mb_strlen( $text ) > $max ) {
		$cut  = mb_substr( $text, 0, $max );
		$pos  = mb_strrpos( $cut, ' ' );
		$text = rtrim( false !== $pos ? mb_substr( $cut, 0, $pos ) : $cut, ' ,.;:' ) . '...';
	}
	return $text;
}

/**
 * Original image address: Jetpack's i0.wp.com copy and its query string removed
 * (0.5.1; Rank Math escapes "&" in URLs to "&amp;", which breaks them in JSON-LD).
 *
 * @param string|false $url Image URL.
 * @return string
 */
function sd_core_schema_image_url( $url ) {
	$url = (string) $url;
	if ( '' === $url ) {
		return '';
	}
	$url = (string) preg_replace( '~^https?://i[0-9]\.wp\.com/~i', 'https://', $url );
	$url = (string) strtok( $url, '?' );
	return esc_url_raw( $url );
}

/**
 * Shared @id values. The publisher id follows Rank Math's when it is merged.
 *
 * @return array<string,string>
 */
function sd_core_schema_ids() {
	$home = home_url( '/' );
	$org  = ! empty( $GLOBALS['sd_core_schema_org_id'] ) ? (string) $GLOBALS['sd_core_schema_org_id'] : $home . '#organization';
	return array(
		'home'    => $home,
		'person'  => $home . '#sylvia',
		'org'     => $org,
		'charity' => $home . '#heaven-on-earth',
		'website' => $home . '#website',
	);
}

/**
 * Sylvia's social and author profiles from the theme's footer settings.
 *
 * @return string[]
 */
function sd_core_schema_same_as() {
	$out = array();
	foreach ( array( 'social_facebook', 'social_instagram', 'social_youtube', 'social_patreon', 'social_amazon', 'social_linktree' ) as $key ) {
		$url = function_exists( 'sdc_get' ) ? (string) sdc_get( $key ) : '';
		if ( 0 === strpos( $url, 'https://' ) || 0 === strpos( $url, 'http://' ) ) {
			$out[] = esc_url_raw( $url );
		}
	}
	return array_values( array_unique( array_filter( (array) apply_filters( 'sd_core_schema_same_as', $out ) ) ) );
}

/**
 * Sylvia Suhr.
 *
 * @return array<string,mixed>
 */
function sd_core_schema_person() {
	$ids  = sd_core_schema_ids();
	$desc = sd_core_schema_clean( get_bloginfo( 'description' ), 300 );
	if ( '' === $desc ) {
		$desc = 'Christian author of faith-based books and devotionals, written from more than twenty years of mission work across Africa and Asia.';
	}
	$node = array(
		'@type'       => 'Person',
		'@id'         => $ids['person'],
		'name'        => 'Sylvia Suhr',
		'url'         => $ids['home'],
		'jobTitle'    => 'Christian author, speaker and missionary',
		'description' => $desc,
		'worksFor'    => array( '@id' => $ids['org'] ),
	);
	$same = sd_core_schema_same_as();
	if ( $same ) {
		$node['sameAs'] = $same;
	}
	return (array) apply_filters( 'sd_core_schema_person', $node );
}

/**
 * Sylvia's Dream (publisher and seller).
 *
 * @return array<string,mixed>
 */
function sd_core_schema_org() {
	$ids  = sd_core_schema_ids();
	$node = array(
		'@type'      => 'Organization',
		'@id'        => $ids['org'],
		'name'       => html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' ),
		'url'        => $ids['home'],
		'founder'    => array( '@id' => $ids['person'] ),
		'areaServed' => 'Worldwide',
		'address'    => array(
			'@type'          => 'PostalAddress',
			'addressCountry' => 'AU',
		),
	);
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	if ( ! $logo && function_exists( 'get_site_icon_url' ) ) {
		$logo = get_site_icon_url( 512 );
	}
	if ( $logo ) {
		$node['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => $logo,
		);
	}
	$same = sd_core_schema_same_as();
	if ( $same ) {
		$node['sameAs'] = $same;
	}
	return (array) apply_filters( 'sd_core_schema_org', $node );
}

/**
 * Heaven on Earth Ministries.
 *
 * @return array<string,mixed>
 */
function sd_core_schema_charity() {
	$ids  = sd_core_schema_ids();
	$name = (string) sd_core_opt( 'charity_name' );
	if ( '' === $name ) {
		return array();
	}
	return (array) apply_filters(
		'sd_core_schema_charity',
		array(
			'@type'      => 'Organization',
			'@id'        => $ids['charity'],
			'name'       => $name,
			'founder'    => array( '@id' => $ids['person'] ),
			'areaServed' => 'Kenya',
		)
	);
}

/**
 * The website (only printed when Rank Math is not active).
 *
 * @return array<string,mixed>
 */
function sd_core_schema_website() {
	$ids = sd_core_schema_ids();
	return array(
		'@type'      => 'WebSite',
		'@id'        => $ids['website'],
		'url'        => $ids['home'],
		'name'       => html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' ),
		'publisher'  => array( '@id' => $ids['org'] ),
		'about'      => array( '@id' => $ids['person'] ),
		'inLanguage' => get_bloginfo( 'language' ),
	);
}

/**
 * Product categories of a book (Uncategorized left out).
 *
 * @param int $product_id Product ID.
 * @return WP_Term[]
 */
function sd_core_schema_book_terms( $product_id ) {
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( ! is_array( $terms ) ) {
		return array();
	}
	return array_values(
		array_filter(
			$terms,
			function ( $t ) {
				return 'uncategorized' !== $t->slug;
			}
		)
	);
}

/**
 * Book + Product node for a WooCommerce product.
 *
 * @param int $product_id Product ID.
 * @return array<string,mixed>|null
 */
function sd_core_schema_book( $product_id ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return null;
	}
	$product = wc_get_product( $product_id );
	if ( ! $product || 'publish' !== $product->get_status() ) {
		return null;
	}
	$ids  = sd_core_schema_ids();
	$url  = get_permalink( $product_id );
	$name = sd_core_schema_clean( $product->get_name(), 0 );

	// Description: the short description unless it is empty or only a subtitle.
	$short = sd_core_schema_clean( $product->get_short_description(), 600 );
	$long  = sd_core_schema_clean( $product->get_description(), 600 );
	$desc  = ( function_exists( 'mb_strlen' ) ? mb_strlen( $short ) : strlen( $short ) ) >= 60 ? $short : ( '' !== $long ? $long : $short );

	$node = array(
		'@type'            => array( 'Book', 'Product' ),
		'@id'              => $url . '#book',
		'name'             => $name,
		'url'              => $url,
		'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
		'author'           => array( '@id' => $ids['person'] ),
		'publisher'        => array( '@id' => $ids['org'] ),
		'brand'            => array(
			'@type' => 'Brand',
			'name'  => 'Sylvia Suhr',
		),
		'inLanguage'       => 'en',
		'isFamilyFriendly' => 'true',
		'productID'        => 'sylviasdream-' . $product_id,
		'sku'              => $product->get_sku() ? $product->get_sku() : 'SD-' . $product_id,
	);
	if ( '' !== $desc ) {
		$node['description'] = $desc;
	}

	// Covers (main image first, then the gallery), full size.
	$images = array();
	foreach ( array_merge( array( (int) $product->get_image_id() ), array_map( 'intval', (array) $product->get_gallery_image_ids() ) ) as $img_id ) {
		$src = $img_id ? sd_core_schema_image_url( wp_get_attachment_image_url( $img_id, 'full' ) ) : '';
		if ( $src ) {
			$images[] = $src;
		}
	}
	if ( $images ) {
		$node['image'] = array_values( array_unique( $images ) );
	}

	// Genre and audience from the categories; ages only when the description states them.
	$genres   = array();
	$children = false;
	foreach ( sd_core_schema_book_terms( $product_id ) as $term ) {
		$genres[] = html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' );
		if ( 'children' === $term->slug ) {
			$children = true;
		}
	}
	if ( $genres ) {
		$node['genre']    = $genres;
		$node['category'] = $genres[0];
	}
	if ( $children ) {
		$audience = array(
			'@type'        => 'PeopleAudience',
			'audienceType' => 'Children',
		);
		if ( preg_match( '/ages?\s+(\d{1,2})\s*(?:-|\x{2013}|\x{2014}|to)\s*(\d{1,2})/iu', $long, $m ) ) {
			$audience['suggestedMinAge'] = (int) $m[1];
			$audience['suggestedMaxAge'] = (int) $m[2];
		}
		$node['audience'] = $audience;
	}
	$tags = get_the_terms( $product_id, 'product_tag' );
	if ( is_array( $tags ) && $tags ) {
		$node['keywords'] = implode( ', ', wp_list_pluck( $tags, 'name' ) );
	}

	// Formats and other places to get the book.
	$buy      = (string) $product->get_meta( '_sdc_buy_link' );
	$external = $product->is_type( 'external' ) ? (string) $product->get_product_url() : '';
	$amazon   = ( $external && preg_match( '~^https?://(www\.)?amazon\.~i', $external ) ) ? $external : '';
	if ( ! $external || ( $amazon && preg_match( '~[-/]ebook[/-]|/kindle~i', $amazon ) ) ) {
		$node['bookFormat'] = 'https://schema.org/EBook';
	}
	if ( $amazon ) {
		$node['sameAs'] = array( $amazon );
	}
	$spotify = (string) $product->get_meta( '_sdc_spotify_audiobook' );
	if ( 0 === strpos( $spotify, 'https://' ) ) {
		$node['workExample'] = array(
			array(
				'@type'      => 'Audiobook',
				'@id'        => $url . '#audiobook',
				'name'       => $name,
				'url'        => $spotify,
				'author'     => array( '@id' => $ids['person'] ),
				'bookFormat' => 'https://schema.org/AudiobookFormat',
				'inLanguage' => 'en',
			),
		);
	}

	// Offer. 0.4.5: no Offer for an ebook the sale guard marks as coming soon (unless it has Sylvia's Stripe link).
	$coming_soon = function_exists( 'sd_core_ebook_coming_soon' ) && sd_core_ebook_coming_soon( $product ) && '' === $buy;
	$price       = (string) $product->get_price();
	if ( ! $coming_soon && '' !== $price ) {
		$offer = array(
			'@type'           => 'Offer',
			'url'             => $external ? $external : $url,
			'price'           => wc_format_decimal( $price, wc_get_price_decimals() ),
			'priceCurrency'   => get_woocommerce_currency(),
			'availability'    => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
			'itemCondition'   => 'https://schema.org/NewCondition',
			'priceValidUntil' => ( (int) gmdate( 'Y' ) + 1 ) . '-12-31',
		);
		if ( ! $external ) {
			$offer['seller']         = array( '@id' => $ids['org'] );
			$offer['eligibleRegion'] = 'Worldwide';
		}
		$node['offers'] = $offer;
		if ( 0.0 === (float) $price ) {
			$node['isAccessibleForFree'] = 'true';
		}
	}
	return (array) apply_filters( 'sd_core_schema_book', $node, $product );
}

/**
 * Home > Books > Category > Book.
 *
 * @param int $product_id Product ID.
 * @return array<string,mixed>
 */
function sd_core_schema_breadcrumb( $product_id ) {
	$ids   = sd_core_schema_ids();
	$url   = get_permalink( $product_id );
	$trail = array( array( 'Home', $ids['home'] ) );
	if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ) {
		$trail[] = array( sd_core_schema_clean( get_the_title( wc_get_page_id( 'shop' ) ), 0 ), wc_get_page_permalink( 'shop' ) );
	}
	$terms = sd_core_schema_book_terms( $product_id );
	if ( $terms ) {
		$link = get_term_link( $terms[0] );
		if ( ! is_wp_error( $link ) ) {
			$trail[] = array( html_entity_decode( $terms[0]->name, ENT_QUOTES, 'UTF-8' ), $link );
		}
	}
	$trail[] = array( sd_core_schema_clean( get_the_title( $product_id ), 0 ), $url );
	$items   = array();
	foreach ( $trail as $i => $step ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $step[0],
			'item'     => $step[1],
		);
	}
	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $url . '#breadcrumb',
		'itemListElement' => $items,
	);
}

/**
 * The books listed on a shop or category page.
 *
 * @return array<string,mixed>|null
 */
function sd_core_schema_itemlist() {
	global $wp_query;
	$posts = ( $wp_query && is_array( $wp_query->posts ) ) ? $wp_query->posts : array();
	$items = array();
	foreach ( $posts as $post ) {
		if ( 'product' !== get_post_type( $post ) ) {
			continue;
		}
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => count( $items ) + 1,
			'url'      => get_permalink( $post ),
			'name'     => sd_core_schema_clean( get_the_title( $post ), 0 ),
		);
	}
	if ( ! $items ) {
		return null;
	}
	$page_url = function_exists( 'is_shop' ) && is_shop() ? wc_get_page_permalink( 'shop' ) : get_term_link( get_queried_object() );
	if ( is_wp_error( $page_url ) || ! $page_url ) {
		$page_url = home_url( add_query_arg( array() ) );
	}
	return array(
		'@type'           => 'ItemList',
		'@id'             => $page_url . '#books',
		'name'            => sd_core_schema_clean( function_exists( 'is_shop' ) && is_shop() ? get_the_title( wc_get_page_id( 'shop' ) ) : single_term_title( '', false ), 0 ),
		'numberOfItems'   => count( $items ),
		'itemListOrder'   => 'https://schema.org/ItemListUnordered',
		'itemListElement' => $items,
	);
}

/**
 * Nodes for the current page, keyed so they can be merged.
 *
 * @return array<string,array<string,mixed>>
 */
function sd_core_schema_nodes() {
	$nodes = array(
		'sdPerson'  => sd_core_schema_person(),
		'sdCharity' => sd_core_schema_charity(),
	);
	if ( function_exists( 'is_product' ) && is_product() ) {
		$id    = get_queried_object_id();
		$book  = sd_core_schema_book( $id );
		if ( $book ) {
			$nodes['sdBook']       = $book;
			$nodes['sdBreadcrumb'] = sd_core_schema_breadcrumb( $id );
		}
	} elseif ( ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) ) {
		$list = sd_core_schema_itemlist();
		if ( $list ) {
			$nodes['sdBooks'] = $list;
		}
	}
	return array_filter( (array) apply_filters( 'sd_core_schema_nodes', $nodes ) );
}

/**
 * Decode HTML entities in every string of a schema array.
 *
 * @param mixed $value Value.
 * @return mixed
 */
function sd_core_schema_decode( $value ) {
	if ( is_array( $value ) ) {
		foreach ( $value as $k => $v ) {
			$value[ $k ] = sd_core_schema_decode( $v );
		}
		return $value;
	}
	return is_string( $value ) ? html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) : $value;
}

/**
 * Merge into Rank Math's graph.
 *
 * @param array<string,mixed> $data   Rank Math entities.
 * @param mixed               $jsonld Rank Math JsonLD object.
 * @return array<string,mixed>
 */
function sd_core_schema_rank_math( $data, $jsonld = null ) {
	if ( is_admin() || ! is_array( $data ) || ! apply_filters( 'sd_core_schema_merge_rank_math', true ) ) {
		return $data;
	}
	unset( $jsonld );

	// Publisher: keep Rank Math's @id and logo, add founder, profiles and area served.
	if ( isset( $data['publisher'] ) && is_array( $data['publisher'] ) && ! empty( $data['publisher']['@id'] ) ) {
		$GLOBALS['sd_core_schema_org_id'] = (string) $data['publisher']['@id'];
		$types                             = isset( $data['publisher']['@type'] ) ? (array) $data['publisher']['@type'] : array();
		if ( in_array( 'Organization', $types, true ) ) {
			$data['publisher'] = array_merge( sd_core_schema_org(), $data['publisher'] );
		}
	}
	$ids        = sd_core_schema_ids();
	$nodes      = sd_core_schema_nodes();
	$is_product = function_exists( 'is_product' ) && is_product();
	$webpage    = null;

	foreach ( $data as $key => $node ) {
		if ( ! is_array( $node ) ) {
			continue;
		}
		$types = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		$id    = isset( $node['@id'] ) ? (string) $node['@id'] : '';
		// The WordPress user card (e.g. "mosemqute") only belongs on author archives.
		if ( in_array( 'Person', $types, true ) && false !== strpos( $id, '/author/' ) && ! is_author() ) {
			unset( $data[ $key ] );
			continue;
		}
		// Rank Math's Product node is replaced by the Book + Product node.
		if ( $is_product && ! empty( $nodes['sdBook'] ) && in_array( 'Product', $types, true ) ) {
			unset( $data[ $key ] );
			continue;
		}
		// The home page is not an article.
		if ( is_front_page() && array_intersect( $types, array( 'Article', 'BlogPosting', 'NewsArticle' ) ) ) {
			unset( $data[ $key ] );
			continue;
		}
		if ( isset( $node['author'] ) ) {
			$data[ $key ]['author'] = array( '@id' => $ids['person'] );
		}
		if ( '' !== $id && '#webpage' === substr( $id, -8 ) ) {
			$webpage = $key;
		}
		if ( in_array( 'BreadcrumbList', $types, true ) ) {
			unset( $nodes['sdBreadcrumb'] );
		}
	}

	if ( null !== $webpage ) {
		if ( ! empty( $nodes['sdBook'] ) ) {
			$data[ $webpage ]['mainEntity'] = array( '@id' => $nodes['sdBook']['@id'] );
			if ( ! empty( $nodes['sdBreadcrumb'] ) ) {
				$data[ $webpage ]['breadcrumb'] = array( '@id' => $nodes['sdBreadcrumb']['@id'] );
			}
		} elseif ( ! empty( $nodes['sdBooks'] ) ) {
			$data[ $webpage ]['mainEntity'] = array( '@id' => $nodes['sdBooks']['@id'] );
		}
		if ( is_front_page() ) {
			$data[ $webpage ]['about'] = array( '@id' => $ids['person'] );
		}
	}
	if ( isset( $data['WebSite'] ) && is_array( $data['WebSite'] ) ) {
		$data['WebSite']['about'] = array( '@id' => $ids['person'] );
	}
	foreach ( $nodes as $key => $node ) {
		$data[ $key ] = $node;
	}
	$GLOBALS['sd_core_schema_merged'] = true;
	return sd_core_schema_decode( $data );
}
add_filter( 'rank_math/json_ld', 'sd_core_schema_rank_math', 99, 2 );

/**
 * Print JSON-LD when Rank Math did not take the nodes.
 */
function sd_core_print_schema() {
	if ( ! empty( $GLOBALS['sd_core_schema_merged'] ) ) {
		return;
	}
	$graph = array_values(
		array_merge(
			array(
				'sdOrg'     => sd_core_schema_org(),
				'sdWebsite' => sd_core_schema_website(),
			),
			sd_core_schema_nodes()
		)
	);
	$graph = (array) apply_filters( 'sd_core_schema_graph', $graph );
	if ( ! $graph ) {
		return;
	}
	// 0.3.0: JSON_HEX_TAG so text such as "</script>" in a title or description
	// can never close the script element (was an editor-to-visitor XSS path).
	$json = wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP );
	if ( $json ) {
		echo "\n" . '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON with < > & hex-escaped.
	}
}
add_action( 'wp_head', 'sd_core_print_schema', 20 );
