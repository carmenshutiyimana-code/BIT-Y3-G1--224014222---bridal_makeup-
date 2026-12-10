<section class="hero">
<div class="hero-copy"><p class="eyebrow">Made for your moment</p><h1>Beautiful products. A bridal look made for you.</h1>
<p>Discover professional makeup services and the carefully chosen products behind your wedding-day glow.</p>
<a class="button" href="?page=book">Book your bridal look</a>
<p class="hero-note">Professional products · Personalised makeup · Your special day</p></div>
<div class="hero-photo">
<img class="hero-image" src="assets/images/bridal-makeup.jpg" alt="Bridal makeup products including eyeshadow palettes, blush, and lipstick">
<span>Beauty in every detail</span></div>
</section>
<section class="section-block"><div class="section-heading"><p class="eyebrow">Meet your beauty team</p><h2>Our artists</h2><p>Talented hands, thoughtful details, and a look that feels like you.</p></div><div class="grid"><?php foreach ($artists as $artist): ?>
<article class="card"><h3><?php echo e($artist['full_name']); ?></h3><p><?php echo e($artist['phone']); ?></p><p>From <?php echo number_format($artist['rate'],2); ?> RWF</p></article>
<?php endforeach; ?></div></section>
<section class="section-block services-section"><div class="section-heading"><p class="eyebrow">Find your finish</p><h2>Beauty for every bridal moment</h2><p>From your first trial to the final touch, choose the service that suits your day.</p></div><label class="search-label" for="service-search">Explore our services</label><input id="service-search" type="search" placeholder="Search makeup services">
<div id="service-results" class="grid"><?php foreach ($services as $service): ?>
<article class="card" data-name="<?php echo e(strtolower($service['name'])); ?>"><h3><?php echo e($service['name']); ?></h3><p><?php echo number_format($service['price'],2); ?> RWF · <?php echo e($service['duration_minutes']); ?> min</p></article>
<?php endforeach; ?></div></section>
