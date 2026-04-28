<?php
/**
 * EcoVerse – Admin Panel
 * View contact form submissions from MongoDB
 * Access: /php/admin.php  (protect with .htaccess in production!)
 */

// ── Simple password protection ──────────────────
$ADMIN_PASS = 'ecoverse2025'; // Change this!
session_start();

if (isset($_POST['admin_pass'])) {
    if ($_POST['admin_pass'] === $ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $loginError = 'Incorrect password.';
    }
}
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

$loggedIn = !empty($_SESSION['admin_logged_in']);

// ── Fetch data from MongoDB ───────────────────────
$contacts      = [];
$newsletter    = [];
$totalContacts = 0;
$totalNewsletter = 0;
$mongoError    = '';

if ($loggedIn) {
    try {
        require_once __DIR__ . '/db.php';
        $col       = getCollection('contacts');
        $nlCol     = getCollection('newsletter');

        $totalContacts    = $col->countDocuments();
        $totalNewsletter  = $nlCol->countDocuments();

        $contacts  = iterator_to_array(
            $col->find([], ['sort' => ['submitted_at' => -1], 'limit' => 50])
        );
        $newsletter = iterator_to_array(
            $nlCol->find([], ['sort' => ['subscribed_at' => -1], 'limit' => 50])
        );
    } catch (Exception $e) {
        $mongoError = $e->getMessage();
    }
}

function fmt($d) {
    if ($d instanceof MongoDB\BSON\UTCDateTime) {
        return $d->toDateTime()->format('d M Y, H:i');
    }
    return '—';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Admin – EcoVerse</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet"/>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'DM Sans',sans-serif;background:#0a2e1a;color:#fff;min-height:100vh}
.topbar{background:rgba(26,92,53,0.9);backdrop-filter:blur(20px);padding:1rem 2rem;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid rgba(74,222,128,0.15);position:sticky;top:0;z-index:100}
.topbar .brand{font-family:'Playfair Display',serif;font-size:1.3rem;background:linear-gradient(135deg,#4ade80,#a3e635);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.topbar a{color:rgba(255,255,255,0.6);text-decoration:none;font-size:0.85rem;padding:0.4rem 0.9rem;border:1px solid rgba(255,255,255,0.15);border-radius:50px;transition:all 0.2s}
.topbar a:hover{color:#4ade80;border-color:#4ade80}
.main{max-width:1200px;margin:0 auto;padding:2rem}
/* Login */
.login-wrap{display:flex;align-items:center;justify-content:center;min-height:80vh}
.login-box{background:rgba(255,255,255,0.04);border:1px solid rgba(74,222,128,0.15);border-radius:1.5rem;padding:3rem;width:100%;max-width:380px;text-align:center}
.login-box h2{font-family:'Playfair Display',serif;color:#4ade80;margin-bottom:0.5rem;font-size:1.6rem}
.login-box p{color:rgba(255,255,255,0.5);font-size:0.85rem;margin-bottom:2rem}
.login-box input{width:100%;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);border-radius:10px;padding:0.85rem 1rem;color:#fff;font-size:1rem;outline:none;margin-bottom:1rem;font-family:'DM Sans',sans-serif}
.login-box input:focus{border-color:#4ade80}
.btn{background:linear-gradient(135deg,#2d9e5f,#4ade80);border:none;color:#fff;padding:0.85rem 2rem;border-radius:50px;font-size:0.95rem;font-weight:600;cursor:pointer;width:100%;transition:all 0.3s}
.btn:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(74,222,128,0.4)}
.error{color:#ef4444;font-size:0.85rem;margin-bottom:1rem}
/* Stats */
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1.5rem;margin-bottom:2.5rem}
.stat-card{background:rgba(255,255,255,0.04);border:1px solid rgba(74,222,128,0.1);border-radius:1.2rem;padding:1.5rem;text-align:center}
.stat-card .num{font-family:'Playfair Display',serif;font-size:2.5rem;font-weight:700;background:linear-gradient(135deg,#4ade80,#a3e635);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.stat-card .lbl{font-size:0.8rem;color:rgba(255,255,255,0.5);margin-top:0.3rem;text-transform:uppercase;letter-spacing:1px}
/* Tables */
.section-title{font-family:'Playfair Display',serif;font-size:1.3rem;color:#4ade80;margin-bottom:1rem;padding-bottom:0.5rem;border-bottom:1px solid rgba(74,222,128,0.15)}
.table-wrap{overflow-x:auto;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:1.2rem;margin-bottom:2.5rem}
table{width:100%;border-collapse:collapse;min-width:700px}
th{background:rgba(74,222,128,0.08);padding:0.9rem 1.2rem;text-align:left;font-size:0.75rem;text-transform:uppercase;letter-spacing:1px;color:#4ade80;font-weight:600;white-space:nowrap}
td{padding:0.9rem 1.2rem;font-size:0.88rem;color:rgba(255,255,255,0.75);border-top:1px solid rgba(255,255,255,0.05);vertical-align:top}
tr:hover td{background:rgba(74,222,128,0.04)}
.badge{display:inline-block;padding:0.25rem 0.6rem;border-radius:50px;font-size:0.72rem;font-weight:600;text-transform:capitalize}
.badge-new{background:rgba(74,222,128,0.12);color:#4ade80;border:1px solid rgba(74,222,128,0.2)}
.badge-read{background:rgba(156,163,175,0.12);color:#9ca3af;border:1px solid rgba(156,163,175,0.2)}
.msg-cell{max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.empty{text-align:center;padding:3rem;color:rgba(255,255,255,0.3);font-size:0.9rem}
.mongo-err{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);border-radius:1rem;padding:1.5rem;color:#ef4444;margin-bottom:2rem;font-size:0.9rem}
.tabs{display:flex;gap:0.5rem;margin-bottom:2rem}
.tab{padding:0.5rem 1.2rem;border-radius:50px;font-size:0.85rem;cursor:pointer;border:1px solid rgba(255,255,255,0.1);color:rgba(255,255,255,0.6);background:transparent;transition:all 0.2s}
.tab.active,.tab:hover{background:linear-gradient(135deg,#1a5c35,#2d9e5f);border-color:#4ade80;color:#fff}
.panel{display:none}.panel.active{display:block}
</style>
</head>
<body>

<div class="topbar">
  <span class="brand">🌿 EcoVerse Admin</span>
  <?php if($loggedIn): ?>
  <div style="display:flex;gap:1rem;align-items:center;">
    <span style="font-size:0.8rem;color:rgba(255,255,255,0.4);">Logged in as Administrator</span>
    <a href="?logout=1">Logout</a>
    <a href="../index.html">← Website</a>
  </div>
  <?php endif; ?>
</div>

<div class="main">

<?php if (!$loggedIn): ?>
<!-- LOGIN FORM -->
<div class="login-wrap">
  <div class="login-box">
    <div style="font-size:3rem;margin-bottom:1rem;">🔐</div>
    <h2>Admin Access</h2>
    <p>Enter the admin password to view EcoVerse submissions.</p>
    <?php if (!empty($loginError)): ?>
      <p class="error">⚠️ <?= htmlspecialchars($loginError) ?></p>
    <?php endif; ?>
    <form method="POST">
      <input type="password" name="admin_pass" placeholder="Admin Password" autofocus required/>
      <button type="submit" class="btn">🔑 Login</button>
    </form>
    <p style="margin-top:1.5rem;font-size:0.75rem;color:rgba(255,255,255,0.3);">Default password: ecoverse2025<br/>Change in admin.php before deployment!</p>
  </div>
</div>

<?php else: ?>
<!-- DASHBOARD -->

<?php if ($mongoError): ?>
<div class="mongo-err">
  <strong>⚠️ MongoDB Connection Error:</strong><br/>
  <?= htmlspecialchars($mongoError) ?><br/><br/>
  <strong>Setup Steps:</strong><br/>
  1. Run: <code>composer require mongodb/mongodb</code><br/>
  2. Ensure MongoDB is running: <code>mongod --dbpath /data/db</code><br/>
  3. Verify URI in db.php matches your installation
</div>
<?php endif; ?>

<div class="stats">
  <div class="stat-card">
    <div class="num"><?= $totalContacts ?></div>
    <div class="lbl">Total Messages</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= $totalNewsletter ?></div>
    <div class="lbl">Newsletter Subscribers</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= count(array_filter((array)$contacts, fn($c) => (string)($c['status'] ?? '') === 'new')) ?></div>
    <div class="lbl">Unread Messages</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= date('d M') ?></div>
    <div class="lbl">Today</div>
  </div>
</div>

<div class="tabs">
  <button class="tab active" onclick="showTab('contacts',this)">📨 Contact Messages</button>
  <button class="tab" onclick="showTab('newsletter',this)">📧 Newsletter Subscribers</button>
</div>

<!-- CONTACTS PANEL -->
<div id="contacts" class="panel active">
  <p class="section-title">Contact Form Submissions (Latest 50)</p>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Topic</th>
          <th>Message</th>
          <th>Organisation</th>
          <th>Newsletter</th>
          <th>Status</th>
          <th>Submitted</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($contacts)): ?>
        <tr><td colspan="10" class="empty">No messages yet. They will appear here once users submit the contact form.</td></tr>
      <?php else: ?>
        <?php foreach ($contacts as $i => $c): ?>
        <tr>
          <td style="color:rgba(255,255,255,0.3);"><?= $i+1 ?></td>
          <td><strong><?= htmlspecialchars((string)($c['name'] ?? '—')) ?></strong></td>
          <td><?= htmlspecialchars((string)($c['email'] ?? '—')) ?></td>
          <td><?= htmlspecialchars((string)($c['phone'] ?? '—')) ?></td>
          <td><span class="badge badge-new"><?= htmlspecialchars((string)($c['topic'] ?? '—')) ?></span></td>
          <td class="msg-cell" title="<?= htmlspecialchars((string)($c['message'] ?? '')) ?>">
            <?= htmlspecialchars((string)($c['message'] ?? '—')) ?>
          </td>
          <td><?= htmlspecialchars((string)($c['organisation'] ?? '—')) ?></td>
          <td><?= ($c['newsletter'] ?? false) ? '✅' : '—' ?></td>
          <td><span class="badge <?= ($c['status'] ?? '') === 'new' ? 'badge-new' : 'badge-read' ?>"><?= htmlspecialchars((string)($c['status'] ?? 'new')) ?></span></td>
          <td style="white-space:nowrap;color:rgba(255,255,255,0.4);"><?= fmt($c['submitted_at'] ?? null) ?></td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- NEWSLETTER PANEL -->
<div id="newsletter" class="panel">
  <p class="section-title">Newsletter Subscribers (Latest 50)</p>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Email</th><th>Source</th><th>Status</th><th>Subscribed At</th></tr>
      </thead>
      <tbody>
      <?php if (empty($newsletter)): ?>
        <tr><td colspan="5" class="empty">No newsletter subscribers yet.</td></tr>
      <?php else: ?>
        <?php foreach ($newsletter as $i => $n): ?>
        <tr>
          <td style="color:rgba(255,255,255,0.3);"><?= $i+1 ?></td>
          <td><?= htmlspecialchars((string)($n['email'] ?? '—')) ?></td>
          <td><?= htmlspecialchars((string)($n['source'] ?? '—')) ?></td>
          <td><span class="badge badge-new"><?= htmlspecialchars((string)($n['status'] ?? 'active')) ?></span></td>
          <td style="white-space:nowrap;color:rgba(255,255,255,0.4);"><?= fmt($n['subscribed_at'] ?? null) ?></td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php endif; ?>
</div>

<script>
function showTab(id, btn) {
  document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  btn.classList.add('active');
}
</script>
</body>
</html>
