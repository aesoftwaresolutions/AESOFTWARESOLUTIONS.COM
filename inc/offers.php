<?php
/**
 * AE Software Solutions: the offer lineup, in one place.
 *
 * Change a price or a bullet here and it updates the Pricing page, the
 * Services page and the structured data Google reads. Nothing else needs
 * editing.
 *
 * @package AE_Softwares
 */

function aesoftwares_offers() {
	$contact = home_url( '/contact/' );

	return [
		// Start here
		'start' => [
			[
				'id'      => 'presence-check',
				'icon'    => 'presence',
				'name'    => 'Presence check',
				'price'   => 'Free',
				'cadence' => '15 minute call',
				'pitch'   => 'We look at what a customer sees when they search for you and tell you the three things to fix first.',
				'points'  => [ 'Google, Maps and website reviewed live', 'No obligation, no sales script' ],
				'cta'     => [ 'Run the check', home_url( '/online-presence/#presence-check' ) ],
			],
			[
				'id'      => 'audit',
				'icon'    => 'audit',
				'name'    => 'Missed-Lead Audit',
				'price'   => '$250',
				'amount'  => 250,
				'cadence' => 'one time · credited to any build',
				'pitch'   => 'Find out exactly where inquiries leak before you spend money fixing anything.',
				'points'  => [
					'Every way a customer can reach you, mapped',
					'Which ones go unanswered after hours',
					'What it is costing you, in your own numbers',
					'Written report with what we found',
					'Full $250 credited if you go ahead',
				],
				'cta'     => [ 'Buy the audit', ae_checkout_url( 'missed-lead-audit' ) ],
			],
		],

		// Websites (one time)
		'websites' => [
			[
				'id'      => 'starter-site',
				'icon'    => 'websites',
				'name'    => 'Starter Site',
				'price'   => 'from $495',
				'amount'  => 495,
				'cadence' => 'one time',
				'pitch'   => 'A fast, professional site that explains what you do and makes it easy to call or book.',
				'points'  => [
					'5 to 8 custom designed pages',
					'Mobile first, fast loading',
					'Google Business Profile set up and verified',
					'Contact form and click to call',
					'Search basics: titles, descriptions, sitemap',
				],
				'cta'     => [ 'Get a quote', $contact ],
			],
			[
				'id'      => 'business-site',
				'icon'    => 'websites',
				'name'    => 'Business Site',
				'price'   => 'from $1,500',
				'amount'  => 1500,
				'cadence' => 'one time',
				'pitch'   => 'For an established business that needs a page for every service and every town it works in.',
				'points'  => [
					'Everything in Starter Site',
					'A page for each service you offer',
					'A page for each area you serve, for local search',
					'Page copy written for you',
					'Quote request form sent straight to your inbox',
				],
				'cta'     => [ 'Get a quote', $contact ],
			],
			[
				'id'       => 'lead-funnel',
				'icon'    => 'websites',
				'name'     => 'Lead Funnel Site',
				'price'    => 'from $4,500',
				'amount'   => 4500,
				'cadence'  => 'one time',
				'pitch'    => 'Everything in Starter, built to capture leads and follow up with them automatically.',
				'points'   => [
					'Everything in Starter Site',
					'Copywriting focused on calls and bookings',
					'Online booking connected to your calendar',
					'Lead forms routed to your CRM',
					'Automatic email and text follow up',
				],
				'featured' => true,
				'cta'      => [ 'Get a quote', $contact ],
			],
			[
				'id'      => 'custom',
				'icon'    => 'websites',
				'name'    => 'Custom Platform',
				'price'   => 'Quoted',
				'cadence' => 'after a scoping call',
				'pitch'   => 'Client portals, custom dashboards and integrations with the tools you already use.',
				'points'  => [
					'Connects to your existing software',
					'Client or staff portal',
					'Custom reporting',
					'Support and training agreed in the scope',
				],
				'cta'     => [ 'Start a conversation', $contact ],
			],
		],

		// Monthly
		'monthly' => [
			[
				'id'      => 'ai-setup-guides',
				'hidden'  => true, // Off the pricing page and menus since Dec 11 2026 (focus). Page stays live.
				'name'    => 'AI Setup Guides Subscription',
				'price'   => '$19',
				'amount'  => 19,
				'cadence' => 'per month · cancel anytime',
				'pitch'   => 'Step by step guides that show you how to set up AI tools for your business, kept current as the tools change.',
				'points'  => [
					'Every guide in the library, current edition',
					'Guides refreshed as the tools change',
					'New guides included while you subscribe',
				],
				'cta'     => [ 'Subscribe', ae_checkout_url( 'ai-setup-guides-subscription' ) ],
			],
			[
				'id'      => 'online-presence',
				'icon'    => 'presence',
				'name'    => 'Online Presence Management',
				'price'   => '$199',
				'amount'  => 199,
				'cadence' => 'per month · cancel anytime',
				'pitch'   => 'We keep your Google Business Profile active and accurate, every month.',
				'points'  => [
					'Weekly Google Business Profile posts',
					'A drafted reply to every new review',
					'Listings kept matching on Google, Bing, Apple Maps, Yelp, Facebook',
					'One page monthly report',
				],
				'cta'     => [ 'Get started', ae_checkout_url( 'online-presence-management' ) ],
			],
			[
				'id'       => 'front-desk',
				'icon'    => 'front-desk',
				'name'     => 'Front Desk',
				'price'    => '$99',
				'amount'   => 99,
				'cadence'  => 'per month · plus one time $75 setup',
				'pitch'    => 'Your calls answered day or night, weekends included. No lead goes cold.',
				'points'   => [
						'Up to 60 calls a month',
						'AI answers your calls in your business name, day or night',
						'Text back on missed calls',
						'Call summary and recording for every call',
						'Booking link sent automatically',
				],
				'featured' => true,
				'cta'      => [ 'Start now', ae_checkout_url( 'front-desk' ) ],
			],
			[
				'id'       => 'front-desk-150',
				'icon'     => 'front-desk',
				'name'     => 'Front Desk',
				'price'    => '$179',
				'amount'   => 179,
				'cadence'  => 'per month · plus one time $75 setup',
				'pitch'    => 'The same Front Desk for busier phones, with room for up to 150 calls a month.',
				'points'   => [
						'Up to 150 calls a month',
						'AI answers your calls in your business name, day or night',
						'Text back on missed calls',
						'Call summary and recording for every call',
						'Booking link sent automatically',
				],
				'cta'      => [ 'Start now', ae_checkout_url( 'front-desk-150' ) ],
			],
			[
				'id'       => 'front-desk-300',
				'icon'     => 'front-desk',
				'name'     => 'Front Desk',
				'price'    => '$309',
				'amount'   => 309,
				'cadence'  => 'per month · plus one time $75 setup',
				'pitch'    => 'The same Front Desk for our busiest customers, with room for up to 300 calls a month.',
				'points'   => [
						'Up to 300 calls a month',
						'AI answers your calls in your business name, day or night',
						'Text back on missed calls',
						'Call summary and recording for every call',
						'Booking link sent automatically',
						'Over 300 calls: $45 per extra block of 50 calls',
				],
				'cta'      => [ 'Start now', ae_checkout_url( 'front-desk-300' ) ],
			],
			[
				'id'        => 'front-desk-always-on',
				'hidden'    => true, // Retired for new customers Dec 31 2026: every Front Desk plan is 24/7. Existing customers keep it.
				'icon'    => 'front-desk',
				'name'      => 'Always-On Front Desk',
				'price'     => '$250',
				'amount'    => 250,
				'cadence'   => 'per month · plus one time setup, quoted after the audit',
				'pitch'     => 'Missed calls answered in seconds, day or night.',
				'points'    => [
						'AI answers your calls in your business name, day or night',
						'Text back on missed calls',
						'Call summary and recording for every call',
						'Booking link sent automatically',
						'Review requests after every job',
				],
				'guarantee' => true,
				'cta'       => [ 'Start now', ae_checkout_url( 'always-on-front-desk' ) ],
			],
			[
				'id'      => 'social-management',
				'hidden'  => true, // Off the pricing page and menus since Dec 11 2026 (focus). Page stays live.
				'name'    => 'Social Management',
				'price'   => '$799',
				'amount'  => 799,
				'cadence' => 'per month · plus one time $300 setup',
				'pitch'   => 'Your social media, outreach and email handled for you, with a monthly report on the leads it brings in.',
				'points'  => [
					'Monthly content strategy and calendar, approved by you',
					'Posts written, designed and scheduled across your platforms',
					'Community outreach and replies handled for you',
					'One email campaign a month to your list',
					'Monthly report and review call',
				],
				'cta'     => [ 'Start now', ae_checkout_url( 'social-management' ) ],
			],
			[
				'id'      => 'social-front-desk',
				'hidden'  => true, // Off the pricing page and menus since Dec 11 2026 (focus). Page stays live.
				'name'    => 'Social Front Desk',
				'price'   => '$199',
				'amount'  => 199,
				'cadence' => 'per month · plus one time $75 setup',
				'pitch'   => 'Posting handled for you with light planning, so your business shows up consistently.',
				'points'  => [
					'Founding rate: $149 a month for the first 3 clients, for 3 months, then $199 a month',
				],
				'cta'     => [ 'Start now', ae_checkout_url( 'social-front-desk' ) ],
			],
			[
				'id'      => 'total-presence',
				'hidden'  => true, // Off the pricing page and menus since Dec 11 2026 (focus). Page stays live.
				'icon'    => 'presence',
				'name'    => 'Total Presence',
				'price'   => '$199',
				'amount'  => 199,
				'cadence' => 'per month · social plus Google Business Profile management',
				'pitch'   => 'Social Front Desk and Google Business Profile management in one plan.',
				'points'  => [			
		'Founding rate: $149 a month for the first 3 clients, for 3 months, then $199 a month',
		'Social Front Desk posting',
					'Google Business Profile management',
				],
				'cta'     => [ 'Get started', ae_checkout_url( 'total-presence' ) ],
			],
		],

		// Optional add-on for the call plans. Two prices: $25/mo standalone
		// (texting only, no Front Desk plan) which the public pricing page
		// sells, and $15/mo as an add-on for EXISTING Front Desk, Always-On
		// Front Desk or Social Front Desk customers only. The $15/mo link
		// ('10dlc-sms-registration') is NOT linked from the public page; it
		// goes to existing customers via their dashboard. The $25/mo link is
		// '10dlc-sms-registration-standalone' (first payment $75, then $25/mo).
		'addons' => [
			[
				'id'       => '10dlc-sms-registration',
				'icon'     => 'front-desk',
				'name'     => '10DLC SMS Registration',
				'price'    => '$25',
				'amount'   => 25,
				'cadence'  => 'per month · plus one time $50 setup',
				'pitch'    => 'Lets your Front Desk number text you a summary after every call. Carriers require your business to be registered before any number can send texts, so we handle the registration for you.',
				'points'   => [
					'We register your business brand and messaging campaign with the carriers',
					'Your Front Desk number can then text call summaries',
					'One registration per business, tied to your own number',
					'Already have a Front Desk plan? Add it on for $15 a month instead',
				],
				'cta'      => [ 'Get started', ae_checkout_url( '10dlc-sms-registration-standalone' ) ],
			],
		],

		// Extras (one time)
		'extras' => [
			[
				'id'      => 'branded-templates',
				'hidden'  => true, // Off the pricing page and menus since Dec 11 2026 (focus). Page stays live.
				'name'    => 'Branded Document Templates',
				'price'   => '$295',
				'amount'  => 295,
				'cadence' => 'one time',
				'pitch'   => 'Branded templates for the documents your business sends out.',
				'points'  => [],
				'cta'     => [ 'Ask about templates', $contact ],
			],
			[
				'id'      => 'annual-prepay',
				'hidden'  => true, // Off the pricing page and menus since Dec 11 2026 (focus). Page stays live.
				'name'    => 'Annual prepay',
				'price'   => '$1,990',
				'amount'  => 1990,
				'cadence' => 'per year',
				'pitch'   => 'Prefer to pay once for the year instead of monthly? Ask us which plan it applies to.',
				'points'  => [],
				'cta'     => [ 'Ask about annual prepay', $contact ],
			],
		],

		// Bundle and extras
		'bundle' => [
			'id'      => 'launch',
			'name'    => 'Launch Package',
			'price'   => '$595',
			'amount'  => 595,
			'cadence' => 'one payment',
			'pitch'   => 'A new Starter Site, your Google Business Profile set up properly, and the first three months of Online Presence Management.',
			'points'  => [ 'Starter Site', 'Google Business Profile setup', '3 months of Online Presence Management', 'Then $199/month, cancel anytime' ],
			'cta'     => [ 'Get the Launch Package', $contact ],
		],

		// One industry bundle (Dec 11 2026): existing prices added together, no new discount.
		'lead_system' => [
			'id'      => 'contractor-lead-system',
			'name'    => 'Contractor Lead System',
			'price'   => '$570 to start',
			'amount'  => 570,
			'cadence' => 'then $99 a month for Front Desk',
			'pitch'   => 'For trades and home service businesses: a website that gets the call, and an AI front desk that answers it when you are on a job.',
			'points'  => [ 'Starter Site, $495 one time', 'Google Business Profile set up and verified', 'Front Desk, up to 60 calls a month, $99 a month', 'Front Desk setup, $75 one time', 'Missed-Lead Audit credited in full if you start with one' ],
			'cta'     => [ 'See the Contractor Lead System', home_url( '/contractor-lead-system/' ) ],
		],

		// Promises
		// The 60 day guarantee covered Always-On Front Desk only, retired for new customers
		// Dec 31 2026. Put wording here to show a guarantee again on Pricing and Services.
		'guarantee' => '',
		'terms'     => 'Website builds: 50% to start, 50% at launch. Monthly plans are billed at signup and are month to month. You own your website, domain and data.',
	];
}


/**
 * AI call handling, the product the site leads with: where each plan is bought
 * (its Stripe Payment Link, from ae_checkout_url()) and the live demo line visitors can call to hear the
 * AI answer. Used by the homepage, header, pricing and both Front Desk pages.
 */
function aesoftwares_calls() {
	return [
		'front_desk' => ae_checkout_url( 'front-desk' ),           // Stripe Payment Link (inc/checkout-links.php)
		'always_on'  => ae_checkout_url( 'always-on-front-desk' ),
		'demo_tel'   => 'tel:+19729440615',
		'demo_label' => '(972) 944-0615',
	];
}
