

<?php $__env->startSection('title', 'Tentang'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .about-cover {
        height: 160px;
        border-radius: 20px 20px 0 0;
        background: linear-gradient(135deg, #800020, #A52A4D 60%, #C9718F);
        position: relative;
        overflow: hidden;
    }

    .about-cover::after {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 85% 20%, rgba(255,255,255,.15), transparent 55%);
    }

    .about-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(128, 0, 32, .1);
        overflow: hidden;
        margin-bottom: 25px;
    }

    .about-body {
        padding: 0 35px 35px;
        margin-top: -55px;
    }

    .profile-photo {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid white;
        box-shadow: 0 5px 15px rgba(0,0,0,.15);
        background: #F4C2D7;
    }

    .about-name {
        color: #800020;
        font-weight: 700;
        margin-top: 14px;
        margin-bottom: 2px;
    }

    .about-role {
        color: #6c757d;
        font-size: .92rem;
        margin-bottom: 18px;
    }

    .about-role .bi {
        color: #A52A4D;
    }

    .info-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 30px;
        background: #FFF8FA;
        border: 1.5px solid #F4C2D7;
        color: #800020;
        font-size: .85rem;
        font-weight: 500;
        margin: 0 6px 6px 0;
    }

    .about-desc {
        color: #4a4a4a;
        line-height: 1.75;
        margin-top: 20px;
    }

    .contact-row {
        margin-top: 25px;
        padding-top: 22px;
        border-top: 1px solid #F4E4EB;
    }

    .contact-title {
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #A52A4D;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .contact-btn {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 18px;
        border-radius: 12px;
        background: #FFF8FA;
        border: 2px solid #F4C2D7;
        color: #800020;
        text-decoration: none;
        font-weight: 600;
        font-size: .9rem;
        margin-right: 10px;
        margin-bottom: 10px;
        transition: all .2s ease;
    }

    .contact-btn:hover {
        background: #800020;
        color: white;
        border-color: #800020;
        transform: translateY(-2px);
    }

    .contact-btn .bi {
        font-size: 1.05rem;
    }

    .project-card {
        background: white;
        border-radius: 20px;
        padding: 28px 30px;
        box-shadow: 0 10px 25px rgba(128, 0, 32, .08);
    }

    .project-card h6 {
        color: #800020;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .project-card .bi {
        color: #A52A4D;
    }
</style>

<div class="container mt-4" style="max-width: 780px;">

    <div class="about-card">
        <div class="about-cover"></div>

        <div class="about-body">
            <img src="<?php echo e(asset('images/foto-profil.png')); ?>" alt="Foto Profil" class="profile-photo">

            <h4 class="about-name">Sahla Amanda Kiranin</h4>
            <div class="about-role">
                <i class="bi bi-mortarboard-fill me-1"></i>
                SMKN 4 Tasikmalaya
            </div>

            <div>
                <span class="info-pill"><i class="bi bi-diagram-3-fill"></i> PPLG</span>
                <span class="info-pill"><i class="bi bi-people-fill"></i> Kelas XII PPLG 4</span>
                <span class="info-pill"><i class="bi bi-award-fill"></i> Persiapan UKK</span>
            </div>

            <p class="about-desc">
                Aplikasi Point of Sale (POS) ini saya kembangkan sebagai bagian dari
                persiapan Uji Kompetensi Keahlian (UKK) sekolah. Melalui proyek ini,
                saya berusaha menerapkan konsep pemrograman web menggunakan Laravel
                secara utuh — mulai dari perancangan basis data, alur autentikasi,
                hingga manajemen data produk dan transaksi penjualan. Semoga aplikasi
                ini dapat menjadi bukti proses belajar sekaligus langkah awal untuk
                terus berkembang di dunia pengembangan perangkat lunak.
            </p>

            <div class="contact-row">
                <div class="contact-title">Hubungi Saya</div>

                <a href="https://wa.me/6283112863138" target="_blank" class="contact-btn">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
                <a href="https://instagram.com/sahlaamnda" target="_blank" class="contact-btn">
                    <i class="bi bi-instagram"></i> Instagram
                </a>
                <a href="https://github.com/sahlaamanda/pos_sahla18" target="_blank" class="contact-btn">
                    <i class="bi bi-github"></i> GitHub
                </a>
            </div>
        </div>
    </div>

    <div class="project-card">
        <h6><i class="bi bi-box-seam me-2"></i>Tentang Proyek</h6>
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <small class="text-muted d-block">Aplikasi</small>
                <strong>POS - Point of Sale</strong>
            </div>
            <div class="col-6 col-md-3">
                <small class="text-muted d-block">Versi</small>
                <strong>1.0.0</strong>
            </div>
            <div class="col-6 col-md-3">
                <small class="text-muted d-block">Framework</small>
                <strong>Laravel <?php echo e(app()->version()); ?></strong>
            </div>
            <div class="col-6 col-md-3">
                <small class="text-muted d-block">PHP</small>
                <strong><?php echo e(phpversion()); ?></strong>
            </div>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos_sahla18\resources\views/tentang/index.blade.php ENDPATH**/ ?>