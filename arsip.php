<?php
$pageTitle = 'Arsip';
include 'includes/head.php';
?>

<?php include 'includes/navbar.php'; ?>

<div class="pt-24 pb-6 mx-auto px-[10%]">
    <div class="text-center mb-14">
        <p class="text-emerald-400 text-xs uppercase tracking-widest font-medium mb-3">Dokumen</p>
        <h1 class="font-display text-4xl lg:text-5xl text-white font-bold mb-4">Arsip Genius Nglundo</h1>
        <p class="text-stone-400 max-w-xl mx-auto">Berkas dan arsip publik Lembaga Pendidikan Genius</p>
    </div>
</div>

<?php
$arsip = [
    [
        'id'      => 'pesantren',
        'icon'    => '📸',
        'title'   => 'Dokumentasi Pesantren Kilat',
        'desc'    => 'Kumpulan dokumentasi kegiatan pesantren kilat yang diselenggarakan oleh Genius Nglundo.',
        'status'  => 'maintenance',
        'color'   => 'amber',
    ],
    [
        'id'      => 'legalitas',
        'icon'    => '⚖️',
        'title'   => 'Legalitas dan Kepastian Hukum',
        'desc'    => 'Dokumen legal dan surat keputusan resmi dari Kementerian Agama untuk Genius Nglundo.',
        'status'  => 'maintenance',
        'color'   => 'blue',
    ],
    [
        'id'      => 'santri',
        'icon'    => '📋',
        'title'   => 'Arsip Data Santri/Santriwati',
        'desc'    => 'Data dan arsip para santri dan santriwati yang terdaftar di Genius Nglundo.',
        'status'  => 'maintenance',
        'color'   => 'purple',
    ],
];
?>

<section class="mx-auto px-[10%] pb-20 max-w-3xl mx-auto">
    <div class="space-y-4" id="accordion">
        <?php foreach ($arsip as $i => $item): ?>
        <div class="bg-stone-900 border border-stone-800 rounded-2xl overflow-hidden">
            <button 
                onclick="toggleAccordion('<?= $item['id'] ?>')"
                class="w-full flex items-center justify-between px-6 py-5 text-left hover:bg-stone-800/50 transition-colors"
            >
                <div class="flex items-center gap-4">
                    <span class="text-2xl"><?= $item['icon'] ?></span>
                    <span class="text-white font-semibold"><?= $item['title'] ?></span>
                </div>
                <svg id="chevron-<?= $item['id'] ?>" class="w-5 h-5 text-stone-400 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div id="panel-<?= $item['id'] ?>" class="hidden px-6 pb-6">
                <p class="text-stone-400 text-sm leading-relaxed mb-4"><?= $item['desc'] ?></p>
                <?php if ($item['status'] === 'maintenance'): ?>
                <div class="flex items-center gap-3 bg-amber-500/10 border border-amber-500/20 text-amber-400 px-4 py-3 rounded-xl text-sm">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Sedang dalam Maintenance — Akan segera hadir
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Info box -->
    <div class="mt-10 bg-stone-900 border border-stone-800 rounded-2xl p-6">
        <div class="flex gap-4">
            <div class="text-2xl">📬</div>
            <div>
                <h4 class="text-white font-semibold mb-1">Butuh dokumen tertentu?</h4>
                <p class="text-stone-400 text-sm leading-relaxed mb-3">Jika Anda membutuhkan arsip atau dokumen resmi yang tidak tersedia di sini, silakan hubungi kami melalui email.</p>
                <a href="mailto:kdg.lpq.attaqwa@gmail.com" class="inline-flex items-center gap-2 text-emerald-400 hover:text-emerald-300 text-sm font-medium transition-colors">
                    kdg.lpq.attaqwa@gmail.com
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function toggleAccordion(id) {
    const panel = document.getElementById('panel-' + id);
    const chevron = document.getElementById('chevron-' + id);
    panel.classList.toggle('hidden');
    chevron.classList.toggle('rotate-180');
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
