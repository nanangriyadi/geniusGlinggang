<?php
$pageTitle = 'Kegiatan';
include 'includes/head.php';
?>

<?php include 'includes/navbar.php'; ?>

<div class="pt-24 pb-6 mx-auto px-[10%]">
    <div class="text-center mb-14">
        <p class="text-emerald-400 text-xs uppercase tracking-widest font-medium mb-3">Program Kami</p>
        <h1 class="font-display text-4xl lg:text-5xl text-white font-bold mb-4">Kegiatan Genius Nglundo</h1>
        <p class="text-stone-400 max-w-xl mx-auto">Berbagai kegiatan yang dilaksanakan oleh Lembaga Pendidikan Genius Nglundo untuk para santri dan masyarakat</p>
    </div>
</div>

<?php
$kegiatan = [
    [
        'num'   => '01',
        'title' => 'Pembelajaran Al-Quran',
        'desc'  => 'Pembelajaran Genius Nglundo dilakukan secara terpadu, dan menggunakan metode Al-Insyirah. Pembelajaran dilaksanakan setiap hari Senin – Jumat pukul 15.30 – 17.00 WIB.',
        'img'   => 'images/project/keg1.png',
        'link'  => 'https://drive.google.com/drive/folders/1miz1PwkZ5A8x9FcCseNPJT5UgSAvWmu3?usp=sharing',
        'icon'  => '📖',
    ],
    [
        'num'   => '02',
        'title' => 'Wisuda Santri',
        'desc'  => 'Merupakan Acara pelepasan Santri yang sudah menyelesaikan seluruh jenjang belajar di Genius Nglundo. Acara ini dilaksanakan di gedung utama dengan penuh kebanggaan.',
        'img'   => 'images/project/keg2.jpeg',
        'link'  => 'https://drive.google.com/drive/folders/1S4AVspvThiH2OrLnvG6eJxy6rfYxZ43o?usp=sharing',
        'icon'  => '🎓',
    ],
    [
        'num'   => '03',
        'title' => 'Gebyar dan Perlombaan',
        'desc'  => 'Genius Nglundo senantiasa aktif dalam mengikuti kegiatan yang dilaksanakan baik di tingkat LPQ Desa maupun tingkat yang lebih luas, untuk mengembangkan bakat santri.',
        'img'   => 'images/project/keg3.jpeg',
        'link'  => 'https://drive.google.com/drive/folders/1CTgbxQXCATmGyKmnuMVMFVEQ4ztQY2iU?usp=sharing',
        'icon'  => '🏆',
    ],
    [
        'num'   => '04',
        'title' => 'KKM-DR UIN Malang 2021–2022',
        'desc'  => 'Merupakan rangkaian acara atas kerjasama LP2M, Genius Nglundo, dan Pemerintah Desa Kendaga dengan tujuan memberdayakan Mahasiswa untuk terjun di masyarakat.',
        'img'   => 'images/project/2.jpeg',
        'link'  => 'https://drive.google.com/drive/folders/1oXcOP5QswYVOkCrXCF487Z1VGx-UyYFX?usp=sharing',
        'icon'  => '🤝',
    ],
];
?>

<section class="mx-auto px-[10%] pb-20 space-y-16">
    <?php foreach ($kegiatan as $i => $k): ?>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center <?= ($i % 2 === 1) ? 'lg:grid-flow-dense' : '' ?>">
        <!-- Text -->
        <div class="<?= ($i % 2 === 1) ? 'lg:col-start-2' : '' ?>">
            <div class="flex items-center gap-3 mb-4">
                <span class="text-3xl"><?= $k['icon'] ?></span>
                <span class="font-mono text-emerald-500 font-bold text-lg"><?= $k['num'] ?></span>
            </div>
            <h2 class="font-display text-3xl text-white font-bold mb-4"><?= $k['title'] ?></h2>
            <p class="text-stone-400 leading-relaxed mb-6"><?= $k['desc'] ?></p>
            <a href="<?= $k['link'] ?>" target="_blank"
               class="inline-flex items-center gap-2 bg-stone-800 hover:bg-stone-700 border border-stone-700 hover:border-emerald-500 text-stone-200 hover:text-emerald-400 px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Lihat Dokumentasi
            </a>
        </div>
        <!-- Image -->
        <div class="<?= ($i % 2 === 1) ? 'lg:col-start-1' : '' ?>">
            <div class="rounded-2xl overflow-hidden bg-stone-900 border border-stone-800 aspect-video">
                <img src="<?= $k['img'] ?>" alt="<?= htmlspecialchars($k['title']) ?>" 
                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                     onerror="this.parentElement.classList.add('flex','items-center','justify-center'); this.style.display='none'; this.parentElement.innerHTML='<div class=\'text-center\'><div class=\'text-5xl mb-3\'><?= $k['icon'] ?></div><p class=\'text-stone-500 text-sm\'><?= htmlspecialchars($k['title']) ?></p></div>'">
            </div>
        </div>
    </div>
    <?php if ($i < count($kegiatan)-1): ?>
    <div class="border-t border-stone-800/60"></div>
    <?php endif; ?>
    <?php endforeach; ?>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
