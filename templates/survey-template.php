<?php
/**
 * Survey Template for WordPress
 * This file is included via the shortcode
 */

if (!defined('ABSPATH')) {
    exit;
}

$img_url = JODOO_SURVEY_PLUGIN_URL . 'assets/img/';
?>

<div class="jodoo-survey-wrapper">
    <!-- Already Filled Popup -->
    <div class="popup-overlay" id="popup-already-filled" style="display: none;">
        <div class="popup-modal">
            <button class="popup-close" id="already-filled-close">&times;</button>
            <div class="popup-left">
                <img src="<?php echo $img_url; ?>valentines-day.gif" alt="Hearts" class="popup-hearts-gif">
                <img src="<?php echo $img_url; ?>woman.png" alt="Woman" class="popup-image">
            </div>
            <div class="popup-right">
                <h2 class="popup-title">Opps! Terdeteksi</h2>
                <p class="popup-text">Kamu **sudah pernah** mengisi survei ini sebelumnya. Terima kasih atas
                    partisipasimu!</p>
                <p class="popup-note">Koin JCoins kamu sudah tercatat di sistem kami berdasarkan email yang kamu
                    masukkan sebelumnya.</p>

                <a href="http://jodoo.love" class="popup-cta">
                    Kembali ke Beranda
                    <span class="cta-icon">↗</span>
                </a>
            </div>
        </div>
    </div>
    <!-- Step 0: Introduction -->
    <div class="banner-container" id="step-0">
        <!-- Left Side - Couple Image -->
        <div class="banner-left">
            <img src="<?php echo $img_url; ?>valentines-day.gif" alt="Hearts" class="banner-hearts-gif">
            <img src="<?php echo $img_url; ?>Frame-691.png" alt="Couple" class="couple-image">
        </div>

        <!-- Right Side - Content -->
        <div class="banner-right">
            <h1 class="banner-title">Capek Dighosting atau<br>Ketemu Profil Zonk?</h1>

            <p class="banner-subtitle">Yuk, bantu isi kuisioner ini, biar pengalaman cari jodoh jadi lebih berkualitas!
            </p>

            <p class="banner-description">
                Kami sedang mengembangkan aplikasi dating buatan Indonesia yang fokus pada keamanan, kejujuran, dan anti
                akun palsu.<br><br>
                Cukup <strong>2 menit</strong> untuk mengisi. Jawaban jujurmu akan membantu kami membangun aplikasi yang
                benar-benar sesuai kebutuhan.<br>
                Terima kasih!
            </p>

            <form class="survey-form" id="intro-form">
                <div class="form-group">
                    <label>Nama Lengkap : <span>*</span></label>
                    <input name="nama" id="input-nama" placeholder="Nama" required>
                </div>

                <div class="form-group">
                    <label>E-mail : <span>*</span></label>
                    <input name="email" id="input-email" placeholder="Email" required>
                </div>

                <button class="jd-submit-btn">Mulai Survei Sekarang</button>
            </form>
        </div>
    </div>

    <!-- Step 1: Profil Pengguna -->
    <div class="survey-container" id="step-1" style="display: none;">
        <div class="survey-header">
            <div class="survey-header-content">
                <div class="survey-part-label">PART 1</div>
                <h2 class="survey-section-title">PROFIL PENGGUNA</h2>
            </div>
            <div class="progress-container">
                <div class="progress-line">
                    <div class="progress-fill" style="width: 0%;"></div>
                </div>
                <div class="progress-steps">
                    <div class="progress-step active">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-1.png" alt="Profil"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-2.png" alt="Preferensi"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-3.png" alt="Selesai"></div>
                        <div class="step-dot"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="survey-content">
            <div class="question-group">
                <label class="question-label">Usia</label>
                <div class="options-grid options-4">
                    <label class="option-box"><input type="radio" name="usia" value="18-24"><span class="option-text">18
                            - 24</span></label>
                    <label class="option-box"><input type="radio" name="usia" value="25-34"><span
                            class="option-text">25-34</span></label>
                    <label class="option-box"><input type="radio" name="usia" value="35-40"><span
                            class="option-text">35-40</span></label>
                    <label class="option-box"><input type="radio" name="usia" value="41+"><span
                            class="option-text">41+</span></label>
                </div>
            </div>
            <div class="question-group">
                <label class="question-label">Jenis Kelamin</label>
                <div class="options-grid options-2">
                    <label class="option-box"><input type="radio" name="gender" value="perempuan"><span
                            class="option-text">Perempuan</span></label>
                    <label class="option-box"><input type="radio" name="gender" value="laki-laki"><span
                            class="option-text">Laki-laki</span></label>
                </div>
            </div>
            <button class="jd-next-btn" id="btn-next-1">Selanjutnya</button>
        </div>
    </div>

    <!-- Step 2: Experience Pengguna -->
    <div class="survey-container" id="step-2" style="display: none;">
        <div class="survey-header">
            <div class="survey-header-content">
                <div class="survey-part-label">PART 2</div>
                <h2 class="survey-section-title">EXPERIENCE PENGGUNA</h2>
            </div>
            <div class="progress-container">
                <div class="progress-line">
                    <div class="progress-fill" style="width: 50%;"></div>
                </div>
                <div class="progress-steps">
                    <div class="progress-step completed">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-1.png" alt="Profil"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step active">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-2.png" alt="Experience"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-3.png" alt="Selesai"></div>
                        <div class="step-dot"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="survey-content">
            <div class="question-group">
                <label class="question-label">Kapan terakhir kali Anda merasa frustasi saat dating online? <span
                        class="label-note">(Pilih salah satu)</span></label>
                <div class="select-wrapper">
                    <select name="frustasi" id="select-frustasi" class="custom-select">
                        <option value="">Pilih jawaban...</option>
                        <option value="ghosting">Ketemu ghosting atau di-unmatch tiba-tiba</option>
                        <option value="tidak-sesuai">Profil tidak sesuai kenyataan</option>
                        <option value="tidak-nyambung">Obrolan nggak pernah nyambung</option>
                        <option value="tidak-aman">Merasa tidak aman atau khawatir</option>
                        <option value="fake-profile">Terlalu banyak fake profile</option>
                        <option value="burnout">Burnout/Lelah swipe</option>
                    </select>
                </div>
            </div>
            <div class="question-group">
                <label class="question-label">Bagaimana pertama kali Anda mengetahui dating app yang pernah Anda
                    gunakan? <span class="label-note">(Boleh lebih dari satu)</span></label>
                <div class="checkbox-grid">
                    <label class="checkbox-box"><input type="checkbox" name="sumber[]" value="media-sosial"><span
                            class="checkmark"></span><span class="checkbox-text">Media sosial (Instagram, TikTok,
                            Twitter/X)</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="sumber[]" value="rekomendasi"><span
                            class="checkmark"></span><span class="checkbox-text">Rekomendasi teman</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="sumber[]" value="iklan"><span
                            class="checkmark"></span><span class="checkbox-text">Iklan (YouTube, Google Ads,
                            dll)</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="sumber[]" value="app-store"><span
                            class="checkmark"></span><span class="checkbox-text">App Store/ Play Store</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="sumber[]" value="influencer"><span
                            class="checkmark"></span><span class="checkbox-text">Influencer/ content
                            creator</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="sumber[]" value="artikel"><span
                            class="checkmark"></span><span class="checkbox-text">Artikel</span></label>
                </div>
            </div>
            <div class="question-group">
                <label class="question-label">Tujuan utama Anda menggunakan dating app?</label>
                <div class="select-wrapper">
                    <select name="tujuan" id="select-tujuan" class="custom-select">
                        <option value="">Pilih jawaban...</option>
                        <option value="teman">Mencari teman</option>
                        <option value="pacaran">Pacaran</option>
                        <option value="serius">Hubungan serius / menikah</option>
                        <option value="hiburan">Sekadar hiburan</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="lainnya-wrapper" id="tujuan-lainnya-wrapper" style="display: none;">
                    <input type="text" name="tujuan_lainnya" id="input-tujuan-lainnya" class="text-input"
                        placeholder="Masukkan tujuan lainnya...">
                </div>
            </div>
            <div class="question-group">
                <label class="question-label">Masalah terbesar yang pernah Anda alami di dating app? <span
                        class="label-note">(Boleh lebih dari satu)</span></label>
                <div class="checkbox-grid">
                    <label class="checkbox-box"><input type="checkbox" name="masalah[]" value="akun-palsu"><span
                            class="checkmark"></span><span class="checkbox-text">Akun palsu</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="masalah[]" value="tidak-ekspektasi"><span
                            class="checkmark"></span><span class="checkbox-text">Tidak sesuai ekspektasi</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="masalah[]" value="tidak-dibalas"><span
                            class="checkmark"></span><span class="checkbox-text">Chat tidak dibalas</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="masalah[]" value="pelecehan"><span
                            class="checkmark"></span><span class="checkbox-text">Pelecehan</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="masalah[]" value="iklan"><span
                            class="checkmark"></span><span class="checkbox-text">Terlalu banyak iklan</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="masalah[]" value="lainnya"
                            id="masalah-lainnya-check"><span class="checkmark"></span><span
                            class="checkbox-text">Lainnya</span></label>
                </div>
                <div class="lainnya-wrapper" id="masalah-lainnya-wrapper" style="display: none;">
                    <input type="text" name="masalah_lainnya" id="input-masalah-lainnya" class="text-input"
                        placeholder="Masukkan masalah lainnya...">
                </div>
            </div>
            <button class="jd-next-btn" id="btn-next-2">Selanjutnya</button>
        </div>
    </div>

    <!-- Step 3: Ketertarikan Aplikasi & Fitur Baru -->
    <div class="survey-container" id="step-3" style="display: none;">
        <div class="survey-header">
            <div class="survey-header-content">
                <div class="survey-part-label">PART 3</div>
                <h2 class="survey-section-title">KETERTARIKAN<br>APLIKASI & FITUR BARU</h2>
            </div>
            <div class="progress-container">
                <div class="progress-line">
                    <div class="progress-fill" style="width: 100%;"></div>
                </div>
                <div class="progress-steps">
                    <div class="progress-step completed">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-1.png" alt="Profil"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step completed">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-2.png" alt="Experience"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step active">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-3.png" alt="Fitur"></div>
                        <div class="step-dot"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="survey-content">
            <div class="question-group">
                <label class="question-label">Fitur apa yang paling Anda inginkan ada di aplikasi dating tapi belum
                    ada/kurang maksimal? <span class="label-note">(Pilih salah 1)</span></label>
                <div class="select-wrapper">
                    <select name="fitur_ingin" id="select-fitur-ingin" class="custom-select">
                        <option value="">Pilih jawaban...</option>
                        <option value="verifikasi">Verifikasi identitas lebih ketat</option>
                        <option value="icebreaker">Icebreaker (pancingan obrolan) otomatis</option>
                        <option value="video-call">Video call singkat sebelum chat panjang</option>
                        <option value="filter">Filter pencarian lebih spesifik (hobi, nilai hidup)</option>
                        <option value="peringkat">Sistem "peringkat" kejujuran pengguna</option>
                    </select>
                </div>
            </div>
            <div class="question-group">
                <label class="question-label">Seberapa penting fitur Verifikasi AI untuk memastikan orang di foto
                    benar-benar dia dan live tracking untuk memastikan pertemuan bagi Anda?</label>
                <div class="rating-options">
                    <label class="rating-box"><input type="radio" name="rating_ai" value="sangat-penting"><span
                            class="rating-text">Sangat Penting</span></label>
                    <label class="rating-box"><input type="radio" name="rating_ai" value="penting"><span
                            class="rating-text">Penting</span></label>
                    <label class="rating-box"><input type="radio" name="rating_ai" value="tidak-penting"><span
                            class="rating-text">Tidak Penting</span></label>
                </div>
            </div>
            <div class="question-group">
                <label class="question-label">Jika Anda matches dengan seseorang. Mana yang lebih menarik? <span
                        class="label-note">(Pilih salah 1)</span></label>
                <div class="select-wrapper">
                    <select name="matches_pref" id="select-matches" class="custom-select">
                        <option value="">Pilih jawaban...</option>
                        <option value="chat-langsung">Langsung chat panjang tanpa kenal.</option>
                        <option value="game-singkat">Ada game singkat 3 pertanyaan untuk saling kenal sebelum chat.
                        </option>
                        <option value="video-call">Bisa langsung video call 5 menit untuk 'tes ombak'.</option>
                    </select>
                </div>
            </div>
            <div class="question-group">
                <label class="question-label">Hal apa yang paling membuat Anda percaya dan mau menggunakan sebuah dating
                    app baru? <span class="label-note">(Pilih max 3)</span></label>
                <div class="checkbox-grid" id="checkbox-percaya">
                    <label class="checkbox-box"><input type="checkbox" name="percaya[]" value="user-aktif"><span
                            class="checkmark"></span><span class="checkbox-text">Banyak user aktif</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="percaya[]" value="verifikasi-akun"><span
                            class="checkmark"></span><span class="checkbox-text">Verifikasi akun</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="percaya[]" value="review-positif"><span
                            class="checkmark"></span><span class="checkbox-text">Review positif</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="percaya[]" value="brand-lokal"><span
                            class="checkmark"></span><span class="checkbox-text">Brand lokal Indonesia</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="percaya[]" value="tampilan"><span
                            class="checkmark"></span><span class="checkbox-text">Tampilan profesional dan
                            menarik</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="percaya[]" value="influencer"><span
                            class="checkmark"></span><span class="checkbox-text">Direkomendasikan
                            influencer</span></label>
                    <label class="checkbox-box"><input type="checkbox" name="percaya[]" value="lainnya"
                            id="percaya-lainnya-check"><span class="checkmark"></span><span
                            class="checkbox-text">Lainnya</span></label>
                </div>
                <div class="lainnya-wrapper" id="percaya-lainnya-wrapper" style="display: none;">
                    <input type="text" name="percaya_lainnya" id="input-percaya-lainnya" class="text-input"
                        placeholder="Masukkan alasan lainnya...">
                </div>
            </div>
            <button class="jd-next-btn" id="btn-next-3">Selanjutnya</button>
        </div>
    </div>

    <!-- Step 4: Premium Fitur -->
    <div class="survey-container" id="step-4" style="display: none;">
        <div class="survey-header">
            <div class="survey-header-content">
                <div class="survey-part-label">PART 4</div>
                <h2 class="survey-section-title">PREMIUM FITUR</h2>
            </div>
            <div class="progress-container">
                <div class="progress-line">
                    <div class="progress-fill" style="width: 100%;"></div>
                </div>
                <div class="progress-steps">
                    <div class="progress-step completed">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-2.png" alt="Experience"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step completed">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-3.png" alt="Fitur"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step active">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-4.png" alt="Premium"></div>
                        <div class="step-dot"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="survey-content">
            <div class="question-group">
                <label class="question-label">Apakah Anda bersedia membayar fitur premium?</label>
                <div class="options-grid options-2">
                    <label class="option-box"><input type="radio" name="premium" value="ya" id="premium-ya"><span
                            class="option-text">Ya</span></label>
                    <label class="option-box"><input type="radio" name="premium" value="tidak" id="premium-tidak"><span
                            class="option-text">Tidak</span></label>
                </div>
            </div>
            <div class="question-group" id="harga-question" style="display: none;">
                <label class="question-label">Harga langganan yang masih wajar per bulan?</label>
                <div class="options-grid options-3">
                    <label class="option-box"><input type="radio" name="harga" value="kurang-50k"><span
                            class="option-text">
                            < Rp50.000</span></label>
                    <label class="option-box"><input type="radio" name="harga" value="50k-100k"><span
                            class="option-text">Rp50.000 – Rp100.000</span></label>
                    <label class="option-box"><input type="radio" name="harga" value="lebih-100k"><span
                            class="option-text">> Rp100.000</span></label>
                </div>
            </div>
            <button class="jd-next-btn" id="btn-selesai">Selesai</button>
        </div>
    </div>

    <!-- Step Finish -->
    <div class="survey-container" id="step-finish" style="display: none;">
        <div class="survey-header">
            <div class="survey-header-content">
                <div class="survey-part-label">SURVEI</div>
                <h2 class="survey-section-title">SELAMAT & KLAIM<br>HADIAH ANDA</h2>
            </div>
            <div class="progress-container">
                <div class="progress-line">
                    <div class="progress-fill" style="width: 100%;"></div>
                </div>
                <div class="progress-steps">
                    <div class="progress-step completed">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-1.png" alt="Profil"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step completed">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-2.png" alt="Experience"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step completed">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-3.png" alt="Fitur"></div>
                        <div class="step-dot"></div>
                    </div>
                    <div class="progress-step completed">
                        <div class="step-icon"><img src="<?php echo $img_url; ?>step-4.png" alt="Premium"></div>
                        <div class="step-dot"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="survey-content finish-content">
            <div class="finish-layout">
                <div class="finish-message">
                    <h3 class="finish-title">Terima kasih sudah meluangkan waktu!</h3>
                    <p class="finish-text">Jawaban kamu sangat membantu kami dalam membangun aplikasi dating yang lebih
                        aman, jujur, dan relevan dengan kebutuhan nyata.</p>
                    <p class="finish-text">Sebagai bentuk apresiasi, kamu akan mendapatkan <strong>JCoins (Jodoo
                            Coins)</strong> yang bisa diklaim saat pendaftaran aplikasi menggunakan email yang sama
                        dengan yang kamu gunakan untuk mengisi kuisioner ini.</p>
                    <p class="finish-text">Sampai ketemu di aplikasinya, dan semoga pengalaman dating kamu ke depan jadi
                        lebih menyenangkan.</p>
                </div>
                <div class="jcoins-badge">
                    <div class="jcoins-icon"><img src="<?php echo $img_url; ?>jcoin.png" alt="JCoins"></div>
                    <div class="jcoins-amount">1,000 JCoins</div>
                    <p class="jcoins-tagline">Kamu mudah bergaul,<br>saatnya kamu bertemu!</p>
                </div>
            </div>
            <button class="jd-next-btn" id="btn-klaim">Selesai & Klaim JCoins</button>
        </div>
    </div>

    <!-- Success Popup -->
    <div class="popup-overlay" id="popup-success" style="display: none;">
        <div class="popup-modal">
            <button class="popup-close" id="popup-close">&times;</button>
            <div class="popup-left">
                <img src="<?php echo $img_url; ?>valentines-day.gif" alt="Hearts" class="popup-hearts-gif">
                <img src="<?php echo $img_url; ?>woman.png" alt="Woman" class="popup-image">
            </div>
            <div class="popup-right">
                <h2 class="popup-title">Selamat Untuk Kamu!</h2>
                <p class="popup-text">Kamu berhasil klaim <strong>JCoins</strong> untuk melakukan transaksi didalam
                    aplikasi Jodoo</p>
                <p class="popup-note">*T&C : <strong>JCoins (Jodoo Coins)</strong> bisa diklaim saat pendaftaran
                    aplikasi menggunakan email yang sama dengan yang kamu gunakan untuk mengisi kuisioner ini.</p>
                <div class="stage-bonus">
                    <div class="bonus-header">STAGE BONUS 🎉</div>
                    <div class="bonus-detail">Respon Cepat (< 2 Menit)!</div>
                            <div class="bonus-amount">+5000 JCoins</div>
                    </div>
                    <a href="http://jodoo.love" class="popup-cta">
                        Ke Beranda Sekarang
                        <span class="cta-icon">↗</span>
                    </a>
                </div>
            </div>
        </div>
    </div>