
<?php
include 'includes/header.php';

$sql = "SELECT * FROM destinations
        WHERE name LIKE '%Tinuy-an%'
        OR name LIKE '%Enchanted River%'
        OR name LIKE '%Agusan Marsh%'";

$stmt = $pdo->query($sql);
$featured = $stmt->fetchAll();


foreach ($featured as &$destination) {
    $name = strtolower($destination['name']);

    if (strpos($name, 'tinuy-an') !== false) {
        $destination['image'] = 'assets/images/tinuyan_falls.webp';
    } elseif (strpos($name, 'enchanted river') !== false) {
        $destination['image'] = 'assets/images/enchanted_river.webp';
    } elseif (strpos($name, 'agusan marsh') !== false) {
        $destination['image'] = 'assets/images/agusan_marsh.webp';
    }
}
unset($destination);
?>

<style>
.featured-dashboard {
    padding: 30px 0;
}

.featured-dashboard .destination-photo {
    height: 280px;
}

.featured-dashboard .destination-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-image {
    background-image:
        linear-gradient(0deg, #12352b66, transparent 60%),
        url('assets/images/tinuyan_falls.webp') !important;
    background-position: center;
    background-size: cover;
}

.destination-card {
    transition: all .3s ease;
}

.destination-card:hover {
    transform: translateY(-6px);
}

.photo-tag {
    background: white;
    color: #147d63;
}

.featured-title {
    font-size: 2.2rem;
    font-weight: 800;
}

.featured-subtitle {
    color: #71817b;
    margin-bottom: 25px;
}

.destination-card-body {
    padding: 24px;
}

.destination-card-body h3 {
    font-size: 1.4rem;
}

.destination-card-body p {
    line-height: 1.7;
}

@media(max-width:768px) {
    .featured-dashboard .destination-photo {
        height: 230px;
    }
}
</style>

<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-copy">

        <div class="eyebrow">
            ✦ YOUR NEXT ADVENTURE STARTS HERE
        </div>

        <h1>
            Discover the beauty<br>
            of <em>the Philippines.</em>
        </h1>

        <p>
            Explore breathtaking destinations, discover hidden gems,
            and experience the natural beauty of the Philippines.
        </p>

        <a href="destinations.php" class="btn btn-explore">
            Explore destinations ↗
        </a>

        <div class="hero-note">
            <span class="hero-dot"></span>
            Discover unforgettable places and adventures
        </div>

    </div>

    <div class="hero-image" role="img"
         aria-label="Tinuy-an Falls in Bislig City">
        <div class="hero-image-label">
            <span>PHILIPPINE DESTINATIONS</span>
            <strong>Explore the beauty of nature</strong>
        </div>
    </div>

</section>

<!-- STATS SECTION -->
<div class="stats-strip">

    <div>
        <strong>7,000+</strong>
        <span>Beautiful islands</span>
    </div>

    <div>
        <strong>Explore</strong>
        <span>Natural attractions</span>
    </div>

    <div>
        <strong>Adventure</strong>
        <span>Memorable journeys</span>
    </div>

</div>

<!-- DESTINATION DASHBOARD -->
<section class="section-block featured-dashboard">

    <div class="section-heading">

        <div>
            <div class="eyebrow">
                FEATURED DESTINATIONS
            </div>

            <h2 class="featured-title">
                Explore Mindanao's beautiful places
            </h2>

            <p class="featured-subtitle">
                Discover some of the amazing natural attractions
                in Mindanao, Philippines.
            </p>
        </div>

        <a href="destinations.php" class="see-all">
            View all destinations ↗
        </a>

    </div>

    <div class="row g-4">

        <?php foreach ($featured as $d): ?>

            <div class="col-lg-4 col-md-6">

                <div class="destination-card h-100">

                    <div class="destination-photo">

                        <img
                            src="<?= h($d['image']) ?>"
                            alt="<?= h($d['name']) ?>"
                            loading="lazy"
                        >

                        <span class="photo-tag">
                            Featured Destination
                        </span>

                    </div>

                    <div class="destination-card-body">

                        <div class="location-line">
                            ⌖ <?= h($d['location']) ?>
                        </div>

                        <h3>
                            <?= h($d['name']) ?>
                        </h3>

                        <p>
                            <?= h($d['description']) ?>
                        </p>

                        <a
                            href="destination.php?id=<?= (int)$d['id'] ?>"
                            class="card-link"
                        >
                            Explore destination
                            <span>↗</span>
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <?php if (empty($featured)): ?>

        <div class="empty-state">
            <h4>No featured destinations found.</h4>
            <p>
                Please add Tinuy-an Falls, Enchanted River,
                and Agusan Marsh to your database.
            </p>
        </div>

    <?php endif; ?>

</section>

<!-- CTA SECTION -->
<section class="cta-banner">

    <div>

        <div class="eyebrow">
            YOUR TRIP, YOUR STORY
        </div>

        <h2>
            Ready for your next adventure?
        </h2>

        <p>
            Explore beautiful destinations and submit your
            booking request online.
        </p>

    </div>

    <a href="destinations.php" class="btn btn-light">
        Start exploring ↗
    </a>

</section>

<?php include 'includes/footer.php'; ?>
