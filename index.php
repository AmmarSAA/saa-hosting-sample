<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SAA Hosting Demo — WordPress Style</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { darkMode: 'class' }</script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>html { scroll-behavior: smooth; }</style>
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-white transition-colors duration-300">

<!-- Navbar -->
<nav class="sticky top-0 z-50 bg-white/90 dark:bg-gray-900/90 backdrop-blur border-b border-gray-200 dark:border-gray-800">
  <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="/" class="flex items-center gap-2 font-bold text-xl">
      <div class="w-8 h-8 bg-blue-600 rounded flex items-center justify-center text-white text-sm font-bold">SAA</div>
      <span>Hosting Demo</span>
    </a>
    <div class="flex items-center gap-3">
      <a href="https://host.ammarsaa.com" class="text-sm text-blue-500 hover:underline hidden sm:block">Get Free Hosting</a>
      <button onclick="toggleTheme()" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
        <i class="fas fa-moon dark:hidden"></i><i class="fas fa-sun hidden dark:block"></i>
      </button>
    </div>
  </div>
</nav>

<!-- Hero -->
<header class="bg-gradient-to-r from-blue-700 to-blue-500 text-white py-16 px-4 text-center">
  <div class="max-w-3xl mx-auto">
    <?php
    // Try to load site name from DB
    $siteName = 'SAA Hosting Demo';
    $siteDesc = 'Powered by SAA Hosting — Free GitHub Deployment';
    try {
      $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASSWORD, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
      $row = $pdo->query("SELECT option_value FROM wp_options WHERE option_name = 'blogname' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
      if ($row) $siteName = $row['option_value'];
      $row2 = $pdo->query("SELECT option_value FROM wp_options WHERE option_name = 'blogdescription' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
      if ($row2) $siteDesc = $row2['option_value'];
    } catch (Exception $e) { /* DB not configured yet */ }
    ?>
    <h1 class="text-4xl font-bold mb-3"><?= htmlspecialchars($siteName) ?></h1>
    <p class="text-blue-100 text-lg"><?= htmlspecialchars($siteDesc) ?></p>
    <div class="mt-6 inline-flex items-center gap-2 bg-white/20 rounded-full px-4 py-2 text-sm">
      <i class="fas fa-check-circle"></i> Deployed via SAA Hosting One-Click GitHub Deploy
    </div>
  </div>
</header>

<!-- Posts -->
<main class="max-w-5xl mx-auto px-4 py-12">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

    <!-- Blog Posts -->
    <div class="md:col-span-2 space-y-6">
      <h2 class="text-2xl font-bold mb-6">Latest Posts</h2>
      <?php
      $posts = [];
      try {
        if (isset($pdo)) {
          $posts = $pdo->query("SELECT * FROM wp_posts WHERE post_status = 'publish' ORDER BY post_date DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
        }
      } catch (Exception $e) {}

      if (empty($posts)):
        // Fallback static posts
        $posts = [
          ['post_title' => 'Welcome to SAA Hosting', 'post_content' => 'This site was deployed automatically using SAA Hosting one-click GitHub deployment. Connect your GitHub account and deploy any repository to your free subdomain.', 'post_date' => date('Y-m-d H:i:s')],
          ['post_title' => 'Getting Started with Free Hosting', 'post_content' => 'SAA Hosting gives you a free subdomain on ammarsaa.com, 5 GB storage, free SSL, and cPanel access. Deploy WordPress, static sites, or any PHP project.', 'post_date' => date('Y-m-d H:i:s', strtotime('-1 day'))],
        ];
      endif;

      foreach ($posts as $post): ?>
      <article class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm">
        <h3 class="text-xl font-bold mb-2"><?= htmlspecialchars($post['post_title']) ?></h3>
        <p class="text-gray-500 dark:text-gray-400 text-sm mb-3"><i class="far fa-calendar me-1"></i><?= date('M d, Y', strtotime($post['post_date'])) ?></p>
        <p class="text-gray-600 dark:text-gray-300"><?= htmlspecialchars($post['post_content']) ?></p>
        <a href="#" class="inline-block mt-4 text-blue-500 hover:underline text-sm font-medium">Read more →</a>
      </article>
      <?php endforeach; ?>
    </div>

    <!-- Sidebar -->
    <aside class="space-y-6">
      <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700">
        <h3 class="font-bold text-lg mb-4">About This Site</h3>
        <p class="text-gray-500 dark:text-gray-400 text-sm mb-4">This is a sample WordPress-style site deployed via SAA Hosting's one-click GitHub deployment feature.</p>
        <a href="https://host.ammarsaa.com" class="block text-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2 rounded-lg transition-colors">Get Free Hosting →</a>
      </div>

      <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700">
        <h3 class="font-bold text-lg mb-4">About the Founder</h3>
        <div class="flex items-center gap-3 mb-3">
          <img src="https://avatars.githubusercontent.com/u/63854344?v=4" class="w-12 h-12 rounded-full" alt="Syed Ammar Ahmed">
          <div>
            <p class="font-semibold text-sm">Syed Ammar Ahmed</p>
            <p class="text-gray-500 text-xs">Full Stack Developer</p>
          </div>
        </div>
        <a href="https://ammarsaa.com" target="_blank" class="block text-center border border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white text-sm font-semibold py-2 rounded-lg transition-colors">Visit Portfolio →</a>
      </div>

      <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-2xl p-6 border border-yellow-200 dark:border-yellow-700/40 text-center">
        <div class="text-3xl mb-2">☕</div>
        <p class="text-sm font-semibold mb-3">Support SAA Hosting</p>
        <a href="https://buymeacoffee.com/ammarsaa" target="_blank" class="block bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2 rounded-lg text-sm transition-colors">Buy Me a Coffee</a>
      </div>
    </aside>

  </div>
</main>

<!-- Footer -->
<footer class="bg-gray-100 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 py-6 px-4 text-center">
  <p class="text-sm text-gray-500 dark:text-gray-400">© <?= date('Y') ?> SAA Hosting Demo · Built by <a href="https://ammarsaa.com" class="text-blue-500 hover:underline">Syed Ammar Ahmed</a> · <a href="https://buymeacoffee.com/ammarsaa" class="text-yellow-500 hover:underline">☕ Support</a></p>
</footer>

<script>
  function toggleTheme() {
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
  }
  (function() {
    if (localStorage.getItem('theme') === 'light') document.documentElement.classList.remove('dark');
    else document.documentElement.classList.add('dark');
  })();
</script>
</body>
</html>
