<?php
// How-to-vote modal — shown once per browser session
?>
<div id="howToVoteModal" style="display:none;position:fixed;inset:0;z-index:99999;align-items:center;justify-content:center;padding:16px;">
    <div style="position:absolute;inset:0;background:rgba(0,0,0,.65);backdrop-filter:blur(3px);" onclick="closeVoteModal()"></div>
    <div style="position:relative;background:#fff;border-radius:20px;max-width:480px;width:100%;padding:36px 32px 28px;box-shadow:0 24px 80px rgba(0,0,0,.3);animation:vModalIn .35s cubic-bezier(.175,.885,.32,1.275) both;">
        <button onclick="closeVoteModal()" style="position:absolute;top:14px;right:16px;background:none;border:none;font-size:1.3rem;color:#aaa;cursor:pointer;line-height:1;">&times;</button>

        <!-- Header -->
        <div style="text-align:center;margin-bottom:28px;">
            <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,var(--dfa-primary),var(--dfa-gold));display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                <?php if (isset($_nowPhase) && $_nowPhase === 'voting'): ?>
                <i class="fas fa-vote-yea" style="font-size:1.5rem;color:#fff;"></i>
                <?php else: ?>
                <i class="fas fa-pen-nib" style="font-size:1.5rem;color:#fff;"></i>
                <?php endif; ?>
            </div>
            <?php if (isset($_nowPhase) && $_nowPhase === 'voting'): ?>
            <h3 style="font-size:1.25rem;font-weight:900;color:var(--dfa-primary);margin:0 0 6px;">How to Vote</h3>
            <p style="font-size:.85rem;color:#888;margin:0;">3 simple steps to support your nominee</p>
            <?php elseif (isset($_nowPhase) && $_nowPhase === 'post_voting'): ?>
            <h3 style="font-size:1.25rem;font-weight:900;color:var(--dfa-primary);margin:0 0 6px;">Get Your Gala Tickets</h3>
            <p style="font-size:.85rem;color:#888;margin:0;">Secure your seat at the IKWA Gala Night</p>
            <?php else: ?>
            <h3 style="font-size:1.25rem;font-weight:900;color:var(--dfa-primary);margin:0 0 6px;">Nominate a Woman</h3>
            <p style="font-size:.85rem;color:#888;margin:0;">Help us recognise Kenya's outstanding women in business</p>
            <?php endif; ?>
        </div>

        <!-- Steps -->
        <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:28px;">
            <?php if (isset($_nowPhase) && $_nowPhase === 'voting'): ?>
            <div style="display:flex;align-items:flex-start;gap:14px;">
                <div style="width:36px;height:36px;min-width:36px;border-radius:50%;background:linear-gradient(135deg,var(--dfa-primary),var(--dfa-gold));display:flex;align-items:center;justify-content:center;font-weight:900;color:#fff;font-size:.95rem;">1</div>
                <div>
                    <div style="font-weight:800;color:var(--dfa-primary);font-size:.95rem;margin-bottom:2px;">Choose a Category</div>
                    <div style="font-size:.82rem;color:#888;line-height:1.5;">Browse the nominee categories from the sidebar or the filter dropdown.</div>
                </div>
            </div>
            <div style="display:flex;align-items:flex-start;gap:14px;">
                <div style="width:36px;height:36px;min-width:36px;border-radius:50%;background:linear-gradient(135deg,var(--dfa-primary),var(--dfa-gold));display:flex;align-items:center;justify-content:center;font-weight:900;color:#fff;font-size:.95rem;">2</div>
                <div>
                    <div style="font-weight:800;color:var(--dfa-primary);font-size:.95rem;margin-bottom:2px;">Find Your Nominee</div>
                    <div style="font-size:.82rem;color:#888;line-height:1.5;">Use the search bar to quickly find a nominee by name across all categories.</div>
                </div>
            </div>
            <div style="display:flex;align-items:flex-start;gap:14px;">
                <div style="width:36px;height:36px;min-width:36px;border-radius:50%;background:linear-gradient(135deg,var(--dfa-primary),var(--dfa-gold));display:flex;align-items:center;justify-content:center;font-weight:900;color:#fff;font-size:.95rem;">3</div>
                <div>
                    <div style="font-weight:800;color:var(--dfa-primary);font-size:.95rem;margin-bottom:2px;">Click Vote Now</div>
                    <div style="font-size:.82rem;color:#888;line-height:1.5;">Select a vote package, fill in your details, and complete payment to cast your votes.</div>
                </div>
            </div>
            <?php else: ?>
            <div style="display:flex;align-items:flex-start;gap:14px;">
                <div style="width:36px;height:36px;min-width:36px;border-radius:50%;background:linear-gradient(135deg,var(--dfa-primary),var(--dfa-gold));display:flex;align-items:center;justify-content:center;font-weight:900;color:#fff;font-size:.95rem;">1</div>
                <div>
                    <div style="font-weight:800;color:var(--dfa-primary);font-size:.95rem;margin-bottom:2px;">Browse Categories</div>
                    <div style="font-size:.82rem;color:#888;line-height:1.5;">Explore 28 award categories across business leadership, tech, creative and more.</div>
                </div>
            </div>
            <div style="display:flex;align-items:flex-start;gap:14px;">
                <div style="width:36px;height:36px;min-width:36px;border-radius:50%;background:linear-gradient(135deg,var(--dfa-primary),var(--dfa-gold));display:flex;align-items:center;justify-content:center;font-weight:900;color:#fff;font-size:.95rem;">2</div>
                <div>
                    <div style="font-weight:800;color:var(--dfa-primary);font-size:.95rem;margin-bottom:2px;">Nominate Someone</div>
                    <div style="font-size:.82rem;color:#888;line-height:1.5;">Submit a nomination for a woman under 40 who deserves recognition in her field.</div>
                </div>
            </div>
            <div style="display:flex;align-items:flex-start;gap:14px;">
                <div style="width:36px;height:36px;min-width:36px;border-radius:50%;background:linear-gradient(135deg,var(--dfa-primary),var(--dfa-gold));display:flex;align-items:center;justify-content:center;font-weight:900;color:#fff;font-size:.95rem;">3</div>
                <div>
                    <div style="font-weight:800;color:var(--dfa-primary);font-size:.95rem;margin-bottom:2px;">Voting Opens July 3</div>
                    <div style="font-size:.82rem;color:#888;line-height:1.5;">Public voting runs July 3–28, 2026. Vote bundles start from KES 10.</div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- CTAs -->
        <?php if (isset($_nowPhase) && $_nowPhase === 'voting'): ?>
        <a href="<?= SITE_URL ?>/nominees" onclick="closeVoteModal();"
           style="display:block;text-align:center;background:linear-gradient(135deg,var(--dfa-primary),var(--dfa-gold));color:#fff;font-weight:800;font-size:.95rem;padding:14px;border-radius:10px;text-decoration:none;transition:opacity .2s;margin-bottom:10px;">
            <i class="fas fa-vote-yea" style="margin-right:8px;"></i>Vote Now &rarr;
        </a>
        <a href="<?= SITE_URL ?>/tickets" onclick="closeVoteModal();"
           style="display:block;text-align:center;background:#fff;color:var(--dfa-primary);border:2px solid var(--dfa-primary);font-weight:800;font-size:.95rem;padding:12px;border-radius:10px;text-decoration:none;transition:opacity .2s;">
            <i class="fas fa-ticket-alt" style="margin-right:8px;"></i>Buy Tickets Now
        </a>
        <?php elseif (isset($_nowPhase) && $_nowPhase === 'post_voting'): ?>
        <a href="<?= SITE_URL ?>/tickets" onclick="closeVoteModal();"
           style="display:block;text-align:center;background:linear-gradient(135deg,var(--dfa-primary),var(--dfa-gold));color:#fff;font-weight:800;font-size:.95rem;padding:14px;border-radius:10px;text-decoration:none;transition:opacity .2s;margin-bottom:10px;">
            <i class="fas fa-ticket-alt" style="margin-right:8px;"></i>Get Gala Tickets &rarr;
        </a>
        <?php else: ?>
        <a href="<?= SITE_URL ?>/nominate" onclick="closeVoteModal();"
           style="display:block;text-align:center;background:linear-gradient(135deg,var(--dfa-primary),var(--dfa-gold));color:#fff;font-weight:800;font-size:.95rem;padding:14px;border-radius:10px;text-decoration:none;transition:opacity .2s;margin-bottom:10px;">
            <i class="fas fa-pen-nib" style="margin-right:8px;"></i>Nominate Now &rarr;
        </a>
        <?php if (isset($_ticketsAvailable) && $_ticketsAvailable): ?>
        <a href="<?= SITE_URL ?>/tickets" onclick="closeVoteModal();"
           style="display:block;text-align:center;background:#fff;color:var(--dfa-primary);border:2px solid var(--dfa-primary);font-weight:800;font-size:.95rem;padding:12px;border-radius:10px;text-decoration:none;transition:opacity .2s;">
            <i class="fas fa-ticket-alt" style="margin-right:8px;"></i>Get Gala Tickets
        </a>
        <?php endif; ?>
        <?php endif; ?>
        <p style="text-align:center;font-size:.75rem;color:#bbb;margin:12px 0 0;cursor:pointer;" onclick="closeVoteModal();">Dismiss</p>
    </div>
</div>

<style>
@keyframes vModalIn { from{transform:scale(.85);opacity:0} to{transform:scale(1);opacity:1} }
</style>
<script>
document.getElementById('howToVoteModal').style.display = 'flex';
function closeVoteModal() {
    document.getElementById('howToVoteModal').style.display = 'none';
}
</script>
