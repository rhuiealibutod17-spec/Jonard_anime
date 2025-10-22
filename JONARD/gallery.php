<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sample anime gallery data (in real application, fetch from DB)
$gallery = [
    [
        'title' => 'Naruto',
        'img' => 'NARUTO.webp',
        'alt' => 'Naruto'
    ],
    [
        'title' => 'Attack on Titan',
        'img' => 'TITAN.avif',
        'alt' => 'Attack on Titan'
    ],
    [
        'title' => 'One Piece',
        'img' => 'ONE PIECE.avif',
        'alt' => 'One Piece'
    ],
    [
        'title' => 'My Hero Academia',
        'img' => 'HERO.jpg',
        'alt' => 'My Hero Academia'
    ],
    [
        'title' => 'Hunter x Hunter',
        'img' => 'HUNTERX.jpg',
        'alt' => 'Hunter x Hunter'
    ],
    [
        'title' => 'Death Note',
        'img' => 'DEATH.jpg',
        'alt' => 'Death Note'
    ],
    [
        'title' => 'Delicious in Dungeon',
        'img' => 'DUNGEON.jpg',
        'alt' => 'Delicious in Dungeon'
    ],
    [
        'title' => 'Dan Da Dan',
        'img' => 'DANDANDAN.jpg',
        'alt' => 'Dan Da Dan'
    ],
    [
        'title' => 'Steins;Gate',
        'img' => 'STEINS.jpg',
        'alt' => 'Steins;Gate'
    ],
    [
        'title' => 'Rurouni Kenshin',
        'img' => 'KENSHIN.jpg',
        'alt' => 'Rurouni Kenshin'
    ],
    [
        'title' => 'Monster',
        'img' => 'MONSTER.jpg',
        'alt' => 'Monster'
    ],
    [
        'title' => 'Mob Psycho 100',
        'img' => 'MOB.jpg',
        'alt' => 'Mob Psycho 100'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime Gallery - Anime Universe</title>
    <link rel="stylesheet" href="gallery.css">
</head>
<body>
<header>
    <div class="header-container">
        <div class="header-center-group">
            <h1>Anime Universe</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="#">Gallery</a>
                <a href="about.php">About</a>
            </nav>
        </div>
        <div class="button-group">
            <a class="signup-btn" href="signup.php">Sign Up</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</header>

<section class="gallery">
    <h2>Anime Gallery</h2>
    <div class="gallery-grid">
        <?php foreach ($gallery as $item): ?>
            <div class="gallery-item">
                <img src="<?php echo htmlspecialchars($item['img']); ?>"
                     alt="<?php echo htmlspecialchars($item['alt']); ?>">
                <span><?php echo htmlspecialchars($item['title']); ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
document.querySelectorAll('.gallery-item').forEach((item, idx) => {
    // Create popup element
    const popup = document.createElement('div');
    popup.className = 'popup';
    popup.innerHTML = `<strong>${item.querySelector('span').textContent}</strong><br>
        <em>Click anywhere outside to close</em>`;
    item.appendChild(popup);

    item.addEventListener('click', function(e) {
        e.stopPropagation();
        document.querySelectorAll('.gallery-item.active').forEach(el => {
            if(el !== item) el.classList.remove('active');
        });
        item.classList.toggle('active');
    });
});
document.body.addEventListener('click', () => {
    document.querySelectorAll('.gallery-item.active').forEach(el => el.classList.remove('active'));
});
// Handle keyboard accessibility
document.querySelectorAll('.gallery-item').forEach(item => {
    item.tabIndex = 0;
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
<footer>
    <p>&copy; 2025 Anime Universe. All rights reserved.</p>
</footer>
</body>
</html>