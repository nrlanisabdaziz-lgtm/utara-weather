<?php
// Utara Weather - Branch 02: Weather Dashboard UI
$pageTitle = "Utara Weather";
$currentYear = date("Y");

// Temporary display data. Live API data will be added in a later branch.
$weather = [
    "location" => "George Town, Pulau Pinang",
    "temperature" => 29,
    "condition" => "Partly Cloudy",
    "feels_like" => 32,
    "humidity" => 78,
    "wind_speed" => 12
];

$forecast = [
    ["day" => "Mon", "date" => "16 Dec", "icon" => "🌦️", "condition" => "Showers", "high" => 30, "low" => 24],
    ["day" => "Tue", "date" => "17 Dec", "icon" => "⛅", "condition" => "Partly cloudy", "high" => 31, "low" => 24],
    ["day" => "Wed", "date" => "18 Dec", "icon" => "🌧️", "condition" => "Rain", "high" => 29, "low" => 23],
    ["day" => "Thu", "date" => "19 Dec", "icon" => "☁️", "condition" => "Cloudy", "high" => 30, "low" => 24],
    ["day" => "Fri", "date" => "20 Dec", "icon" => "☀️", "condition" => "Sunny", "high" => 32, "low" => 25],
    ["day" => "Sat", "date" => "21 Dec", "icon" => "🌦️", "condition" => "Showers", "high" => 30, "low" => 24],
    ["day" => "Sun", "date" => "22 Dec", "icon" => "⛅", "condition" => "Partly cloudy", "high" => 31, "low" => 25]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Utara Weather - Weather dashboard for Pulau Pinang and Kedah.">
    <title><?php echo htmlspecialchars($pageTitle); ?> | Weather Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <a class="brand" href="index.php" aria-label="Utara Weather home">
                <span class="brand-mark" aria-hidden="true">☁</span>
                <span class="brand-copy">
                    <strong>Utara Weather</strong>
                    <small>Your Northern Malaysia weather buddy</small>
                </span>
            </a>

            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle navigation" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <nav class="main-nav" id="mainNav" aria-label="Main navigation">
                <a class="nav-link active" href="#home">Home</a>
                <a class="nav-link" href="#forecast">Forecast</a>
                <a class="nav-link" href="#locations">Locations</a>
                <a class="nav-link" href="#about">About</a>
            </nav>
            <div class="header-note"><span class="tiny-sun">✦</span> Weather made lovely</div>
        </header>

        <main id="home">
            <section class="welcome-row">
                <div>
                    <p class="eyebrow">NORTHERN MALAYSIA WEATHER</p>
                    <h1>Good day, sunshine! <span aria-hidden="true">☀️</span></h1>
                    <p class="welcome-text">A little forecast to brighten your day.</p>
                </div>
                <div class="date-pill"><span aria-hidden="true">📅</span> <span id="todayLabel">Your local weather guide</span></div>
            </section>

            <section class="dashboard-grid" aria-label="Current weather dashboard">
                <article class="hero-card">
                    <div class="hero-topline">
                        <div>
                            <p class="card-kicker">CURRENT WEATHER</p>
                            <h2><?php echo htmlspecialchars($weather["location"]); ?></h2>
                            <p class="updated-label">Live data will be connected in a later phase</p>
                        </div>
                        <span class="location-pin" aria-hidden="true">📍</span>
                    </div>

                    <div class="hero-weather">
                        <div class="temperature-block">
                            <div class="temperature"><?php echo (int)$weather["temperature"]; ?><span>°C</span></div>
                            <p class="condition"><?php echo htmlspecialchars($weather["condition"]); ?></p>
                            <p class="feels">Feels like <?php echo (int)$weather["feels_like"]; ?>°C</p>
                        </div>
                        <div class="weather-art" aria-label="Cartoon sun behind a cloud" role="img">
                            <span class="sun-art">☀️</span>
                            <span class="cloud-art">☁️</span>
                            <span class="sparkle sparkle-one">✦</span>
                            <span class="sparkle sparkle-two">✧</span>
                        </div>
                    </div>
                    <div class="hero-bottom">
                        <span>☀️ A lovely day to plan ahead</span>
                        <span class="demo-label">SAMPLE DATA</span>
                    </div>
                </article>

                <aside class="side-column">
                    <section class="location-card" id="locations">
                        <div class="section-heading">
                            <div>
                                <p class="card-kicker">WEATHER AREA</p>
                                <h2>Our locations</h2>
                            </div>
                            <span class="heading-icon">🧭</span>
                        </div>
                        <div class="region-chip"><span>📍</span><span>Pulau Pinang</span><b>5 areas</b></div>
                        <div class="region-chip"><span>📍</span><span>Kedah</span><b>5 areas</b></div>
                        <p class="small-note">Weather coverage for the northern region of Malaysia.</p>
                    </section>

                    <section class="details-card">
                        <div class="section-heading">
                            <div>
                                <p class="card-kicker">TODAY'S DETAILS</p>
                                <h2>Weather details</h2>
                            </div>
                            <span class="heading-icon">🌷</span>
                        </div>
                        <div class="detail-list">
                            <div class="detail-item">
                                <span class="detail-icon">🌡️</span>
                                <span class="detail-name">Feels like</span>
                                <strong><?php echo (int)$weather["feels_like"]; ?>°C</strong>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">💧</span>
                                <span class="detail-name">Humidity</span>
                                <strong><?php echo (int)$weather["humidity"]; ?>%</strong>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">🍃</span>
                                <span class="detail-name">Wind speed</span>
                                <strong><?php echo (int)$weather["wind_speed"]; ?> km/h</strong>
                            </div>
                        </div>
                    </section>
                </aside>
            </section>

            <section class="forecast-section" id="forecast">
                <div class="section-heading forecast-heading">
                    <div>
                        <p class="card-kicker">PLAN YOUR WEEK</p>
                        <h2>7-Day Forecast <span aria-hidden="true">🌈</span></h2>
                        <p class="section-subtitle">A little look at the days ahead.</p>
                    </div>
                    <span class="forecast-caption">George Town · Sample forecast</span>
                </div>

                <div class="forecast-grid">
                    <?php foreach ($forecast as $index => $day): ?>
                        <article class="forecast-card <?php echo $index === 0 ? "today-card" : ""; ?>">
                            <p class="forecast-day"><?php echo htmlspecialchars($day["day"]); ?></p>
                            <p class="forecast-date"><?php echo htmlspecialchars($day["date"]); ?></p>
                            <div class="forecast-icon" aria-hidden="true"><?php echo $day["icon"]; ?></div>
                            <p class="forecast-condition"><?php echo htmlspecialchars($day["condition"]); ?></p>
                            <div class="forecast-temperatures">
                                <strong><?php echo (int)$day["high"]; ?>°</strong>
                                <span><?php echo (int)$day["low"]; ?>°</span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <p class="data-disclaimer">Forecast values shown are sample placeholders for the dashboard design, not actual weather predictions.</p>
            </section>

            <section class="about-strip" id="about">
                <div class="about-icon" aria-hidden="true">💜</div>
                <div>
                    <h2>Weather updates for the Northern Region</h2>
                    <p>Utara Weather is designed to make local weather information for Pulau Pinang and Kedah simple, friendly and easy to explore.</p>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <span>© <?php echo $currentYear; ?> Utara Weather</span>
            <span>Made with care for Pulau Pinang &amp; Kedah <span aria-hidden="true">💜</span></span>
        </footer>
    </div>
</body>
</html>
