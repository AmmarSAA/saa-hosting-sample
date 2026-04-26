<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SAA Hosting — Free Hosting for Everyone</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: { brand: '#1f6feb' }
        }
      }
    }
  </script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    html { scroll-behavior: smooth; }
    .gradient-hero { background: linear-gradient(135deg, #0d1117 0%, #1a2a4a 50%, #0d1117 100%); }
    .dark .gradient-hero { background: linear-gradient(135deg, #0d1117 0%, #1a2a4a 50%, #0d1117 100%); }
    .card-hover { transition: transform 0.2s, box-shadow 0.2s; }
    .card-hover:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(31,111,235,0.2); }
  </style>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-900 dark:text-white transition-colors duration-300">

<!-- Navbar -->
<nav class="sticky top-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur border-b border-gray-200 dark:border-gray-800">
  <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="https://host.ammarsaa.com" class="flex items-center gap-2 font-bold text-xl">
      <div class="w-8 h-8 bg-blue-600 rounded flex items-center justify-center text-white text-sm font-bold">SAA</div>
      <span class="dark:text-white">Hosting</span>
    </a>
    <div class="flex items-center gap-4">
      <a href="#features" class="text-sm text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hidden sm:block">Features</a>
      <a href="#founder" class="text-sm text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hidden sm:block">About</a>
      <a href="#services" class="text-sm text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hidden sm:block">Services</a>
      <button id="themeToggle" onclick="toggleTheme()" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
        <i class="fas fa-moon dark:hidden"></i>
        <i class="fas fa-sun hidden dark:block"></i>
      </button>
      <a href="https://host.ammarsaa.com" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg transition-colors">Get Started</a>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="gradient-hero py-24 px-4 text-center">
  <div class="max-w-4xl mx-auto">
    <span class="inline-block bg-blue-600/20 text-blue-400 text-sm px-3 py-1 rounded-full mb-6 border border-blue-600/30">🚀 Free Hosting Platform</span>
    <h1 class="text-4xl sm:text-6xl font-bold mb-6 leading-tight">
      Free Hosting.<br>
      <span class="text-blue-500">One-Click Deploy.</span><br>
      Zero Cost.
    </h1>
    <p class="text-lg text-gray-400 mb-10 max-w-2xl mx-auto">Deploy your GitHub repositories to your own subdomain on <strong class="text-white">ammarsaa.com</strong> instantly. No credit card. No setup fees. Ever.</p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="https://host.ammarsaa.com" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-xl transition-colors text-lg">Get Free Hosting →</a>
      <a href="#features" class="border border-gray-600 hover:border-blue-500 text-gray-300 hover:text-white font-semibold px-8 py-3 rounded-xl transition-colors text-lg">See Features</a>
    </div>
    <p class="text-gray-500 text-sm mt-6">✓ No credit card &nbsp;·&nbsp; ✓ Free subdomain &nbsp;·&nbsp; ✓ Free SSL &nbsp;·&nbsp; ✓ cPanel access</p>
  </div>
</section>

<!-- Features -->
<section id="features" class="py-20 px-4 bg-gray-50 dark:bg-gray-900">
  <div class="max-w-6xl mx-auto">
    <div class="text-center mb-14">
      <h2 class="text-3xl font-bold mb-3">Everything You Need to Host</h2>
      <p class="text-gray-500 dark:text-gray-400">Professional hosting features, completely free.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php
      $features = [
        ['icon' => 'fa-brands fa-github', 'color' => 'text-purple-400', 'bg' => 'bg-purple-500/10', 'title' => 'One-Click Deploy', 'desc' => 'Connect GitHub, GitLab, or Bitbucket and deploy any repo instantly.'],
        ['icon' => 'fa-solid fa-lock', 'color' => 'text-green-400', 'bg' => 'bg-green-500/10', 'title' => 'Free SSL', 'desc' => 'Every subdomain gets a free SSL certificate automatically.'],
        ['icon' => 'fa-solid fa-database', 'color' => 'text-blue-400', 'bg' => 'bg-blue-500/10', 'title' => '5 GB Storage', 'desc' => '5 GB of combined file and database storage for your projects.'],
        ['icon' => 'fa-solid fa-server', 'color' => 'text-orange-400', 'bg' => 'bg-orange-500/10', 'title' => 'cPanel Access', 'desc' => 'Full cPanel control panel to manage files, databases, and more.'],
      ];
      foreach ($features as $f): ?>
      <div class="card-hover bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700">
        <div class="<?= $f['bg'] ?> w-12 h-12 rounded-xl flex items-center justify-center mb-4">
          <i class="<?= $f['icon'] ?> <?= $f['color'] ?> text-xl"></i>
        </div>
        <h3 class="font-bold text-lg mb-2"><?= $f['title'] ?></h3>
        <p class="text-gray-500 dark:text-gray-400 text-sm"><?= $f['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Meet the Founder -->
<section id="founder" class="py-20 px-4">
  <div class="max-w-4xl mx-auto">
    <div class="text-center mb-14">
      <h2 class="text-3xl font-bold mb-3">Meet the Founder</h2>
      <p class="text-gray-500 dark:text-gray-400">The person behind SAA Hosting.</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-3xl border border-gray-200 dark:border-gray-700 p-8 sm:p-12 flex flex-col sm:flex-row gap-8 items-center">
      <div class="flex-shrink-0">
        <img src="https://avatars.githubusercontent.com/u/63854344?v=4" alt="Syed Ammar Ahmed" class="w-32 h-32 rounded-2xl border-4 border-blue-600/30 shadow-xl">
      </div>
      <div class="flex-1 text-center sm:text-left">
        <h3 class="text-2xl font-bold mb-1">Syed Ammar Ahmed</h3>
        <p class="text-blue-500 font-medium mb-1">Jr. Software Developer · IT Fellow</p>
        <p class="text-gray-500 dark:text-gray-400 text-sm mb-4"><i class="fas fa-map-marker-alt mr-1"></i>Karachi, Pakistan · A Levels @ Highbrow College</p>
        <p class="text-gray-600 dark:text-gray-300 text-sm mb-5 leading-relaxed">A passionate full-stack developer building dynamic web and mobile solutions. Creator of SAA Hosting — making professional hosting accessible to everyone.</p>
        <div class="flex flex-wrap gap-2 justify-center sm:justify-start mb-5">
          <?php foreach (['PHP', 'Laravel', 'React', 'Next.js', 'Node.js', 'Flutter', 'Python', 'MySQL', 'Docker'] as $skill): ?>
          <span class="bg-blue-600/10 text-blue-500 border border-blue-600/20 text-xs px-3 py-1 rounded-full"><?= $skill ?></span>
          <?php endforeach; ?>
        </div>
        <div class="flex gap-3 justify-center sm:justify-start">
          <a href="https://github.com/AmmarSAA" target="_blank" class="w-9 h-9 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition-colors"><i class="fab fa-github"></i></a>
          <a href="https://linkedin.com/in/ammarsaa" target="_blank" class="w-9 h-9 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition-colors"><i class="fab fa-linkedin-in"></i></a>
          <a href="https://twitter.com/ammar_saa14" target="_blank" class="w-9 h-9 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition-colors"><i class="fab fa-x-twitter"></i></a>
          <a href="https://youtube.com/@Ammar_SAA14" target="_blank" class="w-9 h-9 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-red-600 hover:text-white transition-colors"><i class="fab fa-youtube"></i></a>
          <a href="https://ammarsaa.com" target="_blank" class="w-9 h-9 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition-colors"><i class="fas fa-globe"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section id="services" class="py-20 px-4 bg-gray-50 dark:bg-gray-900">
  <div class="max-w-6xl mx-auto">
    <div class="text-center mb-14">
      <h2 class="text-3xl font-bold mb-3">Professional Services</h2>
      <p class="text-gray-500 dark:text-gray-400">Need custom development? Syed Ammar Ahmed is available for hire.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
      <?php
      $services = [
        ['icon' => 'fa-solid fa-code', 'color' => 'text-blue-400', 'bg' => 'bg-blue-500/10', 'title' => 'Web Development', 'desc' => 'Full-stack web apps using PHP, Laravel, React, Next.js, and Node.js. From landing pages to complex SaaS platforms.', 'tags' => ['PHP', 'Laravel', 'React', 'Next.js']],
        ['icon' => 'fa-solid fa-mobile-screen', 'color' => 'text-purple-400', 'bg' => 'bg-purple-500/10', 'title' => 'Mobile Apps', 'desc' => 'Cross-platform mobile applications using Flutter and Dart. iOS and Android from a single codebase.', 'tags' => ['Flutter', 'Dart', 'iOS', 'Android']],
        ['icon' => 'fa-solid fa-palette', 'color' => 'text-pink-400', 'bg' => 'bg-pink-500/10', 'title' => 'UI/UX Design', 'desc' => 'Beautiful, user-friendly interfaces designed in Figma and Canva. Pixel-perfect and responsive.', 'tags' => ['Figma', 'Canva', 'Photoshop']],
      ];
      foreach ($services as $s): ?>
      <div class="card-hover bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 flex flex-col">
        <div class="<?= $s['bg'] ?> w-12 h-12 rounded-xl flex items-center justify-center mb-4">
          <i class="<?= $s['icon'] ?> <?= $s['color'] ?> text-xl"></i>
        </div>
        <h3 class="font-bold text-lg mb-2"><?= $s['title'] ?></h3>
        <p class="text-gray-500 dark:text-gray-400 text-sm mb-4 flex-1"><?= $s['desc'] ?></p>
        <div class="flex flex-wrap gap-1 mb-5">
          <?php foreach ($s['tags'] as $tag): ?>
          <span class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs px-2 py-1 rounded"><?= $tag ?></span>
          <?php endforeach; ?>
        </div>
        <a href="https://ammarsaa.com/#contact" target="_blank" class="block text-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2 rounded-lg transition-colors">Hire Me →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Support / BuyMeACoffee -->
<section class="py-20 px-4">
  <div class="max-w-2xl mx-auto text-center">
    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700/40 rounded-3xl p-10">
      <div class="text-5xl mb-4">☕</div>
      <h2 class="text-2xl font-bold mb-3">Enjoying SAA Hosting?</h2>
      <p class="text-gray-600 dark:text-gray-300 mb-6">SAA Hosting is free and always will be. If it's helped you, consider supporting the founder with a coffee. It keeps the servers running and the code flowing!</p>
      <a href="https://buymeacoffee.com/ammarsaa" target="_blank" class="inline-flex items-center gap-2 bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold px-8 py-3 rounded-xl transition-colors text-lg shadow-lg">
        <span>☕</span> Buy Me a Coffee
      </a>
      <p class="text-gray-400 text-sm mt-4">Every coffee helps keep SAA Hosting free for everyone.</p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-gray-100 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 py-8 px-4">
  <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
    <div class="flex items-center gap-2">
      <div class="w-7 h-7 bg-blue-600 rounded flex items-center justify-center text-white text-xs font-bold">SAA</div>
      <span class="text-sm text-gray-600 dark:text-gray-400">© <?= date('Y') ?> SAA Hosting · Built by <a href="https://ammarsaa.com" class="text-blue-500 hover:underline">Syed Ammar Ahmed</a></span>
    </div>
    <div class="flex gap-4 text-sm text-gray-500 dark:text-gray-400">
      <a href="https://host.ammarsaa.com" class="hover:text-blue-500">Get Hosting</a>
      <a href="https://ammarsaa.com" class="hover:text-blue-500">Portfolio</a>
      <a href="https://github.com/AmmarSAA" class="hover:text-blue-500">GitHub</a>
      <a href="https://buymeacoffee.com/ammarsaa" class="hover:text-yellow-500">Support ☕</a>
    </div>
  </div>
</footer>

<script>
  // Theme toggle
  function toggleTheme() {
    const html = document.documentElement;
    html.classList.toggle('dark');
    localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
  }

  // Apply saved theme on load
  (function() {
    const saved = localStorage.getItem('theme');
    if (saved === 'light') {
      document.documentElement.classList.remove('dark');
    } else {
      document.documentElement.classList.add('dark');
    }
  })();
</script>

</body>
</html>
