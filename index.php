<?php
session_start();

// Ensure runtime directories exist
$requiredDirs = [__DIR__ . '/data', __DIR__ . '/uploads'];
foreach ($requiredDirs as $dir) {
	if (!is_dir($dir)) {
		@mkdir($dir, 0775, true);
	}
}

// Helper to read JSON safely with defaults
function read_json($path, $default) {
	if (!file_exists($path)) return $default;
	$json = file_get_contents($path);
	$data = json_decode($json, true);
	return is_array($data) ? $data : $default;
}

// Helper to read HTML/text safely
function read_text($path, $default = '') {
	if (!file_exists($path)) return $default;
	return file_get_contents($path);
}

// Default data
$defaultSettings = [
	"siteName" => "OTF — Only The Family",
	"tagline" => "Only The Family — Unity Over Everything",
	"discordInvite" => "https://discord.com/invite/your-city",
	"discordWidget" => "https://discord.com/widget?id=000000000000000000&theme=dark",
	"radioEmbed" => "https://example.com/radio-player-embed",
	"logo" => "",
];
$settings = read_json(__DIR__ . '/data/settings.json', $defaultSettings);

$homies = read_json(__DIR__ . '/data/homies.json', [
	[
		"name" => "Marcus \"Rook\" Hayes",
		"role" => "Lieutenant",
		"active" => "19:00 - 01:00 WIB",
		"bio" => "Calm, tactical. Jalan senyap, pukul petir.",
		"quote" => "We move like shadows, hit like thunder.",
		"avatar" => ""
	],
	[
		"name" => "Lila \"Vex\" Santana",
		"role" => "Quartermaster",
		"active" => "Random hours",
		"bio" => "Hacker/tech. Semua device, tunduk.",
		"quote" => "If it’s connected, I can make it forget.",
		"avatar" => ""
	],
]);

$rulesHtml = read_text(__DIR__ . '/data/rules.html',
	"<ol>\n" .
	"<li>No IRL hate. Keep it in-character, keep it real.</li>\n" .
	"<li>No metagaming. Info OOC bukan buat IC. Respect the line.</li>\n" .
	"<li>Respect consent. Skena dewasa? Pastikan semua setuju.</li>\n" .
	"<li>No griefing. Kita crew berkelas, bukan chaos kids.</li>\n" .
	"</ol>\n<p><strong>Pelanggaran serius akan kena ban permanen.</strong></p>"
);

$aboutHtml = read_text(__DIR__ . '/data/about.html',
	"<h3>2018 — Origin Story</h3><p>Di pojok kota yang selalu terlelap, beberapa fam ketemu visi sama: family first, hustle clean. Dari obrolan larut malam lahir OTF — bukan sekadar kru, tapi keluarga.</p>" .
	"<h3>2019 — First Ops</h3><p>Operasi pertama low-profile, precise. Kita belajar ritme kota, bangun jaringan, dan jaga integritas. Respect is earned, not asked.</p>" .
	"<h3>2021 — Rebrand</h3><p>Nama bergema, tapi arah kita bikin lebih tajam. O’Block jadi markah jalan, OTF jadi standar disiplin.</p>" .
	"<h3>2024 — Active Era</h3><p>Semakin solid. Struktur rapi, komunikasi berlapis, dan setiap langkah ada maksudnya. Unity over everything.</p>"
);

$org = read_json(__DIR__ . '/data/org.json', [
	["rank" => "Boss", "desc" => "Pemegang visi. Final call, protect the fam."],
	["rank" => "Underboss", "desc" => "Right hand. Eksekusi rencana, jaga alur."],
	["rank" => "Capo", "desc" => "Lead unit. Bagi tugas, jaga disiplin."],
	["rank" => "Soldier", "desc" => "Operative. Jalan senyap, kerja bersih."],
	["rank" => "Support", "desc" => "Logistik, intel, medis. Backbone operasi."],
]);

$philosophyHtml = read_text(__DIR__ . '/data/philosophy.html',
	"<p><strong>Loyalty</strong> — Family dulu, selalu. Kita jaga satu sama lain.</p>" .
	"<p><strong>Respect</strong> — Hormati waktu, ruang, dan proses. Respect is earned.</p>" .
	"<p><strong>Discipline</strong> — Struktur, timing, eksekusi bersih. No sloppiness.</p>" .
	"<p><strong>Secrecy</strong> — Bicara seperlunya. Ops bicara lewat hasil.</p>"
);

$slogans = read_json(__DIR__ . '/data/slogans.json', [
	"Family First.",
	"Respect Earned.",
	"Shadows Move Silent.",
	"Keep it real, move precise.",
]);

$gallery = read_json(__DIR__ . '/data/gallery.json', [
	// { path, caption, date, location }
]);

$isAdmin = !empty($_SESSION['otf_admin_logged_in']);

// Dynamic stats
$membersCount = count($homies);
$galleryCount = count($gallery);
$yearsActive = max(1, (int)date('Y') - 2018 + 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>OTF — Only The Family</title>
	<link rel="stylesheet" href="style.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&display=swap" rel="stylesheet">
</head>
<body>
	<header class="navbar">
		<div class="nav-left">
			<a href="#home" class="brand">O'Block</a>
		</div>
		<nav class="nav-right">
			<a href="#home">Home</a>
			<a href="#homies">Homies</a>
			<a href="#rules">Rules</a>
			<a href="#about">About</a>
			<a href="#gallery">Gallery</a>
			<a href="#discord">Discord/Radio</a>
			<a href="#org">Struktur</a>
			<a href="#creed">Filosofi</a>
			<a href="#slogan">Slogan</a>
			<a href="admin.php" title="Admin" class="admin-link" aria-label="Admin Login">
				<span class="icon-login" aria-hidden="true">⚪</span>
			</a>
			<?php if ($isAdmin): ?>
			<a href="logout.php" class="logout-link">Logout</a>
			<?php endif; ?>
		</nav>
	</header>

	<section id="home" class="section hero">
		<div class="hero-bg" style="background-image:url('https://images.unsplash.com/photo-1467269204594-9661b134dd2b?q=80&w=1920&auto=format&fit=crop');"></div>
		<div class="hero-overlay"></div>
		<div class="hero-content fade-in">
			<div class="logo-wrap">
				<?php if (!empty($settings['logo'])): ?>
				<img src="<?php echo htmlspecialchars($settings['logo']); ?>" alt="OTF Logo" class="logo">
				<?php else: ?>
				<div class="logo-mono">OTF</div>
				<?php endif; ?>
			</div>
			<h1 class="tagline"><?php echo htmlspecialchars($settings['tagline']); ?></h1>
			<a class="cta" href="<?php echo htmlspecialchars($settings['discordInvite']); ?>" target="_blank" rel="noopener">Join The Family</a>
		</div>
	</section>

	<!-- Moving ticker with slogans -->
	<div class="ticker">
		<div class="track">
			<?php foreach (array_merge($slogans, $slogans) as $s): ?>
			<span class="tick"><?php echo htmlspecialchars($s); ?></span>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- Quick stats row -->
	<section class="section container">
		<div class="stats-row reveal">
			<div class="stat-card">
				<div class="stat-num"><?php echo $membersCount; ?></div>
				<div class="stat-label">Members</div>
			</div>
			<div class="stat-card">
				<div class="stat-num"><?php echo $galleryCount; ?></div>
				<div class="stat-label">Gallery</div>
			</div>
			<div class="stat-card">
				<div class="stat-num"><?php echo $yearsActive; ?>+</div>
				<div class="stat-label">Years Active</div>
			</div>
		</div>
	</section>

	<section id="homies" class="section container">
		<h2 class="section-title">Homies <span class="badge"><?php echo count($homies); ?></span></h2>
		<div class="grid homies-grid">
			<?php foreach ($homies as $h): ?>
			<div class="card homie-card reveal tilt">
				<div class="avatar" style="background-image:url('<?php echo $h['avatar'] ? htmlspecialchars($h['avatar']) : 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?q=80&w=600&auto=format&fit=crop'; ?>');"></div>
				<div class="homie-info">
					<h3 class="homie-name"><?php echo htmlspecialchars($h['name']); ?></h3>
					<p class="homie-role"><?php echo htmlspecialchars($h['role']); ?> • <span class="active"><?php echo htmlspecialchars($h['active'] ?? ''); ?></span></p>
					<p class="homie-bio"><?php echo htmlspecialchars($h['bio']); ?></p>
					<blockquote class="homie-quote">“<?php echo htmlspecialchars($h['quote']); ?>”</blockquote>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- Highlights section for extra flavor -->
	<section class="section container">
		<h2 class="section-title">Highlights</h2>
		<div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(240px,1fr));">
			<div class="card reveal">
				<div class="homie-info">
					<h3 style="margin:0 0 8px;">Low-Profile Ops</h3>
					<p class="muted">We move silent, strike precise. No collateral, just results.</p>
				</div>
			</div>
			<div class="card reveal">
				<div class="homie-info">
					<h3 style="margin:0 0 8px;">Layered Comms</h3>
					<p class="muted">Stacked channels, coded cues. Keep it tight, keep it clean.</p>
				</div>
			</div>
			<div class="card reveal">
				<div class="homie-info">
					<h3 style="margin:0 0 8px;">City Presence</h3>
					<p class="muted">Urban vibe, monochrome drip. Respect earned, never begged.</p>
				</div>
			</div>
		</div>
	</section>

	<section id="rules" class="section container">
		<h2 class="section-title">Rules</h2>
		<div class="rules-box reveal">
			<?php echo $rulesHtml; ?>
		</div>
	</section>

	<section id="about" class="section container">
		<h2 class="section-title">About / History</h2>
		<div class="timeline reveal">
			<?php echo $aboutHtml; ?>
		</div>
	</section>

	<section id="gallery" class="section container">
		<h2 class="section-title">Gallery</h2>
		<div class="masonry">
			<?php if (empty($gallery)): ?>
			<p class="muted">Belum ada foto. Admin bisa upload via panel.</p>
			<?php else: foreach ($gallery as $g): ?>
			<figure class="masonry-item reveal">
				<img src="<?php echo htmlspecialchars($g['path']); ?>" alt="<?php echo htmlspecialchars($g['caption']); ?>" data-caption="<?php echo htmlspecialchars($g['caption']); ?> — <?php echo htmlspecialchars($g['date']); ?> — <?php echo htmlspecialchars($g['location']); ?>">
				<figcaption><?php echo htmlspecialchars($g['caption']); ?></figcaption>
			</figure>
			<?php endforeach; endif; ?>
		</div>
	</section>

	<section id="discord" class="section container">
		<h2 class="section-title">Radio Kota</h2>
		<div class="radio-card reveal">
			<div class="radio-header">Channel</div>
			<div class="radio-frequency">69.96</div>
			<div class="radio-unit">MHz</div>
			<div class="radio-presets">
				<span class="chip">68.30</span>
				<span class="chip">69.96</span>
				<span class="chip">71.10</span>
			</div>
			<div class="radio-actions">
				<button class="button">Tune In</button>
			</div>
			<div class="wave" aria-hidden="true"></div>
		</div>
	</section>

	<section id="org" class="section container">
		<h2 class="section-title">Struktur Jabatan</h2>
		<div class="org-list">
			<?php foreach ($org as $o): ?>
			<div class="org-card reveal">
				<div class="org-rank"><?php echo htmlspecialchars($o['rank']); ?></div>
				<div class="org-desc"><?php echo htmlspecialchars($o['desc']); ?></div>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section id="creed" class="section container">
		<h2 class="section-title">Filosofi & Kode Kehormatan</h2>
		<div class="creed-box reveal">
			<?php echo $philosophyHtml; ?>
		</div>
	</section>

	<section id="slogan" class="section container">
		<h2 class="section-title">Slogan & Gaya Operasi</h2>
		<ul class="slogan-list reveal">
			<?php foreach ($slogans as $s): ?>
			<li><?php echo htmlspecialchars($s); ?></li>
			<?php endforeach; ?>
		</ul>
		<p class="muted">Low-profile, layered comms, structured ops, no collateral damage.</p>
	</section>

	<footer class="footer">
		<p>© <?php echo date('Y'); ?> OTF / Only The Family — Keep it real, keep it clean.</p>
	</footer>

	<div id="lightbox" class="lightbox" aria-hidden="true">
		<div class="lightbox-backdrop"></div>
		<div class="lightbox-content">
			<img id="lightbox-image" alt="Preview">
			<div id="lightbox-caption" class="lightbox-caption"></div>
			<button id="lightbox-close" class="button close">Close</button>
		</div>
	</div>

	<button id="backToTop" class="back-to-top" aria-label="Back to top" title="Back to top">
		<span class="arrow-up">▲</span>
	</button>
	<script src="script.js"></script>
</body>
</html> 