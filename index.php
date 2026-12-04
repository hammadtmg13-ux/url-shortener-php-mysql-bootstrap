<?php
require_once 'config.php';
$links = get_links($pdo);
$stats = get_stats($pdo);
$shortened = isset($_GET['shortened']) ? $_GET['shortened'] : null;
$deleted = isset($_GET['deleted']);
$error = isset($_GET['error']) ? $_GET['error'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LinkShort - URL Shortener with Click Analytics</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-dark">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand fw-bold" href="index.php"><span class="logo-dot"></span> LinkShort</a>
    <div class="d-flex align-items-center gap-3">
      <span class="nav-link text-white-50 d-none d-md-inline">Shorten. Share. Track.</span>
      <div class="user-chip"><span class="avatar">HK</span> Hammad Khan</div>
    </div>
  </div>
</nav>

<div class="container py-4">
  <?php if ($shortened): ?>
  <div class="alert alert-success d-flex justify-content-between align-items-center" role="alert">
    <span>Your short link is ready: <strong>linkshort.ly/<?php echo htmlspecialchars($shortened); ?></strong></span>
    <button class="btn btn-sm btn-outline-success copy-btn" data-copy="https://linkshort.ly/<?php echo htmlspecialchars($shortened); ?>">Copy</button>
  </div>
  <?php endif; ?>
  <?php if ($deleted): ?>
  <div class="alert alert-info" role="alert">Link deleted.</div>
  <?php endif; ?>
  <?php if ($error): ?>
  <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-num" id="statLinks"><?php echo $stats['total_links']; ?></div><div class="stat-label">Links shortened</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-num" id="statClicks"><?php echo number_format($stats['total_clicks']); ?></div><div class="stat-label">Total clicks</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-num" id="statAliases"><?php echo $stats['custom_aliases']; ?></div><div class="stat-label">Custom aliases</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-num" id="statToday"><?php echo $stats['clicks_today']; ?></div><div class="stat-label">Clicks today</div></div></div>
  </div>

  <div class="card shorten-card mb-4">
    <div class="card-body">
      <h5 class="mb-3">Shorten a new link</h5>
      <form class="row g-2" id="shortenForm" method="post" action="shorten.php">
        <div class="col-md-6">
          <input type="url" class="form-control" name="long_url" id="longUrl" placeholder="Paste a long URL, e.g. https://example.com/a/very/long/page" required>
        </div>
        <div class="col-md-3">
          <input type="text" class="form-control" name="custom_alias" id="customAlias" placeholder="Custom alias (optional)" maxlength="20" pattern="[A-Za-z0-9_-]{1,20}" title="Letters, numbers, dashes and underscores only">
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn btn-shorten w-100">Shorten Link</button>
        </div>
      </form>
      <p class="text-muted small mt-2 mb-0">Leave the alias empty and LinkShort generates a random 6 character code. Short links look like linkshort.ly/<span id="aliasHint">aB3xK9</span></p>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">My Links</h5>
    <span class="text-muted small">Top link: <strong class="text-info"><?php echo htmlspecialchars($stats['top_link']['title']); ?></strong> with <?php echo $stats['top_link']['clicks']; ?> clicks</span>
  </div>

  <div class="card table-card">
    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle mb-0" id="linksTable">
        <thead>
          <tr>
            <th>Short URL</th>
            <th>Destination</th>
            <th>Clicks</th>
            <th>Created</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($links as $link): ?>
          <tr data-link-id="<?php echo $link['id']; ?>">
            <td>
              <a class="short-url" href="redirect.php?code=<?php echo htmlspecialchars($link['code']); ?>" target="_blank">linkshort.ly/<?php echo htmlspecialchars($link['code']); ?></a>
              <?php if (!empty($link['alias'])): ?><span class="badge alias-badge">custom</span><?php endif; ?>
              <div class="text-muted small"><?php echo htmlspecialchars($link['title']); ?></div>
            </td>
            <td><span class="long-url" title="<?php echo htmlspecialchars($link['long_url']); ?>"><?php echo htmlspecialchars($link['long_url']); ?></span></td>
            <td><span class="badge clicks-badge"><?php echo number_format($link['clicks']); ?></span></td>
            <td class="text-muted small"><?php echo date('M j, Y', strtotime($link['created_at'])); ?></td>
            <td class="text-end text-nowrap">
              <button class="btn btn-sm btn-outline-info copy-btn" data-copy="https://linkshort.ly/<?php echo htmlspecialchars($link['code']); ?>" title="Copy short link">Copy</button>
              <button class="btn btn-sm btn-outline-light qr-btn" data-qr="https://linkshort.ly/<?php echo htmlspecialchars($link['code']); ?>" data-title="<?php echo htmlspecialchars($link['title']); ?>" title="Show QR code">QR</button>
              <button class="btn btn-sm btn-outline-danger delete-btn" data-id="<?php echo $link['id']; ?>" data-title="<?php echo htmlspecialchars($link['title']); ?>" title="Delete this link">Delete</button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<footer class="text-center text-muted py-3 small">LinkShort &middot; Built by Hammad Khan &middot; HTML, CSS, JavaScript, Bootstrap, PHP, MySQL</footer>

<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content qr-modal">
      <div class="modal-header">
        <h5 class="modal-title" id="qrTitle">QR Code</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <div id="qrCode" class="d-flex justify-content-center"></div>
        <p class="text-muted small mt-3 mb-0" id="qrUrl"></p>
      </div>
    </div>
  </div>
</div>

<div class="toast-copy" id="copyToast">Copied to clipboard</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
