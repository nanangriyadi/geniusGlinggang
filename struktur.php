<?php
$pageTitle = 'Struktur Organisasi';
include 'includes/head.php';
?>

<?php include 'includes/navbar.php'; ?>

<div class="pt-24 pb-6 mx-auto px-[10%]">
    <div class="text-center mb-14">
        <p class="text-emerald-400 text-xs uppercase tracking-widest font-medium mb-3">Organisasi</p>
        <h1 class="font-display text-4xl lg:text-5xl text-white font-bold mb-4">Struktur Organisasi</h1>
        <p class="text-stone-400 max-w-xl mx-auto">Berikut adalah struktur organisasi dan representasi LPQ At-Taqwa</p>
    </div>
</div>

<?php
// photo: path ke foto, jika tidak ada akan fallback ke avatar SVG inisial
$struktur = [
    [
        'name'   => 'Bu Nuswanto',
        'role'   => 'Pelindung & Kepala Desa',
        'desc'   => 'Bertindak sebagai pelindung dan penanggung jawab LPQ At-Taqwa sebagai badan hukum yang legal di bawah naungan Pemerintahan Desa Kendaga, Kecamatan Banjarmangu.',
        'photo'  => 'images/struktur/nuswanto.jpg',
        'gender' => 'f',
        'badge'  => 'Pelindung',
        'color'  => 'bg-amber-500/15 text-amber-400',
        'border' => 'border-amber-500/30',
    ],
    [
        'name'   => 'Ismail',
        'role'   => 'Ketua LPQ At-Taqwa',
        'desc'   => 'Merupakan Ketua LPQ At-Taqwa yang menjalankan tugas memimpin lembaga secara menyeluruh, mengkoordinasikan seluruh program pendidikan dan kegiatan lembaga.',
        'photo'  => 'images/struktur/ismail.jpg',
        'gender' => 'm',
        'badge'  => 'Ketua',
        'color'  => 'bg-emerald-500/15 text-emerald-400',
        'border' => 'border-emerald-500/30',
    ],
    [
        'name'   => 'Ernawati',
        'role'   => 'Sekretaris',
        'desc'   => 'Bertugas sebagai notulen dan bagian pencatatan administrasi, korespondensi, dan dokumentasi seluruh kegiatan lembaga.',
        'photo'  => 'images/struktur/ernawati.jpg',
        'gender' => 'f',
        'badge'  => 'Sekretaris',
        'color'  => 'bg-blue-500/15 text-blue-400',
        'border' => 'border-blue-500/30',
    ],
    [
        'name'   => 'Asri Indarwati',
        'role'   => 'Bendahara & Ustadzah',
        'desc'   => 'Bertugas mengelola anggaran dan keuangan lembaga serta menjadi pengajar Al-Quran bagi para santri dan santriwati.',
        'photo'  => 'images/struktur/asri.jpg',
        'gender' => 'f',
        'badge'  => 'Bendahara',
        'color'  => 'bg-purple-500/15 text-purple-400',
        'border' => 'border-purple-500/30',
    ],
    [
        'name'   => 'Sanuri Setiawan',
        'role'   => 'Sarpras & Ustadz',
        'desc'   => 'Bertanggung jawab atas sarana dan prasarana LPQ At-Taqwa serta aktif mengajar para santri dan santriwati dalam pembelajaran Al-Quran.',
        'photo'  => 'images/struktur/sanuri.jpg',
        'gender' => 'm',
        'badge'  => 'Sarpras',
        'color'  => 'bg-orange-500/15 text-orange-400',
        'border' => 'border-orange-500/30',
    ],
    [
        'name'   => 'Yayub Purwanti',
        'role'   => 'Humas',
        'desc'   => 'Bertanggung jawab membangun dan menjaga relasi yang baik antara LPQ At-Taqwa dengan masyarakat sekitar dan pihak-pihak terkait.',
        'photo'  => 'images/struktur/yayub.jpg',
        'gender' => 'f',
        'badge'  => 'Humas',
        'color'  => 'bg-pink-500/15 text-pink-400',
        'border' => 'border-pink-500/30',
    ],
    [
        'name'   => 'Kun Ibdiasih',
        'role'   => 'Ustadzah',
        'desc'   => 'Bertugas sebagai pengajar Al-Quran untuk para santri dan santriwati, membimbing mereka membaca dan memahami Al-Quran dengan baik dan benar.',
        'photo'  => 'images/struktur/kun.jpg',
        'gender' => 'f',
        'badge'  => 'Pengajar',
        'color'  => 'bg-teal-500/15 text-teal-400',
        'border' => 'border-teal-500/30',
    ],
];

/**
 * Generate inline SVG data URI avatar fallback berdasarkan inisial nama
 */
function avatarSvg(string $name, string $gender): string {
    $words    = array_filter(explode(' ', $name));
    $initials = implode('', array_map(fn($w) => strtoupper($w[0]), array_slice($words, 0, 2)));
    $bg       = $gender === 'm' ? '%23064e3b' : '%231c1917';
    $fg       = $gender === 'm' ? '%2334d399' : '%23a78bfa';
    return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='400' viewBox='0 0 400 400'%3E"
         . "%3Crect width='400' height='400' fill='{$bg}'/%3E"
         . "%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' "
         . "font-family='Georgia%2Cserif' font-size='140' fill='{$fg}' font-weight='bold'%3E{$initials}%3C/text%3E"
         . "%3C/svg%3E";
}
?>

<section class="mx-auto px-[10%] pb-24 space-y-6">

    <!-- ===== TOP 2: Pelindung & Ketua — kartu horizontal besar ===== -->
    <?php foreach (array_slice($struktur, 0, 2) as $idx => $s): ?>
    <div class="bg-stone-900 border <?= $s['border'] ?> rounded-3xl overflow-hidden card-hover group">
        <div class="flex flex-col sm:flex-row <?= $idx % 2 === 1 ? 'sm:flex-row-reverse' : '' ?>">

            <!-- Foto -->
            <div class="sm:w-56 lg:w-72 shrink-0 relative bg-stone-800 overflow-hidden">
                <img
                    src="<?= htmlspecialchars($s['photo']) ?>"
                    alt="Foto <?= htmlspecialchars($s['name']) ?>"
                    class="w-full h-64 sm:h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                    onerror="this.src='<?= avatarSvg($s['name'], $s['gender']) ?>'"
                >
                <!-- Badge -->
                <span class="absolute top-4 left-4 <?= $s['color'] ?> border <?= $s['border'] ?> text-xs font-semibold px-3 py-1 rounded-full backdrop-blur-sm bg-stone-950/70">
                    <?= $s['badge'] ?>
                </span>
            </div>

            <!-- Teks -->
            <div class="flex flex-col justify-center p-8 lg:p-12">
                <h3 class="font-display text-2xl lg:text-3xl text-white font-bold mb-1 leading-tight">
                    <?= htmlspecialchars($s['name']) ?>
                </h3>
                <p class="<?= $s['color'] ?> text-sm font-semibold uppercase tracking-widest mb-5">
                    <?= htmlspecialchars($s['role']) ?>
                </p>
                <p class="text-stone-400 leading-relaxed max-w-lg">
                    <?= htmlspecialchars($s['desc']) ?>
                </p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Divider -->
    <div class="flex items-center gap-4 py-4">
        <div class="flex-1 border-t border-stone-800"></div>
        <span class="text-stone-600 text-xs uppercase tracking-widest px-2">Pengurus &amp; Pengajar</span>
        <div class="flex-1 border-t border-stone-800"></div>
    </div>

    <!-- ===== GRID 5 anggota lainnya ===== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach (array_slice($struktur, 2) as $s): ?>
        <div class="bg-stone-900 border border-stone-800 hover:<?= $s['border'] ?> rounded-2xl overflow-hidden card-hover group flex flex-col transition-colors duration-300">

            <!-- Foto -->
            <div class="relative h-56 bg-stone-800 overflow-hidden">
                <img
                    src="<?= htmlspecialchars($s['photo']) ?>"
                    alt="Foto <?= htmlspecialchars($s['name']) ?>"
                    class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                    onerror="this.src='<?= avatarSvg($s['name'], $s['gender']) ?>'"
                >
                <!-- Gradient bawah agar nama terbaca -->
                <div class="absolute inset-0 bg-gradient-to-t from-stone-950/85 via-stone-950/10 to-transparent"></div>
                <!-- Nama di atas foto -->
                <div class="absolute bottom-0 left-0 right-0 px-5 pb-4">
                    <h3 class="font-display text-lg text-white font-bold drop-shadow leading-tight">
                        <?= htmlspecialchars($s['name']) ?>
                    </h3>
                </div>
                <!-- Badge -->
                <span class="absolute top-3 right-3 <?= $s['color'] ?> border <?= $s['border'] ?> text-xs font-semibold px-2.5 py-0.5 rounded-full backdrop-blur-sm bg-stone-950/70">
                    <?= $s['badge'] ?>
                </span>
            </div>

            <!-- Keterangan bawah foto -->
            <div class="p-5 flex flex-col gap-2 flex-1">
                <p class="<?= $s['color'] ?> text-xs font-semibold uppercase tracking-wider">
                    <?= htmlspecialchars($s['role']) ?>
                </p>
                <p class="text-stone-400 text-sm leading-relaxed">
                    <?= htmlspecialchars($s['desc']) ?>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</section>

<!-- Catatan untuk developer -->
<!-- <div class="mx-auto px-[10%] pb-12">
    <div class="bg-stone-900/50 border border-stone-800 rounded-2xl p-5 text-center">
        <p class="text-stone-500 text-xs leading-relaxed">
            💡 Untuk menampilkan foto asli, buat folder
            <code class="bg-stone-800 text-emerald-400 px-1.5 py-0.5 rounded text-xs">images/struktur/</code>
            dan masukkan file foto dengan nama:
            <code class="bg-stone-800 text-stone-300 px-1.5 py-0.5 rounded text-xs">nuswanto.jpg</code>,
            <code class="bg-stone-800 text-stone-300 px-1.5 py-0.5 rounded text-xs">ismail.jpg</code>,
            <code class="bg-stone-800 text-stone-300 px-1.5 py-0.5 rounded text-xs">ernawati.jpg</code>,
            <code class="bg-stone-800 text-stone-300 px-1.5 py-0.5 rounded text-xs">asri.jpg</code>,
            <code class="bg-stone-800 text-stone-300 px-1.5 py-0.5 rounded text-xs">sanuri.jpg</code>,
            <code class="bg-stone-800 text-stone-300 px-1.5 py-0.5 rounded text-xs">yayub.jpg</code>,
            <code class="bg-stone-800 text-stone-300 px-1.5 py-0.5 rounded text-xs">kun.jpg</code>.
            Jika foto tidak ada, inisial nama akan ditampilkan otomatis.
        </p>
    </div>
</div> -->

<?php include 'includes/footer.php'; ?>
</body>
</html>