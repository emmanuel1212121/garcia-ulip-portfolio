<?= $this->include('layouts/header') ?>
<section class="page-hero section-pad compact"><p class="section-kicker">Our work</p><h1>Selected<br><em>projects.</em></h1><p class="page-lead">A growing archive of experiments, class work, and collaborations built with care.</p></section>
<section class="all-projects section-pad"><div class="project-list-head"><span>Project</span><span>Type</span><span>Focus</span></div>
<?php foreach ($projects as $project): ?>
<article class="project-row"><div class="row-title"><span class="project-number"><?= esc($project['number']) ?></span><div><h2><?= esc($project['title']) ?></h2><p><?= esc($project['description']) ?></p></div></div><div class="row-type"><?= esc($project['type']) ?></div><div class="row-tags"><?php foreach ($project['tags'] as $tag): ?><span><?= esc($tag) ?></span><?php endforeach; ?></div><span class="row-arrow">↗</span></article>
<?php endforeach; ?>
</section>
<?= $this->include('layouts/footer') ?>
