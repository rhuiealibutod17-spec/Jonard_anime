<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Sample featured anime (could fetch from DB in real app)
$featured = [
    [
        'title' => 'Naruto',
        'img' => 'NARUTO.webp',
        'desc' => 'Follow Naruto Uzumaki’s journey from outcast to hero in this legendary ninja adventure.'
    ],
    [
        'title' => 'Attack on Titan',
        'img' => 'TITAN.avif',
        'desc' => 'Experience the epic struggle for survival against monstrous Titans in a world on the brink.'
    ],
    [
        'title' => 'One Piece',
        'img' => 'ONE PIECE.avif',
        'desc' => 'Join Luffy and his crew as they sail the Grand Line in search of the ultimate treasure.'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Anime Universe</title>
    <link rel="stylesheet" href="about.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div class="header-container">
        <div class="header-center-group">
            <h1>Anime Universe</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="gallery.php">Gallery</a>
                <a href="#" class="active">About</a>
            </nav>
        </div>
        <div class="button-group">
            <a class="signup-btn" href="signup.php">Sign Up</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</header>

<section class="about-section">
    <h2>Welcome to Anime Universe!</h2>
    <p class="about-intro">Dive into the world of anime with a vibrant community, stunning galleries, and curated recommendations. Whether you're a long-time fan or just getting started, our website is designed to entertain and inspire you:</p>
    <ul class="about-features">
        <li>🌟 <strong>Explore:</strong> Discover and view beautiful galleries of your favorite anime series.</li>
        <li>🎬 <strong>Featured Previews:</strong> Get a glimpse of top anime with interactive previews below.</li>
        <li>👥 <strong>Join the Community:</strong> Sign up, share your favorites, and connect with fellow fans.</li>
        <li>🧭 <strong>Personalized Experience:</strong> Find new anime to watch and keep track of what you love.</li>
    </ul>
</section>

<section class="featured-anime">
    <h3>Featured Anime</h3>
    <div class="featured-grid">
        <?php foreach ($featured as $anime): ?>
            <div class="featured-item" tabindex="0">
                <img src="<?php echo htmlspecialchars($anime['img']); ?>"
                     alt="<?php echo htmlspecialchars($anime['title']); ?>">
                <div class="featured-overlay">
                    <span class="featured-title"><?php echo htmlspecialchars($anime['title']); ?></span>
                    <p class="featured-desc"><?php echo htmlspecialchars($anime['desc']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<footer>
    <p>&copy; 2025 Anime Universe. All rights reserved.</p>
</footer>
<script>
document.querySelectorAll('.featured-item').forEach(item => {
    item.addEventListener('click', function() {
        item.classList.toggle('active');
        document.querySelectorAll('.featured-item').forEach(other => {
            if (other !== item) other.classList.remove('active');
        });
    });
    item.addEventListener('keydown', function(e) {
        if(e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            item.click();
        }
        if(e.key === 'Escape') {
            item.classList.remove('active');
        }
    });
});
</script>
</body>
</html>