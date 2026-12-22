/*
 * Review Reply Grader (/review-reply-grader/), page-review-reply-grader.php.
 * Scoring engine ported unchanged from ~/two-ai-income-experiment/review-grader/grader.js
 * (Claude, Dec 22 2026). Pure client side: no network, no storage, nothing
 * leaves the page. Also loads under Node for the scoring tests.
 */
(function (root) {
  "use strict";

  // Words we ignore when looking for a shared detail between review and reply.
  var STOPWORDS = {
    a:1,about:1,after:1,again:1,all:1,am:1,an:1,and:1,any:1,are:1,"as":1,at:1,
    back:1,be:1,because:1,been:1,before:1,being:1,but:1,by:1,came:1,can:1,come:1,
    could:1,did:1,do:1,does:1,doing:1,done:1,down:1,each:1,even:1,ever:1,every:1,
    for:1,from:1,get:1,go:1,going:1,got:1,had:1,has:1,have:1,having:1,he:1,her:1,
    here:1,hers:1,him:1,his:1,how:1,i:1,"if":1,"in":1,into:1,is:1,it:1,its:1,just:1,
    me:1,more:1,most:1,much:1,my:1,no:1,not:1,now:1,of:1,off:1,on:1,once:1,one:1,
    only:1,or:1,other:1,our:1,out:1,over:1,really:1,said:1,same:1,she:1,should:1,
    so:1,some:1,such:1,than:1,that:1,the:1,their:1,them:1,then:1,there:1,these:1,
    they:1,"this":1,those:1,through:1,to:1,too:1,up:1,us:1,very:1,was:1,we:1,were:1,
    what:1,when:1,where:1,which:1,who:1,why:1,will:1,with:1,would:1,you:1,your:1,
    yours:1,been:1,also:1,been:1,were:1,"while":1,been:1
  };

  // Thanks / apology cues.
  var THANKS = [
    "thank", "thanks", "thank you", "grateful", "appreciate", "appreciated",
    "we appreciate", "means a lot", "glad", "happy to hear", "sorry",
    "apolog", "our apologies", "we regret", "we are sorry", "we're sorry"
  ];

  // Invitation to return or contact cues.
  var INVITE = [
    "come back", "visit again", "see you again", "stop by", "swing by",
    "next time", "look forward", "hope to see", "call us", "give us a call",
    "reach out", "contact us", "get in touch", "email us", "let us know",
    "reach us", "book again", "return", "come again", "ask for"
  ];

  // Service keywords that stand in for "business name or service keyword".
  var SERVICE_WORDS = [
    "service", "services", "team", "staff", "shop", "store", "salon", "clinic",
    "repair", "install", "installation", "clean", "cleaning", "haircut", "stylist",
    "meal", "menu", "dish", "food", "room", "stay", "appointment", "booking",
    "job", "project", "crew", "technician", "plumber", "electrician", "mechanic",
    "dentist", "doctor", "coffee", "restaurant", "cafe", "hotel", "garage",
    "lawn", "garden", "detail", "massage", "treatment", "class", "lesson",
    "delivery", "order", "product", "warranty", "estimate", "quote"
  ];

  // Defensive / argumentative cues.
  var DEFENSIVE = [
    "you're wrong", "youre wrong", "you are wrong", "that's not true",
    "thats not true", "not true", "you never", "you didn't", "you didnt",
    "actually,", "as i said", "like i said", "frankly", "to be honest with you",
    "that's your opinion", "if you had", "you should have", "you failed to",
    "we did nothing wrong", "not our fault", "your fault", "lying", "liar",
    "fake review", "this is unfair", "unfair", "ridiculous", "nonsense",
    "we never said", "you clearly", "obviously you", "refuse", "take it elsewhere",
    "won't apologize", "wont apologize", "not going to apologize"
  ];

  // Private data / policy risk cues: emails, phones, order numbers, addresses,
  // plus phrases that restate private customer details.
  var EMAIL_RE = /[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i;
  var PHONE_RE = /(\+?\d[\d\s().-]{7,}\d)/;
  var CARD_RE = /\b(?:\d[ -]*?){13,16}\b/;
  var PRIVATE_PHRASES = [
    "your home address", "your address is", "your card ending",
    "your phone number", "your account number", "your last name is",
    "medical", "diagnosis", "prescription", "social security", "ssn"
  ];

  function lc(s) { return (s || "").toLowerCase(); }

  function containsAny(haystack, needles) {
    var h = lc(haystack);
    for (var i = 0; i < needles.length; i++) {
      if (h.indexOf(needles[i]) !== -1) { return needles[i]; }
    }
    return null;
  }

  function words(text) {
    return lc(text).replace(/[^a-z0-9\s'-]/g, " ").split(/\s+/).filter(Boolean);
  }

  function countWords(text) {
    return words(text).length;
  }

  // Meaningful tokens from the review that could be echoed in a good reply.
  function detailTokens(review) {
    var seen = {};
    var out = [];
    words(review).forEach(function (w) {
      var t = w.replace(/^'+|'+$/g, "");
      if (t.length < 4) { return; }
      if (STOPWORDS[t]) { return; }
      if (/^\d+$/.test(t)) { return; }
      if (seen[t]) { return; }
      seen[t] = 1;
      out.push(t);
    });
    return out;
  }

  // Does the reply echo at least one meaningful detail from the review?
  function sharedDetail(review, reply) {
    var rep = {};
    words(reply).forEach(function (w) { rep[w.replace(/^'+|'+$/g, "")] = 1; });
    var tokens = detailTokens(review);
    for (var i = 0; i < tokens.length; i++) {
      if (rep[tokens[i]]) { return tokens[i]; }
    }
    return null;
  }

  // Grab a short clause/sentence from text that contains a given token.
  function clauseWith(text, token) {
    if (!text) { return ""; }
    var parts = text.split(/(?<=[.!?])\s+/);
    for (var i = 0; i < parts.length; i++) {
      if (lc(parts[i]).indexOf(token) !== -1) {
        return parts[i].trim();
      }
    }
    return "";
  }

  function firstSentence(text) {
    var parts = (text || "").split(/(?<=[.!?])\s+/);
    return (parts[0] || "").trim();
  }

  function titleish(token) {
    return token.charAt(0).toUpperCase() + token.slice(1);
  }

  function grade(review, reply) {
    review = review || "";
    reply = reply || "";
    var replyWords = countWords(reply);
    var checks = [];

    // 1. Thanks or apology present (15)
    var thanksHit = containsAny(reply, THANKS);
    checks.push({
      id: "thanks",
      label: "Thanks or apology present",
      weight: 15,
      pass: !!thanksHit,
      fix: thanksHit
        ? "Good. You opened with warmth."
        : "Open by thanking the customer, or apologizing if the review is negative."
    });

    // 2. Personalization: echoes a detail from the review (20)
    var detail = sharedDetail(review, reply);
    checks.push({
      id: "personalization",
      label: "Personalized to this review",
      weight: 20,
      pass: !!detail,
      fix: detail
        ? "Good. You referenced \"" + detail + "\" from their review."
        : "Name one specific thing they mentioned, so it does not read like a template."
    });

    // 3. Length in a sane range (10): 15 to 90 words
    var lenOk = replyWords >= 15 && replyWords <= 90;
    checks.push({
      id: "length",
      label: "Length in a sane range (15 to 90 words)",
      weight: 10,
      pass: lenOk,
      fix: lenOk
        ? "Good. Length reads natural, not padded."
        : (replyWords < 15
            ? "Too short at " + replyWords + " words. Add a line of substance."
            : "Too long at " + replyWords + " words. Trim to the point.")
    });

    // 4. Business name or service keyword (15)
    var serviceHit = containsAny(reply, SERVICE_WORDS);
    // A capitalized word that is not the start of a sentence reads like a name.
    var nameHit = /(?:[.!?]\s+|,\s+|\b\w+\s+)([A-Z][a-zA-Z&'.-]{2,})/.test(
      reply.replace(/^\s*[A-Z]/, "x")
    );
    var namePass = !!serviceHit || nameHit;
    checks.push({
      id: "business",
      label: "Names the business or the service",
      weight: 15,
      pass: namePass,
      fix: namePass
        ? "Good. The reply grounds itself in your business or service."
        : "Mention your business name or the service used, so search can read context."
    });

    // 5. Invitation to return or contact (15)
    var inviteHit = containsAny(reply, INVITE);
    checks.push({
      id: "invitation",
      label: "Invites them back or to make contact",
      weight: 15,
      pass: !!inviteHit,
      fix: inviteHit
        ? "Good. You gave them a next step."
        : "Close by inviting them back, or offering a way to reach you."
    });

    // 6. No defensive or argumentative language (15)
    var defHit = containsAny(reply, DEFENSIVE);
    checks.push({
      id: "tone",
      label: "No defensive or argumentative language",
      weight: 15,
      pass: !defHit,
      fix: defHit
        ? "Remove \"" + defHit.trim() + "\". It reads as a fight, not a fix."
        : "Good. Tone stays calm and professional."
    });

    // 7. No private data or policy violation (10)
    var emailHit = EMAIL_RE.test(reply);
    var phoneOwnHit = PHONE_RE.test(reply);
    var cardHit = CARD_RE.test(reply.replace(/[\s-]/g, function (m) { return m; }));
    var privPhrase = containsAny(reply, PRIVATE_PHRASES);
    // A business contact number or email is fine; the risk is restating the
    // customer's private details, so we only flag card numbers and private phrases
    // as hard fails, and treat raw emails/phones as safe (they are usually yours).
    var privFail = cardHit || !!privPhrase;
    checks.push({
      id: "privacy",
      label: "No private data or policy violation",
      weight: 10,
      pass: !privFail,
      fix: privFail
        ? "Remove the private detail (" + (privPhrase || "card or ID number")
            + "). Never restate a customer's private information in public."
        : "Good. No private customer data exposed."
    });

    var score = 0;
    checks.forEach(function (c) { if (c.pass) { score += c.weight; } });

    return {
      score: score,
      checks: checks,
      skeleton: buildSkeleton(review, reply, { thanks: thanksHit, detail: detail,
        service: serviceHit, invite: inviteHit })
    };
  }

  // Build an improved reply skeleton ONLY from the user's own words.
  function buildSkeleton(review, reply, hits) {
    var lines = [];

    // Opening thanks, reused from the reply if present, else a plain prompt.
    if (hits.thanks) {
      lines.push(firstSentence(reply) || "Thank you for taking the time to write this.");
    } else {
      lines.push("[Open with thanks, for example: Thanks so much for the review.]");
    }

    // Reference a detail. Pull the clause from the review that holds it.
    var detail = hits.detail || (detailTokens(review)[0] || "");
    if (detail) {
      var fromReview = clauseWith(review, detail);
      if (fromReview) {
        lines.push("We are glad you mentioned " + detail + ". ["
          + "their words: \"" + fromReview + "\"]");
      } else {
        lines.push("We are glad you mentioned " + detail + ".");
      }
    } else {
      lines.push("[Name one specific thing they wrote about here.]");
    }

    // Service / business grounding, reused from their reply if present.
    if (hits.service) {
      var svcClause = clauseWith(reply, hits.service);
      lines.push(svcClause || ("Our " + hits.service + " team appreciated it."));
    } else {
      lines.push("[Name your business or the service they used here.]");
    }

    // Invitation close, reused if present.
    if (hits.invite) {
      lines.push(clauseWith(reply, hits.invite) || "We look forward to seeing you again.");
    } else {
      lines.push("[Close by inviting them back, for example: Hope to see you again soon.]");
    }

    return lines.join("\n");
  }

  var api = { grade: grade, countWords: countWords, _detailTokens: detailTokens };

  if (typeof module !== "undefined" && module.exports) {
    module.exports = api;
  } else {
    root.ReviewGrader = api;
  }
})(typeof window !== "undefined" ? window : this);

/* Page glue. Every element id is prefixed rrg- so nothing collides with the theme. */
(function () {
  "use strict";
  if (typeof document === "undefined") { return; }

  function init() {
    var form = document.getElementById("rrg-form");
    if (!form || !window.ReviewGrader) { return; }
    var reviewEl = document.getElementById("rrg-review");
    var replyEl = document.getElementById("rrg-reply");
    var errorEl = document.getElementById("rrg-error");
    var resultsEl = document.getElementById("rrg-results");
    var checksEl = document.getElementById("rrg-checks");
    var scoreNumEl = document.getElementById("rrg-score-num");
    var scoreWordEl = document.getElementById("rrg-score-word");
    var skeletonEl = document.getElementById("rrg-skeleton");

    function word(score) {
      if (score >= 85) { return "Strong"; }
      if (score >= 60) { return "Decent"; }
      if (score >= 35) { return "Needs work"; }
      return "Weak";
    }

    function render(result) {
      scoreNumEl.textContent = result.score;
      scoreWordEl.textContent = word(result.score);
      checksEl.innerHTML = "";
      result.checks.forEach(function (c) {
        var li = document.createElement("li");
        li.className = "rrg-check " + (c.pass ? "is-pass" : "is-fail");
        var head = document.createElement("p");
        head.className = "rrg-check__head";
        var mark = document.createElement("span");
        mark.className = "rrg-check__mark";
        mark.setAttribute("aria-hidden", "true");
        mark.textContent = c.pass ? "✓" : "✗";
        var label = document.createElement("span");
        label.textContent = (c.pass ? "Pass: " : "Fix: ") + c.label + " (" + c.weight + " points)";
        head.appendChild(mark);
        head.appendChild(label);
        var fix = document.createElement("p");
        fix.className = "rrg-check__fix";
        fix.textContent = c.fix;
        li.appendChild(head);
        li.appendChild(fix);
        checksEl.appendChild(li);
      });
      skeletonEl.textContent = result.skeleton;
      resultsEl.hidden = false;
      resultsEl.focus({ preventScroll: true });
      resultsEl.scrollIntoView({ behavior: "smooth", block: "start" });
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var reply = replyEl.value.trim();
      if (!reply) {
        errorEl.textContent = "Paste your draft reply first.";
        errorEl.hidden = false;
        replyEl.focus();
        return;
      }
      errorEl.hidden = true;
      render(window.ReviewGrader.grade(reviewEl.value.trim(), reply));
    });

    document.getElementById("rrg-clear").addEventListener("click", function () {
      reviewEl.value = "";
      replyEl.value = "";
      errorEl.hidden = true;
      resultsEl.hidden = true;
      reviewEl.focus();
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
