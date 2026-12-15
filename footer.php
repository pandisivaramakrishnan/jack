  </main>
  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <a class="brand brand-footer" href="<?= e(base_url('index.php')) ?>">
          <span class="brand-mark"><span></span></span>
          <span>FIND <strong>IT</strong></span>
        </a>
        <p>Your Campus. Your Community. Your Belongings.</p>
      </div>
      <div class="footer-links">
        <a href="<?= e(base_url('search.php')) ?>">Search</a>
        <a href="<?= e(base_url('report-lost.php')) ?>">Report lost</a>
        <a href="<?= e(base_url('report-found.php')) ?>">Report found</a>
        <a href="<?= e(base_url('login.php')) ?>">Student login</a>
      </div>
    </div>
    <div class="container footer-bottom">
      <span>&copy; <?= date('Y') ?> FIND IT</span>
      <span>Campus Lost &amp; Found</span>
    </div>
  </footer>
  <script src="<?= e(base_url('assets/js/app.js')) ?>"></script>
</body>
</html>
