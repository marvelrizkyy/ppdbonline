<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
public_header('Selamat Datang', true);
?>
<section class="welcome-hero">
    <div class="welcome-copy">
        <span class="welcome-school-label"><span class="welcome-label-mark" aria-hidden="true">P</span> <?= e(SCHOOL_NAME) ?></span>
        <h1>Selamat Datang di PPDB SMK PGRI 2 Ponorogo</h1>
        <p>Selamat datang di portal Penerimaan Peserta Didik Baru SMK PGRI 2 Ponorogo. Daftarkan dirimu secara online dengan mudah, cepat, dan praktis. Pilih jurusan sesuai minat dan bakatmu, lalu ikuti proses pendaftaran melalui website ini.</p>
        <div class="welcome-major-note"><span aria-hidden="true"></span>Tersedia Jurusan RPL dan TKJ</div>
    </div>

    <div class="welcome-card-wrap">
        <div class="welcome-card">
            <div class="welcome-illustration" aria-hidden="true">
                <svg viewBox="0 0 280 180" role="img" xmlns="http://www.w3.org/2000/svg">
                    <rect x="34" y="23" width="212" height="132" rx="14" fill="#EAF3FF"/>
                    <rect x="50" y="39" width="113" height="82" rx="8" fill="#fff"/>
                    <rect x="63" y="53" width="86" height="8" rx="4" fill="#BCD7FA"/>
                    <rect x="63" y="70" width="66" height="7" rx="3.5" fill="#D9E7F8"/>
                    <rect x="63" y="85" width="78" height="7" rx="3.5" fill="#D9E7F8"/>
                    <rect x="63" y="100" width="49" height="7" rx="3.5" fill="#D9E7F8"/>
                    <circle cx="197" cy="71" r="25" fill="#FFD4B8"/>
                    <path d="M173 69c1-18 12-29 26-29 15 0 25 11 25 28-8-2-16-8-20-15-6 9-17 14-31 16Z" fill="#173B70"/>
                    <path d="M163 145c2-29 15-46 34-46s33 17 35 46" fill="#2F80ED"/>
                    <path d="M185 104h24l-12 16-12-16Z" fill="#fff"/>
                    <rect x="84" y="130" width="112" height="8" rx="4" fill="#173B70" opacity=".14"/>
                    <circle cx="225" cy="128" r="17" fill="#FF8A3D"/>
                    <path d="m219 128 4 4 8-9" fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"/>
                </svg>
            </div>
            <h2>Pendaftaran Siswa Baru</h2>
            <p>Mulai perjalanan pendidikanmu bersama SMK PGRI 2 Ponorogo.</p>
            <a class="btn welcome-register-btn" href="<?= e(url('daftar.php')) ?>">Daftar Sekarang</a>
            <a class="welcome-admin-link" href="<?= e(url('admin/login.php')) ?>">Login Admin</a>
            <div class="welcome-card-note">Pendaftaran online · Mudah · Praktis</div>
        </div>
    </div>
</section>
<?php footer(true); ?>
