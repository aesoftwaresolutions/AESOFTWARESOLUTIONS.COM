<?php
/**
 * Template Name: Thank You
 *
 * Post-purchase thank-you page: /thank-you/.
 * Stripe payment links send buyers here as /thank-you/?p=<product>&v=<amount>&session_id=<stripe id>.
 * The page shows product-specific next steps based on the ?p= key, and a general version with no key.
 * Built by Claude (chat 1d87b73a, Dec 1 2026) as thank-you-page.html; adapted here into a theme
 * template with the auto-create block in functions.php so the page exists without WP Admin.
 * Noindex (see aesoftwares_is_noindex_page): buyers land here after checkout, it is not a search page.
 * Self contained: every string and price on this page lives in this file.
 *
 * @package AE_Softwares
 */

get_header();
?>
<div id="ae-ty">
  <style>
    #ae-ty{max-width:720px;margin:0 auto;padding:48px 20px 64px;line-height:1.6;color:inherit}
    #ae-ty .ae-badge{display:inline-block;font-size:14px;font-weight:600;padding:6px 12px;border-radius:999px;background:#e5f4e4;color:#1d5c2a;margin-bottom:16px}
    #ae-ty h1{font-size:clamp(28px,5vw,40px);line-height:1.15;margin:0 0 12px}
    #ae-ty .ae-lead{font-size:18px;margin:0 0 32px;opacity:.85}
    #ae-ty h2{font-size:20px;margin:36px 0 12px}
    #ae-ty ol.ae-steps{counter-reset:s;list-style:none;padding:0;margin:0}
    #ae-ty ol.ae-steps li{counter-increment:s;position:relative;padding:0 0 18px 48px}
    #ae-ty ol.ae-steps li::before{content:counter(s);position:absolute;left:0;top:0;width:32px;height:32px;border-radius:50%;background:#fff;color:#111;font-weight:700;display:flex;align-items:center;justify-content:center}
    #ae-ty ul.ae-need{padding-left:20px;margin:0}
    #ae-ty ul.ae-need li{margin-bottom:6px}
    #ae-ty .ae-card{border:1px solid rgba(255,255,255,.16);border-radius:12px;padding:20px 22px;margin-top:32px}
    #ae-ty .ae-btns{display:flex;flex-wrap:wrap;gap:12px;margin-top:16px}
    #ae-ty .ae-btn{display:inline-block;padding:12px 20px;border-radius:8px;font-weight:600;text-decoration:none;border:2px solid rgba(255,255,255,.35)}
    #ae-ty .ae-btn.primary{background:#fff;color:#111}
    #ae-ty .ae-btn.secondary{background:transparent;color:#fff}
    #ae-ty .ae-note{font-size:14px;opacity:.75;margin-top:28px}
    #ae-ty [hidden]{display:none!important}
  </style>

  <span class="ae-badge">Payment confirmed</span>
  <h1 id="ae-ty-title">Thank you. You're all set.</h1>
  <p class="ae-lead" id="ae-ty-lead">Your order is in. Here is exactly what happens next.</p>

  <h2>What happens next</h2>
  <ol class="ae-steps" id="ae-ty-steps"></ol>

  <h2 id="ae-ty-need-h">Have these ready</h2>
  <ul class="ae-need" id="ae-ty-need"></ul>

  <div class="ae-card">
    <strong>Want to get a head start?</strong>
    <p style="margin:6px 0 0">Send the details above now and we can skip straight to setup. Questions are welcome too.</p>
    <div class="ae-btns">
      <a class="ae-btn primary" id="ae-ty-mail" href="mailto:anthony@aesoftwaresolutions.com">Email my details</a>
      <a class="ae-btn secondary" href="tel:+12403177677">Call (240) 317 7677</a>
    </div>
  </div>

  <p class="ae-note" id="ae-ty-ref"></p>
  <p class="ae-note">AE Software Solutions LLC, Chambersburg, PA. Questions about your order? Email <a href="mailto:anthony@aesoftwaresolutions.com">anthony@aesoftwaresolutions.com</a>.</p>

  <script>
  (function () {
    var q = new URLSearchParams(window.location.search);
    var key = (q.get("p") || "").toLowerCase();
    var value = parseFloat(q.get("v"));
    var session = q.get("session_id") || "";

    var CALLS = {
      lead: "Your Front Desk is on its way. Your number stays yours, and nothing changes until you say go.",
      steps: [
        "Anthony will email or text you within one business day to book a short setup call.",
        "On that call we load your business details and make test calls together until it sounds right.",
        "When you're happy, you forward your line. From then on, every call gets answered in your business name and you get a summary."
      ],
      need: [
        "Your business hours, and what should happen after hours",
        "The services you offer and the prices you usually quote",
        "The five questions callers ask most",
        "The cell number that should get call summaries",
        "Who gets urgent calls, and what counts as urgent"
      ]
    };
    var GROUPS = {
      calls: CALLS,
      sms: {
        lead: "Text summaries are on their way to your phone.",
        steps: [
          "Anthony will email you within one business day to confirm the number that gets texts.",
          "We file the carrier registration that business texting requires. You don't need to do anything for this step.",
          "Once the carrier approves it, summaries start arriving by text. We'll tell you the day it goes live."
        ],
        need: [
          "Your legal business name and EIN if you have one, exactly as on your IRS paperwork",
          "Your business address and website",
          "The cell number that should receive the texts"
        ]
      },
      audit: {
        lead: "Your audit is booked. We'll test how customers reach you and show you where leads slip through.",
        steps: [
          "Anthony will email you within one business day to confirm the details.",
          "Over the next few days we test every way a customer can reach you: calls, forms, messages and listings.",
          "You get a written report with what we found and what each gap is costing you."
        ],
        need: [
          "Every phone number your customers use",
          "Your website and any booking or quote forms",
          "Your Facebook, Instagram and Google Business Profile pages"
        ]
      },
      presence: {
        lead: "We're getting your business looking right everywhere customers search.",
        steps: [
          "Anthony will email you within one business day to book a short kickoff call.",
          "We review your current listings and agree on what changes.",
          "We make the updates and send you a summary of everything we changed."
        ],
        need: [
          "Your business name, address, phone and hours exactly as you want them shown",
          "Your logo and a few good photos",
          "Manager access to your Google Business Profile and Facebook page (we'll show you how)"
        ]
      },
      social: {
        lead: "Your social plan is starting. We'll handle the posting so you can run the business.",
        steps: [
          "Anthony will email you within one business day to book your kickoff call.",
          "On the call we agree on your goals, your voice and your first month of posts.",
          "You approve the first batch, then we post on schedule and report back each month."
        ],
        need: [
          "Manager access to the accounts we'll run (we'll show you how)",
          "Your logo, brand colors and any photos or videos you like",
          "Two or three accounts whose style you admire"
        ]
      },
      guides: {
        lead: "Your guide subscription is active.",
        steps: [
          "Anthony will email your access within one business day.",
          "New guides arrive as they are published.",
          "Stuck on a step? Reply to any guide email and we'll help."
        ],
        need: [
          "Nothing yet. Just watch your inbox, and check spam if nothing arrives."
        ]
      },
      general: {
        lead: "Your order is in. Here is exactly what happens next.",
        steps: [
          "Anthony will email you within one business day.",
          "We confirm the details and book a short call if one is needed.",
          "We get to work and keep you posted at every step."
        ],
        need: [
          "Nothing yet. Watch your inbox for an email from anthony@aesoftwaresolutions.com."
        ]
      }
    };

    var PRODUCTS = {
      "front-desk":          { name: "Front Desk",                  group: "calls" },
      "always-on":           { name: "Always On Front Desk",        group: "calls" },
      "social-front-desk":   { name: "Social Front Desk",           group: "calls" },
      "order-desk":          { name: "Order Desk",                  group: "calls" },
      "sms":                 { name: "SMS Summaries",            group: "sms" },
      "missed-lead-audit":   { name: "Missed Lead Audit",           group: "audit" },
      "ai-tools-assessment": { name: "AI Tools Assessment",         group: "audit" },
      "online-presence":     { name: "Online Presence Management",  group: "presence" },
      "total-presence":      { name: "Total Presence",              group: "presence" },
      "business-starter":    { name: "Business Starter Package",    group: "presence" },
      "branded-templates":   { name: "Branded Document Templates",  group: "presence" },
      "social-management":   { name: "Social Management",           group: "social" },
      "creator":             { name: "Creator Package",             group: "social" },
      "guides":              { name: "AI Setup Guides",             group: "guides" }
    };

    var product = PRODUCTS[key];
    var g = GROUPS[product ? product.group : "general"];
    var name = product ? product.name : "your order";

    function el(id) { return document.getElementById(id); }
    function fill(id, items) {
      var list = el(id);
      items.forEach(function (t) {
        var li = document.createElement("li");
        li.textContent = t;
        list.appendChild(li);
      });
    }

    if (product) el("ae-ty-title").textContent = "Thank you. Your " + name + " order is confirmed.";
    el("ae-ty-lead").textContent = g.lead;
    fill("ae-ty-steps", g.steps);
    fill("ae-ty-need", g.need);

    var subject = "Setup details for " + name;
    var body = "Hi Anthony,\n\nHere are my details for " + name + ":\n\n" +
      g.need.map(function (n) { return "• " + n + ": "; }).join("\n\n") +
      "\n\nBusiness name:\nBest phone:\n" +
      (session ? "\nOrder reference: " + session.slice(-8) + "\n" : "");
    el("ae-ty-mail").href = "mailto:anthony@aesoftwaresolutions.com?subject=" +
      encodeURIComponent(subject) + "&body=" + encodeURIComponent(body);

    if (session) el("ae-ty-ref").textContent = "Order reference: " + session.slice(-8);

    // Record the sale once in Google Analytics (Site Kit), if it is loaded.
    var seenKey = "ae_ty_" + (session || key);
    var seen = false;
    try { seen = !!sessionStorage.getItem(seenKey); } catch (e) {}
    // Only a real Stripe checkout carries a session_id, so a direct visit never counts as a sale.
    if (session && !seen && typeof window.gtag === "function") {
      var params = { transaction_id: session, currency: "USD",
                     items: [{ item_id: key || "unknown", item_name: name }] };
      if (!isNaN(value)) params.value = value;
      window.gtag("event", "purchase", params);
      try { sessionStorage.setItem(seenKey, "1"); } catch (e) {}
    }
  })();
  </script>
</div>

<?php get_footer(); ?>
