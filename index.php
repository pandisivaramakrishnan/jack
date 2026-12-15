<?php
$pageTitle = 'Campus Lost & Found';
require_once __DIR__ . '/includes/header.php';

$recentItems = [];
$stats = ['lost' => 0, 'found' => 0, 'returned' => 0];
if ($pdo) {
    $recentItems = $pdo->query("
        SELECT i.*, c.name AS category_name
        FROM items i
        LEFT JOIN categories c ON c.id = i.category_id
        WHERE i.report_type = 'found'
        ORDER BY i.created_at DESC LIMIT 4
    ")->fetchAll();
    $stats['lost'] = (int)$pdo->query("SELECT COUNT(*) FROM items WHERE report_type='lost'")->fetchColumn();
    $stats['found'] = (int)$pdo->query("SELECT COUNT(*) FROM items WHERE report_type='found'")->fetchColumn();
    $stats['returned'] = (int)$pdo->query("SELECT COUNT(*) FROM return_records")->fetchColumn();
}

$categories = ['ID cards','Wallets','Phones','Keys','Bags','Books'];
?>
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow">Campus community</span>
      <h1>Lost something<br><em>on campus?</em></h1>
      <p>Report it, search the community listings, and help belongings find their way home.</p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= e(base_url('report-lost.php')) ?>">I lost something</a>
        <a class="btn btn-outline" href="<?= e(base_url('report-found.php')) ?>">I found something</a>
      </div>
      <form class="hero-search" action="<?= e(base_url('search.php')) ?>" method="get">
        <input type="search" name="q" placeholder="Search for keys, wallet, bag…" aria-label="Search items">
        <button class="btn btn-primary" type="submit">Search items</button>
      </form>
    </div>
    <div class="hero-art" aria-hidden="true">
      <div class="orbit orbit-one"></div>
      <div class="orbit orbit-two"></div>
      <div class="item-card-feature">
        <div class="feature-photo">⌁</div>
        <div class="feature-meta">
          <div><span class="pill pill-found">Found recently</span><h3>Campus wallet</h3></div>
          <span class="status-dot"></span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-heading">
      <div><span class="eyebrow" style="color:var(--dusty-coral)">Simple & secure</span><h2>How FIND IT works</h2></div>
    </div>
    <div class="steps-grid">
      <article class="step"><span class="step-num">01</span><h3>Post a report</h3><p>Add the item details, date, place, and a clear photo.</p></article>
      <article class="step"><span class="step-num">02</span><h3>Get matched</h3><p>FIND IT compares reports and sends possible-match alerts.</p></article>
      <article class="step"><span class="step-num">03</span><h3>Verify & return</h3><p>Review private proof, connect safely, and confirm the return.</p></article>
    </div>
  </div>
</section>

<section class="section items-section">
  <div class="container">
    <div class="section-heading">
      <div><span class="eyebrow" style="color:var(--dusty-coral)">Community board</span><h2>Recently found</h2></div>
      <a class="text-link" href="<?= e(base_url('search.php')) ?>">View all items</a>
    </div>
    <div class="items-grid">
      <?php if (!$recentItems): ?>
        <?php for ($i=1;$i<=4;$i++): ?>
          <article class="item-card">
            <div class="item-photo"><span style="font-size:42px">⌁</span></div>
            <div class="item-card-body"><span class="pill pill-found">Awaiting reports</span><h3>Found items appear here</h3><p>No public details yet</p></div>
          </article>
        <?php endfor; ?>
      <?php else: ?>
        <?php foreach ($recentItems as $item): ?>
          <a class="item-card" href="<?= e(base_url('item-details.php?id=' . urlencode((string)$item['id']))) ?>">
            <div class="item-photo"><?php if (!empty($item['photo'])): ?><img src="<?= e(base_url($item['photo'])) ?>" alt="<?= e($item['item_name']) ?>"><?php else: ?><span style="font-size:42px">⌁</span><?php endif; ?></div>
            <div class="item-card-body"><span class="pill pill-found"><?= e($item['category_name'] ?: 'Other') ?></span><h3><?= e($item['item_name']) ?></h3><p><?= e($item['location_text'] ?: 'Campus location') ?> · <?= e($item['report_date']) ?></p></div>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow" style="color:var(--dusty-coral)">Browse</span><h2>Popular categories</h2></div></div>
    <div class="categories-grid">
      <?php foreach ($categories as $category): ?>
        <a class="category-card" href="<?= e(base_url('search.php?category=' . urlencode($category))) ?>"><span class="category-icon">◎</span><?= e($category) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="stats-section section">
  <div class="container stats-grid">
    <div class="stat"><strong><?= $stats['lost'] ?></strong><span>Lost reports</span></div>
    <div class="stat"><strong><?= $stats['found'] ?></strong><span>Found reports</span></div>
    <div class="stat"><strong><?= $stats['returned'] ?></strong><span>Items returned</span></div>
    <div class="stat"><strong><?= ($stats['lost'] + $stats['found']) ?></strong><span>Community reports</span></div>
  </div>
</section>

<section class="section faq">
  <div class="container faq-grid">
    <div><span class="eyebrow" style="color:var(--dusty-coral)">Need help?</span><h2>Questions, answered.</h2></div>
    <div>
      <div class="faq-item open"><button type="button" aria-expanded="true">Is FIND IT free for students?</button><div class="faq-answer">Yes. Reporting, searching, claiming, and messaging are available to campus users.</div></div>
      <div class="faq-item"><button type="button" aria-expanded="false">How does a claim work?</button><div class="faq-answer">You provide private identifying details. The finder or staff member verifies them before the item is returned.</div></div>
      <div class="faq-item"><button type="button" aria-expanded="false">Can I report an item anonymously?</button><div class="faq-answer">No public phone numbers are shown. A registered account is required to connect securely.</div></div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
