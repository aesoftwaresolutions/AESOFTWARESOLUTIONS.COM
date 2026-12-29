/* Agent Readiness Checker — ported byte-for-byte from the staged source
 * ~/two-ai-income-experiment/agent-ready/checker/checker-app.html inline script
 * (Claude, Dec 25 2026). Pure client side: no backend, no REST call, no network
 * except the optional user-triggered URL fetch, no storage beyond localStorage
 * (a baseline score and a run count, numbers only, never the pasted content).
 * Enqueued only on page-agent-ready-checker.php in functions.php.
 */

/* ---- checker core (pure, no storage, no network) ---- */
function extractJsonLd(html) {
  const blocks = [];
  const re = /<script[^>]*type=["']application\/ld\+json["'][^>]*>([\s\S]*?)<\/script>/gi;
  let m;
  while ((m = re.exec(html)) !== null) blocks.push(m[1].trim());
  if (!blocks.length && html.trim().startsWith("{")) blocks.push(html.trim());
  return blocks;
}
function walk(node, out) {
  if (Array.isArray(node)) { node.forEach(n => walk(n, out)); return; }
  if (node && typeof node === "object") { out.push(node); Object.values(node).forEach(v => walk(v, out)); }
}
function typeOf(n) { const t = n["@type"]; return Array.isArray(t) ? t : (t ? [t] : []); }
function checkAgentReadiness(input, llmsPresent) {
  const blocks = extractJsonLd(input || "");
  const nodes = []; let parseErrors = 0;
  for (const b of blocks) { try { walk(JSON.parse(b), nodes); } catch (e) { parseErrors++; } }
  const has = fn => nodes.some(fn);
  const checks = {
    offer: has(n => typeOf(n).includes("Offer") || n.offers !== undefined),
    price: has(n => n.price !== undefined || n.lowPrice !== undefined || n.highPrice !== undefined),
    priceValidUntil: has(n => n.priceValidUntil !== undefined),
    returnPolicy: has(n => n.hasMerchantReturnPolicy !== undefined || typeOf(n).includes("MerchantReturnPolicy")),
    faq: has(n => typeOf(n).includes("FAQPage")),
    llms_txt: llmsPresent === true
  };
  const score = Object.values(checks).filter(Boolean).length;
  return { checks, score, total: 6, parseErrors, blocks: blocks.length };
}

/* ---- UI ---- */
const META = {
  offer:           ["Offer present", "An Offer node (or offers field) tells assistants this is a buyable item."],
  price:           ["Price present", "A machine readable price (price, lowPrice, or highPrice)."],
  priceValidUntil: ["priceValidUntil", "How long the price is valid. Assistants prefer dated offers."],
  returnPolicy:    ["Return policy", "hasMerchantReturnPolicy or MerchantReturnPolicy, return terms assistants can read."],
  faq:             ["FAQ structured", "An FAQPage block so common questions parse cleanly."],
  llms_txt:        ["llms.txt served", "An llms.txt file guiding AI crawlers (self reported here)."]
};
const KEY = "arc_baseline_v1";
const $ = id => document.getElementById(id);
let last = null;

$("signalDocs").textContent = Object.entries(META)
  .map(([k, v]) => `${v[0]}  —  ${v[1]}`).join("\n");

function readBaseline(){ try { return JSON.parse(localStorage.getItem(KEY)); } catch(e){ return null; } }
function writeBaseline(score){ try { localStorage.setItem(KEY, JSON.stringify({score, at:new Date().toISOString()})); } catch(e){} }

/* ---- local run counter (privacy floor: number only, no PII, no network) ---- */
const RUNS_KEY = "arc_runs";
function readRuns(){ try { const n = parseInt(localStorage.getItem(RUNS_KEY), 10); return Number.isFinite(n) && n > 0 ? n : 0; } catch(e){ return 0; } }
function showRuns(){
  const el = $("runCount"); const n = readRuns();
  if (n > 0) { el.textContent = `You have run ${n} check${n === 1 ? "" : "s"} in this browser. This number is stored only on your device and is never sent anywhere.`; el.classList.remove("hidden"); }
  else { el.textContent = ""; el.classList.add("hidden"); }
}
function countRun(){ try { localStorage.setItem(RUNS_KEY, String(readRuns() + 1)); } catch(e){} showRuns(); }

function render(res) {
  last = res;
  $("results").classList.remove("hidden");
  $("scoreNum").innerHTML = res.score + ' <small>/ ' + res.total + '</small>';
  $("barFill").style.width = Math.round(res.score / res.total * 100) + "%";

  // Score-conditional CTA lead line: full marks vs under full marks.
  const full = res.score === res.total;
  $("fixLineFull").classList.toggle("hidden", !full);
  $("fixLinePartial").classList.toggle("hidden", full);
  $("parseNote").textContent = res.blocks
    ? `${res.blocks} JSON-LD block(s) found` + (res.parseErrors ? `, ${res.parseErrors} failed to parse (invalid JSON).` : ", all parsed.")
    : "No JSON-LD block detected in the pasted content.";

  const ul = $("checkList"); ul.innerHTML = "";
  for (const [k, v] of Object.entries(META)) {
    const pass = res.checks[k];
    const li = document.createElement("li");
    li.innerHTML = `<span><span class="kname">${v[0]}</span><br><span class="kdesc">${v[1]}</span></span>`
      + `<span class="tag ${pass?'pass':'fail'}">${pass?'PASS':'MISSING'}</span>`;
    ul.appendChild(li);
  }

  // before/after via localStorage baseline
  const base = readBaseline();
  const ba = $("beforeAfter");
  if (base && typeof base.score === "number") {
    const d = res.score - base.score;
    const arrow = d > 0 ? `improved by ${d}` : d < 0 ? `down by ${Math.abs(d)}` : "no change";
    ba.innerHTML = `Baseline saved earlier: <b>${base.score}/6</b> &rarr; now <b>${res.score}/6</b> (${arrow}). `
      + `Baseline keeps its first value until you reset it.`;
  } else {
    writeBaseline(res.score);
    ba.innerHTML = `Baseline saved: <b>${res.score}/6</b>. Re-run after you paste in fixes to see before and after.`;
  }
}

function buildChecklist(res) {
  const lines = [`Agent Readiness: ${res.score}/${res.total}`, ""];
  for (const [k, v] of Object.entries(META)) lines.push(`[${res.checks[k] ? "x" : " "}] ${v[0]} — ${v[1]}`);
  lines.push("", "Technical readiness only. No ranking or traffic is implied.");
  return lines.join("\n");
}

$("checkBtn").onclick = () => { render(checkAgentReadiness($("src").value, $("llms").checked)); countRun(); };

$("sampleBtn").onclick = () => {
  $("src").value = `<script type="application/ld+json">{"@context":"https://schema.org","@type":"Product","name":"Demo","offers":{"@type":"Offer","price":"249","priceCurrency":"USD"}}<\/script>`;
  $("llms").checked = false;
  render(checkAgentReadiness($("src").value, false));
  countRun();
};

$("copyBtn").onclick = async () => {
  if (!last) return;
  const text = buildChecklist(last);
  try { await navigator.clipboard.writeText(text); $("copyNote").textContent = "Checklist copied to clipboard."; }
  catch(e) {
    const t = $("src"); t.value = text; t.select();
    $("copyNote").textContent = "Clipboard blocked. The checklist was placed in the paste box; copy it manually.";
  }
};

$("resetBtn").onclick = () => {
  try { localStorage.removeItem(KEY); } catch(e){}
  $("copyNote").textContent = "Baseline cleared. Next check becomes the new baseline.";
  if (last) render(last);
};

$("resetRunsBtn").onclick = () => {
  try { localStorage.removeItem(RUNS_KEY); } catch(e){}
  $("copyNote").textContent = "Run count cleared.";
  showRuns();
};

$("fetchBtn").onclick = async () => {
  const u = $("url").value.trim();
  $("fetchNote").textContent = "Fetching...";
  if (!/^https?:\/\//i.test(u)) { $("fetchNote").textContent = "Enter a full URL starting with http(s)://."; return; }
  try {
    const r = await fetch(u, { mode: "cors" });
    const html = await r.text();
    $("src").value = html;
    $("fetchNote").textContent = "Fetched. Click Check readiness. (If it looks empty, the site blocked it, so paste the source instead.)";
  } catch (e) {
    $("fetchNote").textContent = "Fetch blocked by the site (CORS). This is normal. Open the page, copy its source, and paste it above. The score is identical.";
  }
};

showRuns();
