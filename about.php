<?php
include 'config/config.php';
include 'libs/App.php';
$galaAbout      = tuqio_api('/api/public/events/ikwa-top-50-under-40-2026');
$galaEvent      = $galaAbout;   // share with header-top
$aboutSponsors  = $galaAbout['sponsors'] ?? [];
$_galaMon       = !empty($galaAbout['start_date'])      ? date('F Y',    strtotime($galaAbout['start_date']))      : 'August 2026';
$_galaDate      = !empty($galaAbout['start_date'])      ? date('d M Y',  strtotime($galaAbout['start_date']))      : null;
$_votingOpensMon= !empty($galaAbout['voting_opens_at']) ? date('F Y',    strtotime($galaAbout['voting_opens_at'])) : 'July 2026';
$_venueStr      = trim(implode(', ', array_filter([$galaAbout['venue_name'] ?? '', $galaAbout['venue_city'] ?? '']))) ?: 'Nairobi, Kenya';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">

<!-- SEO -->
<title>About IKWA Top 50 Under 40 | Independent Kenya Women Awards 2026</title>
<meta name="description" content="Learn about IKWA Top 50 Under 40 — Kenya's premier awards recognising the most dynamic women entrepreneurs and leaders under 40. Celebrating 28 award categories of female excellence across business, technology, creative arts and more.">
<meta name="keywords" content="about IKWA Top 50 Under 40, independent Kenya women awards, women in business Kenya, women entrepreneurs under 40 Kenya, female business leaders Nairobi, IKWA awards 2026, Kenya women awards, women excellence awards East Africa">
<meta name="author" content="IKWA Top 50 Under 40">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ikwatop50.tuqiohub.africa/about">

<!-- Schema.org microdata -->
<meta itemprop="name" content="About IKWA Top 50 Under 40">
<meta itemprop="description" content="IKWA Top 50 Under 40 Women in Business — a premier recognition and summit platform honouring outstanding young women in business, entrepreneurship and corporate leadership across Kenya and Africa.">
<meta itemprop="image" content="<?= OG_IMAGE ?>">

<!-- Open Graph -->
<meta property="og:title" content="About IKWA Top 50 Under 40 | East Africa's Entertainment & Cultural Awards">
<meta property="og:type" content="website">
<meta property="og:image" content="<?= OG_IMAGE ?>">
<meta property="og:image:type" content="image/webp">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:url" content="https://ikwatop50.tuqiohub.africa/about">
<meta property="og:description" content="IKWA Top 50 Under 40 Women in Business recognises Kenya's most outstanding women entrepreneurs and leaders under 40. High-level summit + gala awards night — October 10, 2026, Swiss Lenana Mount Hotel.">
<meta property="og:site_name" content="IKWA Top 50 Under 40">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@ikwaawards">
<meta name="twitter:title" content="About IKWA Top 50 Under 40 | East Africa's Entertainment & Cultural Awards">
<meta name="twitter:description" content="Learn about IKWA Top 50 Under 40 — recognising Kenya's most inspiring women entrepreneurs under 40. Gala Night October 10, 2026 at Swiss Lenana Mount Hotel. Voting July 3–28, 2026.">
<meta name="twitter:image" content="<?= OG_IMAGE ?>">

<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-XXXXXXXXXX');</script>

<!-- JSON-LD: Organization -->
<script type="application/ld+json">
{"@context":"https://schema.org/","@type":"Organization","@id":"https://ikwatop50.tuqiohub.africa/#organization","logo":"https://ikwatop50.tuqiohub.africa/assets/images/favicon/favicon-96x96.png","name":"IKWA Top 50 Under 40","url":"https://ikwatop50.tuqiohub.africa","description":"Kenya's premier women in business awards platform celebrating the top 50 women entrepreneurs and leaders under 40 — organised by the IKWA Top 50 Under 40 team.","contactPoint":{"@type":"ContactPoint","telephone":"+254700795879","email":"<?= ADMIN_EMAIL ?>","contactType":"customer support","availableLanguage":"en-US"},"foundingDate":"2026","foundingLocation":{"@type":"Place","address":{"@type":"PostalAddress","streetAddress":"Nairobi, Kenya","addressLocality":"Nairobi","addressRegion":"Nairobi","addressCountry":"Kenya"}},"sameAs":["https://www.instagram.com/independentkenyawomenawards","https://www.facebook.com/independentkenyawomanawards","https://twitter.com/ikwaawards","https://www.tiktok.com/@independentkenyawomenawards"]}
</script>

<!-- JSON-LD: BreadcrumbList -->
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://ikwatop50.tuqiohub.africa/"},{"@type":"ListItem","position":2,"name":"About","item":"https://ikwatop50.tuqiohub.africa/about"}]}
</script>

<!-- JSON-LD: AboutPage -->
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"AboutPage","name":"About IKWA Top 50 Under 40","url":"https://ikwatop50.tuqiohub.africa/about","description":"Kenya's premier beauty pageant celebrating African heritage, pride and diversity — celebrating outstanding brands, individuals, and organisations in the region's entertainment landscape."}
</script>
<link href="<?= SITE_URL ?>/assets/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/responsive.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/custom.css" rel="stylesheet">
<link rel="icon" type="image/png" href="<?= SITE_URL ?>/assets/images/favicon/favicon-96x96.png" sizes="96x96">
<link rel="icon" type="image/svg+xml" href="<?= SITE_URL ?>/assets/images/favicon/favicon.svg">
<link rel="shortcut icon" href="<?= SITE_URL ?>/assets/images/favicon/favicon.ico">
<meta name="apple-mobile-web-app-title" content="IKWA Top 50 Under 40">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<style>
/* ── Section spacing ── */
.about-section   { padding: 80px 0; background: #fff; }
.about-section-alt { padding: 80px 0; background: #f9fafb; }
.about-cta       { padding: 0 0 80px; background: #f9fafb; }

/* ── Pre-tag label ── */
.pre-tag {
    display: inline-block;
    background: rgba(219,106,39,0.1);
    color: #DB6A27;
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    padding: 4px 14px;
    border-radius: 20px;
    margin-bottom: 14px;
}

/* ── Mission split ── */
.about-split { display: flex; min-height: 520px; }
.about-split .split-img {
    flex: 0 0 50%; width: 50%;
    background-size: cover;
    background-position: center;
}
.about-split .split-content {
    flex: 0 0 50%; width: 50%;
    padding: 80px 60px;
    background: #fff;
    display: flex; align-items: center;
}
@media (max-width: 991px) {
    .about-split { flex-direction: column; }
    .about-split .split-img  { width: 100%; min-height: 320px; }
    .about-split .split-content { width: 100%; padding: 50px 28px; }
}
.split-label {
    font-size: .72rem; text-transform: uppercase;
    letter-spacing: 2px; color: #DB6A27;
    font-weight: 700; margin-bottom: 16px;
}
.split-heading {
    font-size: 2rem; font-weight: 900;
    color: var(--dfa-primary); line-height: 1.25; margin-bottom: 20px;
}
.split-text { font-size: .95rem; color: #666; line-height: 1.85; margin-bottom: 14px; }

/* ── Stats ── */
.about-counter {
    padding: 90px 0;
    background-size: cover;
    background-position: center;
    position: relative;
}
.about-counter::before {
    content: '';
    position: absolute; inset: 0;
    background: rgba(21,16,46,0.78);
}
.about-counter .auto-container { position: relative; z-index: 1; }
.counter-col { text-align: center; padding: 20px 10px; }
.counter-col .count-text {
    display: block;
    font-size: 3.2rem; font-weight: 900;
    color: #fff; line-height: 1;
    margin-bottom: 8px;
}
.counter-col .counter-title {
    font-size: .78rem; text-transform: uppercase;
    letter-spacing: 2px; color: rgba(255,255,255,.6);
    display: block;
}
.counter-col .counter-icon {
    font-size: 2rem; color: #DB6A27;
    display: block; margin-bottom: 14px;
}
.counter-divider {
    width: 1px; background: rgba(255,255,255,.15);
    align-self: stretch; margin: 0 auto;
}

/* ── Section headings ── */
.section-heading { font-size: 2rem; font-weight: 800; color: var(--dfa-primary); margin-bottom: 10px; }
.section-sub     { font-size: .95rem; color: #777; max-width: 520px; margin: 0 auto; }


/* ── How It Works ── */
.step-wrap { text-align: center; padding: 10px; }
.step-num {
    width: 64px; height: 64px; border-radius: 50%;
    background: #DB6A27; color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; font-weight: 900;
    margin: 0 auto 20px;
}
.step-wrap h5 { font-weight: 700; color: var(--dfa-primary); margin-bottom: 8px; }
.step-wrap p  { font-size: .88rem; color: #777; line-height: 1.7; }
.step-connector {
    display: flex; align-items: center; justify-content: center;
    padding-top: 20px; color: #ddd; font-size: 1.4rem;
}

/* ── Values ── */
.value-item { display: flex; gap: 16px; margin-bottom: 28px; align-items: flex-start; }
.value-icon {
    width: 46px; height: 46px; border-radius: 10px;
    background: rgba(219,106,39,0.1);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; font-size: 1.1rem; color: #DB6A27;
}
.value-item h6 { font-weight: 700; color: var(--dfa-primary); margin-bottom: 4px; }
.value-item p  { font-size: .85rem; color: #777; margin: 0; line-height: 1.6; }

/* ── CTA box ── */
.cta-box {
    background: linear-gradient(135deg, #DB6A27, #B85C20);
    border-radius: 16px; padding: 48px 36px;
    color: #fff; text-align: center;
}
.cta-box h3 { font-weight: 900; margin-bottom: 14px; }
.cta-box p  { opacity: .88; font-size: .95rem; margin-bottom: 24px; line-height: 1.7; }
.cta-box .theme-btn { background: #fff; color: #DB6A27; border-color: #fff; display: block; text-align: center; }
</style>
</head>
<body>
<div class="page-wrapper">

<?php include 'includes/loader.php'; ?>
<header class="main-header header-style-two">
    <?php include 'includes/header-top.php'; ?>
    <?php include 'includes/nav.php'; ?>
    <?php include 'includes/sticky-header.php'; ?>
    <?php include 'includes/mobile-header.php'; ?>
    <?php include 'includes/search.php'; ?>
</header>
<div class="form-back-drop"></div>
<?php include 'includes/hidden-bar.php'; ?>

<section class="page-title has-bg-image" style="background-image:url(<?= SITE_URL ?>/assets/slides/about.webp);">
    <div class="anim-icons full-width"><span class="icon icon-bull-eye"></span><span class="icon icon-dotted-circle"></span></div>
    <div class="auto-container">
        <div class="title-outer">
            <h1>About IKWA Top 50 Under 40</h1>
            <ul class="page-breadcrumb">
                <li><a href="<?= SITE_URL ?>">Home</a></li>
                <li>About</li>
            </ul>
        </div>
    </div>
</section>

<!-- ── Mission ─────────────────────────────────────────────── -->
<div class="about-split wow fadeIn">
    <div class="split-img" style="background-image:url(<?= SITE_URL ?>/assets/slides/about.webp);"></div>
    <div class="split-content">
        <div>
            <div class="split-label">Who We Are</div>
            <h2 class="split-heading">Recognising Kenya's Most Outstanding Women Under 40</h2>
            <p class="split-text">The <strong>IKWA Top 50 Under 40 Women in Business</strong> is a premier recognition and summit platform under the Independent Kenya Women Awards (IKWA), dedicated to honouring outstanding young women excelling in business, entrepreneurship, and corporate leadership across Kenya and Africa.</p>
            <p class="split-text">The platform goes beyond recognition by convening a high-level summit that brings together influential women leaders, industry professionals, entrepreneurs, and corporate stakeholders for dialogue, networking, and strategic engagement. It serves as a catalyst for <strong>visibility, collaboration, investment opportunities, and business growth</strong>.</p>
            <p class="split-text">The 2026 edition spans <strong>28 award categories</strong>. Voting opens <?= htmlspecialchars($_votingOpensMon) ?> with the Gala Night in <?= htmlspecialchars($_galaMon) ?> at <?= htmlspecialchars($_venueStr) ?>.</p>
            <a href="<?= SITE_URL ?>/nominees" class="theme-btn btn-style-one" style="margin-top:8px;">
                <span class="btn-title">Meet the Nominees →</span>
            </a>
        </div>
    </div>
</div>

<!-- ── Vision & Mission ──────────────────────────────────────── -->
<section style="padding:70px 0;background:#fafafa;">
    <div class="auto-container">
        <div class="text-center mb-5">
            <span class="pre-tag">Our Purpose</span>
            <h2 class="section-heading">Vision &amp; Mission</h2>
        </div>
        <div class="row">
            <div class="col-md-6 wow fadeInLeft">
                <div style="background:#fff;padding:36px;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,0.07);height:100%;">
                    <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px;">
                        <div style="width:48px;height:48px;border-radius:50%;background:var(--dfa-primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-eye" style="color:#fff;font-size:20px;"></i>
                        </div>
                        <h4 style="margin:0;color:var(--dfa-primary);font-weight:800;font-size:1.2rem;">Our Vision</h4>
                    </div>
                    <p style="color:#555;line-height:1.9;font-size:.95rem;">To become the leading platform in Africa that identifies, celebrates, and empowers exceptional women under 40, driving transformative leadership, innovation, and economic impact in business and corporate sectors.</p>
                </div>
            </div>
            <div class="col-md-6 wow fadeInRight" data-wow-delay="0.1s">
                <div style="background:#fff;padding:36px;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,0.07);height:100%;">
                    <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px;">
                        <div style="width:48px;height:48px;border-radius:50%;background:var(--dfa-gold);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-bullseye" style="color:#fff;font-size:20px;"></i>
                        </div>
                        <h4 style="margin:0;color:var(--dfa-primary);font-weight:800;font-size:1.2rem;">Our Mission</h4>
                    </div>
                    <p style="color:#555;line-height:1.9;font-size:.95rem;">To recognize and honour outstanding women in business and entrepreneurship through credible awards and a high-level summit that fosters visibility, mentorship, strategic networking, and access to opportunities that accelerate growth, leadership, and sustainable impact across Kenya and Africa.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Stats ────────────────────────────────────────────────── -->
<section class="about-counter" style="background-image:url(<?= SITE_URL ?>/assets/slides/about.webp);">
    <div class="auto-container">
        <div class="row">
            <?php
            $_sVOpen  = !empty($galaAbout['voting_opens_at'])  ? date('M j', strtotime($galaAbout['voting_opens_at']))  : 'Jul 3';
            $_sVClose = !empty($galaAbout['voting_closes_at']) ? date('M j', strtotime($galaAbout['voting_closes_at'])) : 'Jul 28';
            $_sGala   = !empty($galaAbout['start_date'])       ? date('M j', strtotime($galaAbout['start_date']))       : 'Aug 1';
            $statsArr = [
                ['50',                          'Women Recognised',   'fa-crown'],
                ['28',                          'Award Categories',   'fa-trophy'],
                [$_sVOpen . '–' . $_sVClose,   'Voting Window 2026', 'fa-vote-yea'],
                [$_sGala,                       'Gala Night 2026',    'fa-calendar-alt'],
            ];
            foreach ($statsArr as $idx => [$n,$l,$i]): ?>
            <div class="col-md-3 col-sm-6 counter-col wow zoomIn" data-wow-delay="<?= $idx * 150 ?>ms">
                <i class="fas <?= $i ?> counter-icon"></i>
                <span class="count-text"><?= $n ?></span>
                <span class="counter-title"><?= $l ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── How It Works ─────────────────────────────────────────── -->
<section class="about-section">
    <div class="auto-container">
        <div class="text-center mb-5">
            <span class="pre-tag">Your Journey</span>
            <h2 class="section-heading">How It Works</h2>
            <p class="section-sub">A simple three-step journey from nomination to the gala stage.</p>
        </div>
        <div class="row align-items-start">
            <div class="col-md-4 wow fadeInUp">
                <div class="step-wrap">
                    <div class="step-num">1</div>
                    <h5>Step 1 — Nominations</h5>
                    <p>Nominate an outstanding woman under 40 across 28 business and leadership categories. Nominees are reviewed and shortlisted by an independent panel before public voting opens.</p>
                </div>
            </div>
            <div class="col-md-4 wow fadeInUp" data-wow-delay="0.15s">
                <div class="step-wrap">
                    <div class="step-num">2</div>
                    <h5>Step 2 — Public Voting</h5>
                    <p>Vote for your champion from <strong>July 3–28, 2026</strong>. Buy vote bundles from KES 10 and cast votes for the women you believe are shaping Kenya's business future. Every vote counts.</p>
                </div>
            </div>
            <div class="col-md-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="step-wrap">
                    <div class="step-num">3</div>
                    <h5>Step 3 — Gala Night &amp; Summit</h5>
                    <?php $_galaFmt = !empty($galaAbout['start_date']) ? date('F j, Y', strtotime($galaAbout['start_date'])) : 'August 1, 2026'; ?>
                    <p>Join us on <strong><?= htmlspecialchars($_galaFmt) ?> at 4:00 PM</strong> at <?= htmlspecialchars($_venueStr) ?> — an electrifying gala dinner, awards ceremony and high-level summit celebrating Kenya's Top 50 Women in Business.</p>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="<?= SITE_URL ?>/nominees" class="theme-btn btn-style-one">
                <span class="btn-title">View All Nominees</span>
            </a>
        </div>
    </div>
</section>

<!-- ── Sponsors ───────────────────────────────────────────── -->
<?php if (!empty($aboutSponsors)): ?>
<section class="clients-section-two">
    <div class="auto-container">
        <div class="text-center mb-4">
            <span class="pre-tag">Sponsors &amp; Partners</span>
            <h2 class="section-heading">Proudly Supported By</h2>
        </div>
        <div class="sponsors-outer">
            <ul class="clients-carousel owl-carousel owl-theme default-nav">
                <?php foreach ($aboutSponsors as $sp): ?>
                <li class="slide-item">
                    <a href="<?= htmlspecialchars($sp['website'] ?? '#') ?>"
                       target="<?= !empty($sp['website']) ? '_blank' : '_self' ?>"
                       rel="noopener"
                       style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;text-decoration:none;padding:12px 8px;">
                        <?php if (!empty($sp['logo'])): ?>
                        <img src="<?= htmlspecialchars($sp['logo']) ?>"
                             alt="<?= htmlspecialchars($sp['name'] ?? '') ?>"
                             style="height:64px;max-width:140px;object-fit:contain;filter:grayscale(20%);transition:filter .3s;"
                             onmouseover="this.style.filter='grayscale(0)'"
                             onmouseout="this.style.filter='grayscale(20%)'"
                             onerror="this.style.display='none'">
                        <?php endif; ?>
                        <span style="font-size:.74rem;font-weight:700;color:var(--dfa-primary);letter-spacing:.3px;text-align:center;">
                            <?= htmlspecialchars($sp['name'] ?? '') ?>
                        </span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ── Values + CTA ─────────────────────────────────────────── -->
<section class="about-section-alt">
    <div class="auto-container">
        <div class="row align-items-center">

            <div class="col-lg-6 mb-5 mb-lg-0 wow fadeInLeft">
                <span class="pre-tag">Our Values</span>
                <h2 class="section-heading mb-4">What IKWA Top 50 Under 40 Stands For</h2>
                <?php
                $values = [
                    ['fa-trophy',       'Excellence',        'We hold the bar high — recognising only the most outstanding women whose impact, innovation, and results stand apart across Kenya\'s business landscape.'],
                    ['fa-eye',          'Visibility',        'We shine a spotlight on brilliant women whose contributions to business, entrepreneurship, and leadership deserve to be seen, celebrated, and amplified.'],
                    ['fa-handshake',    'Collaboration',     'IKWA creates a community of influence — connecting women leaders, investors, corporate partners, and entrepreneurs for strategic collaboration and growth.'],
                    ['fa-chart-line',   'Impact & Growth',   'Beyond recognition, we drive real outcomes — mentorship, investment linkages, business opportunities, and networks that accelerate sustainable impact.'],
                ];
                foreach ($values as [$icon,$title,$desc]): ?>
                <div class="value-item">
                    <div class="value-icon"><i class="fas <?= $icon ?>"></i></div>
                    <div>
                        <h6><?= $title ?></h6>
                        <p><?= $desc ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="col-lg-6 wow fadeInRight">
                <div class="cta-box">
                    <i class="fas fa-star mb-4" style="font-size:3rem;opacity:.8;display:block;"></i>
                    <h3>Vote for Your Favourite Nominee</h3>
                    <p>Public voting opens <strong>July 3–28, 2026</strong>. Vote bundles start from just KES 10. Every vote counts — help recognise Kenya's top women in business!</p>
                    <a href="<?= SITE_URL ?>/nominees" class="theme-btn btn-style-two cta-box-btn" style="margin-bottom:10px;">
                        <span class="btn-title">View Nominees &amp; Vote →</span>
                    </a>
                    <a href="<?= SITE_URL ?>/tickets" class="theme-btn btn-ghost" style="display:block;text-align:center;margin-top:10px;">
                        <span class="btn-title">Get Gala Night Tickets</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</div>
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>
<?php include 'includes/footer-links.php'; ?>
</body>
</html>
