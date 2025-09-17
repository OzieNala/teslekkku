<?php
session_start();

// Simple config
const ADMIN_EMAIL = 'admin@otf-roleplay.local';
const ADMIN_PASSWORD = 'V@ult!2025_OTF';

$dataDir = __DIR__ . '/data';
$uploadDir = __DIR__ . '/uploads';
@mkdir($dataDir, 0775, true);
@mkdir($uploadDir, 0775, true);

function read_json($path, $default) {
	if (!file_exists($path)) return $default;
	$d = json_decode(file_get_contents($path), true);
	return is_array($d) ? $d : $default;
}
function write_json($path, $data) {
	$tmp = $path . '.tmp';
	file_put_contents($tmp, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE));
	rename($tmp, $path);
}
function clean_filename($name) {
	$name = preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
	return substr($name, 0, 120);
}

// Handle login
if (isset($_POST['action']) && $_POST['action'] === 'login') {
	$email = trim($_POST['email'] ?? '');
	$pass = $_POST['password'] ?? '';
	if (strcasecmp($email, ADMIN_EMAIL) === 0 && hash_equals(ADMIN_PASSWORD, $pass)) {
		$_SESSION['otf_admin_logged_in'] = true;
		header('Location: admin.php');
		exit;
	} else {
		$err = 'Email atau password salah.';
	}
}

// Handle logout via index (separate file also provided)
if (isset($_GET['logout'])) {
	unset($_SESSION['otf_admin_logged_in']);
	session_destroy();
	header('Location: admin.php');
	exit;
}

$settingsPath = $dataDir . '/settings.json';
$homiesPath = $dataDir . '/homies.json';
$galleryPath = $dataDir . '/gallery.json';
$orgPath = $dataDir . '/org.json';
$rulesPath = $dataDir . '/rules.html';
$aboutPath = $dataDir . '/about.html';
$philosophyPath = $dataDir . '/philosophy.html';
$slogansPath = $dataDir . '/slogans.json';

$defaultSettings = [
	"siteName" => "OTF — Only The Family",
	"tagline" => "Only The Family — Unity Over Everything",
	"discordInvite" => "https://discord.com/invite/your-city",
	"discordWidget" => "https://discord.com/widget?id=000000000000000000&theme=dark",
	"radioEmbed" => "https://example.com/radio-player-embed",
	"logo" => "",
];

$settings = read_json($settingsPath, $defaultSettings);
$homies = read_json($homiesPath, []);
$gallery = read_json($galleryPath, []);
$org = read_json($orgPath, [
	["rank" => "Boss", "desc" => "Pemegang visi. Final call, protect the fam."],
	["rank" => "Underboss", "desc" => "Right hand. Eksekusi rencana, jaga alur."],
	["rank" => "Capo", "desc" => "Lead unit. Bagi tugas, jaga disiplin."],
	["rank" => "Soldier", "desc" => "Operative. Jalan senyap, kerja bersih."],
	["rank" => "Support", "desc" => "Logistik, intel, medis. Backbone operasi."],
]);
$slogans = read_json($slogansPath, ["Family First.", "Respect Earned.", "Shadows Move Silent."]);
$rulesHtml = file_exists($rulesPath) ? file_get_contents($rulesPath) : '';
$aboutHtml = file_exists($aboutPath) ? file_get_contents($aboutPath) : '';
$philosophyHtml = file_exists($philosophyPath) ? file_get_contents($philosophyPath) : '';

$loggedIn = !empty($_SESSION['otf_admin_logged_in']);

// Actions (only when logged in)
if ($loggedIn) {
	// Update Settings
	if (isset($_POST['action']) && $_POST['action'] === 'save_settings') {
		$settings['siteName'] = trim($_POST['siteName'] ?? $settings['siteName']);
		$settings['tagline'] = trim($_POST['tagline'] ?? $settings['tagline']);
		$settings['discordInvite'] = trim($_POST['discordInvite'] ?? $settings['discordInvite']);
		$settings['discordWidget'] = trim($_POST['discordWidget'] ?? $settings['discordWidget']);
		$settings['radioEmbed'] = trim($_POST['radioEmbed'] ?? $settings['radioEmbed']);

		// Logo upload optional
		if (!empty($_FILES['logo']['name']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
			$ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
			if (in_array($ext, ['png','jpg','jpeg','gif','webp'])) {
				$fname = 'logo_' . date('Ymd_His') . '.' . $ext;
				$dest = $uploadDir . '/' . clean_filename($fname);
				if (move_uploaded_file($_FILES['logo']['tmp_name'], $dest)) {
					$settings['logo'] = 'uploads/' . basename($dest);
				}
			}
		}
		write_json($settingsPath, $settings);
		header('Location: admin.php?ok=1'); exit;
	}

	// Add Homie
	if (isset($_POST['action']) && $_POST['action'] === 'add_homie') {
		$homies[] = [
			"name" => trim($_POST['name'] ?? ''),
			"role" => trim($_POST['role'] ?? ''),
			"active" => trim($_POST['active'] ?? ''),
			"bio" => trim($_POST['bio'] ?? ''),
			"quote" => trim($_POST['quote'] ?? ''),
			"avatar" => trim($_POST['avatar'] ?? ''),
		];
		write_json($homiesPath, $homies);
		header('Location: admin.php#homies'); exit;
	}
	// Delete Homie
	if (isset($_POST['action']) && $_POST['action'] === 'del_homie') {
		$idx = intval($_POST['idx'] ?? -1);
		if (isset($homies[$idx])) { array_splice($homies, $idx, 1); write_json($homiesPath, $homies); }
		header('Location: admin.php#homies'); exit;
	}

	// Save Rules/About/Philosophy
	if (isset($_POST['action']) && $_POST['action'] === 'save_texts') {
		file_put_contents($rulesPath, $_POST['rulesHtml'] ?? '');
		file_put_contents($aboutPath, $_POST['aboutHtml'] ?? '');
		file_put_contents($philosophyPath, $_POST['philosophyHtml'] ?? '');
		header('Location: admin.php#content'); exit;
	}

	// Save Org
	if (isset($_POST['action']) && $_POST['action'] === 'save_org') {
		$org = [];
		$rank = $_POST['rank'] ?? [];
		$desc = $_POST['desc'] ?? [];
		for ($i=0; $i<count($rank); $i++) {
			$r = trim($rank[$i]); $d = trim($desc[$i]);
			if ($r === '' && $d === '') continue;
			$org[] = ["rank" => $r, "desc" => $d];
		}
		write_json($orgPath, $org);
		header('Location: admin.php#org'); exit;
	}

	// Save Slogans
	if (isset($_POST['action']) && $_POST['action'] === 'save_slogans') {
		$lines = array_map('trim', explode("\n", $_POST['slogans'] ?? ''));
		$slogans = array_values(array_filter($lines, function($l){ return $l !== ''; }));
		write_json($slogansPath, $slogans);
		header('Location: admin.php#slogan'); exit;
	}

	// Upload Gallery
	if (isset($_POST['action']) && $_POST['action'] === 'upload_gallery') {
		if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
			$ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
			if (in_array($ext, ['png','jpg','jpeg','gif','webp'])) {
				$fname = 'gal_' . date('Ymd_His') . '_' . mt_rand(1000,9999) . '.' . $ext;
				$dest = $uploadDir . '/' . clean_filename($fname);
				if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
					$gallery[] = [
						'path' => 'uploads/' . basename($dest),
						'caption' => trim($_POST['caption'] ?? ''),
						'date' => trim($_POST['date'] ?? ''),
						'location' => trim($_POST['location'] ?? ''),
					];
					write_json($galleryPath, $gallery);
				}
			}
		}
		header('Location: admin.php#gallery'); exit;
	}
	// Delete gallery item
	if (isset($_POST['action']) && $_POST['action'] === 'del_gallery') {
		$idx = intval($_POST['idx'] ?? -1);
		if (isset($gallery[$idx])) {
			$path = __DIR__ . '/' . $gallery[$idx]['path'];
			if (is_file($path)) @unlink($path);
			array_splice($gallery, $idx, 1);
			write_json($galleryPath, $gallery);
		}
		header('Location: admin.php#gallery'); exit;
	}
}

?><!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin — OTF</title>
	<link rel="stylesheet" href="style.css">
	<style>
		.admin { width: 92%; max-width: 1200px; margin: 40px auto; }
		.admin h2 { margin: 30px 0 10px; }
		.panel { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.12); border-radius: 8px; padding: 16px; }
		.row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 760px){ .row { grid-template-columns: 1fr; } }
		label { display: block; font-weight: 600; margin: 8px 0 4px; }
		input[type=text], input[type=url], input[type=password], textarea { width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.18); color: #fff; border-radius: 6px; }
		textarea { min-height: 120px; }
		input[type=file] { color: #fff; }
		.table { width: 100%; border-collapse: collapse; }
		.table th, .table td { border-bottom: 1px solid rgba(255,255,255,0.1); padding: 8px; text-align: left; }
		.small { font-size: 12px; color: #bbb; }
		.topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
		.topbar a { text-decoration: none; color: #fff; }
		hr.sep { border: 0; border-top: 1px solid rgba(255,255,255,0.12); margin: 18px 0; }
	</style>
</head>
<body>
	<div class="admin">
		<div class="topbar">
			<div><a href="index.php">← Kembali ke Website</a></div>
			<div>
				<?php if ($loggedIn): ?>
				<a class="button" href="admin.php?logout=1">Logout</a>
				<?php endif; ?>
			</div>
		</div>

		<?php if (!$loggedIn): ?>
		<div class="panel" style="max-width:420px;margin:60px auto;">
			<h1 style="margin-top:0;">Admin Login</h1>
			<form method="post">
				<input type="hidden" name="action" value="login">
				<label>Email</label>
				<input type="text" name="email" placeholder="admin email" required>
				<label>Password</label>
				<input type="password" name="password" placeholder="password" required>
				<div style="margin-top:12px;">
					<button class="button" type="submit">Login</button>
					<?php if (!empty($err)): ?><span class="small" style="margin-left:8px;color:#f66;"><?php echo htmlspecialchars($err); ?></span><?php endif; ?>
				</div>
			</form>
			<p class="small" style="margin-top:10px;">Hint: gunakan kredensial yang sudah diset.</p>
		</div>
		<?php else: ?>

		<h1 style="margin:10px 0 16px;">Dashboard</h1>

		<!-- Settings -->
		<h2>Settings</h2>
		<form class="panel" method="post" enctype="multipart/form-data">
			<input type="hidden" name="action" value="save_settings">
			<div class="row">
				<div>
					<label>Site Name</label>
					<input type="text" name="siteName" value="<?php echo htmlspecialchars($settings['siteName']); ?>">
				</div>
				<div>
					<label>Tagline</label>
					<input type="text" name="tagline" value="<?php echo htmlspecialchars($settings['tagline']); ?>">
				</div>
				<div>
					<label>Discord Invite URL</label>
					<input type="url" name="discordInvite" value="<?php echo htmlspecialchars($settings['discordInvite']); ?>">
				</div>
				<div>
					<label>Discord Widget URL</label>
					<input type="url" name="discordWidget" value="<?php echo htmlspecialchars($settings['discordWidget']); ?>">
				</div>
				<div>
					<label>Radio Embed URL</label>
					<input type="url" name="radioEmbed" value="<?php echo htmlspecialchars($settings['radioEmbed']); ?>">
				</div>
				<div>
					<label>Logo (optional)</label>
					<input type="file" name="logo" accept="image/*">
					<?php if (!empty($settings['logo'])): ?><div class="small">Current: <a href="<?php echo htmlspecialchars($settings['logo']); ?>" target="_blank">view</a></div><?php endif; ?>
				</div>
			</div>
			<div style="margin-top:12px;"><button class="button" type="submit">Save Settings</button></div>
		</form>

		<!-- Homies -->
		<h2 id="homies">Homies</h2>
		<div class="panel">
			<table class="table">
				<tr><th>#</th><th>Nama</th><th>Role</th><th>Active</th><th>Avatar</th><th></th></tr>
				<?php foreach ($homies as $i => $h): ?>
				<tr>
					<td><?php echo $i+1; ?></td>
					<td><?php echo htmlspecialchars($h['name']); ?></td>
					<td><?php echo htmlspecialchars($h['role']); ?></td>
					<td><?php echo htmlspecialchars($h['active']); ?></td>
					<td><?php echo htmlspecialchars($h['avatar']); ?></td>
					<td>
						<form method="post" onsubmit="return confirm('Hapus homie ini?');" style="display:inline;">
							<input type="hidden" name="action" value="del_homie">
							<input type="hidden" name="idx" value="<?php echo $i; ?>">
							<button class="button" type="submit">Hapus</button>
						</form>
					</td>
				</tr>
				<?php endforeach; ?>
			</table>
			<hr class="sep">
			<form method="post">
				<input type="hidden" name="action" value="add_homie">
				<div class="row">
					<div>
						<label>Nama IC</label>
						<input type="text" name="name" required placeholder="Marcus “Rook” Hayes">
					</div>
					<div>
						<label>Role</label>
						<input type="text" name="role" required placeholder="Lieutenant">
					</div>
					<div>
						<label>Active Time</label>
						<input type="text" name="active" placeholder="19:00 - 01:00 WIB">
					</div>
					<div>
						<label>Avatar URL (opsional)</label>
						<input type="url" name="avatar" placeholder="https://...">
					</div>
					<div style="grid-column: 1/-1;">
						<label>Bio Singkat</label>
						<input type="text" name="bio" placeholder="Calm, tactical...">
					</div>
					<div style="grid-column: 1/-1;">
						<label>Quote</label>
						<input type="text" name="quote" placeholder="We move like shadows, hit like thunder.">
					</div>
				</div>
				<div style="margin-top:12px;"><button class="button" type="submit">Tambah Homie</button></div>
			</form>
		</div>

		<!-- Content: Rules, About, Philosophy -->
		<h2 id="content">Rules / About / Filosofi</h2>
		<form class="panel" method="post">
			<input type="hidden" name="action" value="save_texts">
			<label>Rules (HTML)</label>
			<textarea name="rulesHtml"><?php echo htmlspecialchars($rulesHtml); ?></textarea>
			<label>About / History (HTML)</label>
			<textarea name="aboutHtml"><?php echo htmlspecialchars($aboutHtml); ?></textarea>
			<label>Filosofi & Kode Kehormatan (HTML)</label>
			<textarea name="philosophyHtml"><?php echo htmlspecialchars($philosophyHtml); ?></textarea>
			<div style="margin-top:12px;"><button class="button" type="submit">Save Content</button></div>
		</form>

		<!-- Org -->
		<h2 id="org">Struktur Jabatan</h2>
		<form class="panel" method="post">
			<input type="hidden" name="action" value="save_org">
			<table class="table">
				<tr><th>Rank</th><th>Deskripsi</th></tr>
				<?php foreach ($org as $o): ?>
				<tr>
					<td><input type="text" name="rank[]" value="<?php echo htmlspecialchars($o['rank']); ?>"></td>
					<td><input type="text" name="desc[]" value="<?php echo htmlspecialchars($o['desc']); ?>"></td>
				</tr>
				<?php endforeach; ?>
				<?php for ($i=0;$i<3;$i++): ?>
				<tr>
					<td><input type="text" name="rank[]" placeholder="Rank baru"></td>
					<td><input type="text" name="desc[]" placeholder="Deskripsi"></td>
				</tr>
				<?php endfor; ?>
			</table>
			<div style="margin-top:12px;"><button class="button" type="submit">Save Struktur</button></div>
		</form>

		<!-- Slogans -->
		<h2 id="slogan">Slogan</h2>
		<form class="panel" method="post">
			<input type="hidden" name="action" value="save_slogans">
			<label>Daftar Slogan (1 baris = 1 slogan)</label>
			<textarea name="slogans" style="min-height:120px;"><?php echo htmlspecialchars(implode("\n", $slogans)); ?></textarea>
			<div style="margin-top:12px;"><button class="button" type="submit">Save Slogan</button></div>
		</form>

		<!-- Gallery Upload -->
		<h2 id="gallery">Gallery</h2>
		<div class="panel">
			<table class="table">
				<tr><th>#</th><th>Preview</th><th>Caption</th><th>Date</th><th>Location</th><th></th></tr>
				<?php foreach ($gallery as $i => $g): ?>
				<tr>
					<td><?php echo $i+1; ?></td>
					<td><?php if (!empty($g['path'])): ?><img src="<?php echo htmlspecialchars($g['path']); ?>" style="height:50px;filter:grayscale(1);border-radius:4px;"><?php endif; ?></td>
					<td><?php echo htmlspecialchars($g['caption']); ?></td>
					<td><?php echo htmlspecialchars($g['date']); ?></td>
					<td><?php echo htmlspecialchars($g['location']); ?></td>
					<td>
						<form method="post" onsubmit="return confirm('Hapus foto ini?');" style="display:inline;">
							<input type="hidden" name="action" value="del_gallery">
							<input type="hidden" name="idx" value="<?php echo $i; ?>">
							<button class="button" type="submit">Hapus</button>
						</form>
					</td>
				</tr>
				<?php endforeach; ?>
			</table>
			<hr class="sep">
			<form method="post" enctype="multipart/form-data">
				<input type="hidden" name="action" value="upload_gallery">
				<div class="row">
					<div>
						<label>Foto</label>
						<input type="file" name="photo" accept="image/*" required>
					</div>
					<div>
						<label>Caption</label>
						<input type="text" name="caption" placeholder="Nama Event">
					</div>
					<div>
						<label>Tanggal</label>
						<input type="text" name="date" placeholder="2025-09-17">
					</div>
					<div>
						<label>Lokasi In-Game</label>
						<input type="text" name="location" placeholder="O’Block / City Square">
					</div>
				</div>
				<div style="margin-top:12px;"><button class="button" type="submit">Upload</button></div>
			</form>
		</div>

		<?php endif; ?>
	</div>
</body>
</html> 