<?php
// ---------- SECURITY ----------
ini_set('display_errors', '0');
ini_set('expose_php', '0');
error_reporting(E_ALL);

if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

// ---------- CONTACT FORM SETUP ----------
// 1) Sign up free at https://formspree.io  2) Create a form  3) Paste its URL below,
//    e.g. "https://formspree.io/f/abcdwxyz". Leave empty to use the email-app fallback.
$formspree = "https://formspree.io/f/mqpqrrey";
$formspree = preg_match('#^https://formspree\.io/f/[A-Za-z0-9]+$#', $formspree) ? $formspree : "";
$connect = $formspree ? "https://formspree.io" : "'none'";

$nonce = base64_encode(random_bytes(16));

header("Content-Security-Policy: "
    . "default-src 'none'; "
    . "script-src 'nonce-$nonce'; "
    . "style-src 'nonce-$nonce' https://fonts.googleapis.com; "
    . "font-src https://fonts.gstatic.com; "
    . "img-src 'self' data:; "
    . "connect-src $connect; "
    . "form-action 'none'; "
    . "base-uri 'none'; "
    . "frame-ancestors 'none'; "
    . "object-src 'none'; "
    . "upgrade-insecure-requests");
header('Strict-Transport-Security: max-age=63072000; includeSubDomains; preload');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()');
header('Cross-Origin-Opener-Policy: same-origin');
header('Cross-Origin-Resource-Policy: same-origin');
header_remove('X-Powered-By');

function safe_url($u) {
    $p = parse_url($u);
    return (isset($p['scheme']) && in_array(strtolower($p['scheme']), ['http', 'https'], true)) ? $u : '';
}
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// ---------- YOUR PHOTO ----------
// Drop your picture into an "assets" folder named profile.jpg (or .png / .webp).
// It is embedded as a data URI so it works under the strict CSP. Keep it under 1.5 MB.
$photo = null;
foreach (['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'] as $ext => $mime) {
    $f = __DIR__ . "/assets/profile.$ext";
    if (is_file($f) && filesize($f) < 1572864) {
        $photo = "data:$mime;base64," . base64_encode(file_get_contents($f));
        break;
    }
}

// ---------- EDIT YOUR CONTENT HERE ----------
$name     = "Godfred Angelo C. Bendicio";
$first    = "Godfred";
$title    = "IT support, web development and virtual assistance";
$location = "Bacolod City, Philippines";
$email    = "godfredbendicio@gmail.com";
$phone    = "+63 929 352 8298";

$intro = "I fix what's broken, build what's missing and keep the paperwork tidy. I'm a BSIT graduate who has worked on a government payroll system, supported users on the help desk and trained as a mortgage broker assistant for Australian clients.";

$about = "BSIT graduate with hands-on experience in IT support and virtual assistance through a government IT internship and Mortgage Broker VA training. Cisco-certified, with skills in technical troubleshooting, Microsoft 365, data management and customer support. A strong communicator with excellent problem-solving and organizational skills.";

$experience = [
    [
        "role" => "IT Support",
        "org"  => "Technopal Software",
        "date" => "Aug 17, 2026 – Present",
        "points" => [
            "Communicated with clients to understand technical concerns and provide clear solutions.",
            "Performed software testing to identify errors, defects and functional issues.",
            "Provided hardware support for computers, printers, peripherals and other IT equipment.",
            "Converted design references and images into responsive HTML webpages.",
            "Managed MySQL databases and organized data using SQL queries.",
        ],
    ],
    [
        "role" => "Mortgage Broker Virtual Assistant Trainee | General Admin VA",
        "org"  => "Pathcutters Affordable Staff",
        "date" => "June 2 – June 23, 2026",
        "points" => [
            "Completed a 3-week intensive paid training in Mortgage Broker Support and Virtual Assistance.",
            "Worked daily with Australian clients and trainers to build strong English communication.",
            "Used Microsoft Teams, Outlook, SharePoint, OneNote, Excel and OneDrive to support daily operations.",
            "Handled accurate data entry for mortgage records, Fact Find forms and documentation.",
            "Managed professional email correspondence and maintained organized inboxes.",
            "Kept client and mortgage documentation accurate and confidential.",
        ],
    ],
    [
        "role" => "Web Developer | IT Support (Internship)",
        "org"  => "Management Information Technology & Computer Services (NGC)",
        "date" => "Dec 2025 – April 2026",
        "points" => [
            "Helped develop and maintain a payroll system for government employees using PHP and MySQL.",
            "Collected, validated and maintained data to ensure database integrity.",
            "Troubleshot hardware, software and system issues for users.",
            "Prepared technical documentation, reports and project presentations.",
        ],
    ],
];

// "art" picks the illustration: dashboard | responsive | pitch
$projects = [
    ["name" => "Government payroll system", "art" => "dashboard",
     "desc" => "Payroll system for government employees, built during my internship at NGC.",
     "tags" => ["PHP", "MySQL", "XAMPP"], "link" => ""],
    ["name" => "Design-to-HTML pages", "art" => "responsive",
     "desc" => "Responsive webpages converted from design references, with a focus on layout and usability.",
     "tags" => ["HTML", "CSS", "Figma"], "link" => ""],
    ["name" => "Philippine Startup Challenge 8", "art" => "pitch",
     "desc" => "Member of a qualifying team in the Regional Pitching Competition, 2023.",
     "tags" => ["Pitching", "Teamwork", "Startups"], "link" => ""],
];

$skills = [
    "Technical" => ["Troubleshooting", "Computer networking", "Remote troubleshooting", "Help desk", "Database management", "PHP", "MySQL / SQL", "HTML & CSS"],
    "Office and VA" => ["Microsoft 365", "Teams", "Outlook", "SharePoint", "Excel", "OneNote", "Data entry", "Customer service"],
    "Design and tools" => ["Figma", "Canva", "Adobe Photoshop", "VS Code", "Trello", "XAMPP", "Digital marketing", "Project management"],
];

$certs = ["Cisco Networking Basics", "CCNA: Switching, Routing, and Wireless Essentials", "CCNA: IT Customer Support Basics"];
$awards = ["Dean's Lister, 2022–2026", "Academic Achievement, 2026", "Philippine Startup Challenge 8, Regional Pitching Qualifying Team, 2023"];
$education = ["school" => "University of St. La Salle", "degree" => "Bachelor of Science in Information Technology", "years" => "2022–2026"];

// ---------- ILLUSTRATIONS (original inline SVG) ----------
function art_portrait() { ob_start(); ?>
<svg viewBox="0 0 400 460" role="img" aria-label="Illustration of a smiling support specialist wearing a headset">
  <rect width="400" height="460" class="f-sky"/>
  <circle cx="318" cy="92" r="46" class="f-sun"/>
  <path d="M0 360 C70 310 130 330 200 350 C270 370 340 320 400 340 L400 460 L0 460Z" class="f-mint"/>
  <path d="M90 460 C90 382 140 344 200 344 C260 344 310 382 310 460Z" class="f-ink"/>
  <path d="M168 344 L200 392 L232 344 Z" class="f-white"/>
  <rect x="180" y="296" width="40" height="56" rx="14" class="f-skin"/>
  <ellipse cx="143" cy="252" rx="10" ry="16" class="f-skin"/>
  <ellipse cx="257" cy="252" rx="10" ry="16" class="f-skin"/>
  <ellipse cx="200" cy="250" rx="58" ry="66" class="f-skin"/>
  <path d="M142 246 C138 178 182 168 206 170 C244 172 264 196 258 246 C246 216 226 206 200 206 C174 206 152 218 142 246Z" class="f-hair"/>
  <path d="M136 252 C128 168 272 168 264 252" class="s-blue" fill="none"/>
  <rect x="127" y="238" width="18" height="40" rx="9" class="f-blue"/>
  <rect x="255" y="238" width="18" height="40" rx="9" class="f-blue"/>
  <path d="M262 276 C266 308 244 318 222 318" class="s-blue" fill="none"/>
  <circle cx="218" cy="318" r="8" class="f-blue"/>
  <circle cx="178" cy="250" r="5" class="f-hair"/>
  <circle cx="222" cy="250" r="5" class="f-hair"/>
  <path d="M180 282 C192 298 208 298 220 282" class="s-hair" fill="none"/>
  <g>
    <rect x="22" y="128" width="96" height="44" rx="12" class="f-white"/>
    <text x="70" y="157" text-anchor="middle" class="t-chip">&lt;/&gt; code</text>
    <rect x="238" y="384" width="144" height="44" rx="12" class="f-sun"/>
    <text x="310" y="412" text-anchor="middle" class="t-chip">Ticket closed</text>
    <rect x="20" y="312" width="84" height="44" rx="12" class="f-blue"/>
    <text x="62" y="340" text-anchor="middle" class="t-chip-w">SQL</text>
  </g>
</svg>
<?php return ob_get_clean(); }

function art_project($kind) { ob_start();
if ($kind === 'dashboard') { ?>
<svg viewBox="0 0 320 200" role="img" aria-label="Illustration of a payroll dashboard with charts and a table">
  <rect width="320" height="200" class="f-mint"/>
  <rect x="28" y="24" width="264" height="156" rx="12" class="f-white"/>
  <rect x="28" y="24" width="264" height="24" rx="12" class="f-ink"/>
  <circle cx="44" cy="36" r="4" class="f-sun"/><circle cx="58" cy="36" r="4" class="f-mint"/><circle cx="72" cy="36" r="4" class="f-blue"/>
  <rect x="44" y="64" width="22" height="50" rx="4" class="f-blue"/>
  <rect x="74" y="82" width="22" height="32" rx="4" class="f-sun"/>
  <rect x="104" y="72" width="22" height="42" rx="4" class="f-blue"/>
  <rect x="134" y="94" width="22" height="20" rx="4" class="f-sun"/>
  <rect x="180" y="64" width="96" height="10" rx="5" class="f-sky"/>
  <rect x="180" y="84" width="72" height="10" rx="5" class="f-sky"/>
  <rect x="180" y="104" width="86" height="10" rx="5" class="f-sky"/>
  <rect x="44" y="128" width="232" height="10" rx="5" class="f-sky"/>
  <rect x="44" y="148" width="232" height="10" rx="5" class="f-sky"/>
</svg>
<?php } elseif ($kind === 'responsive') { ?>
<svg viewBox="0 0 320 200" role="img" aria-label="Illustration of a webpage on a desktop screen and a phone">
  <rect width="320" height="200" class="f-sky"/>
  <rect x="30" y="30" width="190" height="124" rx="10" class="f-ink"/>
  <rect x="38" y="38" width="174" height="108" rx="6" class="f-white"/>
  <rect x="48" y="48" width="70" height="10" rx="5" class="f-blue"/>
  <rect x="48" y="68" width="110" height="8" rx="4" class="f-mint"/>
  <rect x="48" y="84" width="90" height="8" rx="4" class="f-mint"/>
  <rect x="48" y="104" width="44" height="26" rx="6" class="f-sun"/>
  <rect x="150" y="100" width="52" height="34" rx="6" class="f-blue"/>
  <rect x="110" y="154" width="30" height="12" class="f-ink"/>
  <rect x="92" y="166" width="66" height="8" rx="4" class="f-ink"/>
  <rect x="226" y="62" width="62" height="118" rx="12" class="f-ink"/>
  <rect x="232" y="72" width="50" height="98" rx="6" class="f-white"/>
  <rect x="238" y="80" width="30" height="8" rx="4" class="f-blue"/>
  <rect x="238" y="96" width="38" height="6" rx="3" class="f-mint"/>
  <rect x="238" y="108" width="30" height="6" rx="3" class="f-mint"/>
  <rect x="238" y="128" width="38" height="24" rx="5" class="f-sun"/>
</svg>
<?php } else { ?>
<svg viewBox="0 0 320 200" role="img" aria-label="Illustration of a lightbulb idea above a podium">
  <rect width="320" height="200" class="f-ink"/>
  <circle cx="160" cy="84" r="46" class="f-sun"/>
  <circle cx="160" cy="84" r="30" class="f-white"/>
  <rect x="148" y="124" width="24" height="14" rx="4" class="f-sun"/>
  <path d="M160 18 V4 M100 38 L90 28 M220 38 L230 28 M84 84 H70 M236 84 H250" class="s-sun"/>
  <path d="M120 200 L132 150 H188 L200 200Z" class="f-blue"/>
  <rect x="126" y="146" width="68" height="8" rx="4" class="f-sky"/>
</svg>
<?php }
return ob_get_clean(); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($name) ?> | Portfolio</title>
<meta name="description" content="<?= e($title) ?> based in <?= e($location) ?>.">
<meta name="theme-color" content="#070b12">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style nonce="<?= $nonce ?>">
:root{
  --bg:#070b12; --panel:#0d1420; --panel2:#111b2b; --line:#1c2a3d;
  --text:#d6e2f0; --muted:#7b8ba3; --green:#3dffa0; --cyan:#38d0ff; --amber:#ffb84d; --red:#ff5f56;
  --mono:'JetBrains Mono',ui-monospace,Consolas,monospace; --sans:'Inter',system-ui,sans-serif;
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:var(--sans);background:var(--bg);color:var(--text);line-height:1.65;font-size:1rem;
  background-image:linear-gradient(rgba(56,208,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(56,208,255,.045) 1px,transparent 1px);
  background-size:44px 44px}
a{color:inherit;text-decoration:none}
:focus-visible{outline:2px solid var(--green);outline-offset:3px;border-radius:4px}
.wrap{max-width:1080px;margin:0 auto;padding:0 24px}
.mono{font-family:var(--mono)}

/* SVG colour classes (illustrations recoloured for the dark theme) */
.f-sky{fill:#0f1b2d}.f-sun{fill:var(--amber)}.f-mint{fill:#12304a}.f-ink{fill:#1b2d47}
.f-white{fill:#e6eef8}.f-blue{fill:var(--cyan)}.f-skin{fill:#d9a273}.f-hair{fill:#10141f}
.s-blue,.s-hair,.s-sun{stroke-linecap:round;stroke-width:8}
.s-blue{stroke:var(--cyan)}.s-hair{stroke:#10141f;stroke-width:5}.s-sun{stroke:var(--amber);stroke-width:6}
.t-chip,.t-chip-w{font:700 16px var(--mono)}.t-chip{fill:#07121c}.t-chip-w{fill:#04111c}
svg{display:block;width:100%;height:auto}

/* nav */
nav{position:sticky;top:0;z-index:10;background:rgba(7,11,18,.88);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
nav .wrap{display:flex;justify-content:space-between;align-items:center;height:60px}
.logo{font:700 1rem var(--mono);color:var(--green)}
.logo span{color:var(--muted)}
nav ul{display:flex;gap:24px;list-style:none;font:500 .88rem var(--mono);color:var(--muted)}
nav ul a:hover{color:var(--green)}

/* terminal window */
.win{background:var(--panel);border:1px solid var(--line);border-radius:12px;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,.45)}
.bar{display:flex;align-items:center;gap:7px;padding:10px 14px;background:var(--panel2);border-bottom:1px solid var(--line)}
.bar i{width:11px;height:11px;border-radius:50%;display:block;background:var(--red)}
.bar i:nth-child(2){background:var(--amber)}.bar i:nth-child(3){background:var(--green)}
.bar span{margin-left:10px;font:400 .78rem var(--mono);color:var(--muted)}
.win .in{padding:22px 24px}

/* hero */
.hero{padding:64px 0 76px}
.hero .wrap{display:grid;grid-template-columns:1.25fr .75fr;gap:40px;align-items:start}
.term{font:400 .95rem/1.7 var(--mono)}
.term .ln{display:block;margin-bottom:2px}
.term .p{color:var(--green)}
.term .cmd{color:var(--text)}
.term .out{display:block;color:var(--muted);margin:0 0 14px 0;max-width:62ch;font-family:var(--sans);font-size:1rem}
.term h1{font:700 clamp(1.7rem,4.2vw,2.7rem)/1.15 var(--mono);color:var(--green);margin:2px 0 14px;letter-spacing:-.02em;text-shadow:0 0 22px rgba(61,255,160,.35)}
.term .role{color:var(--cyan);font:500 1rem var(--mono);margin-bottom:14px;display:block}
.cursor{display:inline-block;width:.6em;height:1.1em;background:var(--green);vertical-align:-.2em;animation:blink 1s steps(1) infinite}
@keyframes blink{50%{opacity:0}}
.btns{display:flex;gap:12px;flex-wrap:wrap;margin-top:6px}
.btn{display:inline-block;padding:11px 20px;border-radius:8px;font:700 .88rem var(--mono);border:1px solid var(--green);color:var(--green);background:transparent;cursor:pointer}
.btn.primary{background:var(--green);color:#04130c}
.btn:hover{box-shadow:0 0 18px rgba(61,255,160,.45)}

/* ID badge */
.badge{position:relative}
.badge .shot{aspect-ratio:400/460;background:#0f1b2d;border:1px solid var(--line);border-radius:8px;overflow:hidden;position:relative}
.badge .shot img{width:100%;height:100%;object-fit:cover;display:block}
.badge .shot::after{content:"";position:absolute;inset:0;background:repeating-linear-gradient(0deg,rgba(0,0,0,.14) 0 1px,transparent 1px 3px);pointer-events:none}
.badge .meta{padding:14px 18px;font:400 .8rem/1.8 var(--mono);color:var(--muted)}
.badge .meta b{color:var(--green);font-weight:500}
.dot{display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--green);margin-right:6px;box-shadow:0 0 8px var(--green)}

/* sections */
section{padding:64px 0}
h2{font:700 clamp(1.4rem,3.2vw,1.9rem) var(--mono);letter-spacing:-.01em;margin-bottom:28px}
h2 .pr{color:var(--green)}h2 .sl{color:var(--muted);font-weight:400}
h3{font:700 1.02rem var(--sans)}
.muted{color:var(--muted)}
.about-grid{display:grid;grid-template-columns:1.2fr 1fr;gap:22px;align-items:start}
.stack{display:grid;gap:22px}
.win ul{padding-left:0;list-style:none;color:var(--muted);font-size:.97rem}
.win ul li{position:relative;padding-left:20px;margin-bottom:6px}
.win ul li::before{content:">";position:absolute;left:0;color:var(--green);font-family:var(--mono)}
.mt{margin-top:10px}
.kv{font:400 .88rem/1.9 var(--mono);color:var(--muted)}
.kv b{color:var(--cyan);font-weight:500}

/* experience: real sequence */
.log{display:grid;gap:22px}
.log .meta-row{display:flex;flex-wrap:wrap;justify-content:space-between;gap:4px 16px;margin:2px 0 12px;font:400 .84rem var(--mono);color:var(--muted)}
.log .meta-row b{color:var(--amber);font-weight:500}

/* projects */
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:22px}
.proj .art{border-bottom:1px solid var(--line)}
.proj .in{padding:18px 20px 22px}
.proj p{margin:6px 0 12px;color:var(--muted);font-size:.95rem}
.tag{display:inline-block;border:1px solid var(--line);background:var(--panel2);color:var(--cyan);padding:2px 10px;border-radius:6px;font:500 .78rem var(--mono);margin:3px 4px 3px 0}
.plink{margin-top:12px}.plink a{color:var(--green);font-family:var(--mono);font-size:.88rem;text-decoration:underline}

/* contact */
.contact{display:grid;grid-template-columns:1fr 1fr;gap:0}
.contact .left{padding:26px 28px;border-right:1px solid var(--line)}
.contact .right{padding:26px 28px}
.contact-list{display:grid;gap:8px;margin-top:16px;font:400 .92rem var(--mono)}
.contact-list a:hover{color:var(--green)}
form{display:grid;gap:12px}
label{font:400 .78rem var(--mono);color:var(--muted)}
input,textarea{width:100%;padding:11px 13px;background:var(--bg);border:1px solid var(--line);border-radius:8px;color:var(--text);font:400 .95rem var(--mono)}
input:focus,textarea:focus{outline:2px solid var(--green);border-color:transparent}
.hp{position:absolute;left:-9999px;height:0;width:0;opacity:0}
#fs{color:var(--green);font:400 .82rem var(--mono);min-height:1.2em}
footer{padding:30px 0 44px;text-align:center;color:var(--muted);font:400 .8rem var(--mono)}

@media(max-width:860px){
  .hero .wrap,.about-grid,.contact{grid-template-columns:1fr}
  .badge{max-width:320px}
  .contact .left{border-right:0;border-bottom:1px solid var(--line)}
  nav ul{display:none}
  .hero{padding-top:36px}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;scroll-behavior:auto!important}}
</style>
</head>
<body>

<nav><div class="wrap">
  <a href="#top" class="logo"><?= e(strtolower($first)) ?><span>@portfolio:~$</span></a>
  <ul>
    <li><a href="#about">about</a></li>
    <li><a href="#experience">experience</a></li>
    <li><a href="#projects">projects</a></li>
    <li><a href="#skills">skills</a></li>
    <li><a href="#contact">contact</a></li>
  </ul>
</div></nav>

<header class="hero" id="top"><div class="wrap">
  <div class="win">
    <div class="bar"><i></i><i></i><i></i><span><?= e(strtolower($first)) ?>@bacolod: ~</span></div>
    <div class="in term">
      <span class="ln l1"><span class="p">$</span> <span class="cmd">whoami</span></span>
      <h1><?= e($name) ?></h1>
      <span class="ln"><span class="p">$</span> <span class="cmd">cat role.txt</span></span>
      <span class="role"><?= e($title) ?></span>
      <span class="ln"><span class="p">$</span> <span class="cmd">cat intro.md</span></span>
      <span class="out"><?= e($intro) ?></span>
      <div class="btns">
        <a class="btn primary" href="#contact">Get in touch</a>
        <a class="btn" href="#projects">See my work</a>
      </div>
      <span class="ln mono muted">$ <span class="cursor"></span></span>
    </div>
  </div>
  <div class="win badge">
    <div class="bar"><i></i><i></i><i></i><span>id_badge.png</span></div>
    <div class="shot">
      <?php if ($photo): ?>
        <img src="<?= $photo ?>" alt="Portrait of <?= e($name) ?>">
      <?php else: echo art_portrait(); endif; ?>
    </div>
    <div class="meta">
      <span class="dot"></span><b>status:</b> available<br>
      <b>location:</b> <?= e($location) ?>
    </div>
  </div>
</div></header>

<section id="about"><div class="wrap">
  <h2><span class="pr">~/</span>about<span class="sl">.md</span></h2>
  <div class="about-grid">
    <div class="stack">
      <div class="win"><div class="bar"><i></i><i></i><i></i><span>README.md</span></div>
        <div class="in"><p class="muted"><?= e($about) ?></p></div></div>
      <div class="win"><div class="bar"><i></i><i></i><i></i><span>education.conf</span></div>
        <div class="in kv">
          <b>school</b> = <?= e($education['school']) ?><br>
          <b>degree</b> = <?= e($education['degree']) ?><br>
          <b>years</b>  = <?= e($education['years']) ?>
        </div></div>
    </div>
    <div class="stack">
      <div class="win"><div class="bar"><i></i><i></i><i></i><span>certifications/</span></div>
        <div class="in"><ul><?php foreach ($certs as $c): ?><li><?= e($c) ?></li><?php endforeach; ?></ul></div></div>
      <div class="win"><div class="bar"><i></i><i></i><i></i><span>awards/</span></div>
        <div class="in"><ul><?php foreach ($awards as $a): ?><li><?= e($a) ?></li><?php endforeach; ?></ul></div></div>
    </div>
  </div>
</div></section>

<section id="experience"><div class="wrap">
  <h2><span class="pr">~/</span>experience<span class="sl">.log</span></h2>
  <div class="log">
    <?php foreach ($experience as $x): ?>
    <div class="win">
      <div class="bar"><i></i><i></i><i></i><span><?= e(strtolower(preg_replace('/[^a-z0-9]+/i', '_', explode(' ', $x['org'])[0]))) ?>.log</span></div>
      <div class="in">
        <h3><?= e($x['role']) ?></h3>
        <div class="meta-row"><span><?= e($x['org']) ?></span><b><?= e($x['date']) ?></b></div>
        <ul><?php foreach ($x['points'] as $p): ?><li><?= e($p) ?></li><?php endforeach; ?></ul>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="projects"><div class="wrap">
  <h2><span class="pr">~/</span>projects<span class="sl">/</span></h2>
  <div class="grid">
    <?php foreach ($projects as $p): ?>
    <article class="win proj">
      <div class="bar"><i></i><i></i><i></i><span><?= e(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $p['name']))) ?></span></div>
      <div class="art"><?= art_project($p['art']) ?></div>
      <div class="in">
        <h3><?= e($p['name']) ?></h3>
        <p><?= e($p['desc']) ?></p>
        <?php foreach ($p['tags'] as $t): ?><span class="tag"><?= e($t) ?></span><?php endforeach; ?>
        <?php if (safe_url($p['link'])): ?><p class="plink"><a href="<?= e(safe_url($p['link'])) ?>" target="_blank" rel="noopener noreferrer">view project</a></p><?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="skills"><div class="wrap">
  <h2><span class="pr">~/</span>skills<span class="sl">/</span></h2>
  <div class="grid">
    <?php foreach ($skills as $group => $items): ?>
    <div class="win">
      <div class="bar"><i></i><i></i><i></i><span>ls <?= e(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $group))) ?>/</span></div>
      <div class="in"><?php foreach ($items as $s): ?><span class="tag"><?= e($s) ?></span><?php endforeach; ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="contact"><div class="wrap">
  <h2><span class="pr">~/</span>contact<span class="sl">.sh</span></h2>
  <div class="win">
    <div class="bar"><i></i><i></i><i></i><span>connect --to <?= e(strtolower($first)) ?></span></div>
    <div class="contact">
      <div class="left">
        <h3>Need IT support, a web page or an organized inbox?</h3>
        <p class="muted mt">Send me a message and I'll reply by email.</p>
        <div class="contact-list">
          <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
          <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a>
          <span class="muted"><?= e($location) ?></span>
        </div>
      </div>
      <div class="right">
        <form id="cf" novalidate>
          <label for="fn">name</label>
          <input id="fn" maxlength="80" autocomplete="name" required>
          <label for="fe">email</label>
          <input id="fe" type="email" maxlength="120" autocomplete="email" required>
          <label for="fm">message</label>
          <textarea id="fm" rows="4" maxlength="1500" required></textarea>
          <input id="hp" class="hp" type="text" tabindex="-1" autocomplete="off" aria-hidden="true">
          <button class="btn primary" type="submit">Send message</button>
          <small id="fs" role="status"></small>
        </form>
      </div>
    </div>
  </div>
</div></section>

<footer>© <?= date('Y') ?> <?= e($name) ?> | system online</footer>

<script nonce="<?= $nonce ?>">
(function(){
  var EP = <?= json_encode($formspree) ?>;
  var TO = <?= json_encode($email, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  var form = document.getElementById('cf'), status = document.getElementById('fs');
  var last = 0;
  function clean(s, max){ return String(s).replace(/[\u0000-\u001F\u007F]+/g,' ').trim().slice(0,max); }
  form.addEventListener('submit', function(ev){
    ev.preventDefault();
    if (document.getElementById('hp').value) return;
    if (Date.now() - last < 5000) { status.textContent = 'Please wait a few seconds.'; return; }
    var n = clean(document.getElementById('fn').value, 80),
        f = clean(document.getElementById('fe').value, 120),
        m = String(document.getElementById('fm').value).replace(/\u0000/g,'').trim().slice(0,1500);
    if (!n || !m || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f)) { status.textContent = 'Fill in all fields with a valid email.'; return; }
    last = Date.now();
    if (EP) {
      var btn = form.querySelector('button');
      btn.disabled = true; status.textContent = 'Sending…';
      fetch(EP, {method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json'},
                 body: JSON.stringify({name:n, email:f, message:m})})
        .then(function(r){
          if (r.ok) { status.textContent = 'Message sent. Thank you!'; form.reset(); }
          else { status.textContent = 'Could not send. Please email me directly.'; }
        })
        .catch(function(){ status.textContent = 'Network error. Please email me directly.'; })
        .then(function(){ btn.disabled = false; });
      return;
    }
    status.textContent = 'Opening your email app…';
    location.href = 'mailto:' + TO + '?subject=' + encodeURIComponent('Portfolio inquiry from ' + n)
                  + '&body=' + encodeURIComponent(m + '\n\n— ' + n + ' (' + f + ')');
  });
})();
</script>
</body>
</html>
