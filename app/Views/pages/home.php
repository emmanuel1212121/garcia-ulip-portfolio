<?= $this->include('layouts/header') ?>
<section class="hero section-pad">
    <div class="eyebrow"><span class="eyebrow-line"></span> Student-led digital studio · 2025</div>
    <div class="hero-grid">
        <h1>Ideas that<br><em>move</em> people.</h1>
        <div class="hero-note"><p>We are a three-person team exploring the space between thoughtful design and useful technology.</p><a class="text-link" href="<?= base_url('about') ?>">Meet the team <span>↗</span></a></div>
    </div>
    <div class="hero-art"><div class="orb orb-one"></div><div class="orb orb-two"></div><div class="art-note">Selected work<br><strong>2024—25</strong></div><div class="art-cross">✳</div></div>
</section>
<section class="intro-strip section-pad"><p class="section-kicker">01 / What we do</p><div><h2>Make the complex<br><span>feel simple.</span></h2><p class="large-copy">From first sketch to final line of code, we build clear digital experiences for people, communities, and the ideas worth sharing.</p></div></section>
<section class="work-section section-pad"><div class="section-heading"><div><p class="section-kicker">02 / Featured projects</p><h2>A few things<br><span>we've made.</span></h2></div><a class="text-link" href="<?= base_url('projects') ?>">View all projects <span>↗</span></a></div><div class="project-grid">
<?php foreach ($featuredProjects as $project): ?>
    <article class="project-card <?= esc($project['color']) ?>"><div class="project-visual"><span class="project-number"><?= esc($project['number']) ?></span><span class="visual-symbol">✦</span></div><div class="project-meta"><div><p class="project-type"><?= esc($project['type']) ?></p><h3><?= esc($project['title']) ?></h3></div><span class="circle-arrow">↗</span></div><p class="project-description"><?= esc($project['description']) ?></p></article>
<?php endforeach; ?>
</div></section>
<section class="quote-section section-pad"><div class="quote-mark">“</div><blockquote>Good work starts by listening<br>closely.</blockquote><p>— Our team principle</p></section>
<?= $this->include('layouts/footer') ?>
