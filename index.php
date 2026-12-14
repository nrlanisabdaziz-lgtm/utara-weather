<?php
// Utara Weather - Branch 01: Project Setup
// This is the main entry point for the PHP website.

$pageTitle = "Utara Weather";
$currentYear = date("Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Utara Weather - Live weather and 7-day forecast for Pulau Pinang and Kedah.">
    <title><?php echo htmlspecialchars($pageTitle); ?> | Pulau Pinang &amp; Kedah</title>

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Main JavaScript -->
    <script src="js/script.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Utara Weather home">
            <span class="brand-icon" aria-hidden="true">☁️</span>
            <span class="brand-text">
                <strong>Utara Weather</strong>
                <small>Pulau Pinang · Kedah</small>
            </span>
        </a>
    </header>

    <main class="setup-message">
        <p class="eyebrow">PROJECT SETUP</p>
        <h1>Welcome to <span>Utara Weather</span></h1>
        <p>
            Your weather website project is ready to be developed.
            The dashboard, location search, live weather and 7-day forecast
            will be added in the next development branches.
        </p>
        <div class="setup-status">
            <span class="status-dot" aria-hidden="true"></span>
            Project structure loaded successfully
        </div>
    </main>

    <footer class="site-footer">
        <p>&copy; <?php echo $currentYear; ?> Utara Weather. All rights reserved.</p>
    </footer>
</body>
</html>
