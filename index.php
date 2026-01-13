<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Ekstrakurikuler Paskibra</title>
    <meta name="description" content="Pendaftaran Ekstrakurikuler Paskibra Brigade Samapta SMK Negeri 4 Bojonegoro. Bergabung dan bentuk karakter disiplin dan kepemimpinan.">
    <meta name="keywords" content="Paskibra, Brimapa, SMK 4 Bojonegoro, Ekstrakurikuler, Pendaftaran Paskibra">
    <link rel="stylesheet" href="styles/bootstrap.min.css">
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="#top" class="brand-name">Brimapa</a>
            
            <ul class="nav-links">
                <li><a href="#about">Tentang Kami</a></li>
                <li><a href="#kegiatan">Kegiatan</a></li>
                <li><a href="#manfaat">Manfaat</a></li>
                <li><a href="#galeri">Galeri</a></li>
                <li><a href="#daftar" class="btn-nav">DAFTAR SEKARANG</a></li>
            </ul>
        </div>
    </nav>
    <header class="hero" id="top">
        <h1>Brigade Samapta SMK Negeri 4 Bojonegoro</h1>
        <p>Bergabunglah dan jadilah bagian dari sejarah!</p>
    </header>
    <main>
        <section id="about" class="container">
            <h2>Tentang Brimapa</h2>
            <p>Paskibra adalah ekstrakurikuler yang fokus pada pelatihan Baris-berbaris (PBB) dan menjadi petugas Pengibar Bendera Merah Putih dalam berbagai upacara sekolah. Lebih dari sekadar baris-berbaris, Paskibra membentuk karakter disiplin, nasionalisme, dan kerja sama tim yang kuat. Kami siap mencetak generasi muda yang berintegritas dan memiliki jiwa kepemimpinan.</p>
        </section>

        <section id="kegiatan" class="container bg-light">
            <h2>Kegiatan Utama</h2>
            <ul>
                <li>Latihan Rutin PBB: Mengasah ketangkasan, keseragaman gerak, dan kekompakan barisan.</li>
                <li>Pelatihan Fisik & Mental: Membentuk pribadi yang tangguh dan bermental baja.</li>
                <li>Tugas Pengibaran Bendera: Bertugas pada upacara bendera hari Senin dan hari besar nasional (sebagai inti dari kegiatan Paskibra).</li>
                <li>Lomba PBB (LKBB): Mewakili sekolah dalam kompetisi PBB tingkat kota/kabupaten.</li>
                <li>Bakti Sosial & Kegiatan Sekolah: Terlibat aktif dalam berbagai kegiatan kemanusiaan dan acara sekolah.</li>
            </ul>
        </section>

        <section id="manfaat" class="container">
            <h2>Manfaat Bergabung</h2>
            <div class="card-grid">
                <div class="card">
                    <h3>Kedisiplinan</h3>
                    <p>Menginternalisasi kedisiplinan militer, membentuk pribadi yang bertanggung jawab, tepat waktu, dan berkarakter kuat.</p>
                </div>
                <div class="card">
                    <h3>Jiwa Kepemimpinan</h3>
                    <p>Mengasah kemampuan mengambil keputusan, memimpin kelompok, dan membangun sinergi tim dalam setiap tugas dan formasi.</p>
                </div>
                <div class="card">
                    <h3>Ketahanan Fisik</h3>
                    <p>Melalui latihan terstruktur, tingkatkan stamina, kekuatan fisik, dan daya tahan mental untuk menghadapi tantangan.</p>
                </div>
            </div>
        </section>
        <section id="galeri" class="container bg-light">
            <h2>Galeri Kegiatan</h2>
            <div class="gallery">
                <img src="assets/latihan baris-berbaris.jpg" alt="Latihan Baris Berbaris PBB">
                <img src="assets/tugas upacara.jpg" alt="Tugas Pengibaran Bendera Upacara">
                <img src="assets/dokumentasi lomba.jpg" alt="Dokumentasi Lomba PBB">
                <img src="assets/pelantikan anggota baru.jpg" alt="Sesi Pelantikan Anggota Baru Brimapa">
                <img src="assets/bukber2.jpg" alt="Buka Puasa Bersama Brimapa">
                <img src="assets/bg2.jpg" alt="Foto Bersama Anggota Brimapa">
            </div>
        </section>

        <section id="struktur" class="container">
            <h2>Pembina & Struktur Organisasi</h2>
            <div class="pembina">
                <h3>Pembina Ekstrakurikuler:</h3>
                <p><strong>Nur Muawaliana</strong></p>
            </div>
            <h3>Struktur Inti:</h3>
            <table class="structure-table">
                <thead>
                    <tr>
                        <th>Jabatan</th>
                        <th>Nama Anggota</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Jabatan">Pelatih</td>
                        <td data-label="Nama Anggota">Andrey</td>
                    </tr>
                    <tr>
                        <td data-label="Jabatan">Komandan Latihan</td>
                        <td data-label="Nama Anggota">Arjunanto Jati Setyawan</td>
                    </tr>
                    <tr>
                        <td data-label="Jabatan">Sekertaris</td>
                        <td data-label="Nama Anggota">Stefani Alivia Putri Kirana</td>
                    </tr>
                    <tr>
                        <td data-label="Jabatan">Bendahara</td>
                        <td data-label="Nama Anggota">Daniar Nungky Ferlita</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section id="daftar" class="container form-section">
            <h2>Formulir Pendaftaran</h2>
            <form action="proses.php" method="POST" class="registration-form">
                
                <label for="nama">Nama Lengkap:</label>
                <input type="text" id="nama" name="nama" placeholder="GUNAKAN HURUF KAPITAL" required>

                <label for="kelas">Kelas:</label>
                <select id="kelas" name="kelas" required>
                    <option value="X">X</option>
                </select>

                <label for="jurusan">Jurusan:</label>
                <select id="jurusan" name="jurusan" required>
                    <option value="">Pilih Jurusan</option>
                    
                    <option value="Geologi Pertambangan">Geologi Pertambangan</option>
                    <option value="Teknik Pengelasan 1">Teknik Pengelasan 1</option>
                    <option value="Teknik Pengelasan 2">Teknik Pengelasan 2</option>
                    <option value="Rekayasa Perangkat Lunak 1">Rekayasa Perangkat Lunak 1</option>
                    <option value="Rekayasa Perangkat Lunak 2">Rekayasa Perangkat Lunak 2</option>
                    <option value="Rekayasa Perangkat Lunak 3">Rekayasa Perangkat Lunak 3</option>
                    <option value="Rekayasa Perangkat Lunak 4">Rekayasa Perangkat Lunak 4</option>
                    <option value="Perhotelan 1">Perhotelan 1</option>
                    <option value="Perhotelan 2">Perhotelan 2</option>
                    <option value="Kuliner 1">Kuliner 1</option>
                    <option value="Kuliner 2">Kuliner 2</option>
                    <option value="Agribisnis Ternak Ruminansia 1">Agribisnis Ternak Ruminansia 1</option>
                    <option value="Agribisnis Ternak Ruminansia 2">Agribisnis Ternak Ruminansia 2</option>
                </select>
                
                <label for="jenis_kelamin">Jenis Kelamin:</label>
                <div class="radio-group">
                    <input type="radio" id="laki" name="jenis_kelamin" value="Laki-laki" required>
                    <label for="laki">Laki-laki</label>
                    <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan">
                    <label for="perempuan">Perempuan</label>
                </div>
                
                <label for="alasan">Alasan Ingin Bergabung:</label>
                <textarea id="alasan" name="alasan" rows="4" required></textarea>

                <label for="kontak">Nomor HP (WhatsApp):</label>
                <input type="tel" id="kontak" name="kontak" placeholder="Contoh: 081234567890" required>
                
                <button type="submit" class="btn-submit">Daftar Sekarang</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Brigade Samapta SMK Negeri 4 Bojonegoro</p>
    </footer>

    <script src="scripts/jquery-3.7.1.min.js"></script>
    <script src="scripts/bootstrap.bundle.min.js"></script>
</body>
</html>