<?php
$pageTitle = 'Berita';
include 'includes/head.php';
?>

<?php include 'includes/navbar.php'; ?>

<div class="pt-24 pb-6 mx-auto px-[10%]">
    <div class="text-center mb-14">
        <p class="text-emerald-400 text-xs uppercase tracking-widest font-medium mb-3">Buletin</p>
        <h1 class="font-display text-4xl lg:text-5xl text-white font-bold mb-4">Berita Genius Nglundo</h1>
        <p class="text-stone-400 max-w-xl mx-auto">Buletin kegiatan dan informasi terkini dari Lembaga Pendidikan Genius Nglundo</p>
    </div>
</div>

<div class="mx-auto px-[10%]">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Posts -->
        <div class="lg:col-span-2 space-y-8">
            <h2 class="font-display text-xl text-white font-semibold border-b border-stone-800 pb-4">Buletin Kegiatan</h2>
            
            <?php
            $articles = [
                [
                    'href' => 'art_1.php',
                    'img'  => 'images/news/news2.jpeg',
                    'title'=> 'Pembelajaran "New Normal"',
                    'excerpt' => 'Pemberlakuan jam normal Genius Nglundo mulai dilakukan setelah adanya pencabutan peraturan PPKM Jawa-Bali. Para santri kembali belajar membaca Al-Quran dengan mematuhi protokol kesehatan.',
                    'date' => '13 Januari 2022',
                    'tag'  => 'Kegiatan',
                ],
                [
                    'href' => 'art_2.php',
                    'img'  => 'images/news/news1.jpeg',
                    'title'=> 'KKM-DR 2021/2022',
                    'excerpt' => 'Program Kerjasama antara LP2M UIN Malang, Genius Nglundo, dan Pemerintahan Desa Kendaga untuk melaksanakan pengabdian masyarakat bertema Moderasi Beragama.',
                    'date' => '13 Januari 2022',
                    'tag'  => 'Kerjasama',
                ],
            ];
            foreach ($articles as $a): ?>
            <article class="bg-stone-900 border border-stone-800 rounded-2xl overflow-hidden card-hover group">
                <div class="md:flex">
                    <div class="md:w-56 shrink-0 overflow-hidden">
                        <img src="<?= $a['img'] ?>" alt="<?= htmlspecialchars($a['title']) ?>" 
                             class="w-full h-48 md:h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             onerror="this.parentElement.classList.add('bg-stone-800','flex','items-center','justify-center','h-48'); this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-stone-600\'>📸</span>'">
                    </div>
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            <span class="inline-block bg-emerald-500/15 text-emerald-400 text-xs font-medium px-3 py-1 rounded-full mb-3"><?= $a['tag'] ?></span>
                            <h3 class="font-display text-xl text-white font-semibold mb-3 group-hover:text-emerald-400 transition-colors">
                                <a href="<?= $a['href'] ?>"><?= htmlspecialchars($a['title']) ?></a>
                            </h3>
                            <p class="text-stone-400 text-sm leading-relaxed"><?= htmlspecialchars($a['excerpt']) ?></p>
                        </div>
                        <div class="flex items-center justify-between mt-5">
                            <div class="flex items-center gap-2">
                                <img src="https://www.gravatar.com/avatar/e56154546cf4be74e393c62d1ae9f9d4?s=40&d=mm" 
                                     class="w-7 h-7 rounded-full" alt="Admin">
                                <div>
                                    <p class="text-stone-300 text-xs font-medium">Admin</p>
                                    <p class="text-stone-500 text-xs"><?= $a['date'] ?></p>
                                </div>
                            </div>
                            <a href="<?= $a['href'] ?>" class="text-emerald-400 hover:text-emerald-300 text-sm font-medium inline-flex items-center gap-1 transition-colors">
                                Baca
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>

            <div class="text-center text-stone-500 text-sm pt-2">Halaman 1 dari 1</div>
        </div>

        <!-- Sidebar -->
        <aside class="space-y-8">
            <div class="bg-stone-900 border border-stone-800 rounded-2xl p-6">
                <h5 class="text-white font-semibold mb-4 text-sm uppercase tracking-widest">Jangkauan</h5>
                <div class="flex flex-col gap-3">
                    <a href="https://www.youtube.com/channel/UCxi9vCfYqzOF3aqLFZrmYbw" target="_blank"
                       class="flex items-center gap-3 bg-red-600 hover:bg-red-500 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 00-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 00.5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 002.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 002.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.7 15.5V8.5l6.3 3.5-6.3 3.5z"/></svg>
                        YouTube Channel
                    </a>
                    <a href="mailto:kdg.lpq.attaqwa@gmail.com"
                       class="flex items-center gap-3 bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Kirim Email
                    </a>
                </div>
            </div>

            <div class="bg-stone-900 border border-stone-800 rounded-2xl p-6">
                <h5 class="text-white font-semibold mb-4 text-sm uppercase tracking-widest">Tautan Islami</h5>
                <ul class="space-y-3">
                    <?php
                    $links = [
                        ['https://litequran.net/', '📖', 'Al-Quran Online'],
                        ['https://www.hadits.id/', '📚', 'Search Hadist'],
                        ['https://kisahmuslim.com/', '📜', 'Kisah Islam'],
                        ['https://www.islamicfinder.org/islamic-calendar/2022/', '📅', 'Kalender Hijaiyah'],
                        ['https://www.kemenag.go.id/', '🏛️', 'Kementrian Agama'],
                    ];
                    foreach ($links as [$url, $icon, $label]): ?>
                    <li>
                        <a href="<?= $url ?>" target="_blank" 
                           class="flex items-center gap-2 text-stone-400 hover:text-emerald-400 text-sm transition-colors">
                            <span><?= $icon ?></span>
                            <?= $label ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
