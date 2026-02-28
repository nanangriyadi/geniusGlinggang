<?php
$pageTitle = 'Profil';
include 'includes/head.php';
?>

<?php include 'includes/navbar.php'; ?>

<!-- HERO -->
<section class="min-h-screen flex items-center pt-16 relative overflow-hidden">
    <!-- Background decoration -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-20 right-[10%] w-96 h-96 rounded-full bg-emerald-500/5 blur-3xl"></div>
        <div class="absolute bottom-20 left-[5%] w-64 h-64 rounded-full bg-emerald-400/5 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] rounded-full border border-stone-800/30"></div>
    </div>

    <div class="mx-auto px-[10%] w-full py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-emerald-400 text-sm font-medium tracking-widest uppercase mb-4 animate-fade-in-up">
                    ٱلسَّلَامُ عَلَيْكُمْ وَرَحْمَةُ ٱللَّٰهِ وَبَرَكَاتُهُ
                </p>
                <h1 class="font-display text-5xl lg:text-6xl font-bold leading-tight mb-3 animate-fade-in-up">
                    Lembaga Pendidikan
                </h1>
                <h1 class="font-display text-5xl lg:text-6xl font-bold leading-tight mb-6 animate-fade-in-up-delay">
                    <span class="shimmer-text">Genius Nglundo</span>
                </h1>
                <p class="text-stone-400 text-lg leading-relaxed mb-10 max-w-lg animate-fade-in-up-delay-2">
                    Lembaga yang berdiri secara resmi dibawah naungan Kementrian Agama, 
                    dengan fokus mencetak para santri yang <span class="text-emerald-400 font-medium">berakhlakul karimah</span>.
                </p>
                <div class="flex flex-wrap gap-4 animate-fade-in-up-delay-2">
                    <a href="https://drive.google.com/file/d/1jvQ6YcfL3m0Ns8FOrNpx11lUtDINOKQV/view?usp=sharing" 
                       target="_blank"
                       class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 hover:shadow-lg hover:shadow-emerald-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Surat Keputusan
                    </a>
                    <a href="kegiatan.php" 
                       class="inline-flex items-center gap-2 border border-stone-700 hover:border-emerald-500 text-stone-300 hover:text-emerald-400 px-6 py-3 rounded-xl font-medium transition-all duration-200">
                        Lihat Kegiatan
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="relative w-80 h-80">
                    <div class="absolute inset-0 rounded-3xl bg-gradient-to-br from-emerald-500/20 to-transparent border border-emerald-500/20"></div>
                    <div class="absolute inset-4 rounded-2xl bg-stone-900 flex items-center justify-center">
                        <div class="text-center p-8">
                            <div class="text-6xl mb-4">🕌</div>
                            <p class="arabic-text text-3xl text-emerald-400 font-bold mb-2">تقوى‎</p>
                            <p class="text-stone-400 text-sm">At-Taqwa</p>
                        </div>
                    </div>
                    <div class="absolute -top-3 -right-3 w-6 h-6 rounded-full bg-emerald-500"></div>
                    <div class="absolute -bottom-3 -left-3 w-4 h-4 rounded-full bg-emerald-400/50"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="mx-auto px-[10%] py-10">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php
        $stats = [
            // ['icon'=>'📖', 'value'=>'4', 'label'=>'Kegiatan Utama'],
            ['icon'=>'🎓', 'value'=>'Aktif', 'label'=>'Status Lembaga'],
            ['icon'=>'🏛️', 'value'=>'yatim Mandiri', 'label'=>'Naungan'],
            ['icon'=>'📍', 'value'=>'Nglundo', 'label'=>'Lokasi'],
        ];
        foreach ($stats as $s): ?>
        <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5 text-center card-hover">
            <div class="text-3xl mb-2"><?= $s['icon'] ?></div>
            <div class="text-white font-bold text-xl font-display"><?= $s['value'] ?></div>
            <div class="text-stone-500 text-xs mt-1 uppercase tracking-wide"><?= $s['label'] ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- DOKUMENTASI -->
<section class="mx-auto px-[10%] py-16">
    <div class="text-center mb-12">
        <p class="text-emerald-400 text-xs uppercase tracking-widest font-medium mb-2">Galeri</p>
        <h2 class="font-display text-3xl lg:text-4xl text-white font-bold">Dokumentasi Acara</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <?php for ($i = 1; $i <= 5; $i++): 
            $imgs = [1,2,4,5,3];
            $n = $imgs[$i-1];
        ?>
        <div class="card-hover rounded-2xl overflow-hidden aspect-square bg-stone-900 border border-stone-800">
            <img src="images/project/<?= $n ?>.jpeg" 
                 alt="Dokumentasi <?= $i ?>" 
                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                 onerror="this.parentElement.classList.add('flex','items-center','justify-center'); this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-stone-600 text-sm\'>Foto <?= $i ?></span>'">
        </div>
        <?php endfor; ?>
    </div>
</section>

<!-- VISI MISI -->
<section class="mx-auto px-[10%] py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Visi -->
        <div class="bg-gradient-to-br from-emerald-900/30 to-stone-900 border border-emerald-800/30 rounded-3xl p-10">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center text-xl">🌟</div>
                <h2 class="font-display text-2xl text-white font-bold">Visi</h2>
            </div>
            <blockquote class="text-stone-300 text-lg leading-relaxed italic font-display">
                "Terbentuknya Generasi Muslim yang dapat membaca Al-Quran, Berakhlakul Qurani dan berpengetahuan Luas"
            </blockquote>
        </div>

        <!-- Misi -->
        <div class="bg-stone-900 border border-stone-800 rounded-3xl p-10">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-stone-700 flex items-center justify-center text-xl">🎯</div>
                <h2 class="font-display text-2xl text-white font-bold">Misi</h2>
            </div>
            <div class="space-y-5">
                <?php
                $misi = [
                    ['num'=>'01','title'=>'Iman dan Taqwa','sub'=>'Allah dan Rasul','desc'=>'Menanamkan Dasar-Dasar Keimanan dan Ketaqwaan kepada Allah dan Rasulnya'],
                    ['num'=>'02','title'=>'Pendidikan','sub'=>'Al-Quran','desc'=>'Mendidik Santri untuk membaca Al-Quran secara Tartil'],
                    ['num'=>'03','title'=>'Huruf Hijaiyah','sub'=>'Dasar','desc'=>'Mengajarkan Dasar-Dasar Huruf Hijaiyah secara baik dan benar'],
                    ['num'=>'04','title'=>'Pengetahuan','sub'=>'Islam','desc'=>'Memberi Pengetahuan tentang Islam secara Baik dan Benar'],
                ];
                foreach ($misi as $m): ?>
                <div class="flex gap-4">
                    <span class="text-emerald-500 font-mono text-sm font-bold shrink-0 mt-1"><?= $m['num'] ?></span>
                    <div>
                        <p class="text-white font-semibold text-sm"><?= $m['title'] ?> <span class="text-stone-500 font-normal">&mdash; <?= $m['sub'] ?></span></p>
                        <p class="text-stone-400 text-sm mt-1"><?= $m['desc'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
