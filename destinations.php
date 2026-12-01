
<?php
include 'includes/header.php';

$q = trim($_GET['q'] ?? '');

$stmt = $pdo->prepare("
    SELECT * FROM destinations
    WHERE name LIKE ? OR category LIKE ? OR location LIKE ?
    ORDER BY name ASC
");

$stmt->execute(["%$q%", "%$q%", "%$q%"]);
$rows = $stmt->fetchAll();

// Force the exact local photos for the three destinations
foreach ($rows as &$d) {
    $name = strtolower(trim($d['name']));

    if (strpos($name, 'tinuy-an') !== false) {
        $d['image'] = 'assets/images/tinuyan_falls.webp';
    }
    elseif (strpos($name, 'enchanted river') !== false) {
        $d['image'] = 'assets/images/enchanted_river.webp';
    }
    elseif (strpos($name, 'agusan marsh') !== false) {
        $d['image'] = 'assets/images/agusan_marsh.webp';
    }
}
unset($d);
?>

<style>
/* PAGE */
.destination-main {
    padding: 55px 0 80px;
}

.destination-intro {
    text-align: center;
    margin-bottom: 35px;
}

.destination-intro .eyebrow {
    color: #178366;
    font-size: 12px;
    letter-spacing: 2px;
    font-weight: 800;
}

.destination-intro h1 {
    font-size: 42px;
    font-weight: 800;
    color: #20352e;
    margin-top: 12px;
    margin-bottom: 10px;
}

.destination-intro p {
    color: #7b8782;
    max-width: 600px;
    margin: auto;
    line-height: 1.6;
}

/* SEARCH */
.destination-search {
    max-width: 700px;
    margin: 30px auto 45px;
    background: white;
    padding: 10px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    box-shadow: 0 10px 30px rgba(0,0,0,.05);
    border: 1px solid #edf1ee;
}

.destination-search input {
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    padding: 14px 20px;
    border-radius: 50px;
}

.destination-search button {
    border-radius: 50px;
    padding: 14px 25px;
    white-space: nowrap;
}

/* COUNT */
.destination-count {
    color: #7b8782;
    font-size: 14px;
    margin-bottom: 20px;
}

/* CARD */
.destination-card {
    height: 100%;
    background: white;
    border: 1px solid #e7ece8;
    border-radius: 22px;
    overflow: hidden;
    transition: .3s ease;
}

.destination-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,.08);
}

.destination-card-image {
    height: 230px;
    position: relative;
    background: #e7efeb;
    overflow: hidden;
}

.destination-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.destination-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: rgba(255,255,255,.96);
    color: #176d56;
    border-radius: 30px;
    padding: 8px 13px;
    font-size: 12px;
    font-weight: 800;
}

/* CARD BODY */
.destination-card-body {
    padding: 22px;
}

.destination-card-location {
    font-size: 12px;
    font-weight: 700;
    color: #168366;
    margin-bottom: 12px;
}

.destination-card-body h3 {
    font-size: 20px;
    font-weight: 800;
    color: #233831;
    margin-bottom: 12px;
}

.destination-card-body p {
    color: #78857f;
    font-size: 14px;
    line-height: 1.8;
    min-height: 55px;
    margin-bottom: 18px;
}

/* LINK */
.destination-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #edf0ed;
    padding-top: 15px;
    color: #167b60;
    font-weight: 800;
    text-decoration: none;
}

.destination-link:hover {
    color: #104f3e;
}

.destination-link span {
    font-size: 18px;
}

/* MOBILE */
@media(max-width:768px) {
    .destination-main {
        padding: 35px 0 50px;
    }

    .destination-intro h1 {
        font-size: 30px;
    }

    .destination-search {
        border-radius: 20px;
    }

    .destination-card-image {
        height: 220px;
    }
}
</style>

<div class="destination-main">

    <!-- HEADER -->
    <div class="destination-intro">

        <div class="eyebrow">
            EXPLORE THE ISLANDS
        </div>

        <h1>Find your destination</h1>

        <p>
            From peaceful beaches to unforgettable adventures,
            your next favorite place awaits.
        </p>

    </div>

    <!-- SEARCH -->
    <form method="get" class="destination-search">

        <input
            type="text"
            name="q"
            class="form-control"
            value="<?= h($q) ?>"
            placeholder="Search places, categories, locations..."
        >

        <button type="submit" class="btn btn-explore">
            Search ↗
        </button>

    </form>

    <!-- COUNT -->
    <div class="destination-count">
        <?= count($rows) ?> destinations found
    </div>

    <!-- DESTINATION CARDS -->
    <div class="row g-4">

        <?php foreach ($rows as $d): ?>

            <div class="col-lg-4 col-md-6">

                <div class="destination-card">

                    <!-- PHOTO -->
                    <div class="destination-card-image">

                        <img
                            src="<?= h($d['image']) ?>"
                            alt="<?= h($d['name']) ?>"
                            loading="lazy"
                        >

                        <span class="destination-badge">
                            <?= h($d['category'] ?? 'Destination') ?>
                        </span>

                    </div>

                    <!-- CONTENT -->
                    <div class="destination-card-body">

                        <div class="destination-card-location">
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
                            class="destination-link"
                        >
                            <span>View destination</span>
                            <span>↗</span>
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <?php if (empty($rows)): ?>

        <div class="text-center py-5">
            <h3>No destinations found</h3>
            <p>Try another search.</p>
        </div>

    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
