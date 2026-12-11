<?php
/**
 * The promoted product pages, grouped, for the Services page catalog and the
 * desktop Services dropdown in the header. One list, so both stay in step.
 *
 * Names, lines and prices are taken from each product page template
 * (page-SLUG.php: name, description, first price). Change a price on the
 * product page and here together. Slugs match the live WordPress pages;
 * Online Presence Management lives at /online-presence/.
 *
 * @package AE_Softwares
 */

if ( ! function_exists( 'aesoftwares_products' ) ) {
	function aesoftwares_products() {
		// Dec 11 2026: the menu and the Services catalog list the core path only.
		// The other product pages (Social Front Desk, Order Desk, Total Presence,
		// Social Management, Creator Packages, Launch Package, Business Starter
		// Package, Branded Templates, Free Operational Assessment, AI Tools
		// Assessment, AI Setup Guides, Contractor Guides) stay live at their
		// URLs, they are just not promoted. Add a row back here to list one again.
		return [
			[
				'title' => 'Start here',
				'items' => [
					[ 'slug' => 'missed-lead-audit', 'name' => 'Missed-Lead Audit', 'price' => '$250 one time', 'line' => 'A review of your missed calls, follow up speed and lead handling, delivered as a plain written report. The $250 is credited if you go ahead.' ],
				],
			],
			[
				'title' => 'Answer every call',
				'items' => [
					[ 'slug' => 'front-desk',           'name' => 'Front Desk',           'price' => 'from $99/mo', 'line' => 'AI phone answering that works with your existing business number and captures every caller’s details.' ],
					[ 'slug' => 'always-on-front-desk', 'name' => 'Always-On Front Desk', 'price' => '$250/mo',     'line' => 'Round the clock call coverage that captures every after hours and weekend lead automatically.' ],
				],
			],
			[
				'title' => 'Get found',
				'items' => [
					[ 'slug' => 'websites',               'name' => 'Websites',                   'price' => 'from $495',     'line' => 'Custom websites for small businesses, from a clean starter site to a full lead funnel.' ],
					[ 'slug' => 'contractor-lead-system', 'name' => 'Contractor Lead System',     'price' => '$570 + $99/mo', 'line' => 'A Starter Site and Front Desk together, set up for trades and home service businesses.' ],
					[ 'slug' => 'online-presence',        'name' => 'Online Presence Management', 'price' => '$199/mo',       'line' => 'Ongoing management of your Google Business Profile, reviews, and local listings across key platforms.' ],
				],
			],
		];
	}
}
