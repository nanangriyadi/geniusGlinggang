<footer class="bg-stone-950 border-t border-stone-800 mt-20">
    <div class="mx-auto px-[10%] py-14">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/></svg>
                    </div>
                    <span class="text-white font-bold text-lg">Genius Nglundo</span>
                </div>
                <p class="text-stone-400 text-sm leading-relaxed">Ds Glinggang, Sampung,<br>Ponorogo, Jawa Timur</p>
                <div class="mt-4 flex gap-3">
                    <a href="https://www.youtube.com/channel/UCxi9vCfYqzOF3aqLFZrmYbw" target="_blank" class="w-9 h-9 rounded-full bg-stone-800 hover:bg-red-600 flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 00-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 00.5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 002.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 002.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.7 15.5V8.5l6.3 3.5-6.3 3.5z"/></svg>
                    </a>
                    <a href="mailto:kdg.lpq.attaqwa@gmail.com" class="w-9 h-9 rounded-full bg-stone-800 hover:bg-emerald-600 flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <h5 class="text-white font-semibold mb-4 text-sm uppercase tracking-widest">Navigasi</h5>
                <ul class="space-y-2">
                    <?php foreach([['index.php','Profil'],['kegiatan.php','Kegiatan'],['berita.php','Berita'],['struktur.php','Struktur'],['arsip.php','Arsip']] as [$href,$label]): ?>
                    <li><a href="<?= $href ?>" class="text-stone-400 hover:text-emerald-400 text-sm transition-colors"><?= $label ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h5 class="text-white font-semibold mb-4 text-sm uppercase tracking-widest">Kontak</h5>
                <ul class="space-y-2">
                    <li><a href="mailto:kdg.lpq.attaqwa@gmail.com" class="text-stone-400 hover:text-emerald-400 text-sm transition-colors break-all">kdg.lpq.attaqwa@gmail.com</a></li>
                    <li><span class="text-stone-400 text-sm">+62 xxx-xxxx-xxxx</span></li>
                </ul>
                <div class="mt-6">
                    <h6 class="text-white font-semibold mb-3 text-sm uppercase tracking-widest">Tautan Islami</h6>
                    <ul class="space-y-2">
                        <li><a href="https://litequran.net/" target="_blank" class="text-stone-400 hover:text-emerald-400 text-sm transition-colors">📖 Al-Quran Online</a></li>
                        <li><a href="https://www.hadits.id/" target="_blank" class="text-stone-400 hover:text-emerald-400 text-sm transition-colors">📚 Search Hadist</a></li>
                        <li><a href="https://www.kemenag.go.id/" target="_blank" class="text-stone-400 hover:text-emerald-400 text-sm transition-colors">🏛️ Kemenag RI</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border-t border-stone-800 pt-6 flex flex-col md:flex-row items-center justify-between gap-3">
            <p class="text-stone-500 text-sm">&copy; 2022 Genius Nglundo. All rights reserved.</p>
            <p class="text-stone-600 text-xs">Ds. Glinggang Ke. Sampung Kab. Ponorogo</p>
        </div>
    </div>
</footer>
