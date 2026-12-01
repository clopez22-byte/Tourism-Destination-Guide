
<?php
include 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);

$s = $pdo->prepare("SELECT * FROM destinations WHERE id = ?");
$s->execute([$id]);
$d = $s->fetch();

if (!$d) {
    echo '<div class="alert alert-warning">Destination not found.</div>';
    include 'includes/footer.php';
    exit;
}

// Use your uploaded local photos
$name = strtolower($d['name']);

if (strpos($name, 'tinuy-an') !== false) {
    $d['image'] = 'assets/images/tinuyan_falls.webp';
} elseif (strpos($name, 'enchanted river') !== false) {
    $d['image'] = 'assets/images/enchanted_river.webp';
} elseif (strpos($name, 'agusan marsh') !== false) {
    $d['image'] = 'assets/images/agusan_marsh.webp';
}

// Fetch reviews
$r = $pdo->prepare(
    "SELECT reviews.*, users.name
     FROM reviews
     JOIN users ON users.id = reviews.user_id
     WHERE destination_id = ?
     ORDER BY reviews.created_at DESC"
);
$r->execute([$id]);
$reviews = $r->fetchAll();
?>

<style>
.detail-page {
    margin-bottom: 30px;
}

.detail-card {
    background: white;
    border: 1px solid #e5ece8;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0,0,0,.04);
}

.detail-photo {
    width: 100%;
    height: 380px;
    object-fit: cover;
    display: block;
}

.detail-content {
    padding: 35px 30px;
}

.detail-content h1 {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 12px;
}

.detail-info {
    color: #75847c;
    margin-bottom: 17px;
    line-height: 1.8;
}

.detail-description {
    line-height: 1.8;
    color: #75847c;
    margin: 20px 0;
}

.detail-booking-btn {
    display: inline-block;
    background: #147d63;
    color: white;
    text-decoration: none;
    padding: 12px 22px;
    border-radius: 14px;
    font-weight: 800;
}

.detail-booking-btn:hover {
    background: #0d5547;
    color: white;
}

.reviews-heading {
    font-size: 1.8rem;
    font-weight: 800;
    margin: 35px 0 18px;
}

.review-form-card {
    background: white;
    border: 1px solid #e5ece8;
    border-radius: 22px;
    padding: 25px;
    box-shadow: 0 8px 30px rgba(0,0,0,.04);
}

.review-form-card label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
}

.review-form-card select {
    width: 100%;
    margin-bottom: 10px;
}

.review-form-card textarea {
    width: 100%;
    min-height: 75px;
    margin-bottom: 10px;
    resize: vertical;
}

.review-submit {
    width: 100%;
    padding: 12px;
    background: #147d63;
    color: white;
    border: none;
    border-radius: 13px;
    font-weight: 800;
}

.review-submit:hover {
    background: #0d5547;
}

.review-item {
    background: white;
    border: 1px solid #e5ece8;
    border-radius: 18px;
    padding: 20px;
    margin-bottom: 15px;
}

.review-item p {
    margin-top: 10px;
    margin-bottom: 0;
}

.review-rating {
    color: #147d63;
    font-weight: 800;
}

@media(max-width:768px) {
    .detail-photo {
        height: 250px;
    }

    .detail-content {
        padding: 25px 20px;
    }

    .detail-content h1 {
        font-size: 2rem;
    }
}
</style>

<!-- DESTINATION INFORMATION -->
<div class="detail-page">

    <div class="detail-card">

        <!-- DESTINATION PHOTO -->
        <img
            src="<?= h($d['image']) ?>"
            alt="<?= h($d['name']) ?>"
            class="detail-photo"
        >

        <!-- INFORMATION -->
        <div class="detail-content">

            <h1><?= h($d['name']) ?></h1>

            <div class="detail-info">
                <strong>Location:</strong>
                <?= h($d['location']) ?>
            </div>

            <div class="detail-info">
                <strong>Category:</strong>
                <?= h($d['category']) ?>
            </div>

            <p class="detail-description">
                <?= h($d['description']) ?>
            </p>

            <div class="detail-info">
                <strong>Activities:</strong>
                <?= h($d['activities']) ?>
            </div>

            <div class="detail-info">
                <strong>Estimated fee:</strong>
                ₱<?= number_format((float)$d['fee'], 2) ?>
            </div>

            <div class="detail-info">
                <strong>Contact:</strong>
                <?= h($d['contact']) ?>
            </div>

            <?php if (logged_in()): ?>

                <a
                    class="detail-booking-btn"
                    href="booking.php?id=<?= (int)$d['id'] ?>"
                >
                    Request Booking
                </a>

            <?php else: ?>

                <a
                    class="detail-booking-btn"
                    href="login.php"
                >
                    Login to book
                </a>

            <?php endif; ?>

        </div>

    </div>

</div>

<!-- REVIEWS -->
<h2 class="reviews-heading">Reviews</h2>

<!-- REVIEW SUBMISSION -->
<?php if (logged_in()): ?>

    <form
        method="post"
        action="review.php"
        class="review-form-card mb-4"
    >

        <input
            type="hidden"
            name="destination_id"
            value="<?= (int)$id ?>"
        >

        <label for="rating">Rating</label>

        <select
            id="rating"
            name="rating"
            class="form-select"
        >
            <option value="5">5</option>
            <option value="4">4</option>
            <option value="3">3</option>
            <option value="2">2</option>
            <option value="1">1</option>
        </select>

        <textarea
            name="comment"
            class="form-control"
            placeholder="Share your experience"
            required
        ></textarea>

        <button type="submit" class="review-submit">
            Submit review
        </button>

    </form>

<?php else: ?>

    <div class="review-form-card mb-4">

        <p>
            Please log in to submit a review.
        </p>

        <a href="login.php" class="detail-booking-btn">
            Login to review
        </a>

    </div>

<?php endif; ?>

<!-- DISPLAY REVIEWS -->
<?php if (empty($reviews)): ?>

    <div class="review-form-card text-center">
        <p>No reviews yet. Be the first to share your experience!</p>
    </div>

<?php else: ?>

    <?php foreach ($reviews as $review): ?>

        <div class="review-item">

            <div class="review-rating">
                <?= h($review['name']) ?>
                • <?= (int)$review['rating'] ?>/5
            </div>

            <p>
                <?= h($review['comment']) ?>
            </p>

        </div>

    <?php endforeach; ?>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
