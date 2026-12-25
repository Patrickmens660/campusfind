<?php
// Shared CampusFind sidebar. Set $cf_base (relative path to campusfind root) before including if needed.
if (!isset($cf_base)) {
    $cf_base = '';
}
$cf_current = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
function cf_active(string $needle, string $current): string {
    return strpos($current, $needle) !== false ? ' active' : '';
}
?>
<style>
    .cf-sidebar-toggle {
        position: fixed;
        top: 14px;
        left: 14px;
        z-index: 1100;
        border: 0;
        border-radius: 10px;
        padding: 10px 12px;
        background: linear-gradient(135deg, #0d6efd, #6f42c1);
        color: #fff;
        box-shadow: 0 8px 20px rgba(13,110,253,.25);
        font: 600 14px/1.2 system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
        cursor: pointer;
    }
    .cf-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 270px;
        background: #ffffff;
        border-right: 1px solid #e6eaf2;
        box-shadow: 8px 0 24px rgba(15,23,42,.08);
        transform: translateX(-105%);
        transition: transform .2s ease;
        z-index: 1090;
        padding: 72px 16px 20px;
        overflow-y: auto;
        font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
    }
    .cf-sidebar.open { transform: translateX(0); }
    .cf-sidebar-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15,23,42,.35);
        opacity: 0;
        pointer-events: none;
        transition: opacity .2s ease;
        z-index: 1080;
    }
    .cf-sidebar-overlay.open { opacity: 1; pointer-events: auto; }
    .cf-sidebar h3 {
        margin: 0 0 10px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: #6c757d;
    }
    .cf-sidebar .cf-nav { display: flex; flex-direction: column; gap: 6px; margin-bottom: 18px; }
    .cf-sidebar .cf-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        color: #1f2a37;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
    }
    .cf-sidebar .cf-link:hover { background: rgba(13,110,253,.08); color: #0d6efd; }
    .cf-sidebar .cf-link.active { background: linear-gradient(135deg, #0d6efd, #5c7cfa); color: #fff; }
    .cf-sidebar .cf-brand {
        position: absolute;
        top: 18px;
        left: 16px;
        right: 16px;
        font-size: 20px;
        font-weight: 800;
        color: #0d6efd;
    }
    .cf-sidebar .cf-brand span { color: #6f42c1; }
    @media (min-width: 992px) {
        body.cf-has-sidebar { padding-left: 270px; }
        .cf-sidebar { transform: translateX(0); }
        .cf-sidebar-toggle { display: none; }
        .cf-sidebar-overlay { display: none; }
    }
    [data-bs-theme="dark"] .cf-sidebar,
    body.cf-dark .cf-sidebar { background: #18212f; border-right-color: #2b3545; }
    [data-bs-theme="dark"] .cf-sidebar .cf-link,
    body.cf-dark .cf-sidebar .cf-link { color: #e9ecef; }
    [data-bs-theme="dark"] .cf-sidebar h3,
    body.cf-dark .cf-sidebar h3 { color: #aab4c2; }
</style>
<button class="cf-sidebar-toggle" type="button" id="cfSidebarToggle" aria-controls="cfSidebar" aria-expanded="false">Menu</button>
<div class="cf-sidebar-overlay" id="cfSidebarOverlay"></div>
<aside class="cf-sidebar" id="cfSidebar" aria-label="CampusFind sidebar">
    <div class="cf-brand">Campus<span>Find</span></div>
    <h3>Lost &amp; Found</h3>
    <nav class="cf-nav">
        <a class="cf-link<?php echo cf_active('/Patrickmensah/LostItems/', $cf_current); ?>" href="<?php echo htmlspecialchars($cf_base); ?>Patrickmensah/LostItems/index.php">Lost Items</a>
        <a class="cf-link<?php echo cf_active('/Patrickmensah/LostItems/report.php', $cf_current); ?>" href="<?php echo htmlspecialchars($cf_base); ?>Patrickmensah/LostItems/report.php">Report Lost Item</a>
        <a class="cf-link<?php echo cf_active('found-items.php', $cf_current); ?>" href="<?php echo htmlspecialchars($cf_base); ?>ANDY%20KOFI%20ESHUN%20BC-ITS-24-186/found-items.php">Found Items</a>
        <a class="cf-link<?php echo cf_active('/member-5-claims/claims.php', $cf_current); ?>" href="<?php echo htmlspecialchars($cf_base); ?>member-5-claims/claims.php">Claims</a>
        <a class="cf-link<?php echo cf_active('manage-claims.php', $cf_current); ?>" href="<?php echo htmlspecialchars($cf_base); ?>member-5-claims/manage-claims.php">Manage Claims</a>
    </nav>
    <h3>Navigation</h3>
    <nav class="cf-nav">
        <a class="cf-link<?php echo cf_active('ANDY KOFI ESHUN', $cf_current) && strpos($cf_current,'found-items') === false ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($cf_base); ?>ANDY%20KOFI%20ESHUN%20BC-ITS-24-186/index.php">Home</a>
    </nav>
</aside>
<script>
(function(){
    document.body.classList.add('cf-has-sidebar');
    var btn = document.getElementById('cfSidebarToggle');
    var sidebar = document.getElementById('cfSidebar');
    var overlay = document.getElementById('cfSidebarOverlay');
    if(!btn || !sidebar || !overlay) return;
    function open(){ sidebar.classList.add('open'); overlay.classList.add('open'); btn.setAttribute('aria-expanded','true'); }
    function close(){ sidebar.classList.remove('open'); overlay.classList.remove('open'); btn.setAttribute('aria-expanded','false'); }
    btn.addEventListener('click', function(){ sidebar.classList.contains('open') ? close() : open(); });
    overlay.addEventListener('click', close);
})();
</script>
