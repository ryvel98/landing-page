<!-- HERO -->
<section class="hero">

    <div class="overlay"></div>

    <nav class="navbar">

        <div class="logo">My Adventure</div>

        <ul>
            <li><a href="#about">About</a></li>
            <li><a href="#mountains">Mountains</a></li>
            <li><a href="#gallery">Gallery</a></li>
            <li><a href="#timeline">Timeline</a></li>
        </ul>

    </nav>

    <div class="hero-content">

        <h1>My Adventure</h1>

        <p>
            Exploring mountains, beaches, waterfalls, and beautiful places across East Java.
        </p>

        <div class="hero-btn">
            <a href="#gallery" class="btn-primary">Explore Journey</a>
            <a href="#favorite" class="btn-secondary">View Memories</a>
        </div>

    </div>

    <div class="wave"></div>

</section>


<!-- ABOUT -->
<section class="about" id="about">

    <div class="about-text">

        <span class="section-subtitle">About My Journey</span>

        <h2>
            Every Place Has
            Beautiful Memories
        </h2>

        <p>
            I love exploring nature and discovering beautiful places. Every mountain, beach, waterfall, and hill gives me unforgettable memories and new experiences.
        </p>

        <div class="stats">

            <div class="stat-box">
                <h3>10+</h3>
                <p>Mountains & Hills</p>
            </div>

            <div class="stat-box">
                <h3>15+</h3>
                <p>Beaches</p>
            </div>

            <div class="stat-box">
                <h3>10+</h3>
                <p>Waterfalls</p>
            </div>

            <div class="stat-box">
                <h3>Many</h3>
                <p>Hidden Places</p>
            </div>

        </div>

    </div>

    <div class="about-image">
        <img src="assets/images/about.jpg">
    </div>

</section>


<!-- MOUNTAINS -->
<section class="category-section" id="mountains">

    <div class="section-title">
        <span>Adventure Category</span>
        <h2>Mountains & Peaks</h2>
    </div>

    <div class="mountain-grid">

        <?php foreach($mountains as $m): ?>

            <div class="mountain-card">

                <img src="assets/images/<?= $m['gambar']; ?>">

                <div class="mountain-content">
                    <h3><?= $m['nama']; ?></h3>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>


<!-- HILLS -->
<section class="hill-section">

    <div class="section-title">
        <span>Beautiful Hills</span>
        <h2>Nature Hills</h2>
    </div>

    <div class="hill-grid">

        <?php foreach($hills as $h): ?>

            <div class="hill-card">

                <img src="assets/images/<?= $h['gambar']; ?>">

                <div class="hill-overlay">
                    <h3><?= $h['nama']; ?></h3>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>


<!-- BEACH -->
<section class="beach-section">

    <div class="section-title">
        <span>Beach Destination</span>
        <h2>Beautiful Beaches</h2>
    </div>

    <div class="beach-slider">

        <?php foreach($beaches as $b): ?>

            <div class="beach-card">

                <img src="assets/images/<?= $b['gambar']; ?>">

                <div class="beach-content">
                    <h3><?= $b['nama']; ?></h3>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>


<!-- WATERFALL -->
<section class="waterfall-section">

    <div class="section-title">
        <span>Waterfall Adventure</span>
        <h2>Waterfalls Journey</h2>
    </div>

    <div class="waterfall-grid">

        <?php foreach($waterfalls as $w): ?>

            <div class="waterfall-card">

                <img src="assets/images/<?= $w['gambar']; ?>">

                <div class="waterfall-overlay">
                    <h3><?= $w['nama']; ?></h3>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>


<!-- FAVORITE -->
<section class="favorite" id="favorite">

    <div class="favorite-image">
        <img src="assets/images/kelud.jpg">
    </div>

    <div class="favorite-content">

        <span>Favorite Destination</span>

        <h2>Gunung Kelud</h2>

        <p>
            Gunung Kelud became one of my favorite places because the atmosphere is calm, cold, and full of beautiful scenery.
        </p>

        <p>
            Watching sunrise from the top gives unforgettable memories and peaceful feelings.
        </p>

        <a href="#gallery" class="btn-primary">See Gallery</a>

    </div>

</section>


<!-- GALLERY -->
<section class="gallery" id="gallery">

    <div class="section-title">
        <span>Adventure Gallery</span>
        <h2>Captured Memories</h2>
    </div>

    <div class="gallery-grid">

        <?php foreach($gallery as $g): ?>

            <div class="gallery-item">
                <img src="assets/images/<?= $g; ?>">
            </div>

        <?php endforeach; ?>

    </div>

</section>


<!-- WHY -->
<section class="why-section">

    <div class="section-title">
        <span>Why I Love Adventure</span>
        <h2>Adventure Gives Me</h2>
    </div>

    <div class="why-grid">

        <div class="why-card">
            <i class="fa-solid fa-leaf"></i>
            <h3>Peaceful Mind</h3>
        </div>

        <div class="why-card">
            <i class="fa-solid fa-mountain"></i>
            <h3>New Experiences</h3>
        </div>

        <div class="why-card">
            <i class="fa-solid fa-water"></i>
            <h3>Beautiful Nature</h3>
        </div>

        <div class="why-card">
            <i class="fa-solid fa-heart"></i>
            <h3>Healthy Lifestyle</h3>
        </div>

        <div class="why-card">
            <i class="fa-solid fa-users"></i>
            <h3>New Friends</h3>
        </div>

        <div class="why-card">
            <i class="fa-solid fa-camera"></i>
            <h3>Amazing Memories</h3>
        </div>

    </div>

</section>


<!-- TIMELINE -->
<section class="timeline" id="timeline">

    <div class="section-title">
        <span>Timeline Journey</span>
        <h2>My Adventure Story</h2>
    </div>

    <div class="timeline-container">

        <div class="timeline-box">
            <h3>2023</h3>
            <p>Pantai Gemah</p>
            <p>Bukit Gamping</p>
        </div>

        <div class="timeline-box">
            <h3>2024</h3>
            <p>Kelud</p>
            <p>Slurup</p>
            <p>Dlodo</p>
        </div>

        <div class="timeline-box">
            <h3>2025</h3>
            <p>Wilis</p>
            <p>Jurang Senggani</p>
        </div>

    </div>

</section>


<!-- QUOTE -->
<section class="quote-section">

    <div class="quote-overlay"></div>

    <div class="quote-content">

        <h2>
            “Adventure is collecting memories from beautiful places.”
        </h2>

    </div>

</section>