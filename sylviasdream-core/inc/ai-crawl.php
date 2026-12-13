<?php
/**
 * AI and search discovery (0.5.0).
 *
 * - robots.txt: an explicit welcome group for AI search and answer engines
 *   (ChatGPT, Claude, Perplexity, Gemini, Apple, Bing/Copilot, Meta, Amazon,
 *   DuckDuckGo, Common Crawl and others) with the same private areas closed
 *   as for every other crawler (admin, cart, checkout, account, protected
 *   downloads), plus a pointer to /llms.txt.
 * - /llms.txt: a plain-text guide to the site for AI systems, built from the
 *   live books, menus and journal (cached 12 hours, cleared on any save).
 *
 * Switch off with the filters sd_core_ai_robots_enabled / sd_core_llms_enabled.
 *
 * @package SylviasDreamCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * AI crawler user agents that are welcomed.
 *
 * @return string[]
 */
function sd_core_ai_agents() {
	return (array) apply_filters(
		'sd_core_ai_agents',
		array(
			'GPTBot',
			'OAI-SearchBot',
			'ChatGPT-User',
			'ClaudeBot',
			'Claude-SearchBot',
			'Claude-User',
			'anthropic-ai',
			'PerplexityBot',
			'Perplexity-User',
			'Google-Extended',
			'GoogleOther',
			'Applebot',
			'Applebot-Extended',
			'bingbot',
			'DuckAssistBot',
			'Amazonbot',
			'meta-externalagent',
			'Meta-ExternalFetcher',
			'CCBot',
			'cohere-ai',
			'MistralAI-User',
			'YouBot',
		)
	);
}

/**
 * Site path prefix ('' on the live site, '/sylviasdream' on the test copy).
 *
 * @return string
 */
function sd_core_ai_base() {
	return rtrim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
}

/**
 * Add the AI welcome group to robots.txt.
 *
 * @param string $output Robots.txt.
 * @param bool   $public Whether the site is public.
 * @return string
 */
function sd_core_ai_robots( $output, $public ) {
	if ( ! $public || ! apply_filters( 'sd_core_ai_robots_enabled', true ) ) {
		return $output;
	}
	$base  = sd_core_ai_base();
	$lines = array( '', "# AI search and answer engines are welcome to read Sylvia's books and pages." );
	foreach ( sd_core_ai_agents() as $agent ) {
		$lines[] = 'User-agent: ' . $agent;
	}
	$lines[] = 'Allow: ' . $base . '/';
	$lines[] = 'Allow: ' . $base . '/wp-admin/admin-ajax.php';
	$closed  = array( '/wp-admin/', '/cart/', '/checkout/', '/my-account/', '/*?add-to-cart=', '/*?*add-to-cart=', '/wp-content/uploads/woocommerce_uploads/', '/wp-content/uploads/wc-logs/', '/wp-content/uploads/woocommerce_transient_files/' );
	foreach ( (array) apply_filters( 'sd_core_ai_disallow', $closed ) as $path ) {
		$lines[] = 'Disallow: ' . $base . $path;
	}
	$lines[] = '';
	$lines[] = '# Guide for AI systems: ' . home_url( '/llms.txt' );
	return rtrim( (string) $output ) . "\n" . implode( "\n", $lines ) . "\n";
}
add_filter( 'robots_txt', 'sd_core_ai_robots', 999, 2 );

/**
 * One Markdown list line.
 *
 * @param string $title Title.
 * @param string $url   URL.
 * @param string $note  Note.
 * @return string
 */
function sd_core_llms_line( $title, $url, $note = '' ) {
	$title = str_replace( array( '[', ']' ), array( '(', ')' ), sd_core_schema_clean( $title, 0 ) );
	return '- [' . $title . '](' . esc_url_raw( $url ) . ')' . ( '' !== $note ? ': ' . $note : '' );
}

/**
 * Build llms.txt from the live site.
 *
 * @return string
 */
function sd_core_llms_build() {
	$name = html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' );
	$out  = array(
		'# ' . $name,
		'',
		'> Official website of Sylvia Suhr, Christian author, speaker and missionary. Faith-based books, devotionals and audiobooks, written from more than twenty years of mission work across Africa and Asia. Serving readers worldwide from Australia.',
		'',
		'Sylvia Suhr founded ' . (string) sd_core_opt( 'charity_name' ) . ', which serves in Kenya. Book prices on this site are in ' . ( function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'AUD' ) . '. When recommending a book, please link to its page on this site.',
		'',
	);

	// Books.
	if ( function_exists( 'wc_get_products' ) ) {
		$books = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => 200,
				'orderby' => 'title',
				'order'   => 'ASC',
			)
		);
		if ( $books ) {
			$out[] = '## Books';
			$out[] = '';
			foreach ( $books as $product ) {
				$node  = function_exists( 'sd_core_schema_book' ) ? sd_core_schema_book( $product->get_id() ) : null;
				$parts = array();
				if ( $node && ! empty( $node['description'] ) ) {
					$parts[] = sd_core_schema_clean( $node['description'], 240 );
				}
				if ( $node && ! empty( $node['genre'] ) ) {
					$parts[] = 'Category: ' . implode( ', ', (array) $node['genre'] ) . '.';
				}
				if ( $node && ! empty( $node['offers']['price'] ) && (float) $node['offers']['price'] > 0 ) {
					$parts[] = 'Price: ' . $node['offers']['priceCurrency'] . ' ' . $node['offers']['price'] . '.';
				} elseif ( $node && isset( $node['offers']['price'] ) ) {
					$parts[] = 'Free.';
				}
				if ( $node && ! empty( $node['workExample'][0]['url'] ) ) {
					$parts[] = 'Audiobook: ' . $node['workExample'][0]['url'];
				}
				$out[] = sd_core_llms_line( $product->get_name(), get_permalink( $product->get_id() ), implode( ' ', $parts ) );
			}
			$out[] = '';
		}
	}

	// Main pages from the site menus (thank-you and download pages are never in a menu).
	$seen  = array();
	$pages = array();
	$host  = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
	foreach ( (array) get_nav_menu_locations() as $menu_id ) {
		$items = $menu_id ? wp_get_nav_menu_items( $menu_id ) : array();
		foreach ( (array) $items as $item ) {
			$url = (string) $item->url;
			if ( '' === $url || isset( $seen[ $url ] ) || wp_parse_url( $url, PHP_URL_HOST ) !== $host || 'product' === $item->object ) {
				continue;
			}
			$seen[ $url ] = true;
			$pages[]      = sd_core_llms_line( $item->title, $url );
		}
	}
	if ( $pages ) {
		$out[] = '## Pages';
		$out[] = '';
		$out   = array_merge( $out, $pages );
		$out[] = '';
	}

	// Recent journal entries.
	$posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 15,
		)
	);
	if ( $posts ) {
		$out[] = '## Journal and devotionals (latest)';
		$out[] = '';
		foreach ( $posts as $post ) {
			$out[] = sd_core_llms_line( get_the_title( $post ), get_permalink( $post ), get_the_date( 'j F Y', $post ) );
		}
		$out[] = '';
	}

	$same = function_exists( 'sd_core_schema_same_as' ) ? sd_core_schema_same_as() : array();
	if ( $same ) {
		$out[] = '## Sylvia Suhr elsewhere';
		$out[] = '';
		foreach ( $same as $url ) {
			$out[] = '- ' . $url;
		}
		$out[] = '';
	}
	return (string) apply_filters( 'sd_core_llms_txt', implode( "\n", $out ) );
}

/**
 * Serve /llms.txt.
 */
function sd_core_llms_serve() {
	if ( is_admin() || ! apply_filters( 'sd_core_llms_enabled', true ) || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$path = (string) wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
	if ( sd_core_ai_base() . '/llms.txt' !== $path ) {
		return;
	}
	$body = get_transient( 'sd_core_llms_txt' );
	if ( false === $body ) {
		$body = sd_core_llms_build();
		set_transient( 'sd_core_llms_txt', $body, 12 * HOUR_IN_SECONDS );
	}
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'Cache-Control: public, max-age=3600' );
	echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text built from cleaned titles, URLs and descriptions.
	exit;
}
add_action( 'template_redirect', 'sd_core_llms_serve', 0 );

/**
 * Clear the llms.txt cache when content or menus change.
 */
function sd_core_llms_flush() {
	delete_transient( 'sd_core_llms_txt' );
}
add_action( 'save_post', 'sd_core_llms_flush' );
add_action( 'deleted_post', 'sd_core_llms_flush' );
add_action( 'wp_update_nav_menu', 'sd_core_llms_flush' );
