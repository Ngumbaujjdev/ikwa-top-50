<?php
// Fetch gala event for the top bar if the page hasn't already loaded it
if (!isset($galaEvent)) {
    $_htResp  = tuqio_api('/api/public/events?client=' . CLIENT_SLUG, 300);
    $galaEvent = null;
    foreach ($_htResp['data'] ?? [] as $_htEv) {
        if (!empty($_htEv['is_featured'])) { $galaEvent = $_htEv; break; }
    }
    if (!$galaEvent && !empty($_htResp['data'])) $galaEvent = $_htResp['data'][0];
}

// Build dynamic announcement line
$_htVotingOpens = null;
$_htGalaDate    = null;
if (!empty($galaEvent['voting_opens_at'])) {
    $_htVotingOpens = date('F j, Y', strtotime($galaEvent['voting_opens_at']));
}
if (!empty($galaEvent['start_date'])) {
    $_htGalaDate = date('F j, Y', strtotime($galaEvent['start_date']));
}

if ($_htVotingOpens) {
    $_htBar = 'IKWA Top 50 Under 40 Women in Business — Voting Opens ' . $_htVotingOpens;
    if ($_htGalaDate) $_htBar .= ' · Gala Night ' . $_htGalaDate;
} else {
    $_htBar = 'IKWA Top 50 Under 40 Women in Business 2026 — Voting Opens August 1, 2026';
}
?>
<div class="header-top">
    <div class="auto-container">
        <div class="inner-container">
            <div class="top-left">
                <ul class="contact-list-two">
                    <li><strong><?= htmlspecialchars($_htBar) ?></strong></li>
                    <li><a href="mailto:<?= ADMIN_EMAIL ?>" style="color:inherit;"><?= ADMIN_EMAIL ?></a></li>
                    <li><a href="tel:<?= SITE_PHONE ?>" style="color:inherit;"><?= SITE_PHONE ?></a></li>
                </ul>
            </div>
            <div class="top-right">
                <ul class="social-icon-three">
                    <?php if (SOCIAL_FACEBOOK): ?><li><a href="<?= SOCIAL_FACEBOOK ?>" title="Facebook" target="_blank" rel="noopener"><span class="fab fa-facebook-f"></span></a></li><?php endif; ?>
                    <?php if (SOCIAL_TWITTER): ?><li><a href="<?= SOCIAL_TWITTER ?>" title="Twitter / X" target="_blank" rel="noopener"><span class="fab fa-twitter"></span></a></li><?php endif; ?>
                    <?php if (SOCIAL_INSTAGRAM): ?><li><a href="<?= SOCIAL_INSTAGRAM ?>" title="Instagram" target="_blank" rel="noopener"><span class="fab fa-instagram"></span></a></li><?php endif; ?>
                    <?php if (SOCIAL_LINKEDIN): ?><li><a href="<?= SOCIAL_LINKEDIN ?>" title="LinkedIn" target="_blank" rel="noopener"><span class="fab fa-linkedin-in"></span></a></li><?php endif; ?>
                    <?php if (SOCIAL_TIKTOK): ?><li><a href="<?= SOCIAL_TIKTOK ?>" title="TikTok" target="_blank" rel="noopener"><span class="fab fa-tiktok"></span></a></li><?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
