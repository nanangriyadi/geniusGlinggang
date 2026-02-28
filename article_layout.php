<?php
// Usage: set $article array before including this file
// $article = ['title'=>'...', 'date'=>'...', 'img'=>'...', 'content'=>'...', 'tag'=>'...']
?>

<div class="pt-24 mx-auto px-[10%] pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Article -->
        <div class="lg:col-span-2">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-sm text-stone-500 mb-8">
                <a href="berita.php" class="hover:text-emerald-400 transition-colors">Berita</a>
                <span>/</span>
                <span class="text-stone-300"><?= htmlspecialchars($article['title']) ?></span>
            </nav>

            <span class="inline-block bg-emerald-500/15 text-emerald-400 text-xs font-medium px-3 py-1 rounded-full mb-4"><?= $article['tag'] ?></span>
            <h1 class="font-display text-3xl lg:text-4xl text-white font-bold mb-6 leading-tight"><?= htmlspecialchars($article['title']) ?></h1>

            <div class="flex items-center gap-4 mb-8 pb-8 border-b border-stone-800">
                <img src="https://www.gravatar.com/avatar/e56154546cf4be74e393c62d1ae9f9d4?s=50&d=mm" class="w-10 h-10 rounded-full" alt="Admin">
                <div>
                    <p class="text-stone-200 text-sm font-medium">Admin</p>
                    <p class="text-stone-500 text-xs"><?= $article['date'] ?></p>
                </div>
            </div>

            <!-- Featured Image -->
            <div class="rounded-2xl overflow-hidden mb-8 bg-stone-900">
                <img src="<?= $article['img'] ?>" alt="<?= htmlspecialchars($article['title']) ?>" 
                     class="w-full object-cover max-h-80"
                     onerror="this.parentElement.classList.add('h-48','flex','items-center','justify-center'); this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-stone-600\'>📷 Gambar tidak tersedia</span>'">
            </div>

            <!-- Content -->
            <div class="prose-custom text-stone-300 leading-relaxed space-y-5">
                <?= $article['content'] ?>
            </div>

            <!-- Back -->
            <div class="mt-12 pt-8 border-t border-stone-800">
                <a href="berita.php" class="inline-flex items-center gap-2 text-emerald-400 hover:text-emerald-300 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Kembali ke Berita
                </a>
            </div>
        </div>

        <!-- Sidebar -->
        <aside class="space-y-8">
            <div class="bg-stone-900 border border-stone-800 rounded-2xl p-6 sticky top-24">
                <h5 class="text-white font-semibold mb-4 text-sm uppercase tracking-widest">Jangkauan</h5>
                <div class="flex flex-col gap-3 mb-6">
                    <a href="https://www.youtube.com/channel/UCxi9vCfYqzOF3aqLFZrmYbw" target="_blank"
                       class="flex items-center gap-3 bg-red-600 hover:bg-red-500 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 00-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 00.5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 002.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 002.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.7 15.5V8.5l6.3 3.5-6.3 3.5z"/></svg>
                        YouTube
                    </a>
                    <a href="mailto:kdg.lpq.attaqwa@gmail.com"
                       class="flex items-center gap-3 bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Email
                    </a>
                </div>
                <h5 class="text-white font-semibold mb-3 text-sm uppercase tracking-widest">Tautan Islami</h5>
                <ul class="space-y-2">
                    <?php
                    $links = [
                        ['https://litequran.net/', '📖', 'Al-Quran Online'],
                        ['https://www.hadits.id/', '📚', 'Search Hadist'],
                        ['https://kisahmuslim.com/', '📜', 'Kisah Islam'],
                        ['https://www.kemenag.go.id/', '🏛️', 'Kemenag RI'],
                    ];
                    foreach ($links as [$url, $icon, $label]): ?>
                    <li><a href="<?= $url ?>" target="_blank" class="flex items-center gap-2 text-stone-400 hover:text-emerald-400 text-sm transition-colors"><span><?= $icon ?></span><?= $label ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</div>
