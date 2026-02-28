<?php
$current = basename($_SERVER['PHP_SELF']);
function navLink($href, $label, $current) {
    $isActive = ($current === $href);
    $cls = $isActive
        ? 'nav-link-item active text-sm tracking-wide uppercase font-semibold'
        : 'nav-link-item text-sm tracking-wide uppercase font-medium';
    return "<a href=\"$href\" class=\"$cls transition-colors duration-200\">$label</a>";
}
?>
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 backdrop-blur-md border-b transition-all duration-300">
    <div class="mx-auto px-[10%] h-16 flex items-center justify-between gap-4">

        <!-- Brand -->
        <a href="index.php" class="flex items-center gap-3 group shrink-0">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors"
                 style="background:var(--accent)">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
            <span class="brand-text font-bold text-base tracking-tight" style="color:var(--text-primary)">Genius Nglundo</span>
        </a>

        <!-- Desktop Nav + Toggle -->
        <div class="hidden md:flex items-center gap-6">
            <?= navLink('index.php',    'Profil',   $current) ?>
            <?= navLink('kegiatan.php', 'Kegiatan', $current) ?>
            <?= navLink('berita.php',   'Berita',   $current) ?>
            <?= navLink('struktur.php', 'Struktur', $current) ?>
            <?= navLink('arsip.php',    'Arsip',    $current) ?>

            <!-- THEME TOGGLE DESKTOP -->
            <button id="theme-toggle" aria-label="Ganti tema" title="Ganti tema gelap/terang">
                <div id="theme-toggle-knob">
                    <span id="toggle-icon">🌙</span>
                </div>
            </button>
        </div>

        <!-- Mobile: toggle + hamburger -->
        <div class="md:hidden flex items-center gap-3">
            <!-- THEME TOGGLE MOBILE -->
            <button id="theme-toggle-mobile" aria-label="Ganti tema"
                    class="w-9 h-9 rounded-xl flex items-center justify-center transition-colors text-lg"
                    style="background:var(--bg-input); border:1.5px solid var(--border)">
                <span id="toggle-icon-mobile">🌙</span>
            </button>

            <button id="mobile-btn" class="p-2 transition-colors" style="color:var(--text-secondary)">
                <svg id="icon-open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Nav Dropdown -->
    <div id="mobile-menu" class="hidden md:hidden border-t px-[10%] py-5 flex flex-col gap-4"
         style="border-top-color:var(--border); background:var(--bg-surface)">
        <?= navLink('index.php',    'Profil',   $current) ?>
        <?= navLink('kegiatan.php', 'Kegiatan', $current) ?>
        <?= navLink('berita.php',   'Berita',   $current) ?>
        <?= navLink('struktur.php', 'Struktur', $current) ?>
        <?= navLink('arsip.php',    'Arsip',    $current) ?>
    </div>
</nav>

<script>
(function() {
    // ── Inisialisasi icon sesuai tema tersimpan ──
    function syncIcons(theme) {
        var icon  = document.getElementById('toggle-icon');
        var iconM = document.getElementById('toggle-icon-mobile');
        var emoji = theme === 'dark' ? '🌙' : '☀️';
        if (icon)  icon.textContent  = emoji;
        if (iconM) iconM.textContent = emoji;
    }

    function applyTheme(theme) {
        document.documentElement.className = theme;
        localStorage.setItem('lpq-theme', theme);
        syncIcons(theme);
    }

    function toggleTheme() {
        var current = document.documentElement.className === 'dark' ? 'dark' : 'light';
        applyTheme(current === 'dark' ? 'light' : 'dark');
    }

    // Sync icons on load
    syncIcons(document.documentElement.className);

    // Desktop toggle
    var btn = document.getElementById('theme-toggle');
    if (btn) btn.addEventListener('click', toggleTheme);

    // Mobile toggle
    var btnM = document.getElementById('theme-toggle-mobile');
    if (btnM) btnM.addEventListener('click', toggleTheme);

    // Mobile hamburger
    var mobileBtn  = document.getElementById('mobile-btn');
    var mobileMenu = document.getElementById('mobile-menu');
    var iconOpen   = document.getElementById('icon-open');
    var iconClose  = document.getElementById('icon-close');

    if (mobileBtn) {
        mobileBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
            iconOpen.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        });
    }
})();
</script>