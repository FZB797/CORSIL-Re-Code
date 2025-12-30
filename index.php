<?php
// index.php - Desain Full Bagan/Card Style
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CORSIL</title>
        <link rel="icon" type="image/png" href="assets/uin.png"> 
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="assets/style_corsil.css?v=<?= time(); ?>">
    </head>
    <body>

        <header class="navbar">
            <div class="logo">
                <img src="assets/uin.png" alt="Logo UIN">
                <img src="assets/lab.png" alt="Logo Lab SI">
                <div class="logo-text">
                    <h3>CORSIL</h3>
                    <span>Re:Code 2026</span>
                </div>
            </div>
            <ul class="nav-list">
                <li><a class="nav-item" href="#about">Tentang</a></li>
                <li><a class="nav-item" href="#class">Kelas</a></li>
                <li><a class="nav-item" href="#timeline">Timeline</a></li>
                <li><a class="nav-item" href="#register">Daftar</a></li>
                <li><a class="nav-item" href="#contact">Kontak</a></li>
            </ul>
        </header>

        <section id="about">
            <div class="card-box hero-card text-center">
                <h2>Relearn. Rebuild. Recode.</h2>
                <div class="divider"></div>
                
                <p class="hero-intro">
                    Libur semester sudah di depan mata, tapi apakah kamu masih merasa:
                </p>

                <ul class="pain-points">
                    <li>❓ Materi praktikum kemarin cuma numpang lewat?</li>
                    <li>❓ Bingung mau mulai belajar koding dari mana?</li>
                    <li>❓ Belum tahu mau ngapain selama libur panjang?</li>
                </ul>

                <div class="hero-solution">
                    <p>
                        <b>Mending isi liburanmu dengan kegiatan bermanfaat!</b>
                    </p>
                    <p>
                        Saatnya kejar ketertinggalan teori dan asah <b>skill</b> kodingmu supaya semester depan kamu jauh lebih siap dan percaya diri bersama <b>Laboratorium Sistem Informasi UIN Alauddin Makassar</b>.
                    </p>
                </div>
            </div>
        </section>

        <section id="class">
            <div class="section-title">
                <h2>Pilihan Kelas</h2>
            </div>
            
            <div class="grid-container">
                <div class="card-item class-card">
                    <div class="card-header-img">
                        <img src="assets/python.png" alt="Python">
                    </div>
                    <div class="card-body">
                        <h3>Python (Basic & OOP)</h3>
                        <p>Pelajari fundamental Python hingga konsep Object Oriented Programming yang solid.</p>
                    </div>
                </div>

                <div class="card-item class-card">
                    <div class="card-header-img">
                        <img src="assets/java.png" alt="Java">
                    </div>
                    <div class="card-body">
                        <h3>Java (Basic & OOP)</h3>
                        <p>Kuasai bahasa Java dari dasar hingga implementasi struktur pemrograman berorientasi objek.</p>
                    </div>
                </div>
            </div>

            <div class="card-box method-card text-center">
                <h3>Metode Belajar</h3>
                <p>
                    Kami menggunakan pendekatan <b>Hybrid Learning</b>. Peserta belajar mandiri via platform global terkurasi, 
                    didukung dengan <b>3x Meetup Offline</b> (Mentoring) untuk diskusi bedah kode secara intensif.
                </p>
            </div>
        </section>

        <section id="timeline">
            <div class="section-title">
                <h2>Timeline Agenda</h2>
            </div>
            <div class="grid-container four-cols">
                
                <div class="card-item timeline-card">
                    <div class="step-num">01</div>
                    <h4>Pendaftaran</h4>
                    <span class="date">1 - 10 Januari 2026</span>
                    <p>Registrasi Peserta</p>
                </div>

                <div class="card-item timeline-card">
                    <div class="step-num">02</div>
                    <h4>Onboarding</h4>
                    <span class="date">11 Januari 2026</span>
                    <p>Pengumuman & Briefing</p>
                </div>

                <div class="card-item timeline-card">
                    <div class="step-num">03</div>
                    <h4>Masa Bootcamp</h4>
                    <span class="date">12 Jan - 12 Feb 2026</span>
                    <p>Belajar Intensif</p>
                </div>

                <div class="card-item timeline-card">
                    <div class="step-num">04</div>
                    <h4>Mini Hackathon</h4>
                    <span class="date">13 - 14 Feb 2026</span>
                    <p>Final Project</p>
                </div>

            </div>
        </section>

        <section id="register">
            <div class="card-box form-wrapper">
                <div class="form-header">
                    <h3>Informasi Pendaftaran</h3>
                </div>
                
                <div class="form-content text-center">
                    <div class="badge-free">GRATIS</div>
                    <p class="eligibility">Khusus Mahasiswa Sistem Informasi UIN Alauddin Makassar</p>
                    <p class="instruction">Silahkan klik tombol di bawah untuk mengisi formulir:</p>
                    
                    <a href="https://forms.gle/zviQmpHp2PjXnAXi8" target="_blank" class="btn-gform">
                        Buka Formulir Pendaftaran
                    </a>
                    
                    <p class="note">*Gunakan email institusi atau email aktif Anda.</p>
                </div>
            </div>
        </section>

        <section id="contact">
            <div class="section-title">
                <h2>Contact Person</h2>
            </div>
            <div class="grid-container">
                <div class="card-item cp-card">
                    <div class="cp-details">
                        <h4>Atika Reski</h4>
                        <p>0821-9211-3512</p>
                    </div>
                    <a href="https://wa.me/6282192113512" class="wa-btn">Chat WA</a>
                </div>
                
                <div class="card-item cp-card">
                    <div class="cp-details">
                        <h4>Nurfadilah</h4>
                        <p>0812-4548-2720</p>
                    </div>
                    <a href="https://wa.me/6281245482720" class="wa-btn">Chat WA</a>
                </div>
            </div>
        </section>

        <footer>
            &copy; 2026 Laboratorium Sistem Informasi UINAM | CORSIL Re:Code
        </footer>

    </body>
</html>