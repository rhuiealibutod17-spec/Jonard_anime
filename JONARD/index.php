<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime Universe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
    <div class="header-container">
        <div class="header-center-group">
            <h1>Anime Universe</h1>
            <nav>
                <a href="#">Home</a>
                <a href="gallery.php">Gallery</a>
                <a href="about.php">About</a>
            </nav>
        </div>
        <div class="button-group">
            <a class="signup-btn" href="signup.php">Sign Up</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</header>

    <section class="featured">
        <h2>Featured Anime</h2>
        <div class="anime-card">
            <img src="DEMON.jpg" alt="Anime">
            <div class="anime-info">
                <h3>Demon Slayer</h3>
                <p>Follow Tanjiro Kamado's journey to save his sister and defeat powerful demons.</p>
            </div>
        </div>
    </section>

    <section class="gallery">
        <h2>Anime Gallery</h2>
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="NARUTO.webp" alt="Naruto">
                <span>Naruto</span>
            </div>
            <div class="gallery-item">
                <img src="TITAN.avif" alt="Attack on Titan">
                <span>Attack on Titan</span>
            </div>
            <div class="gallery-item">
                <img src="ONE PIECE.avif" alt="One Piece">
                <span>One Piece</span>
            </div>
            <div class="gallery-item">
                <img src="HERO.jpg" alt="My Hero Academia">
                <span>My Hero Academia</span>
            </div>
        </div>
    </section>
    <footer>
        <p>&copy; 2025 Anime Universe. All rights reserved.</p>
    </footer>
</body>
</html>