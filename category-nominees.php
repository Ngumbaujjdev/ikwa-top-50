<?php
include 'config/config.php';
include 'libs/App.php';

$eventSlug   = trim($_GET['event']     ?? '');
$catSlug     = trim($_GET['category']  ?? '');
$highlightSl = trim($_GET['highlight'] ?? '');

if (!$eventSlug || !$catSlug) {
    header('Location: ' . SITE_URL . '/nominees');
    exit;
}

// Fetch event
$eventResp = tuqio_api('/api/public/events/' . urlencode($eventSlug));
$event     = $eventResp['event'] ?? null;
if (!$event) {
    header('Location: ' . SITE_URL . '/nominees');
    exit;
}

// Fetch nominees filtered to this category
$nomResp = tuqio_api('/api/public/events/' . urlencode($eventSlug) . '/nominees?category_slug=' . urlencode($catSlug), 30);

$catName   = '';
$nominees  = [];
foreach ($nomResp['categories'] ?? [] as $cat) {
    if (($cat['slug'] ?? '') === $catSlug) {
        $catName  = $cat['name'] ?? '';
        $nominees = $cat['candidates'] ?? $cat['nominees'] ?? [];
        break;
    }
}

// Sort by votes descending
usort($nominees, fn($a, $b) => (int)($b['votes_count'] ?? 0) <=> (int)($a['votes_count'] ?? 0));

$maxVotes    = !empty($nominees) ? max(1, (int)($nominees[0]['votes_count'] ?? 0)) : 1;
$voteIsOpen  = $event['voting_is_open'] ?? false;
$voteAgainBase = SITE_URL . '/vote-bundle?event=' . urlencode($eventSlug);

function initials(string $name): string {
    $parts = explode(' ', trim($name));
    $ini   = '';
    foreach (array_slice($parts, 0, 2) as $p) $ini .= strtoupper($p[0] ?? '');
    return $ini ?: '?';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?= htmlspecialchars($catName ?: 'Category') ?> — Competitors | IKWA Top 50 Under 40</title>
<meta name="robots" content="noindex">
<link href="<?= SITE_URL ?>/assets/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/responsive.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/custom.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" type="image/png" href="<?= SITE_URL ?>/assets/images/favicon/favicon-96x96.png" sizes="96x96">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<style>
.cn-hero {
    background: linear-gradient(135deg, var(--dfa-primary), var(--dfa-primary-dark));
    padding: 60px 0 50px;
    text-align: center;
    color: #fff;
}
.cn-hero h1 { font-size: 1.6rem; font-weight: 800; margin-bottom: 8px; }
.cn-hero p  { color: rgba(255,255,255,.75); font-size: .95rem; margin: 0; }
.cn-hero .back-link { display:inline-block; margin-top:18px; color:rgba(255,255,255,.7); font-size:.85rem; text-decoration:none; }
.cn-hero .back-link:hover { color:#fff; }

.cn-section { padding: 50px 0 70px; background: #f9fafb; }

.cn-card {
    background: #fff;
    border-radius: 14px;
    padding: 18px 20px;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,.06);
    border: 2px solid transparent;
    transition: border-color .2s, box-shadow .2s;
    position: relative;
}
.cn-card.is-highlighted {
    border-color: var(--dfa-gold);
    box-shadow: 0 4px 20px rgba(219,106,39,.18);
}
.cn-card.rank-1 { border-color: #FFD700; }
.cn-card.rank-2 { border-color: #C0C0C0; }
.cn-card.rank-3 { border-color: #CD7F32; }

.cn-rank {
    font-size: 1.4rem;
    font-weight: 900;
    color: #ccc;
    width: 32px;
    text-align: center;
    flex-shrink: 0;
}
.cn-rank.rank-1 { color: #FFD700; }
.cn-rank.rank-2 { color: #C0C0C0; }
.cn-rank.rank-3 { color: #CD7F32; }

.cn-avatar {
    width: 52px; height: 52px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    background: linear-gradient(135deg, var(--dfa-primary), var(--dfa-primary-dark));
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; font-weight: 700; color: #fff;
}
.cn-avatar img { width:100%; height:100%; object-fit:cover; }

.cn-info { flex: 1; min-width: 0; }
.cn-info h4 { font-size: .95rem; font-weight: 700; margin: 0 0 4px; color: #1a1a2e; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.cn-info .cn-votes { font-size: .8rem; color: #888; }
.cn-info .cn-votes strong { color: var(--dfa-primary); }

.cn-bar-wrap { flex: 0 0 90px; }
.cn-bar-bg { height: 6px; background: #eee; border-radius: 3px; overflow:hidden; }
.cn-bar-fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg, var(--dfa-primary), var(--dfa-gold)); transition: width .6s; }

.cn-vote-btn {
    flex-shrink: 0;
    background: var(--dfa-primary);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 8px 14px;
    font-size: .78rem;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    transition: opacity .2s;
}
.cn-vote-btn:hover { opacity: .85; color: #fff; }

.cn-you-badge {
    position: absolute;
    top: -10px; right: 14px;
    background: var(--dfa-gold);
    color: #fff;
    font-size: .65rem;
    font-weight: 800;
    padding: 2px 10px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.cn-empty { text-align:center; padding:60px 20px; color:#aaa; }
.cn-empty i { font-size:2.5rem; margin-bottom:16px; display:block; }

@media(max-width:576px) {
    .cn-bar-wrap { display:none; }
    .cn-vote-btn { padding:7px 10px; font-size:.72rem; }
}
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

<!-- Hero -->
<div class="cn-hero">
    <div class="auto-container">
        <p style="font-size:.8rem;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.5);margin-bottom:8px;">
            <?= htmlspecialchars($event['name'] ?? '') ?>
        </p>
        <h1><?= htmlspecialchars($catName ?: 'Category Nominees') ?></h1>
        <p><?= count($nominees) ?> nominees competing &mdash; ranked by votes</p>
        <a href="<?= SITE_URL ?>/nominees?event=<?= urlencode($eventSlug) ?>" class="back-link">
            <i class="fas fa-arrow-left" style="margin-right:6px;"></i>All Categories
        </a>
    </div>
</div>

<!-- Nominees list -->
<section class="cn-section">
    <div class="auto-container" style="max-width:720px;">

        <?php if (empty($nominees)): ?>
        <div class="cn-empty">
            <i class="fas fa-users"></i>
            <p>No nominees found in this category yet.</p>
            <a href="<?= SITE_URL ?>/nominees?event=<?= urlencode($eventSlug) ?>" class="theme-btn btn-style-one" style="margin-top:16px;">
                <span class="btn-title">View All Nominees</span>
            </a>
        </div>
        <?php else: ?>

        <?php foreach ($nominees as $idx => $n):
            $rank      = $idx + 1;
            $votes     = (int)($n['votes_count'] ?? 0);
            $pct       = $maxVotes > 0 ? round(($votes / $maxVotes) * 100) : 0;
            $isMe      = ($n['slug'] ?? '') === $highlightSl;
            $rankClass = $rank <= 3 ? 'rank-' . $rank : '';
            $imgSrc    = $n['thumbnail'] ?? $n['image'] ?? '';
            $nomId     = (int)($n['id'] ?? 0);
            $voteUrl   = $voteAgainBase . '&nominee=' . $nomId . '&nominee_slug=' . urlencode($n['slug'] ?? '');
        ?>
        <div class="cn-card <?= $isMe ? 'is-highlighted' : '' ?> <?= $rankClass ?>">
            <?php if ($isMe): ?>
            <span class="cn-you-badge">You voted</span>
            <?php endif; ?>

            <div class="cn-rank <?= $rankClass ?>">#<?= $rank ?></div>

            <div class="cn-avatar">
                <?php if ($imgSrc): ?>
                <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($n['name'] ?? '') ?>">
                <?php else: ?>
                <?= initials($n['name'] ?? '?') ?>
                <?php endif; ?>
            </div>

            <div class="cn-info">
                <h4><?= htmlspecialchars($n['name'] ?? 'Nominee') ?></h4>
                <div class="cn-votes">
                    <i class="fas fa-bolt" style="color:var(--dfa-gold);margin-right:3px;font-size:.7rem;"></i>
                    <strong><?= number_format($votes) ?></strong> votes
                </div>
                <div class="cn-bar-wrap" style="margin-top:6px;">
                    <div class="cn-bar-bg">
                        <div class="cn-bar-fill" style="width:<?= $pct ?>%;"></div>
                    </div>
                </div>
            </div>

            <div class="cn-bar-wrap" style="flex:0 0 110px;">
                <div class="cn-bar-bg">
                    <div class="cn-bar-fill" style="width:<?= $pct ?>%;"></div>
                </div>
                <div style="font-size:.68rem;color:#bbb;margin-top:3px;text-align:right;"><?= $pct ?>% of leader</div>
            </div>

            <?php if ($voteIsOpen && $nomId): ?>
            <a href="<?= htmlspecialchars($voteUrl) ?>" class="cn-vote-btn">
                <?= $isMe ? 'Vote Again' : 'Vote' ?> <i class="fas fa-arrow-right" style="margin-left:4px;font-size:.7rem;"></i>
            </a>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <div style="text-align:center;margin-top:30px;">
            <a href="<?= SITE_URL ?>/nominees?event=<?= urlencode($eventSlug) ?>" class="theme-btn btn-style-one">
                <span class="btn-title"><i class="fas fa-th-list" style="margin-right:8px;"></i>All Categories</span>
            </a>
        </div>

        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</div>
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>
<?php include 'includes/footer-links.php'; ?>
</body>
</html>
