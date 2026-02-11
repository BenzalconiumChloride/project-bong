<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/landing.css">
<style>
    /* Aggressive fix for centering and width */
    .game-area-container {
        max-width: 1200px !important;
        margin: 0 auto !important;
        width: 100% !important;
        display: block !important;
    }

    .hero-section {
        width: 100% !important;
        max-width: 1200px !important;
        margin: 0 auto !important;
        height: auto !important;
        min-height: auto !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        box-sizing: border-box !important;
    }

    .hero-content {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 auto !important;
        padding: 0 !important;
    }

    .game-cards-container {
        width: 100% !important;
        display: flex !important;
        justify-content: center !important;
        gap: 20px !important;
        margin-top: 20px !important;
    }

    .landing-card {
        margin-bottom: 20px;
        flex: 0 1 320px;
    }
</style>
<?php include 'navbar.php'; ?>
<div class="game-area-container">

    <div class="hero-section">
        <i class="fas fa-shapes shape shape-1"></i>
        <i class="fas fa-star shape shape-2"></i>
        <i class="fas fa-puzzle-piece shape shape-3"></i>
        <i class="fas fa-gamepad shape shape-4"></i>

        <div class="hero-content">
            <h1 class="hero-title">Welcome to DepEd Games!</h1>
            <p class="hero-subtitle">
                Embark on an exciting journey of learning! Practice reading, spelling, and math skills through fun
                and interactive games designed just for you.
            </p>

            <div class="game-cards-container">
                <a href="reading_adventure.php" class="landing-card reading-card">
                    <div class="card-image">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <div class="card-content">
                        <h2 class="card-title">Reading Adventure</h2>
                        <p class="card-desc">Master phonics, sight words, and spelling with our interactive reading
                            challenges.</p>
                        <span class="card-btn">Play Now</span>
                    </div>
                </a>

                <a href="math_adventure.php" class="landing-card math-card">
                    <div class="card-image">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <div class="card-content">
                        <h2 class="card-title">Math Adventure</h2>
                        <p class="card-desc">Sharpen your math skills with addition, subtraction, multiplication,
                            and more!</p>
                        <span class="card-btn">Play Now</span>
                    </div>
                </a>
            </div>


        </div>
    </div>

    <div class="analytics-banner">
        <i class="fas fa-chart-line shape shape-1" style="opacity: 0.15"></i>
        <div class="analytics-content">
            <h2>Track Your Progress</h2>
            <p>See how much you've learned and check your scores!</p>
            <a href="analytics.php" class="analytics-btn">
                <i class="fas fa-chart-pie"></i> View Analytics
            </a>
        </div>
    </div>
</div>