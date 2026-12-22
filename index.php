<?php
require __DIR__ . '/includes/fungsi.php';
$k = require __DIR__ . '/config/konten.php';
$s = $k['situs'];
$p = require __DIR__ . '/config/pesan.php';
// Pesan dan semangat digabung jadi satu surat
$k['menu']['surat'] = $p['menu'];
unset($k['menu']['semangat']);
$g = $k['galeri'];
$foto = ambil_foto($g['kategori']);
require __DIR__ . '/includes/header.php';
?>
<main id="atas">

    <section class="hero">
        <div class="hero-teks">
            <h1><?= e($k['hero']['judul']) ?></h1>
            <p class="lead"><?= e($k['hero']['isi']) ?></p>
            <div class="aksi">
                <a class="tombol" href="#galeri"><?= e($k['hero']['tombol1']) ?></a>
                <a class="tombol garis" href="#surat"><?= e($k['hero']['tombol2']) ?></a>
            </div>
            <p class="identitas"><?= e($s['kepanjangan']) ?>, <?= e($s['periode']) ?></p>
        </div>
        <div class="hero-logo">
            <img src="assets/img/logo.svg" alt="Logo <?= e($s['nama']) ?>" width="380" height="380">
        </div>
    </section>

    <section class="bagian" id="tentang">
        <h2><?= e($k['tentang']['judul']) ?></h2>
        <p class="lead"><?= e($k['tentang']['isi']) ?></p>
        <ol class="tangga">
            <?php foreach ($k['tentang']['nilai'] as $n): ?>
                <li><h3><?= e($n['judul']) ?></h3><p><?= e($n['isi']) ?></p></li>
            <?php endforeach; ?>
        </ol>
    </section>

    <section class="bagian" id="galeri">
        <h2><?= e($g['judul']) ?></h2>
        <?php if (!$foto): ?>
            <p class="kosong"><?= e($g['kosong']) ?></p>
        <?php else: ?>
            <p class="lead"><?= e($g['isi']) ?></p>

            <!-- Korsel 3D: geser untuk memutar -->
            <div class="panggung" id="panggung">
                <div class="cincin" id="cincin">
                    <?php $jumlah = max(8, min(12, count($foto)));
                    for ($i = 0; $i < $jumlah; $i++): $f = $foto[$i % count($foto)]; ?>
                        <button type="button" class="kartu buka" data-src="<?= e($f['src']) ?>" aria-label="Buka foto <?= $i + 1 ?>">
                            <img src="<?= e($f['src']) ?>" alt="" draggable="false">
                        </button>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Pita foto berjalan -->
            <div class="pita-wadah" aria-hidden="true">
                <?php foreach ([$foto, array_reverse($foto)] as $baris => $isi):
                    while (count($isi) < 8) { $isi = array_merge($isi, $isi); }
                    $isi = array_slice($isi, 0, 16); ?>
                    <div class="pita <?= $baris ? 'balik' : '' ?>">
                        <div class="rel" style="--lama: <?= count($isi) * 4 ?>s">
                            <?php foreach (array_merge($isi, $isi) as $f): ?>
                                <img src="<?= e($f['src']) ?>" alt="" loading="lazy">
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="filter">
                <button type="button" data-filter="semua" aria-pressed="true"><?= e($g['semua']) ?></button>
                <?php foreach ($g['kategori'] as $id => $label): ?>
                    <button type="button" data-filter="<?= e($id) ?>" aria-pressed="false"><?= e($label) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="grid">
                <?php foreach ($foto as $i => $f): ?>
                    <button type="button" class="foto buka" data-kategori="<?= e($f['kategori']) ?>" data-src="<?= e($f['src']) ?>" aria-label="Buka foto <?= $i + 1 ?>">
                        <span class="bingkai"><img src="<?= e($f['src']) ?>" alt="Foto <?= e($g['kategori'][$f['kategori']]) ?>" loading="lazy"></span>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="bagian ps" id="surat">
        <h2><?= e($p['judul']) ?></h2>
        <p class="lead"><?= e($p['pengantar']) ?></p>

        <div class="ps-amplop-wadah" id="psWadah">
            <button type="button" class="ps-amplop" id="psBuka" aria-expanded="false" aria-controls="psKertas">
                <span class="ps-belakang"></span>
                <span class="ps-intip"></span>
                <span class="ps-depan"></span>
                <span class="ps-tutup"></span>
                <img class="ps-segel" src="assets/img/logo.svg" alt="">
                <span class="ps-untuk"><?= e($p['untuk']) ?></span>
                <span class="ps-ajakan"><?= e($p['tombol_buka']) ?></span>
            </button>
        </div>

        <article class="ps-kertas" id="psKertas" tabindex="-1">
            <p class="ps-salam ps-baris"><?= e($p['salam']) ?></p>
            <?php foreach ($p['pembuka'] as $x): ?>
                <p class="ps-baris"><?= e($x) ?></p>
            <?php endforeach; ?>

            <?php foreach ($p['isi'] as $blok): ?>
                <h3 class="ps-baris"><?= e($blok['judul']) ?></h3>
                <?php foreach ($blok['paragraf'] as $x): ?>
                    <p class="ps-baris"><?= e($x) ?></p>
                <?php endforeach; ?>
            <?php endforeach; ?>

            <p class="ps-baris ps-penutup"><?= e($p['penutup']) ?></p>
            <p class="ps-baris ps-ttd"><span><?= e($p['salam_akhir']) ?></span><strong><?= e($p['nama']) ?></strong></p>

            <div class="ps-semangat ps-baris">
                <h3><?= e($p['ps_judul']) ?></h3>
                <p class="kutipan" id="kutipan" aria-live="polite"><?= e($p['ps_awal']) ?></p>
                <button type="button" class="tombol" id="tombolSemangat"><?= e($p['ps_tombol']) ?></button>
            </div>
            <button type="button" class="ps-lipat" id="psTutup"><?= e($p['tombol_tutup']) ?></button>
        </article>
    </section>
</main>

<dialog id="lihat" aria-label="Foto diperbesar">
    <img id="lihatImg" src="data:," alt="Foto diperbesar">
    <div class="kendali">
        <button type="button" id="sebelum">Sebelumnya</button>
        <button type="button" id="putar">Putar otomatis</button>
        <button type="button" id="sesudah">Berikutnya</button>
        <button type="button" id="tutup">Tutup</button>
    </div>
</dialog>

<script>
    window.SEMANGAT = <?= json_encode(array_values($p['semangat']), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="assets/js/pesan.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
