<?php
$judulHalaman = "ARKA Barbershop & Grooming — Booking Online";
require_once __DIR__ . "/header.php";

$layanan = mysqli_query($conn, "SELECT * FROM tb_layanan WHERE aktif = 1 ORDER BY harga ASC");
$barber  = mysqli_query($conn, "SELECT * FROM tb_barber WHERE aktif = 1 ORDER BY id ASC");
$totalBooking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_booking WHERE status IN ('disetujui','selesai')"))["total"];
?>

<header class="hero">
    <div class="container">
        <p class="eyebrow">Barbershop &amp; Grooming — Jakarta Selatan</p>
        <h1>Tampil rapi,<br>tanpa <em>antre</em>.</h1>
        <p class="lead col-lg-6 mt-4">ARKA memadukan teknik potong klasik dengan standar grooming modern. Pilih layanan, pilih barber favoritmu, tentukan jamnya — kursimu kami siapkan tepat waktu.</p>
        <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="booking.php" class="btn btn-brass btn-lg px-5">Booking Sekarang</a>
            <a href="#layanan" class="btn btn-outline-cream btn-lg px-5">Lihat Layanan</a>
        </div>
        <div class="hero-stats row text-center text-md-start">
            <div class="col-4">
                <div class="angka">4.9/5</div>
                <div class="small text-uppercase">Rating Pelanggan</div>
            </div>
            <div class="col-4">
                <div class="angka"><?= number_format(12000 + (int) $totalBooking, 0, ",", ".") ?>+</div>
                <div class="small text-uppercase">Kepala Dirapikan</div>
            </div>
            <div class="col-4">
                <div class="angka">10–21</div>
                <div class="small text-uppercase">Buka Setiap Hari</div>
            </div>
        </div>
    </div>
</header>

<section id="tentang" class="py-5">
    <div class="container py-4">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <p class="section-title">Tentang Kami</p>
                <h2 class="display-6">Studio grooming untuk pria yang menghargai detail.</h2>
                <hr class="garis-brass">
                <p>Sejak 2019, ARKA menjadi tempat langganan profesional muda di Jakarta Selatan yang ingin tampil rapi tanpa membuang waktu. Setiap sesi dimulai dengan konsultasi singkat, dilanjutkan potongan presisi, keramas, dan styling yang disesuaikan dengan bentuk wajah serta rutinitasmu.</p>
                <p class="mb-0">Peralatan disterilkan untuk setiap pelanggan, handuk selalu baru, dan tidak ada antrean yang tidak pasti — sistem booking online kami memastikan jam yang kamu pilih benar-benar kosong.</p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6"><div class="galeri-tile galeri-1"><div>Kursi Utama<small>Area Potong</small></div></div></div>
                    <div class="col-6"><div class="galeri-tile galeri-2"><div>Ruang Tunggu<small>Kopi &amp; Musik</small></div></div></div>
                    <div class="col-6"><div class="galeri-tile galeri-3"><div>Detail Garis<small>Finishing</small></div></div></div>
                    <div class="col-6"><div class="galeri-tile galeri-4"><div>Perawatan Janggut<small>Handuk Hangat</small></div></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="layanan" class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <p class="section-title">Layanan &amp; Harga</p>
            <h2 class="display-6">Pilih perawatanmu</h2>
            <hr class="garis-brass mx-auto">
            <p class="text-muted">Semua layanan termasuk keramas dan styling ringan. Harga transparan, tanpa biaya tersembunyi.</p>
        </div>
        <div class="row g-4">
            <?php while ($row = mysqli_fetch_assoc($layanan)) : ?>
            <div class="col-md-6 col-lg-4">
                <div class="kartu-layanan p-4 d-flex flex-column">
                    <h3 class="h5"><?= e($row["nama"]) ?></h3>
                    <p class="text-muted flex-grow-1"><?= e($row["deskripsi"]) ?></p>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <div class="harga"><?= rupiah($row["harga"]) ?></div>
                            <small class="text-muted">&plusmn; <?= (int) $row["durasi_menit"] ?> menit</small>
                        </div>
                        <a href="booking.php?layanan=<?= (int) $row["id"] ?>" class="btn btn-outline-dark btn-sm">Booking</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section id="barber" class="py-5" style="background: var(--ink);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <p class="section-title">Tim Kami</p>
            <h2 class="display-6 text-white">Kenali barber-mu</h2>
            <hr class="garis-brass mx-auto">
        </div>
        <div class="row g-4">
            <?php while ($row = mysqli_fetch_assoc($barber)) :
                $kata = explode(" ", trim($row["nama"]));
                $inisial = strtoupper(substr($kata[0], 0, 1) . substr($kata[1] ?? "", 0, 1));
            ?>
            <div class="col-md-6 col-lg-3">
                <div class="kartu-barber p-4 text-center">
                    <div class="inisial"><?= e($inisial) ?></div>
                    <h3 class="h5 mb-1"><?= e($row["nama"]) ?></h3>
                    <p class="spesialisasi"><?= e($row["spesialisasi"]) ?></p>
                    <p class="small mb-3" style="color: #b8b0a0;"><?= e($row["bio"]) ?></p>
                    <a href="booking.php?barber=<?= (int) $row["id"] ?>" class="btn btn-brass btn-sm px-4">Booking dengan <?= e($kata[0]) ?></a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section id="galeri" class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <p class="section-title">Galeri</p>
            <h2 class="display-6">Suasana di ARKA</h2>
            <hr class="garis-brass mx-auto">
        </div>
        <div class="row g-3">
            <div class="col-md-4"><div class="galeri-tile galeri-5"><div>Interior Studio<small>Kemang, Jakarta Selatan</small></div></div></div>
            <div class="col-md-4"><div class="galeri-tile galeri-6"><div>Skin Fade<small>Signature Cut</small></div></div></div>
            <div class="col-md-4"><div class="galeri-tile galeri-2"><div>Classic Cut<small>Untuk Semua Usia</small></div></div></div>
            <div class="col-md-4"><div class="galeri-tile galeri-3"><div>Hair Coloring<small>Ash &amp; Natural</small></div></div></div>
            <div class="col-md-4"><div class="galeri-tile galeri-4"><div>Beard Care<small>Handuk Hangat</small></div></div></div>
            <div class="col-md-4"><div class="galeri-tile galeri-1"><div>Kids Cut<small>Ramah Anak</small></div></div></div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <p class="section-title">Testimoni</p>
            <h2 class="display-6">Kata pelanggan</h2>
            <hr class="garis-brass mx-auto">
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimoni p-4">
                    <div class="bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="mt-2">&ldquo;Booking jam 19.00, datang 18.55 langsung duduk. Fade-nya paling rapi yang pernah saya dapat di Jakarta.&rdquo;</p>
                    <strong>Rizky A.</strong> <span class="text-muted">— Pelanggan sejak 2022</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimoni p-4">
                    <div class="bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="mt-2">&ldquo;Sudah tiga tahun potong sama Dimas. Konsisten, detail, dan tidak pernah bikin menunggu lama.&rdquo;</p>
                    <strong>Galih P.</strong> <span class="text-muted">— Pelanggan sejak 2021</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimoni p-4">
                    <div class="bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="mt-2">&ldquo;Anak saya yang biasanya takut cukur, di sini anteng sampai selesai. Recommended untuk keluarga.&rdquo;</p>
                    <strong>Yusuf H.</strong> <span class="text-muted">— Pelanggan sejak 2023</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-6">
                <p class="section-title">Lokasi &amp; Jam Buka</p>
                <h2 class="display-6">Mampir ke studio kami</h2>
                <hr class="garis-brass">
                <p class="mb-1"><strong>Alamat</strong><br>Jl. Kemang Raya No. 88, Bangka, Mampang Prapatan, Jakarta Selatan 12730</p>
                <p class="mb-1"><strong>Jam Buka</strong><br>Senin – Minggu, 10.00 – 21.00 WIB<br>Booking terakhir pukul 20.00 WIB</p>
                <p class="mb-0"><strong>Kontak</strong><br>WhatsApp 0812-3456-7890<br>Instagram @arka.barbershop</p>
            </div>
            <div class="col-lg-6">
                <div class="p-5 h-100 d-flex flex-column justify-content-center text-center" style="background: var(--ink); color: var(--cream);">
                    <h3 class="display-font">Kursimu menunggu.</h3>
                    <p style="color: #cfc7b4;">Slot akhir pekan biasanya penuh dua hari sebelumnya. Amankan jam favoritmu sekarang.</p>
                    <div><a href="booking.php" class="btn btn-brass btn-lg px-5">Booking Online</a></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . "/footer.php"; ?>
