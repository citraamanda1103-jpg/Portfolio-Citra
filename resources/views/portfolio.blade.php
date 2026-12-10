
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Citra Ayu Amanda | Personal Portfolio</title>

    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="#home" class="logo">CITRA | PORTFOLIO</span></a>

        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#experience">Experience</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>

    <!-- HOME -->
    <section class="hero" id="home">

        <div class="hero-content">
            <p class="eyebrow">HELLO, WELCOME TO MY PORTFOLIO</p>

            <h1>
                Hi, I'm<br>
                <span>Citra Ayu Amanda.</span>
            </h1>

            <h2>Mahasiswa Teknik Informatika</h2>

            <p class="hero-description">
                Saya merupakan mahasiswa Teknik Informatika
                Universitas Lampung yang memiliki ketertarikan
                pada teknologi, pengembangan web, dan jaringan
                komputer. Saya senang mempelajari hal baru,
                mengembangkan kemampuan, serta mengeksplorasi
                berbagai hal di bidang teknologi.
            </p>

            <div class="hero-buttons">
                <a href="#about" class="btn-primary">
                    More About Me
                </a>

                <a href="#contact" class="btn-secondary">
                    Get In Touch ↗
                </a>
            </div>
        </div>

        <div class="hero-image">
            <img src="{{ asset('images/profile.jpg') }}"
                 alt="Foto Citra Ayu Amanda">
        </div>

    </section>

    <!-- ABOUT -->
    <section class="about section" id="about">

        <div class="section-label">01 / ABOUT ME</div>

        <div class="about-content">
            <h2>Tentang Saya</h2>

            <p>
                Saya adalah mahasiswa Teknik Informatika
                Universitas Lampung yang memiliki minat
                dalam bidang teknologi informasi.

                Selama perkuliahan, saya mempelajari berbagai
                hal seperti pemrograman, pengembangan website,
                jaringan komputer, dan teknologi digital.

                Saya memiliki semangat untuk terus belajar,
                mencoba hal baru, serta meningkatkan kemampuan
                melalui kegiatan akademik maupun pengalaman praktis.
            </p>
        </div>

    </section>

    <!-- SKILLS -->
    <section class="skills section" id="skills">

        <div class="section-label">02 / MY SKILLS</div>

        <div class="section-heading">
            <h2>Keahlian Saya</h2>

            <p>
                Beberapa bidang yang sedang saya pelajari
                dan kembangkan selama masa perkuliahan.
            </p>
        </div>

        <div class="skills-list">

            <div class="skill-row">
                <span>01</span>
                <h3>Web Development</h3>
                <p>HTML, CSS, PHP, Laravel</p>
                <span class="skill-arrow">↗</span>
            </div>

            <div class="skill-row">
                <span>02</span>
                <h3>Programming</h3>
                <p>Dasar pemrograman dan logika program</p>
                <span class="skill-arrow">↗</span>
            </div>

            <div class="skill-row">
                <span>03</span>
                <h3>Computer Networking</h3>
                <p>Konfigurasi dan monitoring jaringan</p>
                <span class="skill-arrow">↗</span>
            </div>

            <div class="skill-row">
                <span>04</span>
                <h3>Internet of Things</h3>
                <p>Mikrokontroler dan sensor</p>
                <span class="skill-arrow">↗</span>
            </div>

        </div>

    </section>

    <!-- EXPERIENCE -->
   
<section class="experience" id="experience">

    <div class="experience-heading">
        <p class="eyebrow">MY JOURNEY</p>
        <h2>Experience</h2>
        <p>
            Berbagai proyek, pengalaman kepanitiaan, dan kegiatan
            yang menjadi bagian dari perjalanan saya dalam belajar,
            berkembang, dan berkontribusi.
        </p>
    </div>

    <!-- PROJECTS -->
    <div class="experience-category">

        <div class="category-title">
            <span>01</span>
            <h3>Projects</h3>
        </div>

        <div class="experience-list">

            <article class="experience-card">
                <div class="experience-card-top">
                    <span class="experience-tag">PROJECT</span>
                    <span class="experience-number">01</span>
                </div>

                <div class="experience-icon">⌘</div>

                <div class="experience-content">
                    <h4>Website Development</h4>
                    <p>
                        Pengembangan website sebagai bagian dari
                        pembelajaran dan eksplorasi teknologi,
                        khususnya dalam bidang web development.
                    </p>
                </div>

                <div class="experience-meta">
                    <span>Web Development</span>
                    <span>Academic</span>
                </div>
            </article>

            <article class="experience-card">
                <div class="experience-card-top">
                    <span class="experience-tag">PROJECT</span>
                    <span class="experience-number">02</span>
                </div>

                <div class="experience-icon">⌘</div>

                <div class="experience-content">
                    <h4>Academic Projects</h4>
                    <p>
                        Mengerjakan berbagai proyek perkuliahan
                        untuk mengembangkan kemampuan pemrograman,
                        analisis, dan pemecahan masalah.
                    </p>
                </div>

                <div class="experience-meta">
                    <span>Programming</span>
                    <span>Academic</span>
                </div>
            </article>

        </div>
    </div>

    <!-- COMMITTEE -->
    <div class="experience-category">

        <div class="category-title">
            <span>02</span>
            <h3>Committee</h3>
        </div>

        <div class="experience-list">

            <article class="experience-card">
                <div class="experience-card-top">
                    <span class="experience-tag">ORGANIZATION</span>
                    <span class="experience-number">01</span>
                </div>

                <div class="experience-icon">✦</div>

                <div class="experience-content">
                    <h4>Event Committee</h4>
                    <p>
                        Berpartisipasi dalam kegiatan kepanitiaan,
                        bekerja sama dengan tim, serta mendukung
                        persiapan dan pelaksanaan acara.
                    </p>
                </div>

                <div class="experience-meta">
                    <span>Teamwork</span>
                    <span>Organization</span>
                </div>
            </article>

        </div>
    </div>

    <!-- VOLUNTEER -->
    <div class="experience-category">

        <div class="category-title">
            <span>03</span>
            <h3>Volunteer</h3>
        </div>

        <div class="experience-list">

            <article class="experience-card">
                <div class="experience-card-top">
                    <span class="experience-tag">VOLUNTEER</span>
                    <span class="experience-number">01</span>
                </div>

                <div class="experience-icon">♡</div>

                <div class="experience-content">
                    <h4>Social Activities</h4>
                    <p>
                        Berpartisipasi dalam kegiatan sosial
                        dan aktivitas yang bertujuan memberikan
                        kontribusi positif kepada masyarakat.
                    </p>
                </div>

                <div class="experience-meta">
                    <span>Social Contribution</span>
                    <span>Volunteering</span>
                </div>
            </article>

        </div>
    </div>

</section>


    <!-- CONTACT -->
    <section class="contact section" id="contact">

        <div class="section-label">04 / CONTACT</div>

        <h2>Hubungi Saya</h2>

        <p>
            Silakan hubungi saya melalui informasi kontak berikut.
        </p>

        <div class="contact-list">

            <div class="contact-item">
                <span class="contact-label">EMAIL</span>
                <a href="mailto:citraamanda@gmail.com">
                    citraamanda@gmail.com
                </a>
            </div>

            <div class="contact-item">
                <span class="contact-label">PHONE</span>
                <a href="tel:+6281234567890">
                    +62 812-3456-7890
                </a>
            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <footer>
        <p>© 2026 Citra Ayu Amanda. All rights reserved.</p>
        <p>Personal Portfolio</p>
    </footer>

</body>
</html>
