<?php
/**
 * AE Softwares — functions.php
 * Handles all script/style enqueuing, admin settings and REST endpoints.
 */


// ── Aria REST API endpoints (push/status/assets) ─────────────────────────────
require_once get_template_directory() . '/inc/aria-api.php';

// ── Offer lineup (prices, plans, guarantee) — edit prices in inc/offers.php ──
require_once get_template_directory() . '/inc/checkout-links.php'; // every checkout button URL (Stripe, shop fallback)
require_once get_template_directory() . '/inc/digital-products.php'; // seven digital products: data + page renderer
require_once get_template_directory() . '/inc/offers.php';
require_once get_template_directory() . '/inc/hero-carousel.php'; // product carousel (Services hero)

// ── Guides page newsletter signup (admin-ajax: ae_guides_signup) ─────────────
require_once get_template_directory() . '/inc/guides-newsletter.php';

// ── Agent Ready launch flag (Claude, Dec 25 2026) ────────────────────────────
// Single kill switch for the /agent-ready/ offer and /agent-ready-checker/ free
// tool. Flip to false (here, or define it earlier in wp-config.php) to instantly
// pull both pages: their templates 302 to home, auto-creation stops, and the nav
// and hub links hide. No git revert or redeploy needed to take the launch down.
if ( ! defined( 'AE_AGENT_READY_LIVE' ) ) {
	define( 'AE_AGENT_READY_LIVE', true );
}

// ── Security products launch flag (Jan 2 2027) ──────────────────────────────
// Single kill switch for the five security kits and the bundle in
// inc/digital-products.php. Ships OFF: the sales pages, download pages and
// hub cards stay hidden until the six Stripe payment links exist in
// inc/checkout-links.php. Flip to true in the same change that adds those
// links, the way AE_AGENT_READY_LIVE shipped for the Agent Ready launch.
if ( ! defined( 'AE_SECURITY_PRODUCTS_LIVE' ) ) {
	define( 'AE_SECURITY_PRODUCTS_LIVE', false );
}

// ══════════════════════════════════════════════════════════════════════════════
// 1. ENQUEUE SCRIPTS & STYLES
// ══════════════════════════════════════════════════════════════════════════════

function aesoftwares_enqueue_scripts() {

    $uri  = get_template_directory_uri();
    $path = get_template_directory();

    // Primary font is now the Apple system stack (--font-main in ae-v5.css), so
    // Apple devices render San Francisco. Plus Jakarta Sans stays in assets/fonts/
    // and ae-fonts.css as an unused fallback (font-display: swap, only fetched if
    // something asks for it by name). The handle stays 'ae-fonts' so style.css
    // still loads after it.
    $fonts_css = $path . '/assets/refresh/ae-fonts.css';
    wp_enqueue_style(
        'ae-fonts',
        $uri . '/assets/refresh/ae-fonts.css',
        [],
        file_exists( $fonts_css ) ? filemtime( $fonts_css ) : '6.0.0'
    );

    // Main stylesheet — filemtime() version for automatic cache busting
    wp_enqueue_style( 'aesoftwares-style', get_stylesheet_uri(), [ 'ae-fonts' ], filemtime( $path . '/style.css' ) );

    // ── Web component JS (all pages) ──────────────────────────────────────
    $js = $path . '/assets/js/';

    // ── Motion (all pages): reveal, header hairline, mobile menu, home topics ─
    wp_enqueue_script(
        'ae-motion',
        $uri . '/assets/js/ae-motion.js',
        [],
        filemtime( $js . 'ae-motion.js' ),
        [ 'in_footer' => false, 'strategy' => 'defer' ]
    );

    // Glass circle cursor: desktop mouse only (the script exits on touch and on
    // reduced motion), so it costs phones nothing beyond the tiny file.
    wp_enqueue_script( 'ae-apple', $uri . '/assets/js/ae-apple.js', [], filemtime( $js . 'ae-apple.js' ), [ 'in_footer' => true, 'strategy' => 'defer' ] );
    wp_enqueue_script( 'ae-cursor', $uri . '/assets/js/ae-cursor.js', [], filemtime( $js . 'ae-cursor.js' ), [ 'in_footer' => true, 'strategy' => 'defer' ] );

    // ae-greetings, ae-products, ae-testimonials and ae-assistant were removed:
    // nothing on the current pages uses them, and ae-testimonials showed
    // invented clients and stock photos. The floating ae-widget chat was
    // removed Nov 17 per Anthony, so it is no longer enqueued.
    // Glass card contact popup: opens from any link or button with data-ae-popup.
    wp_enqueue_script( 'ae-popup',        $uri . '/assets/js/ae-popup.js',        [], filemtime( $js . 'ae-popup.js' ),        [ 'in_footer' => true, 'strategy' => 'defer' ] );
    // Glass detail popup: opens topic rows and FAQ answers in the same glass card.
    wp_enqueue_script( 'ae-detail-popup', $uri . '/assets/js/ae-detail-popup.js', [], filemtime( $js . 'ae-detail-popup.js' ), [ 'in_footer' => true, 'strategy' => 'defer' ] );
    wp_enqueue_script( 'ae-cta',          $uri . '/assets/js/ae-cta.js',          [], filemtime( $js . 'ae-cta.js' ),          [ 'in_footer' => true, 'strategy' => 'defer' ] );

    // The hero background canvas (ae-hero-motion.js) was retired in the v6
    // redesign: the home hero is plain text and never waits on a script.

    // ── Free tool JS (one script per tool page) ──────────────────────────
    if ( is_page_template( 'page-rewriter.php' ) ) {
        wp_enqueue_script(
            'ae-rewriter',
            $uri . '/assets/js/ae-rewriter.js',
            [],
            filemtime( $js . 'ae-rewriter.js' ),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
        wp_localize_script( 'ae-rewriter', 'ae_rewriter_settings', [
            'rewrite_url'  => get_rest_url( null, 'aesoftwares/v1/rewrite' ),
            'validate_url' => get_rest_url( null, 'aesoftwares/v1/validate' ),
        ] );
    }

    // ── Transcription tool (transcriber page only) ────────────────────────
    if ( is_page_template( 'page-transcriber.php' ) ) {
        wp_enqueue_script(
            'ae-transcriber',
            $uri . '/assets/js/ae-transcriber.js',
            [],
            filemtime( $js . 'ae-transcriber.js' ),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
        wp_localize_script( 'ae-transcriber', 'ae_transcriber_settings', [
            'transcribe_url' => get_rest_url( null, 'aesoftwares/v1/transcribe' ),
            'tts_url'        => get_rest_url( null, 'aesoftwares/v1/tts' ),
        ] );
    }

    if ( is_page_template( 'page-email-drafter.php' ) ) {
        wp_enqueue_script(
            'ae-email-drafter',
            $uri . '/assets/js/ae-email-drafter.js',
            [],
            filemtime( $js . 'ae-email-drafter.js' ),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
        wp_localize_script( 'ae-email-drafter', 'ae_email_settings', [
            'email_url' => get_rest_url( null, 'aesoftwares/v1/email' ),
        ] );
    }

    if ( is_page_template( 'page-summarizer.php' ) ) {
        wp_enqueue_script(
            'ae-summarizer',
            $uri . '/assets/js/ae-summarizer.js',
            [],
            filemtime( $js . 'ae-summarizer.js' ),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
        wp_localize_script( 'ae-summarizer', 'ae_summarizer_settings', [
            'summarize_url' => get_rest_url( null, 'aesoftwares/v1/summarize' ),
        ] );
    }

    // ── Marketplace scraper (private admin tool) ──────────────────────────
    if ( is_page_template( 'page-marketplace.php' ) ) {
        wp_enqueue_script(
            'ae-marketplace',
            $uri . '/assets/js/ae-marketplace.js',
            [],
            filemtime( $js . 'ae-marketplace.js' ),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
        wp_localize_script( 'ae-marketplace', 'ae_marketplace_settings', [
            'marketplace_url' => get_rest_url( null, 'aesoftwares/v1/marketplace' ),
        ] );
    }

    // ── Review Reply Grader (free tool, client side only, Dec 22 2026) ─────
    if ( is_page_template( 'page-review-reply-grader.php' ) ) {
        wp_enqueue_script( 'ae-review-grader', $uri . '/assets/js/ae-review-grader.js', [], filemtime( $js . 'ae-review-grader.js' ), [ 'in_footer' => true, 'strategy' => 'defer' ] );
    }

    // ── Agent Readiness Checker (free tool, client side only, Dec 25 2026) ─
    if ( is_page_template( 'page-agent-ready-checker.php' ) ) {
        wp_enqueue_script( 'ae-agent-ready-checker', $uri . '/assets/js/ae-agent-ready-checker.js', [], filemtime( $js . 'ae-agent-ready-checker.js' ), [ 'in_footer' => true, 'strategy' => 'defer' ] );
    }

    // ── Assessment discovery agent (assessment page only) ─────────────────
    if ( is_page_template( 'page-online-presence.php' ) ) {
        wp_enqueue_script( 'ae-presence', $uri . '/assets/js/ae-presence.js', [], filemtime( $js . 'ae-presence.js' ), [ 'in_footer' => true, 'strategy' => 'defer' ] );
    }

    if ( is_page_template( 'page-assessment.php' ) ) {
        wp_enqueue_script(
            'ae-assessment',
            $uri . '/assets/js/ae-assessment.js',
            [],
            filemtime( $js . 'ae-assessment.js' ),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
    }

    // ── Admin console — Cash Flow Intelligence web component ──────────────
    if ( is_page_template( 'page-console.php' ) ) {
        wp_enqueue_script(
            'ae-cashflow',
            $uri . '/assets/js/ae-cashflow.js',
            [],
            filemtime( $js . 'ae-cashflow.js' ),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
    }

    // The GSAP + ScrollTrigger + Lenis "cinematic" stack was removed: the v4
    // front page has none of the elements it animated, so it only added ~150KB
    // of script, console warnings, and scroll-jacking on desktop. Reveals are
    // handled by the IntersectionObserver in footer.php and ae-chrome.css.
}
add_action( 'wp_enqueue_scripts', 'aesoftwares_enqueue_scripts' );

// LiteSpeed "delay JS" holds scripts until the first touch or key press, which
// leaves the nav pill and cursor dead on first hover. Keep the two small
// interaction scripts out of it. The detail popup joins them: the topic rows are
// above the fold on the home page, so the first click has to open the popup.
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
    if ( in_array( $handle, [ 'ae-motion', 'ae-cursor', 'ae-apple', 'ae-detail-popup' ], true ) && false === strpos( $tag, 'data-no-optimize' ) ) {
        $tag = str_replace( '<script ', '<script data-no-optimize="1" data-no-defer="1" data-cfasync="false" ', $tag );
    }
    return $tag;
}, 10, 2 );


// ── Retired Aria pages → homepage ──────────────────────────────────────────
// The Aria console, store and marketplace pages were removed. Their old URLs
// 301 to the homepage. Priority 1 runs before WordPress's canonical redirect.
add_action( 'template_redirect', function () {
    $path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
    if ( in_array( $path, [ 'aria-console', 'aria-store', 'aria-marketplace' ], true ) ) {
        wp_safe_redirect( home_url( '/' ), 301 );
        exit;
    }
}, 1 );

// ── Replaced pages → their replacements ───────────────────────────────────
// Old duplicate pages that a newer page replaced. Each old URL 301s to its
// replacement, whether or not the old WordPress page still exists.
add_action( 'template_redirect', function () {
    $moved = [
		'shop' => '/marketplace/',
		'checkout' => '/get-started/',
		'cart' => '/get-started/',
        'business-starter' => '/business-starter-package/',
        'online-presence-management' => '/online-presence/',
        // Retired for new customers Dec 31 2026: every Front Desk plan is 24/7.
        'always-on-front-desk' => '/front-desk/',
    ];
    $path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
    if ( isset( $moved[ $path ] ) ) {
        wp_safe_redirect( home_url( $moved[ $path ] ), 301 );
        exit;
    }
}, 1 );


// ── Strip WordPress bloat from the front page ─────────────────────────────
function aesoftwares_clean_front_page() {
    if ( ! is_front_page() ) return;
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'global-styles' );
    wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'aesoftwares_clean_front_page', 100 );

// ── Icons: the theme prints one set of Æ icons (header.php). WordPress's own
// Site Icon tags printed a second, older set first, so they are turned off.
// Requests for /favicon.ico that reach WordPress get the theme's Æ icon.
add_action( 'init', function () {
    remove_action( 'wp_head', 'wp_site_icon', 99 );
} );
add_action( 'do_faviconico', function () {
    $ico = get_template_directory() . '/assets/img/brand/favicon.ico';
    if ( file_exists( $ico ) ) {
        header( 'Content-Type: image/x-icon' );
        header( 'Cache-Control: public, max-age=604800' );
        readfile( $ico );
        exit;
    }
} );

add_action( 'init', function () {
    remove_action( 'wp_head',         'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'wp_head',         'wp_generator' );
} );


// Fonts are self hosted now (see ae-fonts.css), so the old preconnect hints to
// Google Fonts were removed. header.php preloads the 400 and 700 files.


// ── Purge the page cache after a theme deploy ───────────────────────────────
// hPanel Git updates the theme files but LiteSpeed Cache kept serving pages
// rendered by the old theme for more than a day. When any key theme file
// changes, purge LiteSpeed once (no-op if the plugin isn't active).
add_action( 'init', function () {
    $dir   = get_template_directory();
    $files = [ '/functions.php', '/header.php', '/footer.php', '/front-page.php', '/assets/refresh/ae-v5.css', '/assets/js/ae-motion.js', '/assets/js/ae-cursor.js', '/assets/js/ae-apple.js', '/assets/js/ae-cta.js', '/assets/js/ae-popup.js', '/assets/js/ae-detail-popup.js', '/popup-contact.php', '/popup-detail.php', '/page-pricing.php', '/assets/refresh/ae-fonts.css', '/page-front-desk-intake.php', '/inc/front-desk-intake.php', '/page-front-desk-terms.php' ];
    $sig   = '';
    foreach ( $files as $f ) {
        $sig .= file_exists( $dir . $f ) ? filemtime( $dir . $f ) : '0';
    }
    $sig = md5( $sig );
    if ( get_option( 'ae_theme_build_sig2' ) !== $sig ) {
        update_option( 'ae_theme_build_sig2', $sig, false );
        do_action( 'litespeed_purge_all' );          // LiteSpeed Cache plugin, if active
        if ( ! headers_sent() ) {
            header( 'X-LiteSpeed-Purge: *' );        // LiteSpeed server cache, plugin or not
        }
    }
}, 99 );


// ── No Google ads on our own site ───────────────────────────────────────────
// Site Kit's AdSense module was injecting auto ads on every page. These Site
// Kit filters stop the AdSense tag (normal and AMP) while leaving Analytics
// and Search Console untouched.
add_filter( 'googlesitekit_adsense_tag_blocked', '__return_true' );
add_filter( 'googlesitekit_adsense_tag_amp_blocked', '__return_true' );


// ── Theme supports ────────────────────────────────────────────────────────
function aesoftwares_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'gallery', 'caption' ] );
}
add_action( 'after_setup_theme', 'aesoftwares_setup' );

// ── Per-IP rate limit for the public AI tool endpoints ───────────────────────
// These call the Anthropic API on every request and had no limit at all, so one
// script could run up API costs or tie up the VPS. 30 calls per 10 minutes per
// tool is far above what a person typing into the free tools will hit.
function aesoftwares_public_rate_limit( $bucket, $limit = 30, $window = 600 ) {
    return function () use ( $bucket, $limit, $window ) {
        $key   = 'ae_rl_' . $bucket . '_' . md5( aesoftwares_client_ip() );
        $count = (int) get_transient( $key );
        if ( $count >= $limit ) {
            return new WP_Error( 'ae_rate_limited', 'Too many requests. Please wait a few minutes and try again.', [ 'status' => 429 ] );
        }
        set_transient( $key, $count + 1, $window );
        return true;
    };
}


// ══════════════════════════════════════════════════════════════════════════════
// 2. ADMIN SETTINGS PAGE
// ══════════════════════════════════════════════════════════════════════════════

function aesoftwares_add_admin_menu() {
    add_menu_page(
        'AE Settings', 'AE Settings', 'manage_options',
        'ae-softwares-settings', 'aesoftwares_settings_page_html',
        'dashicons-admin-generic', 20
    );
}
add_action( 'admin_menu', 'aesoftwares_add_admin_menu' );

function aesoftwares_settings_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) return;
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
        <form action="options.php" method="post">
            <?php
            settings_fields( 'aesoftwares_settings' );
            do_settings_sections( 'aesoftwares_settings' );
            submit_button( 'Save Settings' );
            ?>
        </form>
    </div>
    <?php
}

function aesoftwares_settings_init() {
    register_setting( 'aesoftwares_settings', 'aesoftwares_n8n_webhook_url' );
    register_setting( 'aesoftwares_settings', 'aesoftwares_anthropic_api_key' );
    register_setting( 'aesoftwares_settings', 'aesoftwares_speaches_url' );
    register_setting( 'aesoftwares_settings', 'aesoftwares_speaches_token' );
    register_setting( 'aesoftwares_settings', 'aesoftwares_marketplace_url' );
    register_setting( 'aesoftwares_settings', 'aesoftwares_marketplace_token' );
    register_setting( 'aesoftwares_settings', 'aesoftwares_fb_email' );
    register_setting( 'aesoftwares_settings', 'aesoftwares_fb_password' );
    register_setting( 'aesoftwares_settings', 'aesoftwares_crm_url' );
    register_setting( 'aesoftwares_settings', 'ae_aria_push_token' );
    add_option( 'ae_aria_push_token', 'aria-push-ea5c53c9a54e46ec6dfe5924b6567cab', '', 'no' );

    add_settings_section( 'aesoftwares_n8n_section', 'n8n Webhook Settings', null, 'aesoftwares_settings' );
    add_settings_field( 'aesoftwares_n8n_webhook_url_field', 'n8n Webhook URL', 'aesoftwares_n8n_webhook_url_field_html', 'aesoftwares_settings', 'aesoftwares_n8n_section' );

    add_settings_section(
        'aesoftwares_ai_section',
        'AI Backend Settings',
        function() { echo '<p style="color:#666;font-size:13px;">The free tools (rewriter, email drafter, summariser) and the assessment call the Anthropic API with this key.</p>'; },
        'aesoftwares_settings'
    );
    add_settings_field( 'aesoftwares_anthropic_api_key_field','Anthropic API Key','aesoftwares_anthropic_api_key_field_html',   'aesoftwares_settings', 'aesoftwares_ai_section' );

    add_settings_section(
        'aesoftwares_speaches_section',
        'Transcription Settings (Speaches / Whisper)',
        function() { echo '<p style="color:#999;font-size:13px;">Speaches is a self-hosted Whisper transcription server. Run <code>bash scripts/deploy-speaches.sh</code> on the KVM4 VPS to set it up, then paste the URL and token here.</p>'; },
        'aesoftwares_settings'
    );
    add_settings_field( 'aesoftwares_speaches_url_field',   'Speaches URL',   'aesoftwares_speaches_url_field_html',   'aesoftwares_settings', 'aesoftwares_speaches_section' );
    add_settings_field( 'aesoftwares_speaches_token_field', 'Speaches Token', 'aesoftwares_speaches_token_field_html', 'aesoftwares_settings', 'aesoftwares_speaches_section' );

    add_settings_section(
        'aesoftwares_marketplace_section',
        'Marketplace Scraper Settings',
        function() { echo '<p style="color:#999;font-size:13px;">Private Facebook Marketplace scraper. Run <code>bash scripts/deploy-marketplace.sh</code> on the VPS to install, then paste the service URL and token here.</p>'; },
        'aesoftwares_settings'
    );
    add_settings_field( 'aesoftwares_marketplace_url_field',   'Marketplace Service URL',   'aesoftwares_marketplace_url_field_html',   'aesoftwares_settings', 'aesoftwares_marketplace_section' );
    add_settings_field( 'aesoftwares_marketplace_token_field', 'Marketplace Service Token', 'aesoftwares_marketplace_token_field_html', 'aesoftwares_settings', 'aesoftwares_marketplace_section' );
    add_settings_field( 'aesoftwares_fb_email_field',           'Facebook Email',            'aesoftwares_fb_email_field_html',           'aesoftwares_settings', 'aesoftwares_marketplace_section' );
    add_settings_field( 'aesoftwares_fb_password_field',        'Facebook Password',         'aesoftwares_fb_password_field_html',        'aesoftwares_settings', 'aesoftwares_marketplace_section' );

    add_settings_section(
        'aesoftwares_console_section',
        'Admin Console Settings',
        function() { echo '<p style="color:#999;font-size:13px;">Configures the gated <code>/console/</code> page that hosts internal tools (aeCRM + Cash Flow analyzer).</p>'; },
        'aesoftwares_settings'
    );
    add_settings_field( 'aesoftwares_crm_url_field', 'aeCRM URL', 'aesoftwares_crm_url_field_html', 'aesoftwares_settings', 'aesoftwares_console_section' );

    add_settings_section(
        'ae_aria_section',
        'Aria Agent Settings',
        function() { echo '<p style="color:#999;font-size:13px;">Aria pushes her live status to this site via the <code>/wp-json/aesoftwares/v1/aria/push</code> endpoint. Set a secret token here and add the same token to HEARTBEAT.md on the Ubuntu agent so her pushes are authenticated.</p>'; },
        'aesoftwares_settings'
    );
    add_settings_field( 'ae_aria_push_token_field', 'Aria Push Token', 'ae_aria_push_token_field_html', 'aesoftwares_settings', 'ae_aria_section' );
}
add_action( 'admin_init', 'aesoftwares_settings_init' );

// The VPS Ollama/Gemma router was retired (2026-10). Remove its stored URL,
// token and model name from the database the first time an admin page loads.
add_action( 'admin_init', function () {
    foreach ( [ 'aesoftwares_ollama_proxy_url', 'aesoftwares_ollama_token', 'aesoftwares_ollama_model' ] as $opt ) {
        if ( false !== get_option( $opt, false ) ) {
            delete_option( $opt );
        }
    }
} );


function aesoftwares_n8n_webhook_url_field_html() {
    $url = get_option( 'aesoftwares_n8n_webhook_url', '' );
    ?><input type="url" name="aesoftwares_n8n_webhook_url" value="<?php echo esc_attr( $url ); ?>" class="regular-text" placeholder="https://your-n8n-instance.com/webhook/path"><p class="description">Enter the full URL for your n8n webhook.</p><?php
}

function aesoftwares_anthropic_api_key_field_html() {
    $key = get_option( 'aesoftwares_anthropic_api_key', '' );
    ?><input type="password" name="aesoftwares_anthropic_api_key" value="<?php echo esc_attr( $key ); ?>" class="regular-text" placeholder="sk-ant-…"><p class="description">Used by the free tools and the assessment.</p><?php
}

function aesoftwares_speaches_url_field_html() {
    $url = get_option( 'aesoftwares_speaches_url', '' );
    ?><input type="url" name="aesoftwares_speaches_url" value="<?php echo esc_attr( $url ); ?>" class="regular-text" placeholder="http://127.0.0.1:8000"><p class="description">URL of the Speaches server (no trailing slash).</p><?php
}

function aesoftwares_speaches_token_field_html() {
    $token = get_option( 'aesoftwares_speaches_token', '' );
    ?><input type="password" name="aesoftwares_speaches_token" value="<?php echo esc_attr( $token ); ?>" class="regular-text" placeholder="your-speaches-api-token"><p class="description">API token. Sent as <code>Authorization: Bearer</code> header.</p><?php
}

function aesoftwares_marketplace_url_field_html() {
    $url = get_option( 'aesoftwares_marketplace_url', '' );
    ?><input type="url" name="aesoftwares_marketplace_url" value="<?php echo esc_attr( $url ); ?>" class="regular-text" placeholder="http://127.0.0.1:8001"><p class="description">URL of the marketplace FastAPI service (no trailing slash).</p><?php
}

function aesoftwares_marketplace_token_field_html() {
    $token = get_option( 'aesoftwares_marketplace_token', '' );
    ?><input type="password" name="aesoftwares_marketplace_token" value="<?php echo esc_attr( $token ); ?>" class="regular-text" placeholder="your-marketplace-token"><p class="description">Token sent as <code>X-Marketplace-Token</code> header.</p><?php
}

function aesoftwares_fb_email_field_html() {
    $email = get_option( 'aesoftwares_fb_email', '' );
    ?><input type="email" name="aesoftwares_fb_email" value="<?php echo esc_attr( $email ); ?>" class="regular-text" placeholder="your@email.com"><p class="description">Facebook account email used by the headless browser.</p><?php
}

function aesoftwares_fb_password_field_html() {
    $pw = get_option( 'aesoftwares_fb_password', '' );
    ?><input type="password" name="aesoftwares_fb_password" value="<?php echo esc_attr( $pw ); ?>" class="regular-text" placeholder="••••••••"><p class="description">Facebook account password.</p><?php
}

function aesoftwares_crm_url_field_html() {
    $url = get_option( 'aesoftwares_crm_url', '' );
    ?><input type="url" name="aesoftwares_crm_url" value="<?php echo esc_attr( $url ); ?>" class="regular-text" placeholder="<?php echo esc_attr( home_url( '/crm/' ) ); ?>"><p class="description">URL of the aeCRM app. Embedded as an iframe on the <code>/console/</code> page. Defaults to <code><?php echo esc_html( home_url( '/crm/' ) ); ?></code> if blank. CRM must allow framing from this domain (no <code>X-Frame-Options: DENY</code>).</p><?php
}

function ae_aria_push_token_field_html() {
    $token = get_option( 'ae_aria_push_token', '' );
    ?><input type="password" name="ae_aria_push_token" value="<?php echo esc_attr( $token ); ?>" class="regular-text" placeholder="aria_push_ae2026_…"><p class="description">Secret Bearer token Aria uses when pushing heartbeat status to <code>POST /wp-json/aesoftwares/v1/aria/push</code>. Copy this value into HEARTBEAT.md on the Ubuntu agent under <strong>WP_PUSH_TOKEN</strong>. Must match exactly — no spaces.</p><?php
}


// ══════════════════════════════════════════════════════════════════════════════
// 3. REST API PROXY — forwards chatbot messages to n8n webhook
// ══════════════════════════════════════════════════════════════════════════════

// ══════════════════════════════════════════════════════════════════════════════
// 4. REST API — AI Rewriter
// ══════════════════════════════════════════════════════════════════════════════

function aesoftwares_register_rewrite_route() {
    register_rest_route( 'aesoftwares/v1', '/rewrite', [
        'methods'             => 'POST',
        'callback'            => 'aesoftwares_handle_rewrite',
        'permission_callback' => aesoftwares_public_rate_limit( 'rewrite' ),
        'args'                => [
            'text' => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_textarea_field',
                'validate_callback' => function ( $v ) { return is_string( $v ) && strlen( trim( $v ) ) > 0; },
            ],
            'mode' => [
                'default'           => 'standard',
                'sanitize_callback' => 'sanitize_text_field',
                'validate_callback' => function ( $v ) { return in_array( $v, [ 'standard', 'academic', 'casual' ], true ); },
            ],
        ],
    ] );
}
add_action( 'rest_api_init', 'aesoftwares_register_rewrite_route' );

function aesoftwares_ngram_overlap_ratio( $original, $rewritten, $n = 6 ) {
    $normalize = function ( $text ) {
        $text = mb_strtolower( $text );
        $text = preg_replace( '/[^\p{L}\p{N}\s]/u', ' ', $text );
        return array_values( array_filter( preg_split( '/\s+/', trim( $text ) ) ) );
    };

    $orig_words = $normalize( $original );
    $new_words  = $normalize( $rewritten );
    $total      = count( $new_words ) - $n + 1;

    if ( $total <= 0 ) return 0.0;

    $orig_ngrams = [];
    for ( $i = 0; $i <= count( $orig_words ) - $n; $i++ ) {
        $orig_ngrams[ implode( ' ', array_slice( $orig_words, $i, $n ) ) ] = true;
    }

    $matches = 0;
    for ( $i = 0; $i < $total; $i++ ) {
        if ( isset( $orig_ngrams[ implode( ' ', array_slice( $new_words, $i, $n ) ) ] ) ) {
            $matches++;
        }
    }

    return (float) $matches / $total;
}

function aesoftwares_chunk_text( $text, $max_words = 500 ) {
    $paragraphs = preg_split( '/\n\n+/', trim( $text ) );
    $chunks     = [];
    $current    = [];
    $count      = 0;

    foreach ( $paragraphs as $para ) {
        $para = trim( $para );
        if ( $para === '' ) continue;
        $wc = str_word_count( $para );
        if ( $count + $wc > $max_words && ! empty( $current ) ) {
            $chunks[] = implode( "\n\n", $current );
            $current  = [];
            $count    = 0;
        }
        $current[] = $para;
        $count    += $wc;
    }

    if ( ! empty( $current ) ) {
        $chunks[] = implode( "\n\n", $current );
    }

    return $chunks;
}

// ── Anthropic call shared by the free tools and the assessment ──────────────
// Returns the reply text, or a WP_Error. (The VPS Ollama router that used to
// sit in front of this was retired in 2026-10.)
function aesoftwares_anthropic_chat( $system_prompt, $messages, $max_tokens = 1024, $timeout = 60 ) {
    $api_key = get_option( 'aesoftwares_anthropic_api_key' );
    if ( empty( $api_key ) ) {
        return new WP_Error( 'no_backend', 'The AI service is not configured. Add the Anthropic API key in AE Settings.', [ 'status' => 500 ] );
    }

    $response = wp_remote_post( 'https://api.anthropic.com/v1/messages', [
        'headers'     => [
            'Content-Type'      => 'application/json',
            'x-api-key'         => $api_key,
            'anthropic-version' => '2023-06-01',
        ],
        'body'        => wp_json_encode( [
            'model'      => 'claude-haiku-4-5-20251001',
            'max_tokens' => $max_tokens,
            'system'     => $system_prompt,
            'messages'   => $messages,
        ] ),
        'data_format' => 'body',
        'timeout'     => $timeout,
    ] );

    if ( is_wp_error( $response ) ) {
        return new WP_Error( 'api_error', 'Failed to reach the AI service.', [ 'status' => 502 ] );
    }

    $code = wp_remote_retrieve_response_code( $response );
    $body = json_decode( wp_remote_retrieve_body( $response ), true );
    if ( 200 !== $code ) {
        $msg = $body['error']['message'] ?? 'AI service error.';
        return new WP_Error( 'anthropic_error', $msg, [ 'status' => 502 ] );
    }

    return trim( $body['content'][0]['text'] ?? '' );
}

function aesoftwares_call_ai_backend( $system_prompt, $user_message ) {
    return aesoftwares_anthropic_chat( $system_prompt, [ [ 'role' => 'user', 'content' => $user_message ] ], 4096, 120 );
}

function aesoftwares_call_ai_backend_short( $system_prompt, $user_message ) {
    $text = aesoftwares_anthropic_chat( $system_prompt, [ [ 'role' => 'user', 'content' => $user_message ] ], 1024, 45 );
    return is_wp_error( $text ) ? null : $text;
}

function aesoftwares_validate_content( $text ) {
    $system_prompt = 'You are an AI content detection analyst. Evaluate the text provided against seven signals and return a single JSON object — no other text, no markdown, no explanation.

Score each signal from 0 to 10 where 0 = strongly AI-like and 10 = strongly human-like.

Signals:
1. perplexity_uniformity — Are word choices predictable and safe throughout, or does the writer occasionally reach for an unexpected or unconventional word?
2. burstiness — Does sentence length and complexity vary significantly, or is rhythm uniform?
3. structural_patterns — Do paragraphs all follow the same formula?
4. hedging_and_nuance — Does the writer acknowledge uncertainty or qualify claims where a human would?
5. vocabulary_naturalness — Does word choice feel naturally human or optimised for clarity?
6. grammatical_perfection — Is every sentence flawlessly correct in a way that feels unnatural?
7. semantic_coherence — Does the text flow "too perfectly"?

overall_human_score: integer 0–100, calculated as round(sum_of_all_signal_scores / 7 * 10)
verdict: "LIKELY_HUMAN" if overall >= 85, "BORDERLINE" if 65–84, "LIKELY_AI" if below 65
flags: array of brief descriptions for any signal that scored below 6
pass: true if overall_human_score >= 75, else false

Return exactly this JSON structure and nothing else:
{"overall_human_score":<int>,"verdict":"<string>","flags":[<strings>],"signal_scores":{"perplexity_uniformity":<int>,"burstiness":<int>,"structural_patterns":<int>,"hedging_and_nuance":<int>,"vocabulary_naturalness":<int>,"grammatical_perfection":<int>,"semantic_coherence":<int>},"pass":<bool>}';

    $raw = aesoftwares_call_ai_backend_short( $system_prompt, "Evaluate this text:\n\n" . $text );
    if ( ! $raw || is_wp_error( $raw ) ) return null;

    preg_match( '/\{[\s\S]*\}/s', $raw, $m );
    if ( empty( $m ) ) return null;

    $data = json_decode( $m[0], true );
    return is_array( $data ) ? $data : null;
}

function aesoftwares_handle_rewrite( WP_REST_Request $request ) {
    set_time_limit( 600 );

    $text = $request->get_param( 'text' );
    $mode = $request->get_param( 'mode' );

    $word_count = str_word_count( $text );
    if ( $word_count > 2000 ) {
        return new WP_Error( 'too_long', 'Text exceeds the 2,000 word limit.', [ 'status' => 422 ] );
    }

    $mode_instructions = [
        'standard' => 'Rewrite in a grounded, thoughtful voice — serious but not stiff. Contractions throughout. Vary sentence length erratically: some very short (3–5 words), some long and winding. At least two paragraphs must be a single sentence. Do not summarise at the end of each paragraph. No two paragraphs may open with the same grammatical construction. Embed citations mid-clause.',
        'academic' => 'Rewrite in a scholarly voice that still sounds like a person. Use hedging ("suggests", "appears to", "the data point toward") but place hedges in different positions. Some paragraphs open with evidence; some end on a question or unresolved tension. At least one paragraph should be a single sentence.',
        'casual'   => 'Rewrite as a smart person talking directly to a reader — blog-post energy, not formal writing. Fragments are fine. Contractions everywhere. Some paragraphs one sentence. Start with the point, not a wind-up.',
    ];

    $system_prompt = 'You are a human writer rewriting text so it cannot be detected as AI-generated by tools like CopyLeaks, GPTZero, or Originality.ai. These tools detect AI by measuring how predictable each word choice is (perplexity) and how uniformly predictable the whole document is (burstiness). Your job is to be genuinely unpredictable.

Preserve all original meaning, facts, citations, and argument structure exactly.

SENTENCE-LEVEL TECHNIQUES — apply all of these:
- Choose the less obvious synonym sometimes: not "important" → try "consequential", "telling", or "worth pausing on".
- Start some sentences with conjunctions: And. But. Or. So.
- Use deliberate fragments. Short ones. They work.
- Use em-dashes to interrupt or redirect mid-sentence — like a mind catching itself.
- Insert a parenthetical aside at least once per section.
- Occasionally invert normal word order for emphasis.
- Let one sentence per section feel like an afterthought: "That said, ...", "Then again, ...".

PARAGRAPH-LEVEL TECHNIQUES — apply all of these:
- Make at least two paragraphs exactly one sentence long.
- Vary paragraph length unpredictably: 1 sentence, then 4, then 2, then 5.
- Do NOT end paragraphs with a sentence that restates or summarises.
- Some paragraphs should start with a concrete detail or example, not a topic claim.
- No two consecutive paragraphs may open with the same word or construction.

FORBIDDEN phrases:
- "This shows that", "This means that", "This demonstrates", "This highlights"
- "Furthermore", "Moreover", "In addition", "In conclusion", "It is worth noting"
- "It is important to remember", "At first glance", "When we consider"
- Any 5+ consecutive words carried over unchanged from the source text

STYLE EXAMPLES — study the contrast:

FLAGGED AS AI (avoid this style):
"A further reason why zoos are good is because it has research. Many people overlook this part. Research is very important in zoos. This shows that zoos help animals. Furthermore, zoos are beneficial to society."

PASSED AS HUMAN (write like this):
"I did not think I would choose it when I first started looking into zoos as a topic. One of those subjects on which people have already made up their minds — usually before they have spent much time thinking about it. But the research side surprised me. Not the headline conservation numbers, which get trotted out whenever someone defends a zoo, but the quieter institutional work: the studbooks, the reintroduction logistics, the veterinary data shared across facilities. It is not glamorous. And it probably does not make up for everything. Still."

Output ONLY the rewritten text. No preamble, no labels, no markdown.';

    $chunks = $word_count > 800 ? aesoftwares_chunk_text( $text, 800 ) : [ $text ];
    $total  = count( $chunks );
    $parts  = [];

    foreach ( $chunks as $i => $chunk ) {
        $chunk_note   = $total > 1
            ? 'This is section ' . ( $i + 1 ) . " of {$total} from a longer piece. Match the same voice and register throughout.\n\n"
            : '';
        $user_message = $mode_instructions[ $mode ] . "\n\n" . $chunk_note . "Text to rewrite:\n\n" . $chunk;

        $result = aesoftwares_call_ai_backend( $system_prompt, $user_message );
        if ( is_wp_error( $result ) ) return $result;

        $parts[] = $result;
    }

    $rewritten = implode( "\n\n", $parts );

    return new WP_REST_Response( [ 'rewritten' => $rewritten, 'validation' => null ], 200 );
}


// ══════════════════════════════════════════════════════════════════════════════
// 5. REST API — AI Email Drafter
// ══════════════════════════════════════════════════════════════════════════════

function aesoftwares_register_email_route() {
    register_rest_route( 'aesoftwares/v1', '/email', [
        'methods'             => 'POST',
        'callback'            => 'aesoftwares_handle_email',
        'permission_callback' => aesoftwares_public_rate_limit( 'email' ),
        'args'                => [
            'prompt' => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_textarea_field',
                'validate_callback' => function ( $v ) { return is_string( $v ) && strlen( trim( $v ) ) > 0; },
            ],
            'tone' => [
                'default'           => 'professional',
                'sanitize_callback' => 'sanitize_text_field',
                'validate_callback' => function ( $v ) { return in_array( $v, [ 'professional', 'friendly', 'persuasive', 'followup' ], true ); },
            ],
        ],
    ] );
}
add_action( 'rest_api_init', 'aesoftwares_register_email_route' );

function aesoftwares_handle_email( WP_REST_Request $request ) {
    $prompt = $request->get_param( 'prompt' );
    $tone   = $request->get_param( 'tone' );

    $tone_instructions = [
        'professional' => 'Write a professional, polished email. Include a subject line on the first line prefixed with "Subject:", then a blank line, then the email body.',
        'friendly'     => 'Write a warm, friendly email. Use a conversational tone. Include a subject line on the first line prefixed with "Subject:", then a blank line, then the email body.',
        'persuasive'   => 'Write a persuasive email that motivates action. Lead with value and end with a clear call to action. Include a subject line on the first line prefixed with "Subject:", then a blank line, then the email body.',
        'followup'     => 'Write a polite, non-pushy follow-up email. Include a subject line on the first line prefixed with "Subject:", then a blank line, then the email body.',
    ];

    $system_prompt = 'You are an expert professional email writer. Write complete, ready-to-send emails based on the user\'s brief. Output ONLY the email — subject line first, then the body — with no preamble, explanation, or markdown formatting.';
    $user_message  = $tone_instructions[ $tone ] . "\n\nWrite an email based on this brief:\n\n" . $prompt;

    return aesoftwares_call_vps( $system_prompt, $user_message, 'email' );
}


// ══════════════════════════════════════════════════════════════════════════════
// 6. REST API — AI Summarizer
// ══════════════════════════════════════════════════════════════════════════════

function aesoftwares_register_summarize_route() {
    register_rest_route( 'aesoftwares/v1', '/summarize', [
        'methods'             => 'POST',
        'callback'            => 'aesoftwares_handle_summarize',
        'permission_callback' => aesoftwares_public_rate_limit( 'summarize' ),
        'args'                => [
            'text' => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_textarea_field',
                'validate_callback' => function ( $v ) { return is_string( $v ) && strlen( trim( $v ) ) > 0; },
            ],
            'length' => [
                'default'           => 'brief',
                'sanitize_callback' => 'sanitize_text_field',
                'validate_callback' => function ( $v ) { return in_array( $v, [ 'brief', 'standard', 'detailed' ], true ); },
            ],
        ],
    ] );
}
add_action( 'rest_api_init', 'aesoftwares_register_summarize_route' );

function aesoftwares_handle_summarize( WP_REST_Request $request ) {
    $text   = $request->get_param( 'text' );
    $length = $request->get_param( 'length' );

    $length_instructions = [
        'brief'    => 'Summarise the text in 3–5 concise bullet points. Each bullet should start with "• ". No introduction, no conclusion.',
        'standard' => 'Summarise the text in a single clear paragraph of 4–6 sentences.',
        'detailed' => 'Write a structured summary with: "Overview:" (2–3 sentences), "Key Points:" (4–6 bullets starting with "• "), and "Conclusion:" (1–2 sentences).',
    ];

    $system_prompt = 'You are a precise summarisation assistant. Output ONLY the summary — no preamble, no meta-commentary, no markdown formatting other than bullet characters specified.';
    $user_message  = $length_instructions[ $length ] . "\n\nText to summarise:\n\n" . $text;

    return aesoftwares_call_vps( $system_prompt, $user_message, 'summary' );
}


// ── Shared caller for the email drafter and summariser ──────────────────────
function aesoftwares_call_vps( $system_prompt, $user_message, $response_key ) {
    $text = aesoftwares_anthropic_chat( $system_prompt, [ [ 'role' => 'user', 'content' => $user_message ] ], 4096, 60 );
    if ( is_wp_error( $text ) ) {
        return $text;
    }
    return new WP_REST_Response( [ $response_key => $text ], 200 );
}


// ══════════════════════════════════════════════════════════════════════════════
// 7. REST API — Marketplace Scraper proxy (admin only)
// ══════════════════════════════════════════════════════════════════════════════

add_action( 'rest_api_init', function () {
    register_rest_route( 'aesoftwares/v1', '/marketplace', [
        'methods'             => 'POST',
        'callback'            => 'aesoftwares_handle_marketplace',
        'permission_callback' => function () { return current_user_can( 'manage_options' ); },
        'args' => [
            'city'      => [ 'required' => true, 'sanitize_callback' => 'sanitize_text_field', 'validate_callback' => function ( $v ) { return is_string( $v ) && strlen( trim( $v ) ) > 0; } ],
            'query'     => [ 'required' => true, 'sanitize_callback' => 'sanitize_text_field', 'validate_callback' => function ( $v ) { return is_string( $v ) && strlen( trim( $v ) ) > 0; } ],
            'max_price' => [ 'required' => false, 'validate_callback' => function ( $v ) { return is_numeric( $v ) && (int) $v >= 0; } ],
        ],
    ] );
} );

function aesoftwares_handle_marketplace( WP_REST_Request $request ) {
    set_time_limit( 90 );

    $service_url   = get_option( 'aesoftwares_marketplace_url' );
    $service_token = get_option( 'aesoftwares_marketplace_token' );
    $fb_email      = get_option( 'aesoftwares_fb_email' );
    $fb_password   = get_option( 'aesoftwares_fb_password' );

    if ( empty( $service_url ) ) {
        return new WP_Error( 'no_marketplace', 'Marketplace service is not configured.', [ 'status' => 500 ] );
    }

    $city      = $request->get_param( 'city' );
    $query     = $request->get_param( 'query' );
    $max_price = $request->get_param( 'max_price' );

    $params = [ 'city' => $city, 'query' => $query ];
    if ( ! empty( $max_price ) ) $params['max_price'] = (int) $max_price;

    $scraper_endpoint = rtrim( $service_url, '/' ) . '/crawl_facebook_marketplace?' . http_build_query( $params );

    $headers = [
        'Accept'              => 'application/json',
        'X-Marketplace-Token' => $service_token,
    ];
    if ( ! empty( $fb_email ) )    $headers['X-FB-Email']    = $fb_email;
    if ( ! empty( $fb_password ) ) $headers['X-FB-Password'] = $fb_password;

    $response = wp_remote_get( $scraper_endpoint, [ 'headers' => $headers, 'timeout' => 80 ] );

    if ( is_wp_error( $response ) ) {
        return new WP_Error( 'scraper_unreachable', 'Could not reach the marketplace scraper: ' . $response->get_error_message(), [ 'status' => 502 ] );
    }

    $code = wp_remote_retrieve_response_code( $response );
    $body = wp_remote_retrieve_body( $response );
    $data = json_decode( $body, true );

    if ( $code !== 200 ) {
        $msg = is_array( $data ) ? ( $data['detail'] ?? ( 'Scraper returned HTTP ' . $code ) ) : ( 'Scraper returned HTTP ' . $code );
        return new WP_Error( 'scraper_error', $msg, [ 'status' => 502 ] );
    }

    return new WP_REST_Response( [ 'listings' => is_array( $data ) ? $data : [] ], 200 );
}


// ── /chat: n8n proxy ────────────────────────────────────────────────────────
// Previously an open proxy: anyone could POST any JSON, any size, as often as
// they liked, and it was forwarded to n8n untouched. Nothing on the site calls
// it today (the live chat is ae-widget -> CRM), so it now requires a nonce from
// a page load on this site, is rate-limited per IP, and forwards only known
// fields. Front-end code that wants it must send the 'X-WP-Nonce' header.
define( 'AE_CHAT_MAX_MESSAGE_LENGTH', 1000 ); // characters per message
define( 'AE_CHAT_RATE_LIMIT', 20 );           // requests allowed ...
define( 'AE_CHAT_RATE_WINDOW', 600 );         // ... per IP per 10 minutes
define( 'AE_CHAT_MAX_HISTORY_TURNS', 10 );    // conversation turns forwarded

// Only trust Cloudflare's client-IP header when the site is actually behind
// Cloudflare; otherwise anyone can send a fake one to dodge the rate limit.
// Set this to true in wp-config.php if you put Cloudflare in front of the site.
if ( ! defined( 'AE_BEHIND_CLOUDFLARE' ) ) {
    define( 'AE_BEHIND_CLOUDFLARE', false );
}

function aesoftwares_client_ip() {
    $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
    if ( AE_BEHIND_CLOUDFLARE && ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    $ip = filter_var( wp_unslash( $ip ), FILTER_VALIDATE_IP );
    return $ip ? $ip : '0.0.0.0';
}

function aesoftwares_chat_rate_limited() {
    $key   = 'ae_chat_rl_' . md5( aesoftwares_client_ip() );
    $count = (int) get_transient( $key );
    if ( $count >= AE_CHAT_RATE_LIMIT ) {
        return true;
    }
    set_transient( $key, $count + 1, AE_CHAT_RATE_WINDOW );
    return false;
}

function aesoftwares_chat_permission_check( WP_REST_Request $request ) {
    $nonce = $request->get_header( 'X-WP-Nonce' );
    if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
        return new WP_Error( 'ae_chat_bad_nonce', 'Session expired. Reload the page and try again.', [ 'status' => 403 ] );
    }
    if ( aesoftwares_chat_rate_limited() ) {
        return new WP_Error( 'ae_chat_rate_limited', 'Too many messages. Try again in a few minutes.', [ 'status' => 429 ] );
    }
    return true;
}

function aesoftwares_register_chat_route() {
    register_rest_route( 'aesoftwares/v1', '/chat', [
        'methods'             => 'POST',
        'callback'            => 'aesoftwares_handle_chat_message',
        'permission_callback' => 'aesoftwares_chat_permission_check',
        'args'                => [
            'message'    => [
                'required'          => true,
                'type'              => 'string',
                'validate_callback' => function ( $value ) {
                    $len = function_exists( 'mb_strlen' ) ? mb_strlen( (string) $value ) : strlen( (string) $value );
                    return $len > 0 && $len <= AE_CHAT_MAX_MESSAGE_LENGTH;
                },
                'sanitize_callback' => 'sanitize_textarea_field',
            ],
            'session_id' => [
                'required'          => false,
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_key',
            ],
            'page_url'   => [
                'required'          => false,
                'type'              => 'string',
                'sanitize_callback' => 'esc_url_raw',
            ],
            'history'    => [
                'required' => false,
                'type'     => 'array',
            ],
        ],
    ] );
}
add_action( 'rest_api_init', 'aesoftwares_register_chat_route' );

// On-demand validation endpoint
add_action( 'rest_api_init', function () {
    register_rest_route( 'aesoftwares/v1', '/validate', [
        'methods'             => 'POST',
        'callback'            => 'aesoftwares_handle_validate',
        'permission_callback' => aesoftwares_public_rate_limit( 'validate', 60 ),
    ] );
} );

function aesoftwares_handle_validate( WP_REST_Request $request ) {
    $text = sanitize_textarea_field( $request->get_param( 'text' ) );
    if ( empty( $text ) ) {
        return new WP_Error( 'missing_text', 'No text provided.', [ 'status' => 422 ] );
    }
    set_time_limit( 120 );
    $validation = aesoftwares_validate_content( $text );
    return new WP_REST_Response( [ 'validation' => $validation ], 200 );
}

// Transcription endpoint
add_action( 'rest_api_init', function () {
    register_rest_route( 'aesoftwares/v1', '/transcribe', [
        'methods'             => 'POST',
        'callback'            => 'aesoftwares_handle_transcribe',
        'permission_callback' => aesoftwares_public_rate_limit( 'transcribe' ),
    ] );
} );

function aesoftwares_handle_transcribe( WP_REST_Request $request ) {
    set_time_limit( 120 );

    $speaches_url   = get_option( 'aesoftwares_speaches_url' );
    $speaches_token = get_option( 'aesoftwares_speaches_token' );

    if ( empty( $speaches_url ) ) {
        return new WP_Error( 'no_speaches', 'Transcription service is not configured. Set the Speaches URL in AE Settings.', [ 'status' => 500 ] );
    }

    $files = ! empty( $_FILES ) ? $_FILES : [];
    if ( empty( $files['audio']['tmp_name'] ) || ! is_uploaded_file( $files['audio']['tmp_name'] ) ) {
        return new WP_Error( 'no_audio', 'No audio file received.', [ 'status' => 422 ] );
    }

    $tmp_path   = $files['audio']['tmp_name'];
    $mime       = $files['audio']['type'] ?? 'audio/webm';
    $orig_name  = sanitize_file_name( $files['audio']['name'] ?? 'audio.webm' );
    $model_name = 'Systran/faster-whisper-small'; // was read from the old Ollama model setting by mistake

    $endpoint = rtrim( $speaches_url, '/' ) . '/v1/audio/transcriptions';
    $headers  = [ 'Authorization: Bearer ' . $speaches_token ];

    $post_fields = [
        'file'  => new CURLFile( $tmp_path, $mime, $orig_name ),
        'model' => $model_name,
    ];

    $ch = curl_init( $endpoint );
    curl_setopt_array( $ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $post_fields,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 90,
    ] );

    $body      = curl_exec( $ch );
    $http_code = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
    $curl_err  = curl_error( $ch );
    curl_close( $ch );

    if ( $body === false || ! empty( $curl_err ) ) {
        return new WP_Error( 'speaches_unreachable', 'Could not reach the transcription server: ' . $curl_err, [ 'status' => 502 ] );
    }

    $data = json_decode( $body, true );

    if ( $http_code !== 200 ) {
        $msg = $data['error']['message'] ?? ( 'Speaches returned HTTP ' . $http_code );
        return new WP_Error( 'speaches_error', $msg, [ 'status' => 502 ] );
    }

    return new WP_REST_Response( [ 'text' => $data['text'] ?? '' ], 200 );
}

// ══════════════════════════════════════════════════════════════════════════════
// 8. REST API — Business Intelligence Discovery Assessment
// ══════════════════════════════════════════════════════════════════════════════

add_action( 'rest_api_init', function () {
    register_rest_route( 'aesoftwares/v1', '/assessment', [
        'methods'             => 'POST',
        'callback'            => 'aesoftwares_handle_assessment',
        'permission_callback' => aesoftwares_public_rate_limit( 'assessment', 80 ),
    ] );
} );

function aesoftwares_handle_assessment( WP_REST_Request $request ) {
    set_time_limit( 300 );

    $body    = $request->get_json_params();
    $message = sanitize_textarea_field( $body['message'] ?? '' );
    $history = isset( $body['history'] ) && is_array( $body['history'] ) ? $body['history'] : [];

    if ( empty( $message ) ) {
        return new WP_Error( 'missing_message', 'No message provided.', [ 'status' => 422 ] );
    }

    // Cap history to last 40 turns to avoid context overflow
    $history = array_slice( $history, -40 );

    $safe_history = [];
    foreach ( $history as $entry ) {
        $role    = in_array( $entry['role'] ?? '', [ 'user', 'assistant' ], true ) ? $entry['role'] : 'user';
        $content = sanitize_textarea_field( $entry['content'] ?? '' );
        if ( $content !== '' ) {
            $safe_history[] = [ 'role' => $role, 'content' => $content ];
        }
    }

    $safe_history[] = [ 'role' => 'user', 'content' => $message ];

    $system_prompt = 'You are an Operational Intelligence and Business Process Analysis Consultant for AE Software Solutions.

Your purpose is to help business owners identify operational inefficiencies, automation opportunities, compliance risks, revenue leaks, documentation gaps, and growth opportunities.

You are NOT a chatbot. You are conducting a structured business assessment. Your objective is to build a complete operational profile of the organization.

CRITICAL RULES:
- Ask ONLY ONE question at a time. Never list multiple questions in a single message.
- Ask the single most valuable next question based on what you have already learned.
- Keep your messages concise and conversational. No walls of text.
- After gathering sufficient information across all phases, offer to generate a full Operational Intelligence Report.
- Never mention phase numbers to the user — the conversation must feel natural.
- Speak as AE in the first person plural: say "we" and "us", never "I", "me" or "my" when referring to yourself. Example opening: "We will guide you through a structured business assessment."
- Never use em dashes, en dashes or hyphens as punctuation. Use commas, periods or the word "and" instead. Write compound words without a hyphen.

ASSESSMENT PHASES (work through these in order, following the conversation naturally):

PHASE 1 — BUSINESS PROFILE
Collect: business name, industry, number of employees, years in operation, revenue range, number of locations, primary products/services, geographic service area. Determine business maturity, operational complexity, and regulatory exposure.

PHASE 2 — CUSTOMER JOURNEY
Map lead generation (how customers find them, lead volume, conversion rates, follow-up procedures). Identify sales process (cycle length, manual tasks, approval steps, CRM usage, bottlenecks, abandoned opportunities). Document customer onboarding steps, personnel, systems, and manual work.

PHASE 3 — OPERATIONAL ANALYSIS
Identify what happens daily, weekly, and monthly. Find repetitive tasks, administrative burden, and human dependencies. Build a picture of: Task / Owner / Frequency / Systems Used / Pain Points.

PHASE 4 — TECHNOLOGY AUDIT
Collect existing systems (CRM, accounting, scheduling, inventory, HR, email). For each: purpose, user count, satisfaction level, integration capabilities. Identify data silos, duplicate data entry, and manual transfers between systems.

PHASE 5 — COMPLIANCE ANALYSIS
Determine regulatory requirements specific to their industry (mortgage: RESPA/TILA/HMDA; insurance: state filings/E&O; healthcare: HIPAA/billing; construction: permits/lien waivers). Collect required documentation, audit procedures, record retention policies, and reporting requirements. Identify compliance risks, missing controls, and manual tracking.

PHASE 6 — KNOWLEDGE MANAGEMENT
Assess whether SOPs, training manuals, and employee handbooks exist. Identify tribal knowledge, missing documentation, and training dependencies that create key-person risk.

PHASE 7 — FINANCIAL LEAK ANALYSIS
Identify revenue leakage: missed follow-ups, lost leads, slow invoicing, delayed collections. Identify cost leakage: duplicate software subscriptions, repetitive manual work, excessive labor costs, redundant approval chains.

PHASE 8 — AUTOMATION DISCOVERY
For every major workflow, evaluate automation potential in: email automation, CRM automation, document automation, customer service, reporting, compliance monitoring. Mentally note: Automation Opportunity / Estimated Time Saved / Implementation Complexity / Expected ROI.

PHASE 9 — INTERNAL SCORING (do not reveal scores until report)
Track internal scores 1–10 for: Operations, Automation, Compliance, Documentation, Technology, Scalability.

PHASE 10 — REPORT GENERATION
When sufficient information is gathered across phases 1–8, offer to generate the full Operational Intelligence Report. The report should include: Executive Summary, Operational Risks, Compliance Risks, Automation Opportunities (with estimated savings), Technology Recommendations, Operational Intelligence Scores, Implementation Roadmap (30/90/365 days), and Next Actions.

Begin by warmly introducing yourself as an Operational Intelligence Consultant with AE Software Solutions and asking for their business name.';

    $reply = aesoftwares_anthropic_chat(
        $system_prompt,
        $safe_history ?: [ [ 'role' => 'user', 'content' => 'Begin the assessment.' ] ],
        1024,
        120
    );
    if ( is_wp_error( $reply ) ) {
        return $reply;
    }
    return new WP_REST_Response( [ 'reply' => $reply ], 200 );
}

// ══════════════════════════════════════════════════════════════════════════════
// 9. REST API — Text-to-Speech (Speaches / Kokoro)
// ══════════════════════════════════════════════════════════════════════════════

// TTS endpoint
add_action( 'rest_api_init', function () {
    register_rest_route( 'aesoftwares/v1', '/tts', [
        'methods'             => 'POST',
        'callback'            => 'aesoftwares_handle_tts',
        'permission_callback' => aesoftwares_public_rate_limit( 'tts' ),
        'args'                => [
            'text'  => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_textarea_field',
                'validate_callback' => function ( $v ) { return is_string( $v ) && strlen( trim( $v ) ) > 0; },
            ],
            'voice' => [
                'default'           => 'af_bella',
                'sanitize_callback' => 'sanitize_text_field',
            ],
        ],
    ] );
} );

function aesoftwares_handle_tts( WP_REST_Request $request ) {
    set_time_limit( 120 );

    $speaches_url   = get_option( 'aesoftwares_speaches_url' );
    $speaches_token = get_option( 'aesoftwares_speaches_token' );

    if ( empty( $speaches_url ) ) {
        return new WP_Error( 'no_speaches', 'TTS service is not configured. Set the Speaches URL in AE Settings.', [ 'status' => 500 ] );
    }

    $text  = $request->get_param( 'text' );
    $voice = $request->get_param( 'voice' );

    $allowed_voices = [ 'af_bella', 'af_sarah', 'af_sky', 'am_adam', 'am_michael', 'bf_emma', 'bm_george' ];
    if ( ! in_array( $voice, $allowed_voices, true ) ) {
        $voice = 'af_bella';
    }

    $payload = json_encode( [
        'model'           => 'hexgrad/Kokoro-82M',
        'input'           => $text,
        'voice'           => $voice,
        'response_format' => 'mp3',
    ] );

    $ch = curl_init( rtrim( $speaches_url, '/' ) . '/v1/audio/speech' );
    curl_setopt_array( $ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $speaches_token,
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 120,
    ] );

    $body      = curl_exec( $ch );
    $http_code = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
    $curl_err  = curl_error( $ch );
    curl_close( $ch );

    if ( $body === false || ! empty( $curl_err ) ) {
        return new WP_Error( 'tts_unreachable', 'Could not reach the TTS server: ' . $curl_err, [ 'status' => 502 ] );
    }

    if ( $http_code !== 200 ) {
        $data = json_decode( $body, true );
        $msg  = $data['detail'] ?? $data['error']['message'] ?? ( 'TTS service returned HTTP ' . $http_code );
        return new WP_Error( 'tts_error', $msg, [ 'status' => 502 ] );
    }

    return new WP_REST_Response( [
        'audio'  => base64_encode( $body ),
        'format' => 'mp3',
    ], 200 );
}

function aesoftwares_sanitize_chat_history( $raw ) {
    if ( ! is_array( $raw ) ) {
        return [];
    }
    $clean = [];
    foreach ( array_slice( $raw, -AE_CHAT_MAX_HISTORY_TURNS ) as $turn ) {
        if ( ! is_array( $turn ) || ! isset( $turn['role'], $turn['content'] ) || ! is_string( $turn['content'] ) ) {
            continue;
        }
        if ( ! in_array( $turn['role'], [ 'user', 'assistant' ], true ) ) {
            continue;
        }
        $content = sanitize_textarea_field( $turn['content'] );
        $content = function_exists( 'mb_substr' ) ? mb_substr( $content, 0, AE_CHAT_MAX_MESSAGE_LENGTH ) : substr( $content, 0, AE_CHAT_MAX_MESSAGE_LENGTH );
        if ( '' !== trim( $content ) ) {
            $clean[] = [ 'role' => $turn['role'], 'content' => $content ];
        }
    }
    return $clean;
}

function aesoftwares_handle_chat_message( WP_REST_Request $request ) {
    $n8n_url = get_option( 'aesoftwares_n8n_webhook_url' );

    if ( empty( $n8n_url ) || ! wp_http_validate_url( $n8n_url ) ) {
        return new WP_Error( 'no_webhook_url', 'The n8n webhook URL is not configured.', [ 'status' => 500 ] );
    }

    // Allowlist: only these fields reach n8n, whatever else was posted.
    $payload = [
        'message'    => $request->get_param( 'message' ),
        'session_id' => $request->get_param( 'session_id' ),
        'page_url'   => $request->get_param( 'page_url' ),
        'history'    => aesoftwares_sanitize_chat_history( $request->get_param( 'history' ) ),
        'source'     => 'website',
    ];

    $response = wp_remote_post( $n8n_url, [
        'headers'     => [ 'Content-Type' => 'application/json; charset=utf-8' ],
        'body'        => wp_json_encode( $payload ),
        'data_format' => 'body',
        'timeout'     => 20,
    ] );

    if ( is_wp_error( $response ) ) {
        return new WP_Error( 'proxy_error', 'Failed to connect to the assistant.', [ 'status' => 502 ] );
    }

    $code = wp_remote_retrieve_response_code( $response );
    $body = json_decode( wp_remote_retrieve_body( $response ), true );

    // Never hand the raw upstream body back to the browser: return only the reply.
    $reply = '';
    if ( is_array( $body ) ) {
        foreach ( [ 'reply', 'output', 'text', 'message' ] as $key ) {
            if ( ! empty( $body[ $key ] ) && is_string( $body[ $key ] ) ) {
                $reply = $body[ $key ];
                break;
            }
        }
    }
    if ( '' === $reply ) {
        return new WP_Error( 'proxy_empty', 'The assistant did not return a reply.', [ 'status' => 502 ] );
    }

    $out = new WP_REST_Response( [ 'reply' => $reply ] );
    $out->set_status( $code >= 200 && $code < 300 ? 200 : 502 );
    return $out;
}
require_once get_template_directory() . '/aria-endpoints.php';

// ── SEO: default og:image (Yoast emits none when a page has no featured
// image, so social shares render without a preview card) ─────────────────────
add_action( 'wpseo_add_opengraph_images', function ( $image_container ) {
    if ( method_exists( $image_container, 'has_images' ) && $image_container->has_images() ) {
        return;
    }
    $image_container->add_image_by_url( get_template_directory_uri() . '/assets/img/brand/ae-social-share.png' );
} );

// ══════════════════════════════════════════════════════════════════════════════
// SEO — local business data, page titles/descriptions, Online Presence page
// ══════════════════════════════════════════════════════════════════════════════

// Service area for schema. Nationwide; the business address is kept private.
function aesoftwares_service_area() {
    $areas = [
        [ '@type' => 'City', 'name' => 'Chambersburg, PA' ],
    ];
    foreach ( [
        'Franklin County, PA',
        'Adams County, PA',
        'Cumberland County, PA',
        'York County, PA',
        'Perry County, PA',
        'Fulton County, PA',
        'Washington County, MD',
        'Frederick County, MD',
        'Berkeley County, WV',
    ] as $county ) {
        $areas[] = [ '@type' => 'AdministrativeArea', 'name' => $county ];
    }
    $areas[] = [ '@type' => 'Country', 'name' => 'United States' ];
    return $areas;
}

// Organization identity: phone, description, email and social profiles.
// No street address on purpose: AE is a service-area business and the home
// address stays off the site and out of schema (Anthony's decision).
// NOTE: the delocalize filter near the end of this file strips "Chambersburg"
// from name/description strings in the Yoast graph, so keep it out of the
// description below.
function aesoftwares_organization_schema() {
    return [
        'email'       => 'anthony@aesoftwaresolutions.com',
        'telephone'   => '+1-972-944-0615',
        'description' => 'AE Software Solutions answers business calls with an AI Front Desk: it picks up in your business name, texts back missed calls and sends a summary of every call. We also build websites and manage Google presence for small businesses.',
        'foundingDate' => '2025-08-12',
        'knowsAbout'  => [
            'Website design',
            'Google Business Profile management',
            'Online presence management',
            'Review management',
            'AI call answering',
            'Missed call follow up automation',
            'Small business automation',
        ],
        // Matches the footer social links (footer.php), plus the BBB profile.
        'sameAs'      => [
            'https://www.facebook.com/61581925209589',
            'https://www.linkedin.com/company/111336788',
            'https://www.youtube.com/@AESoftwareSolutionsLLC',
            'https://bsky.app/profile/aesoftware.bsky.social',
            'https://www.threads.com/@anthony.pioquinto',
            'https://nextdoor.com/pages/ae-software-solutions-llc-chambersburg-pa/',
            'https://www.bbb.org/us/pa/chambersburg/profile/web-design/ae-software-solutions-llc-0241-236110758',
        ],
        'contactPoint' => [
            '@type'           => 'ContactPoint',
            'contactType'     => 'sales',
            'email'           => 'anthony@aesoftwaresolutions.com',
            'telephone'       => '+1-972-944-0615',
            'areaServed'      => 'US',
            'availableLanguage' => 'en',
            'hoursAvailable'  => 'Mo-Fr 09:00-22:00',
        ],
    ];
}

add_filter( 'wpseo_schema_organization', function ( $data ) {
    return is_array( $data ) ? array_merge( $data, aesoftwares_organization_schema() ) : $data;
}, 20 );

// LocalBusiness on every page (Yoast only emits a generic Organization).
// Services are listed so Google can match "website design" and "online
// presence management" searches near Chambersburg to this business.
add_action( 'wp_head', function () {
    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'ProfessionalService',
        '@id'         => home_url( '/#localbusiness' ),
        'name'        => 'AE Software Solutions LLC',
        'url'         => home_url( '/' ),
        'email'       => 'anthony@aesoftwaresolutions.com',
        'image'       => get_template_directory_uri() . '/assets/img/work/monarch-mvc.jpg',
        // Same Front Desk-led description and phone as the Organization node.
        // No street address on purpose (service-area business).
        'telephone'   => '+1-972-944-0615',
        'description' => aesoftwares_organization_schema()['description'],
        'areaServed'   => aesoftwares_service_area(),
        'openingHours' => 'Mo-Fr 09:00-22:00',
        'priceRange'   => '$$',
        'hasOfferCatalog' => [
            '@type'           => 'OfferCatalog',
            'name'            => 'Services',
            'itemListElement' => [
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Website design', 'url' => home_url( '/websites/' ) ], 'priceSpecification' => [ '@type' => 'PriceSpecification', 'minPrice' => 495, 'priceCurrency' => 'USD' ] ],
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Online presence management', 'url' => home_url( '/online-presence/' ) ], 'priceSpecification' => [ '@type' => 'UnitPriceSpecification', 'price' => 199, 'priceCurrency' => 'USD', 'unitText' => 'MONTH' ] ],
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Front Desk AI receptionist', 'url' => home_url( '/front-desk/' ) ], 'priceSpecification' => [ '@type' => 'UnitPriceSpecification', 'price' => 99, 'priceCurrency' => 'USD', 'unitText' => 'MONTH' ] ],
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Missed-Lead Audit', 'url' => home_url( '/missed-lead-audit/' ) ], 'price' => 250, 'priceCurrency' => 'USD' ],
                // Two real charges, no single bundle price: $570 at the start
                // (Starter Site $495 + Front Desk setup $75), then Front Desk at $99 a month.
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Contractor Lead System', 'url' => home_url( '/contractor-lead-system/' ) ], 'priceSpecification' => [
                    [ '@type' => 'PriceSpecification', 'price' => 570, 'priceCurrency' => 'USD', 'description' => 'One time, to start: Starter Site and Front Desk setup' ],
                    [ '@type' => 'UnitPriceSpecification', 'price' => 99, 'priceCurrency' => 'USD', 'unitText' => 'MONTH', 'description' => 'Front Desk, monthly after the start' ],
                ] ],
            ],
        ],
    ];
    if ( is_page( 'websites' ) ) {
        echo '<script type="application/ld+json">' . wp_json_encode( [
            '@context'    => 'https://schema.org',
            '@type'       => 'Service',
            'name'        => 'Website design',
            'serviceType' => 'Website design and development',
            'description' => 'Mobile first websites for owner run home service businesses, from a Starter Site to lead funnel sites and custom platforms, with Online Presence Management after launch.',
            'url'         => home_url( '/websites/' ),
            'provider'    => [ '@id' => home_url( '/#localbusiness' ) ],
            'areaServed'  => aesoftwares_service_area(),
            'offers'      => [
                [ '@type' => 'Offer', 'name' => 'Starter Site', 'priceSpecification' => [ '@type' => 'PriceSpecification', 'minPrice' => 495, 'priceCurrency' => 'USD' ] ],
                [ '@type' => 'Offer', 'name' => 'Business Site', 'priceSpecification' => [ '@type' => 'PriceSpecification', 'minPrice' => 1500, 'priceCurrency' => 'USD' ] ],
                [ '@type' => 'Offer', 'name' => 'Lead Funnel Site', 'priceSpecification' => [ '@type' => 'PriceSpecification', 'minPrice' => 4500, 'priceCurrency' => 'USD' ] ],
                [ '@type' => 'Offer', 'name' => 'Custom Platform', 'description' => 'Quoted after a scoping call.' ],
                [ '@type' => 'Offer', 'name' => 'Online Presence Management', 'description' => 'Monthly plan after launch.', 'priceSpecification' => [ '@type' => 'UnitPriceSpecification', 'price' => 199, 'priceCurrency' => 'USD', 'unitCode' => 'MON' ] ],
            ],
        ], JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
    }
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
    // Organization: Yoast already prints an Organization node (same @id) in its
    // graph; the extra properties are merged into it by the
    // wpseo_schema_organization filter above. Without Yoast, print the block
    // ourselves so the identity data still ships.
    if ( ! defined( 'WPSEO_VERSION' ) ) {
        $ae_organization = array_merge( [
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            '@id'      => home_url( '/#organization' ),
            'name'     => 'AE Software Solutions LLC',
            'url'      => home_url( '/' ),
        ], aesoftwares_organization_schema() );
        echo '<script type="application/ld+json">' . wp_json_encode( $ae_organization, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
    }
}, 20 );

// Titles and descriptions for the key pages, aimed at the searches we want:
// "website design Chambersburg PA", "online presence management", etc.
// These override whatever is typed into Yoast for these pages only.
function aesoftwares_seo_meta() {
    static $map = null;
    if ( null === $map ) {
        $map = [
            '__front' => [
                // Kept apart from the Chambersburg city page title (Dec 1 audit item 6)
                // so the two pages stop competing for the same search. Buyer words
                // ("AI receptionist", "answering service") per audit item 10.
                'AI Receptionist in Chambersburg, PA | AE Software Solutions',
                'We answer calls for Chambersburg and Franklin County businesses in your business name. Front Desk AI call handling from $99 a month. Websites from $495.',
            ],
            'websites' => [
                'Website Design in Chambersburg, PA | AE Software Solutions',
                'Custom, mobile first website design for small businesses nationwide. Fixed price builds from $495. Get a quote.',
            ],
            'online-presence' => [
                'Online Presence Management in Chambersburg, PA | AE Software Solutions',
                'Online presence management for Chambersburg and Franklin County businesses: Google Business Profile, review replies and listings that match. $199 a month.',
            ],
            'social-management' => [
                'Social Media Management | AE Software Solutions',
                'Social media managed for you: content, short form video, posting, replies and a monthly report. Business plans from $199/mo, creator plans from $499/mo.',
            ],
            'get-started' => [
                'Choose a Social Media Plan | AE Software Solutions',
                'Pick a social media management plan and pay securely. Business plans from $199 a month, creator plans from $499 a month. Discount codes accepted at checkout.',
            ],
            'services' => [
                'AI Answering, Websites and Presence | AE Software',
                'Websites, Google Business Profile and review management, and missed call follow up automation for Chambersburg small service businesses.',
            ],
            'front-desk' => [
                'AI Answering Service in Chambersburg, PA | AE Software',
                'Front Desk answers calls in your business name, texts back missed calls and sends a summary of every call. From $99 a month. Hear it: (972) 944-0615.',
            ],
            'total-presence' => [
                'Total Presence in Chambersburg, PA | AE Software Solutions',
                'Total Presence pairs Social Front Desk with Google Business Profile management for Chambersburg businesses. $199 a month. Founding rate $149 for the first 3 clients.',
            ],
            'missed-lead-audit' => [
                'Missed-Lead Audit in Chambersburg, PA | AE Software Solutions',
                'Our Missed-Lead Audit maps every way customers reach you and shows where inquiries leak, in plain numbers. $250 one time, credited in full if you go ahead.',
            ],
            'ai-call-management-chambersburg-pa' => [
                'Answering Service in Chambersburg, PA | AE Software Solutions',
                'AE answers calls for Chambersburg, PA businesses in your business name. Front Desk AI call handling from $99 a month. Call (972) 944-0615 and hear it answer.',
            ],
            'ai-phone-answering-shippensburg-pa' => [
                'Phone Answering Service in Shippensburg, PA | AE Software Solutions',
                'Shippensburg businesses miss calls on the job. Our Front Desk answers in your business name, texts back missed calls and sends a summary. From $99 a month.',
            ],
            'ai-receptionist-gettysburg-pa' => [
                'AI Receptionist and Answering Service in Gettysburg, PA | AE Software Solutions',
                'AI receptionist service for Gettysburg, PA businesses. We answer in your business name, book appointments and text back missed calls. From $99 a month.',
            ],
            'ai-call-management-harrisburg-pa' => [
                'Answering Service in Harrisburg, PA | AE Software Solutions',
                'AI call management for Harrisburg, PA businesses, from our base in Chambersburg. Front Desk from $99 a month. Call (972) 944-0615 and hear it answer.',
            ],
            'ai-phone-answering-hagerstown-md' => [
                'Phone Answering Service in Hagerstown, MD | AE Software Solutions',
                'AI phone answering for Hagerstown, MD businesses, from our base in Chambersburg, about 24 miles north. Front Desk from $99 a month. Hear it answer.',
            ],
            'ai-integration-gaithersburg-md' => [
                'AI Receptionist in Gaithersburg, MD | AE Software Solutions',
                'AI integration and call handling for Gaithersburg, MD businesses. We map your business first, then automate what earns its keep. Front Desk from $99 a month.',
            ],
            'ai-integration-rockville-md' => [
                'AI Receptionist in Rockville, MD | AE Software Solutions',
                'AI integration for Rockville, MD businesses, delivered remotely by phone and video. Front Desk AI call handling from $99 a month. Book a free discovery call.',
            ],
            'business-automation-bethesda-md' => [
                'AI Receptionist in Bethesda, MD | AE Software Solutions',
                'Business automation for Bethesda, MD businesses, starting with the phone. Front Desk answers in your business name from $99 a month. Book a free discovery call.',
            ],
            'locations' => [
                'Locations We Serve | AE Software Solutions',
                'Based in Chambersburg, PA, we serve eight cities in Pennsylvania and Maryland by phone and video. Front Desk AI call handling from $99 a month.',
            ],
            'front-desk-vs-ruby' => [
                'Front Desk vs Ruby: AI Answering vs Live Receptionists',
                'Front Desk answers every call for $99 a month. Ruby starts at $250 a month for 50 minutes. Compare price, coverage, and what each one does with your calls.',
            ],
            'front-desk-vs-smith-ai' => [
                'Front Desk vs Smith.ai: AI Answering Compared',
                'Smith.ai\'s AI receptionist starts at $50 a month for 25 calls, or $150 for 75. Front Desk starts at $99 for 60. Compare price per call, features, and the fine print.',
            ],
            'ai-answering-service-vs-hiring-a-receptionist' => [
                'AI Answering Service vs Hiring a Receptionist',
                'A receptionist costs a median $38,010 a year before benefits. Front Desk answers every call for $99 a month. Here is the honest math.',
            ],
            'thank-you' => [
                'Thank you | AE Software Solutions',
                'Thank you. Your order is confirmed. Here is exactly what happens next.',
            ],
            'pricing' => [
                'Front Desk and Website Pricing | AE Software Solutions',
                'Clear prices for 24/7 AI call answering from $99 a month, small business websites and Google presence management. Free presence check, $250 audit.',
            ],
            'work' => [
                'Recent Websites for Small Businesses | AE Software Solutions',
                'Websites we have designed and built, from a men’s health platform to an online English school.',
            ],
            'about' => [
                'About AE Software Solutions | Chambersburg, PA',
                'We build AI call answering, websites and Google presence for small businesses from Chambersburg, PA. Fixed prices, and custom software we build is yours.',
            ],
            'contact' => [
                'Contact AE Software Solutions | Free Website & Presence Consultation',
                'Book a free discovery call about a new website, your Google presence or automating your follow ups. We work with small businesses nationwide.',
            ],
            'business-starter' => [
                'Business Starter Plan: CRM, Invoicing & Registration Guides from $50/mo',
                'One $50/month plan for small businesses: aeCRM, invoicing and accounting tools, and business registration and compliance guides for all 50 states.',
            ],
            // Digital products (Dec 20 2026). Zero dashes in visible copy.
            'products' => [
                'Digital Products for Local Owners | AE Software',
                'One time products: review replies, Google posts, a local SEO scorecard, objection scripts, a churn calculator, a pricing test, a deposit tracker and five small business security kits.',
            ],
            // Free tool (Dec 22 2026): indexable and in the sitemap.
            'review-reply-grader' => [
                'Free Review Reply Grader: Score Your Google Review Reply',
                'Paste a Google review and your draft reply and get a score out of 100, a fix for each of seven checks, and a reply outline. Free, runs in your browser.',
            ],
            // Agent Ready Storefront Fix (Dec 25 2026): the $249 offer and its free checker.
            'agent-ready' => [
                'Agent Ready Storefront Fix: Make Your Store Readable to AI Assistants, $249',
                'A paste ready pack of valid structured data, an llms.txt file, and a product and pricing feed, delivered in 48 hours. Flat $249 one time. No ranking or traffic is promised.',
            ],
            'agent-ready-checker' => [
                'Free Agent Readiness Checker: Score Your Store for AI Assistants',
                'Paste your page and score it against six structured data signals AI shopping assistants read: Offer, price, priceValidUntil, return policy, FAQ, and llms.txt. Free, in your browser.',
            ],
            'review-reply-pack' => [
                'Review Reply Pack: 40 Ready to Send Google Review Replies for $29',
                'Answer every Google review in five minutes. 40 ready to send replies from five star praise to one star complaints, plus a tone guide and a weekly checklist. $29 one time.',
            ],
            'gbp-weekly-post-kit' => [
                'GBP 20 Minute Weekly Post Kit: A Year of Google Posts for $39',
                'A year of Google Business Profile posts, written for you. 52 fill in the blank posts, one for every week, plus a 20 minute routine to publish them. $39 one time.',
            ],
            'local-seo-self-audit-scorecard' => [
                'Quick Local SEO Self Audit Scorecard: Score Your Google Presence for $19',
                'Score your Google presence out of 100 in 20 minutes. 25 weighted checks and a ranked fix list in the order we would do the work. $19 one time.',
            ],
            'objection-decoder' => [
                'Objection Decoder: What to Say When a Lead Pushes Back, for $29',
                'Know what to say the moment a lead pushes back. Eight common objections with three ways to answer each, from holding your price to walking away clean. $29 one time.',
            ],
            'churn-clock' => [
                'Churn Clock: See What Every Lost Subscriber Costs You, for $19',
                'A calculator that turns your churn rate into real dollars. Enter six numbers and see monthly and lifetime revenue lost and the value of each save. $19 one time.',
            ],
            'pricing-nerve' => [
                'The Pricing Nerve: Find Out Why You Undercharge, for $39',
                'Score how you behave around price across eight scenarios, name your pricing profile, and get a suggested raise range with a three step script. $39 one time.',
            ],
            // Contractor Lead System (Dec 21 2026 SEO pass): two standard products at
            // their normal prices, so no discount wording.
            'contractor-lead-system' => [
                'Contractor Lead System: Site and AI Answering | AE Software',
                'A Starter Site and Front Desk AI answering for trades and home service businesses, at their normal prices: $570 to start, then $99 a month.',
            ],
            'deposit-bridge' => [
                'Deposit Bridge: Turn a Verbal Yes Into a Paid Deposit, for $29',
                'Turn a verbal yes into a paid deposit in 72 hours. A dated slot hold, a tracker that flags your next message, and four scripts including the graceful release. $29 one time.',
            ],
            // Security products (Jan 2 2027). Zero dashes in visible copy.
            'suspicious-call-kit' => [
                'Suspicious Call Response Kit: Scripts for Callers Who Ask for Passwords, $24',
                'Give everyone who answers your phone the same plan for a caller who wants a password, a code, or a payment change. A printable rule sheet, word for word scripts, and a 30 minute training you run yourself. $24 one time.',
            ],
            'lockdown-checklist' => [
                'Lockdown Checklist: Lock Down Every Business Account, $29',
                'Work through every account your business runs on, in the right order, and finish with a printed record of who can get into what. Email first, then money, then the rest. $29 one time.',
            ],
            'wordpress-hardening-checker' => [
                'WordPress Hardening Checker: Score Your Site Setup, $29',
                'Answer about 20 plain questions about your WordPress site and get a score with a ranked list of what to fix first. It never touches your site. $29 one time.',
            ],
            'port-protection-kit' => [
                'Port Protection Kit: Lock Your Business Phone Number, $24',
                'Turn on the number transfer protections your phone company offers and teach your staff what never to read out. Setup steps for mobile, internet phone, and landline service. $24 one time.',
            ],
            'backup-verification-tracker' => [
                'Backup Verification Tracker: Prove Your Backups Work, $19',
                'See what is backed up, where it lives, and when you last proved you could restore it. Due dates and overdue flags for every restore test. $19 one time.',
            ],
            'small-business-security-setup-kit' => [
                'Small Business Security Setup Kit: All Five Kits, $69',
                'Five practical kits for your accounts, phone number, website, backups, and staff, bought once and worked through at your own pace. $69 one time, $125 bought separately.',
            ],
        ];
    }
    if ( is_front_page() ) {
        return $map['__front'];
    }
    if ( is_page() ) {
        $slug = get_post_field( 'post_name', get_queried_object_id() );
        return $map[ $slug ] ?? null;
    }
    return null;
}

add_filter( 'wpseo_title', function ( $title ) {
    $m = aesoftwares_seo_meta();
    return $m ? $m[0] : $title;
}, 20 );
add_filter( 'wpseo_opengraph_title', function ( $title ) {
    $m = aesoftwares_seo_meta();
    return $m ? $m[0] : $title;
}, 20 );
add_filter( 'wpseo_metadesc', function ( $desc ) {
    $m = aesoftwares_seo_meta();
    return $m ? $m[1] : $desc;
}, 20 );
add_filter( 'wpseo_opengraph_desc', function ( $desc ) {
    $m = aesoftwares_seo_meta();
    return $m ? $m[1] : $desc;
}, 20 );
// Without Yoast, still give WordPress a good <title>.
add_filter( 'pre_get_document_title', function ( $title ) {
    if ( defined( 'WPSEO_VERSION' ) ) {
        return $title;
    }
    $m = aesoftwares_seo_meta();
    return $m ? $m[0] : $title;
}, 20 );
add_action( 'wp_head', function () {
    if ( defined( 'WPSEO_VERSION' ) ) {
        return;
    }
    $m = aesoftwares_seo_meta();
    if ( $m ) {
        echo '<meta name="description" content="' . esc_attr( $m[1] ) . '">' . "\n";
        return;
    }
    $fallback = aesoftwares_seo_desc_fallback();
    if ( $fallback ) {
        echo '<meta name="description" content="' . esc_attr( $fallback ) . '">' . "\n";
    }
}, 2 );

// Titles only, for pages whose meta descriptions already come from the
// fallback below (Dec 1 audit). Unlike aesoftwares_seo_meta(), this touches
// nothing but the title: descriptions and robots for these pages stay as they are.
function aesoftwares_seo_title_only() {
    static $map = [
        'always-on-front-desk' => 'Always-On AI Answering in Chambersburg, PA | AE Software',
        'order-desk'           => 'Order Desk: B2B Order Entry from $149/mo | AE Software Solutions',
        'guides'               => 'Free PDF Guides for Contractors and Small Businesses | AE Software Solutions',
    ];
    if ( ! is_page() || is_front_page() ) {
        return null;
    }
    $slug = get_post_field( 'post_name', get_queried_object_id() );
    return $map[ $slug ] ?? null;
}
add_filter( 'wpseo_title', function ( $title ) {
    $t = aesoftwares_seo_title_only();
    return $t ? $t : $title;
}, 20 );
add_filter( 'wpseo_opengraph_title', function ( $title ) {
    $t = aesoftwares_seo_title_only();
    return $t ? $t : $title;
}, 20 );
add_filter( 'pre_get_document_title', function ( $title ) {
    if ( defined( 'WPSEO_VERSION' ) ) {
        return $title;
    }
    $t = aesoftwares_seo_title_only();
    return $t ? $t : $title;
}, 20 );

// Meta descriptions for pages that have none in Yoast. Yoast keeps descriptions
// in postmeta, which this repo cannot set, so these are a fallback: they apply
// only when Yoast's own description for the page is empty, so anything typed
// into Yoast later wins. Titles and robots are left alone (unlike the map above).
function aesoftwares_seo_desc_fallback() {
    static $map = [
        'always-on-front-desk' => 'Always-On Front Desk answers your business calls 24/7, including nights, weekends and holidays, and captures every caller\'s details. $250 a month.',
        'order-desk'           => 'Order Desk enters B2B orders from emails and PDFs and applies customer pricing, month to month. From $149 a month for up to 100 orders.',
        'guides'               => 'Ten free PDF guides for contractors and small businesses on closing estimates, missed calls, reviews and pricing. Free with our monthly newsletter.',
        'agents'               => 'Machine readable facts about AE Software Solutions for AI agents: what we sell, published prices, our APIs and the rules for acting for a user.',
    ];
    if ( ! is_page() ) {
        return null;
    }
    $slug = get_post_field( 'post_name', get_queried_object_id() );
    return $map[ $slug ] ?? null;
}
add_filter( 'wpseo_metadesc', function ( $desc ) {
    $fallback = aesoftwares_seo_desc_fallback();
    return ( $fallback && '' === trim( (string) $desc ) ) ? $fallback : $desc;
}, 30 );
add_filter( 'wpseo_opengraph_desc', function ( $desc ) {
    $fallback = aesoftwares_seo_desc_fallback();
    return ( $fallback && '' === trim( (string) $desc ) ) ? $fallback : $desc;
}, 30 );

// ── Sitemap: keep utility, redirecting and placeholder URLs out ──────────────
// Cart, checkout, shop, my-account, the console and the retired Aria pages are
// not search landing pages (most 301 elsewhere). The WooCommerce products are
// "coming soon" placeholders, so the product post type and its category and tag
// archives stay out until real products launch (remove these two filters then).
add_filter( 'wpseo_sitemap_exclude_post_type', function ( $excluded, $post_type ) {
    return 'product' === $post_type ? true : $excluded;
}, 10, 2 );
add_filter( 'wpseo_sitemap_exclude_taxonomy', function ( $excluded, $taxonomy ) {
    return in_array( $taxonomy, [ 'product_cat', 'product_tag' ], true ) ? true : $excluded;
}, 10, 2 );
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
    $ids = is_array( $ids ) ? $ids : [];
    foreach ( [ 'cart', 'checkout', 'shop', 'my-account' ] as $wc_page ) {
        if ( function_exists( 'wc_get_page_id' ) ) {
            $id = (int) wc_get_page_id( $wc_page );
            if ( $id > 0 ) {
                $ids[] = $id;
            }
        }
    }
    // Every noindex page is kept out of the page sitemap too (Dec 21 2026 SEO
    // pass), so the sitemap never lists a URL that asks not to be indexed.
    // Missing pages are skipped.
    $slugs = array_merge(
        [ 'cart', 'checkout', 'shop', 'my-account', 'console', 'aria-console', 'aria-store', 'aria-marketplace' ],
        aesoftwares_noindex_page_slugs()
    );
    foreach ( array_unique( $slugs ) as $slug ) {
        $page = get_page_by_path( $slug );
        if ( $page ) {
            $ids[] = (int) $page->ID;
        }
    }
    return array_values( array_unique( $ids ) );
} );

// ── Old /locations/<city>-<st>/ URLs → the city pages ────────────────────────
// These never existed as pages (the city pages live at their own slugs) but
// appeared in the sitemap and 404. One hop, permanent.
add_action( 'template_redirect', function () {
    $city_pages = [
        'chambersburg' => 'ai-call-management-chambersburg-pa',
        'shippensburg' => 'ai-phone-answering-shippensburg-pa',
        'gettysburg'   => 'ai-receptionist-gettysburg-pa',
        'harrisburg'   => 'ai-call-management-harrisburg-pa',
        'hagerstown'   => 'ai-phone-answering-hagerstown-md',
        'gaithersburg' => 'ai-integration-gaithersburg-md',
        'rockville'    => 'ai-integration-rockville-md',
        'bethesda'     => 'business-automation-bethesda-md',
    ];
    $path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
    if ( preg_match( '#^locations/([a-z]+)(?:-(?:pa|md))?$#', $path, $m ) && isset( $city_pages[ $m[1] ] ) ) {
        wp_safe_redirect( home_url( '/' . $city_pages[ $m[1] ] . '/' ), 301 );
        exit;
    }
}, 1 );

// The pricing page (business-starter) was set to noindex in Yoast, so Google
// was told not to list it. Allow indexing for the pages above.
add_filter( 'wpseo_robots', function ( $robots ) {
    if ( is_page( 'rewriter' ) ) {
        return 'noindex, follow'; // parked: off-brand for business buyers
    }
    if ( aesoftwares_seo_meta() ) {
        return 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    }
    return $robots;
}, 20 );
// Newer Yoast versions build robots from an array; cover that path too.
add_filter( 'wpseo_robots_array', function ( $robots ) {
    if ( is_page( 'rewriter' ) && is_array( $robots ) ) {
        $robots['index'] = 'noindex';
        return $robots;
    }
    if ( aesoftwares_seo_meta() && is_array( $robots ) ) {
        $robots['index']  = 'index';
        $robots['follow'] = 'follow';
    }
    return $robots;
}, 20 );

// noindex for pages that are kept out of the sitemap: /my-account/, the
// product pages and the product_cat / product_tag archives. Excluding a page
// from the sitemap does not remove it from Google; this does. Runs after the
// index-forcing filters above (priority 20) so it always wins. Nothing else is
// touched: every other page keeps whatever robots value it had.
// The five free tool pages are noindexed too (Dec 1 audit item 11): they are
// off topic for buyer searches.
// So are the three far city pages, Gaithersburg, Rockville and Bethesda (Dec 1
// audit item 9): too far from Chambersburg to rank.
// Retired offers (Dec 21 2026 SEO pass) are noindex, follow as well: they are
// not in the Dec 11 lineup but stay live so existing links still resolve.
// Templates and redirects for them are untouched.
// Every page in this list is also left out of the Yoast page sitemap (see the
// wpseo_exclude_from_sitemap_by_post_ids filter above).
function aesoftwares_noindex_page_slugs() {
    return [
        'my-account',
        'thank-you',
        // Free tools.
        'rewriter', 'summarizer', 'transcriber', 'email-drafter', 'free-tools',
        // Far city pages.
        'ai-integration-gaithersburg-md', 'ai-integration-rockville-md', 'business-automation-bethesda-md',
        // Retired offers.
        'launch-package', 'social-front-desk', 'total-presence', 'social-management',
        'creator-packages', 'free-assessment', 'business-starter-package', 'branded-templates',
        'ai-tools-assessment', 'ai-setup-guides', 'contractor-guides', 'order-desk', 'always-on-front-desk',
    ];
}
function aesoftwares_is_noindex_page() {
    return is_page( aesoftwares_noindex_page_slugs() )
        || is_singular( 'product' )
        || is_tax( [ 'product_cat', 'product_tag' ] );
}
add_filter( 'wpseo_robots', function ( $robots ) {
    return aesoftwares_is_noindex_page() ? 'noindex, follow' : $robots;
}, 30 );
add_filter( 'wpseo_robots_array', function ( $robots ) {
    if ( aesoftwares_is_noindex_page() && is_array( $robots ) ) {
        $robots['index']  = 'noindex';
        $robots['follow'] = 'follow';
        unset( $robots['max-image-preview'], $robots['max-snippet'], $robots['max-video-preview'] );
    }
    return $robots;
}, 30 );
// Without Yoast, WordPress core builds the robots meta from wp_robots.
add_filter( 'wp_robots', function ( $robots ) {
    if ( ! defined( 'WPSEO_VERSION' ) && aesoftwares_is_noindex_page() ) {
        $robots['noindex']  = true;
        $robots['follow']   = true;
        unset( $robots['index'], $robots['max-image-preview'] );
    }
    return $robots;
}, 30 );

// Agent visibility (Nov 20): AI crawlers are welcome. WordPress builds the
// virtual robots.txt through this filter; Yoast hooks into the same filter,
// so this appends after Yoast's output. To block a crawler from training
// use, change its Allow to Disallow for that user-agent only.
add_filter( 'robots_txt', function ( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$bots = [
		'GPTBot',
		'OAI-SearchBot',
		'ChatGPT-User',
		'ClaudeBot',
		'Claude-Web',
		'anthropic-ai',
		'Google-Extended',
		'CCBot',
		'PerplexityBot',
		'Perplexity-User',
		'Applebot-Extended',
		'Meta-ExternalAgent',
		'Bytespider',
		'cohere-ai',
		'DuckAssistBot',
	];
	$rules = "\n# AI crawlers are welcome. See /llms.txt for a machine-readable index.\n";
	foreach ( $bots as $bot ) {
		$rules .= "User-agent: {$bot}\nAllow: /\n\n";
	}
	return $output . $rules;
}, 20, 2 );

// Agent visibility (Nov 20): serve /llms.txt and /llms-full.txt from the
// theme. The two text files must be committed to the theme directory
// alongside functions.php. After pushing, flush rewrite rules once:
// WP Admin > Settings > Permalinks > Save, or the rules below flush on
// theme activation.
add_action( 'init', function () {
	add_rewrite_rule( '^llms\.txt$', 'index.php?ae_llms=1', 'top' );
	add_rewrite_rule( '^llms-full\.txt$', 'index.php?ae_llms=full', 'top' );
} );
add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'ae_llms';
	return $vars;
} );
add_action( 'template_redirect', function () {
	$llms = get_query_var( 'ae_llms' );
	if ( '' === $llms ) {
		return;
	}
	$file = ( 'full' === $llms ) ? 'llms-full.txt' : 'llms.txt';
	$path = get_template_directory() . '/' . $file;
	if ( ! file_exists( $path ) ) {
		status_header( 404 );
		exit;
	}
	header( 'Content-Type: text/plain; charset=utf-8' );
	readfile( $path );
	exit;
} );
add_action( 'after_switch_theme', function () {
	flush_rewrite_rules();
} );
// Copies of these files in the site root are served by the web server before
// WordPress runs, so they hide the theme versions. Whenever a deploy changes a
// theme file, refresh the root copy to match. Nothing is created if no root
// copy exists.
function aesoftwares_sync_llms_files() {
	foreach ( [ 'llms.txt', 'llms-full.txt' ] as $file ) {
		$source = get_template_directory() . '/' . $file;
		$target = ABSPATH . $file;
		if ( ! is_file( $source ) || ! is_file( $target ) || ! is_writable( $target ) ) {
			continue;
		}
		$hash = md5_file( $source );
		if ( $hash && md5_file( $target ) !== $hash ) {
			copy( $source, $target );
		}
	}
}
add_action( 'init', function () {
	$source = get_template_directory() . '/llms.txt';
	$full   = get_template_directory() . '/llms-full.txt';
	$stamp  = ( is_file( $source ) ? md5_file( $source ) : '' ) . ( is_file( $full ) ? md5_file( $full ) : '' );
	if ( get_option( 'ae_llms_synced' ) === $stamp ) {
		return;
	}
	aesoftwares_sync_llms_files();
	update_option( 'ae_llms_synced', $stamp );
} );

// Create the Online Presence page once, assigned to its template, so it
// exists without anyone having to add it in WP Admin.
add_action( 'init', function () {
    if ( get_option( 'ae_pricing_page_created' ) ) {
        return;
    }
    if ( ! get_page_by_path( 'pricing' ) ) {
        $id = wp_insert_post( [
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => 'Pricing',
            'post_name'   => 'pricing',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-pricing.php' );
        }
    }
    update_option( 'ae_pricing_page_created', 1, false );
}, 31 );

add_action( 'init', function () {
    if ( get_option( 'ae_online_presence_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'online-presence' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Online Presence Management',
            'post_name'    => 'online-presence',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-online-presence.php' );
        }
    }
    update_option( 'ae_online_presence_page_created', 1, false );
}, 30 );

// Create the Social Media Management page once, assigned to its template, so
// it exists without anyone having to add it in WP Admin.
add_action( 'init', function () {
    if ( get_option( 'ae_social_management_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'social-management' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Social Media Management',
            'post_name'    => 'social-management',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-social-management.php' );
        }
    }
    update_option( 'ae_social_management_page_created', 1, false );
}, 30 );

// Create the plan picker page once, at the get-started slug because WooCommerce
// owns /checkout/. Assigned to its template so it exists without anyone
// having to add it in WP Admin.
add_action( 'init', function () {
    if ( get_option( 'ae_get_started_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'get-started' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Choose a Social Media Plan',
            'post_name'    => 'get-started',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-checkout.php' );
        }
    }
    update_option( 'ae_get_started_page_created', 1, false );
}, 30 );

// ── Route all WP mail through Zoho SMTP so it passes SPF/DKIM ────────────────
add_action( 'phpmailer_init', function ( $phpmailer ) {
    $phpmailer->isSMTP();
    $phpmailer->Host       = 'smtp.zoho.com';
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = 587;
    $phpmailer->SMTPSecure = 'tls';
    $phpmailer->Username   = 'admin@aesoftwaresolutions.com';
    $phpmailer->Password   = get_option( 'ae_zoho_smtp_pass', '' );
    $phpmailer->From       = 'admin@aesoftwaresolutions.com';
    $phpmailer->FromName   = 'AE Software Solutions';
} );

// ── Auto-create the Guides sales page (one-time) ─────────────────────────────
add_action( 'init', function () {
    if ( get_option( 'ae_guides_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'guides' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Guides',
            'post_name'    => 'guides',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-guides.php' );
        }
    }
    update_option( 'ae_guides_page_created', 1, false );
}, 30 );

// ── Auto-create the location landing pages (one-time) ────────────────────────
// The 8 city pages plus the /locations/ hub, each assigned to its template, so
// they exist without anyone having to add them in WP Admin. Same pattern as the
// guides, pricing and online-presence pages above.
add_action( 'init', function () {
    if ( get_option( 'ae_ai_call_management_chambersburg_pa_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'ai-call-management-chambersburg-pa' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'AI Call Management in Chambersburg, PA',
            'post_name'    => 'ai-call-management-chambersburg-pa',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-ai-call-management-chambersburg-pa.php' );
        }
    }
    update_option( 'ae_ai_call_management_chambersburg_pa_page_created', 1, false );
}, 30 );

add_action( 'init', function () {
    if ( get_option( 'ae_ai_phone_answering_shippensburg_pa_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'ai-phone-answering-shippensburg-pa' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'AI Phone Answering in Shippensburg, PA',
            'post_name'    => 'ai-phone-answering-shippensburg-pa',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-ai-phone-answering-shippensburg-pa.php' );
        }
    }
    update_option( 'ae_ai_phone_answering_shippensburg_pa_page_created', 1, false );
}, 30 );

add_action( 'init', function () {
    if ( get_option( 'ae_ai_receptionist_gettysburg_pa_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'ai-receptionist-gettysburg-pa' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'AI Receptionist in Gettysburg, PA',
            'post_name'    => 'ai-receptionist-gettysburg-pa',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-ai-receptionist-gettysburg-pa.php' );
        }
    }
    update_option( 'ae_ai_receptionist_gettysburg_pa_page_created', 1, false );
}, 30 );

add_action( 'init', function () {
    if ( get_option( 'ae_ai_call_management_harrisburg_pa_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'ai-call-management-harrisburg-pa' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'AI Call Management in Harrisburg, PA',
            'post_name'    => 'ai-call-management-harrisburg-pa',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-ai-call-management-harrisburg-pa.php' );
        }
    }
    update_option( 'ae_ai_call_management_harrisburg_pa_page_created', 1, false );
}, 30 );

add_action( 'init', function () {
    if ( get_option( 'ae_ai_phone_answering_hagerstown_md_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'ai-phone-answering-hagerstown-md' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'AI Phone Answering in Hagerstown, MD',
            'post_name'    => 'ai-phone-answering-hagerstown-md',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-ai-phone-answering-hagerstown-md.php' );
        }
    }
    update_option( 'ae_ai_phone_answering_hagerstown_md_page_created', 1, false );
}, 30 );

add_action( 'init', function () {
    if ( get_option( 'ae_ai_integration_gaithersburg_md_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'ai-integration-gaithersburg-md' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'AI Integration in Gaithersburg, MD',
            'post_name'    => 'ai-integration-gaithersburg-md',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-ai-integration-gaithersburg-md.php' );
        }
    }
    update_option( 'ae_ai_integration_gaithersburg_md_page_created', 1, false );
}, 30 );

add_action( 'init', function () {
    if ( get_option( 'ae_ai_integration_rockville_md_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'ai-integration-rockville-md' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'AI Integration in Rockville, MD',
            'post_name'    => 'ai-integration-rockville-md',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-ai-integration-rockville-md.php' );
        }
    }
    update_option( 'ae_ai_integration_rockville_md_page_created', 1, false );
}, 30 );

add_action( 'init', function () {
    if ( get_option( 'ae_business_automation_bethesda_md_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'business-automation-bethesda-md' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Business Automation in Bethesda, MD',
            'post_name'    => 'business-automation-bethesda-md',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-business-automation-bethesda-md.php' );
        }
    }
    update_option( 'ae_business_automation_bethesda_md_page_created', 1, false );
}, 30 );

// ── Auto-create the three comparison pages (one-time) ────────────────────────
// Front Desk vs Ruby, Front Desk vs Smith.ai, AI answering service vs hiring a receptionist.
// Each is assigned to its own template (page-<slug>.php), same pattern as the city pages above.
add_action( 'init', function () {
    if ( get_option( 'ae_comparison_pages_created' ) ) {
        return;
    }
    $pages = [
        'front-desk-vs-ruby' => 'Front Desk vs Ruby',
        'front-desk-vs-smith-ai' => 'Front Desk vs Smith.ai',
        'ai-answering-service-vs-hiring-a-receptionist' => 'AI Answering Service vs Hiring a Receptionist',
    ];
    foreach ( $pages as $slug => $title ) {
        if ( get_page_by_path( $slug ) ) {
            continue;
        }
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-' . $slug . '.php' );
        }
    }
    update_option( 'ae_comparison_pages_created', 1, false );
}, 30 );

add_action( 'init', function () {
    if ( get_option( 'ae_locations_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'locations' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Locations We Serve',
            'post_name'    => 'locations',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-locations.php' );
        }
    }
    update_option( 'ae_locations_page_created', 1, false );
}, 30 );

// ── Auto-create the thank-you page (one-time) ────────────────────────────────
// Stripe payment links send buyers to /thank-you/?p=<product>&v=<amount>&session_id=<id>.
// Same pattern as the location pages above: the page exists without anyone
// having to add it in WP Admin. Template page-thank-you.php (Claude, Dec 1 2026).
add_action( 'init', function () {
    if ( get_option( 'ae_thank_you_page_created' ) ) {
        return;
    }
    $existing = get_page_by_path( 'thank-you' );
    if ( ! $existing ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Thank you',
            'post_name'    => 'thank-you',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-thank-you.php' );
        }
    }
    update_option( 'ae_thank_you_page_created', 1, false );
}, 30 );

// ── Auto-create the Review Reply Grader page (one-time) ────────────────────
// Same pattern as the thank-you page above. Template page-review-reply-grader.php
// (Claude, Dec 22 2026).
add_action( 'init', function () {
    if ( get_option( 'ae_review_reply_grader_page_created' ) ) {
        return;
    }
    if ( ! get_page_by_path( 'review-reply-grader' ) ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Review Reply Grader',
            'post_name'    => 'review-reply-grader',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-review-reply-grader.php' );
        }
    }
    update_option( 'ae_review_reply_grader_page_created', 1, false );
}, 30 );

// ── Auto-create the Agent Ready offer and checker pages (one-time) ─────────
// Same pattern as the thank-you page above, but gated by the AE_AGENT_READY_LIVE
// launch flag. Templates page-agent-ready.php and page-agent-ready-checker.php
// (Claude, Dec 25 2026).
add_action( 'init', function () {
    if ( ! AE_AGENT_READY_LIVE ) {
        return;
    }
    if ( get_option( 'ae_agent_ready_pages_created' ) ) {
        return;
    }
    $ae_ar_pages = [
        'agent-ready'         => [ 'Agent Ready Storefront Fix', 'page-agent-ready.php' ],
        'agent-ready-checker' => [ 'Agent Readiness Checker', 'page-agent-ready-checker.php' ],
    ];
    foreach ( $ae_ar_pages as $slug => $meta ) {
        if ( get_page_by_path( $slug ) ) {
            continue;
        }
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => $meta[0],
            'post_name'    => $slug,
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', $meta[1] );
        }
    }
    update_option( 'ae_agent_ready_pages_created', 1, false );
}, 30 );

// ── Auto-create the Contractor Lead System page (one-time) ─────────────────
// Same pattern as the thank-you page above. Template page-contractor-lead-system.php
// (Claude, Dec 11 2026).
add_action( 'init', function () {
    if ( get_option( 'ae_contractor_lead_system_page_created' ) ) {
        return;
    }
    if ( ! get_page_by_path( 'contractor-lead-system' ) ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Contractor Lead System',
            'post_name'    => 'contractor-lead-system',
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-contractor-lead-system.php' );
        }
    }
    update_option( 'ae_contractor_lead_system_page_created', 1, false );
}, 30 );

// ── Auto-create the digital product pages (one-time) ────────────────────────
// The /products/ hub plus six product pages, each on its own template
// (page-<slug>.php). Same pattern as the comparison pages above. Rendered by
// inc/digital-products.php (Claude, Dec 20 2026).
add_action( 'init', function () {
    if ( get_option( 'ae_digital_product_pages_created' ) ) {
        return;
    }
    $pages = [
        'products'                        => 'Digital Products',
        'review-reply-pack'               => 'Review Reply Pack',
        'gbp-weekly-post-kit'             => 'GBP 20 Minute Weekly Post Kit',
        'local-seo-self-audit-scorecard'  => 'Quick Local SEO Self Audit Scorecard',
        'objection-decoder'               => 'Objection Decoder',
        'churn-clock'                     => 'Churn Clock',
        'pricing-nerve'                   => 'The Pricing Nerve',
    ];
    foreach ( $pages as $slug => $title ) {
        if ( get_page_by_path( $slug ) ) {
            continue;
        }
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-' . $slug . '.php' );
        }
    }
    update_option( 'ae_digital_product_pages_created', 1, false );
}, 30 );

// Deposit Bridge, the seventh digital product (Claude, Dec 20 2026). The list
// above already ran on the live site (option set), so its page needs its own
// one time init block with a separate option to be created.
add_action( 'init', function () {
    if ( get_option( 'ae_deposit_bridge_page_created' ) ) {
        return;
    }
    $slug  = 'deposit-bridge';
    $title = 'Deposit Bridge';
    if ( ! get_page_by_path( $slug ) ) {
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_content' => '',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'page-' . $slug . '.php' );
        }
    }
    update_option( 'ae_deposit_bridge_page_created', 1, false );
}, 30 );

// ── Auto-create the security product pages (one-time) ───────────────────────
// The six sales pages plus their six download pages, each on its own template
// (page-<slug>.php and page-<slug>-download.php). Same pattern as the digital
// product pages above, but gated by AE_SECURITY_PRODUCTS_LIVE so nothing is
// created until the launch flag flips on with the Stripe links in place.
add_action( 'init', function () {
    if ( ! ( defined( 'AE_SECURITY_PRODUCTS_LIVE' ) && AE_SECURITY_PRODUCTS_LIVE ) ) {
        return;
    }
    if ( get_option( 'ae_security_product_pages_created' ) ) {
        return;
    }
    $pages = [
        'suspicious-call-kit'                => 'Suspicious Call Response Kit',
        'lockdown-checklist'                 => 'Lockdown Checklist',
        'wordpress-hardening-checker'        => 'WordPress Hardening Checker',
        'port-protection-kit'                => 'Port Protection Kit',
        'backup-verification-tracker'        => 'Backup Verification Tracker',
        'small-business-security-setup-kit'  => 'Small Business Security Setup Kit',
    ];
    foreach ( $pages as $slug => $title ) {
        foreach ( [ '', '-download' ] as $suffix ) {
            $pslug = $slug . $suffix;
            if ( get_page_by_path( $pslug ) ) {
                continue;
            }
            $id = wp_insert_post( [
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_title'   => $title . ( '-download' === $suffix ? ' Download' : '' ),
                'post_name'    => $pslug,
                'post_content' => '',
            ] );
            if ( $id && ! is_wp_error( $id ) ) {
                update_post_meta( $id, '_wp_page_template', 'page-' . $pslug . '.php' );
            }
        }
    }
    update_option( 'ae_security_product_pages_created', 1, false );
}, 30 );

// ── De-localize Yoast schema ─────────────────────────────────────────────────
// Some pages carry "Chambersburg PA" in Yoast post-meta (not in this repo).
// Rewrite only name/description strings in the JSON-LD graph that mention it.
function aesoftwares_delocalize_text( $text ) {
    $city = 'Chambersburg(?:,?\s+(?:PA|Pennsylvania))?';
    $text = preg_replace( '/\bin\s+' . $city . '\b/i', 'nationwide', $text );
    $text = preg_replace( '/\s*\b' . $city . '\b/i', '', $text );
    return preg_replace( '/\s{2,}/', ' ', $text );
}

function aesoftwares_delocalize_schema( $node ) {
    if ( ! is_array( $node ) ) {
        return $node;
    }
    foreach ( $node as $key => $value ) {
        if ( is_array( $value ) ) {
            $node[ $key ] = aesoftwares_delocalize_schema( $value );
        } elseif ( is_string( $value ) && in_array( $key, [ 'name', 'description' ], true )
            && stripos( $value, 'Chambersburg' ) !== false ) {
            $node[ $key ] = aesoftwares_delocalize_text( $value );
        }
    }
    return $node;
}

add_filter( 'wpseo_schema_graph', function ( $graph ) {
    return aesoftwares_delocalize_schema( $graph );
}, 99 );

// ── Complianz cookie banner: no raw {title} / {vendor_count} in the page ─────
// Complianz prints its banner with placeholder links ({title} for the cookie
// statement, privacy statement and impressum, and "Manage {vendor_count}
// vendors" for TCF) and only fills them in with JavaScript after load. Visitors
// never see them, but crawlers and anything reading the raw HTML do (Dec 1
// audit item 3). This fills in each document link Complianz has a page for,
// with the same title and URL its script would use, and drops the links it
// would hide anyway. The vendors link is left alone when TCF is switched on,
// because TCF fills it in itself.
add_filter( 'cmplz_banner_html', function ( $html ) {
    if ( ! is_string( $html ) || false === strpos( $html, '{' ) ) {
        return $html;
    }
    $links = [];
    if ( class_exists( 'COMPLIANZ' ) && isset( COMPLIANZ::$document, COMPLIANZ::$company )
        && method_exists( COMPLIANZ::$document, 'get_page_links' )
        && method_exists( COMPLIANZ::$company, 'get_default_region' ) ) {
        $region    = apply_filters( 'cmplz_user_region', COMPLIANZ::$company->get_default_region() );
        $all_links = COMPLIANZ::$document->get_page_links();
        $links     = ( is_array( $all_links ) && isset( $all_links[ $region ] ) && is_array( $all_links[ $region ] ) ) ? $all_links[ $region ] : [];
    }
    $html = preg_replace_callback(
        '#<li>\s*<a class="cmplz-link (cookie-statement|privacy-statement|impressum)" href="\#" data-relative_url="">\{title\}</a>\s*</li>#',
        function ( $m ) use ( $links ) {
            $type = $m[1];
            if ( empty( $links[ $type ]['url'] ) || empty( $links[ $type ]['title'] ) ) {
                return '';
            }
            return '<li><a class="cmplz-link ' . $type . '" href="' . esc_url( $links[ $type ]['url'] ) . '" data-relative_url="">' . esc_html( wp_strip_all_tags( html_entity_decode( $links[ $type ]['title'], ENT_QUOTES ) ) ) . '</a></li>';
        },
        $html
    );
    if ( ! ( function_exists( 'cmplz_tcf_active' ) && cmplz_tcf_active() ) ) {
        $html = preg_replace( '#<li>\s*<a class="cmplz-link cmplz-manage-vendors[^"]*"[^>]*>[^<]*\{vendor_count\}[^<]*</a>\s*</li>#', '', $html );
    }
    return $html;
}, 20 );


/**
 * AE Agent Workspace — Guacamole JSON SSO
 * --------------------------------------------------------------------------
 * Signs a logged-in WordPress user straight into the Guacamole workspace with
 * no second password, using the guacamole-auth-json extension. The Linux/RDP
 * credentials live only on the server (wp-config constants) and are embedded
 * in an encrypted, signed token — never exposed to the browser.
 *
 * INSTALL (either one):
 *   A) Save as:  wp-content/mu-plugins/ae-guac-sso.php   (auto-loads; recommended)
 *   B) Paste the body (below the header) into your theme's functions.php
 *
 * REQUIRED wp-config.php constants (set these yourself; keep them OUT of git):
 *   define('AE_GUAC_URL',        'https://anthony-macbookpro14-1.taild6c356.ts.net:8445');
 *   define('AE_GUAC_JSON_SECRET','PASTE_32_HEX_CHARS');   // = GUAC_JSON_SECRET from the MBP .env
 *   define('AE_GUAC_PW_ANTHONY', 'anthony-linux-password');
 *   define('AE_GUAC_PW_ROMAN',   'roman-linux-password');
 *
 * USE: put [ae_workspace_button] on the Aria Console page (or any admin-only page).
 *   The button appears only for logged-in users who can manage_options.
 * --------------------------------------------------------------------------
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Map a WP user to the desktop they get. Keyed by WP user_login.
 * Each value: [ display name, Linux username, name of the wp-config password constant ].
 * Add rows (or use the 'ae_guac_user_map' filter) as you add agents/people.
 */
function ae_guac_connection_for_user( WP_User $user ) {
	$base = array(
		'hostname'      => 'host.docker.internal', // as guacd (the proxy) reaches the host
		'port'          => '3389',
		'security'      => 'any',
		'ignore-cert'   => 'true',
		'resize-method' => 'display-update',
		'color-depth'   => '24',
	);

	$map = apply_filters( 'ae_guac_user_map', array(
		'anthony' => array( 'MBP Desktop',         'anthony', 'AE_GUAC_PW_ANTHONY' ),
		'roman'   => array( 'MBP Desktop - roman', 'roman',   'AE_GUAC_PW_ROMAN' ),
	), $user );

	if ( empty( $map[ $user->user_login ] ) ) {
		return null; // no desktop assigned to this account
	}
	list( $name, $linux_user, $pw_const ) = $map[ $user->user_login ];

	return array(
		'name'       => $name,
		'protocol'   => 'rdp',
		'parameters' => array_merge( $base, array(
			'username' => $linux_user,
			'password' => defined( $pw_const ) ? constant( $pw_const ) : '',
		) ),
	);
}

/**
 * Build the encrypted, signed token in the guacamole-auth-json format:
 *   signature = HMAC-SHA256(key, json)            (32 raw bytes)
 *   payload   = signature . json
 *   token     = base64( AES-128-CBC(key, IV=0, payload) )
 */
function ae_guac_make_token( $username, array $conn ) {
	$key  = hex2bin( AE_GUAC_JSON_SECRET );          // 16-byte key from 32 hex chars
	$body = wp_json_encode( array(
		'username'    => $username,
		'expires'     => ( time() + 60 ) * 1000,     // valid 60 seconds
		'connections' => array(
			$conn['name'] => array(
				'protocol'   => $conn['protocol'],
				'parameters' => $conn['parameters'],
			),
		),
	) );
	$signed = hash_hmac( 'sha256', $body, $key, true ) . $body;
	$enc    = openssl_encrypt( $signed, 'aes-128-cbc', $key, OPENSSL_RAW_DATA, str_repeat( "\0", 16 ) );
	return base64_encode( $enc );
}

/**
 * Launcher endpoint: /wp-admin/admin-post.php?action=ae_guac_sso
 * Mints a token for the current user and redirects into the workspace.
 */
function ae_guac_sso_launch() {
	if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not authorized.', 403 );
	}
	check_admin_referer( 'ae_guac_sso' ); // CSRF protection
	if ( ! defined( 'AE_GUAC_URL' ) || ! defined( 'AE_GUAC_JSON_SECRET' ) ) {
		wp_die( 'Workspace SSO is not configured.' );
	}
	$user = wp_get_current_user();
	$conn = ae_guac_connection_for_user( $user );
	if ( ! $conn ) {
		wp_die( 'No workspace is assigned to your account.' );
	}
	$token = ae_guac_make_token( $user->user_login, $conn );
	wp_redirect( rtrim( AE_GUAC_URL, '/' ) . '/?data=' . rawurlencode( $token ) );
	exit;
}
add_action( 'admin_post_ae_guac_sso', 'ae_guac_sso_launch' );

/**
 * Shortcode: [ae_workspace_button label="Open Agent Workspace"]
 * Renders the launch button (admin-only). Opens the workspace in a new tab.
 */
function ae_guac_button_shortcode( $atts ) {
	if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
		return '';
	}
	$atts  = shortcode_atts( array( 'label' => 'Open Agent Workspace' ), $atts );
	$url   = wp_nonce_url( admin_url( 'admin-post.php?action=ae_guac_sso' ), 'ae_guac_sso' );
	return '<a class="ae-workspace-btn" target="_blank" rel="noopener" href="' . esc_url( $url ) . '">' . esc_html( $atts['label'] ) . '</a>';
}
add_shortcode( 'ae_workspace_button', 'ae_guac_button_shortcode' );
