<?php
/**
 * Plugin Name: Millhouses Crawlers
 * Description: Welcomes search engines and AI assistants: adds AI crawler rules and content signals to robots.txt, and serves /llms.txt. Both switch on only when the site is public (Settings > Reading, "Discourage search engines" unticked), so staging stays hidden.
 * Version:     1.0.1
 * Author:      Seven Creative
 * License:     GPL-2.0-or-later
 *
 * Leave Yoast's own llms.txt feature switched off: this plugin serves /llms.txt instead.
 */

defined( 'ABSPATH' ) || exit;

/**
 * True when the site is set to public. On staging ("Discourage search engines" ticked)
 * nothing in this plugin runs, and WordPress keeps serving "Disallow: /".
 */
function millhouses_crawlers_site_is_public() {
	return '1' === (string) get_option( 'blog_public' );
}

/**
 * robots.txt additions.
 *
 * A crawler that finds a group naming it ignores the "User-agent: *" group, so the
 * AI group repeats the admin rules. Content-Signal says how the content may be used:
 * search = search results, ai-input = quoted in AI answers, ai-train = model training.
 */
add_filter(
	'robots_txt',
	function ( $output, $public ) {
		if ( ! $public || ! millhouses_crawlers_site_is_public() ) {
			return $output;
		}

		$ai_agents = array(
			'GPTBot',             // OpenAI
			'OAI-SearchBot',      // ChatGPT search
			'ChatGPT-User',       // ChatGPT fetching a page for a user
			'ClaudeBot',          // Anthropic
			'Claude-SearchBot',   // Claude search
			'Claude-User',        // Claude fetching a page for a user
			'PerplexityBot',      // Perplexity
			'Perplexity-User',
			'Google-Extended',    // Gemini and Google AI products
			'Applebot-Extended',  // Apple Intelligence
			'Amazonbot',          // Alexa and Amazon
			'meta-externalagent', // Meta AI
			'CCBot',              // Common Crawl (feeds many AI models)
			'DuckAssistBot',      // DuckDuckGo AI answers
			'MistralAI-User',     // Mistral Le Chat
		);

		$lines   = array( '', '# Search engines and AI assistants are welcome to read and cite this site.' );
		$lines[] = 'User-agent: *';
		$lines[] = 'Content-Signal: search=yes, ai-input=yes, ai-train=yes';
		$lines[] = '';
		foreach ( $ai_agents as $agent ) {
			$lines[] = 'User-agent: ' . $agent;
		}
		$lines[] = 'Content-Signal: search=yes, ai-input=yes, ai-train=yes';
		$lines[] = 'Allow: /';
		$lines[] = 'Disallow: /wp-admin/';
		$lines[] = 'Allow: /wp-admin/admin-ajax.php';
		$lines[] = '';
		$lines[] = '# A plain-text guide to this site for AI assistants:';
		$lines[] = '# ' . home_url( '/llms.txt' );

		return rtrim( $output ) . "\n" . implode( "\n", $lines ) . "\n";
	},
	99,
	2
);

/**
 * /llms.txt: a short plain-text guide to the site for AI assistants (llmstxt.org format).
 */
add_action(
	'parse_request',
	function () {
		if ( ! millhouses_crawlers_site_is_public() ) {
			return;
		}
		$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
		if ( '/llms.txt' !== $path ) {
			return;
		}

		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'Cache-Control: public, max-age=86400' );
		echo millhouses_crawlers_llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput -- plain text
		exit;
	},
	0
);

/**
 * The llms.txt body. Links use home_url(), so they follow the site's own address.
 * Keep this in step with the site: services, offices and contact details.
 */
function millhouses_crawlers_llms_txt() {
	$u = function ( $path ) {
		return home_url( $path );
	};

	return <<<TXT
# Millhouses Accountancy

> Millhouses Accountancy is a Sheffield accountancy practice providing accountancy, bookkeeping and Xero training for small businesses. The firm also has offices in Nottingham and London, where meetings are by appointment. The team are Xero specialists and also work in clients' own software, such as Sage.

Our Sheffield team handles every enquiry and replies within one business day.

- Phone: 0114 345 0960
- Email: info@millhouses-accountancy.co.uk
- Sheffield office: Millhouses Business Centre, 2–4 Abbeydale Road South, Sheffield S7 2QN
- Nottingham and London: meetings by appointment, arranged through the Sheffield team

## Accountancy services

- [Accountancy]({$u('/accountancy/')}): overview of all accountancy services
- [Year-end accounts]({$u('/accountancy/year-end-accounts/')})
- [Self Assessment tax returns]({$u('/accountancy/self-assessment-tax-returns/')})
- [VAT returns]({$u('/accountancy/vat-returns/')})
- [Management accounts]({$u('/accountancy/management-accounts/')})
- [Payroll]({$u('/accountancy/payroll/')})
- [Company formation and secretarial]({$u('/accountancy/company-formation/')})
- [Starting a business]({$u('/accountancy/starting-a-business/')})
- [Trades and CIS]({$u('/accountancy/trades-and-cis/')}): accountancy for tradespeople and the Construction Industry Scheme
- [Law firms]({$u('/accountancy/law-firms/')}): accountancy for solicitors and law firms
- [Virtual CFO]({$u('/accountancy/virtual-cfo/')}): part-time finance director support
- [Capital allowances]({$u('/accountancy/capital-allowances/')})
- [Fixed-fee packages]({$u('/accountancy/fixed-fee-packages/')}): Bronze, Silver and Gold monthly packages

## Bookkeeping

- [Bookkeeping]({$u('/bookkeeping/')}): bookkeeping services, including Xero

## Training

- [Xero and business finance training]({$u('/training/')}): one-to-one, group and online courses from Xero Certified Advisors, including Introduction to Xero, Advanced features, Xero Payroll, Projects, Expenses, Budget Manager, Hubdoc, Xero Mentoring, drop-in clinics, Business Start Up Training and Understanding Finance in Business.
## Offices

- [Sheffield]({$u('/sheffield/')})
- [Nottingham]({$u('/nottingham/')})
- [London]({$u('/london/')})

## About and contact

- [About us]({$u('/about-us/')})
- [Contact us]({$u('/contact-us/')})
- [Blog]({$u('/blog/')}): articles on tax, bookkeeping, VAT, payroll and running a small business

## Optional

- [Privacy policy]({$u('/privacy-policy/')})
- [Website terms of use]({$u('/terms-of-use/')}): Millhouses Accountancy Ltd, registered in England and Wales, company number 07870715
- [Sitemap]({$u('/sitemap_index.xml')})

TXT;
}
