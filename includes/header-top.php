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

// Short announcement — abbreviated dates keep it on one line
$_htVOpen  = !empty($galaEvent['voting_opens_at'])  ? date('M j', strtotime($galaEvent['voting_opens_at']))  : null;
$_htVClose = !empty($galaEvent['voting_closes_at']) ? date('M j', strtotime($galaEvent['voting_closes_at'])) : null;
$_htGala   = !empty($galaEvent['start_date'])       ? date('M j, Y', strtotime($galaEvent['start_date']))    : null;

if ($_htVOpen) {
    $_htBar = 'Voting: ' . $_htVOpen . ($_htVClose ? '–' . $_htVClose : '');
    if ($_htGala) $_htBar .= ' · Gala: ' . $_htGala;
} else {
    $_htBar = 'Voting: Jul 3–28 · Gala: Aug 1, 2026';
}
?>
<div class="header-top">
    <div class="auto-container">
        <div class="inner-container">
            <div class="top-left">
                <ul class="contact-list-two">
                    <li><strong><?= htmlspecialchars($_htBar) ?></strong></li>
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
