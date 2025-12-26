<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $profile['name']; ?> | CV</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-slate-950 text-slate-100 font-[Inter]">

<!-- FLOATING HEADER -->
<header class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-[90%] max-w-6xl">
  <div class="flex items-center justify-between px-6 py-3
              rounded-2xl
              bg-blue-900/70
              backdrop-blur-xl
              border border-white/10
              shadow-lg shadow-blue-900/30">

    <!-- LEFT: PHOTO + NAME -->
    <div class="flex items-center gap-3">
      <img src="assets/img/profile.jpg"
           alt="Profile Photo"
           class="w-10 h-10 rounded-full object-cover border-2 border-blue-500">

      <span class="font-semibold tracking-wide text-white">
        <?= $profile['name']; ?>
      </span>
    </div>

    <!-- NAV -->
    <nav class="hidden md:flex gap-8 text-sm text-blue-100">
      <a href="#about" class="hover:text-white transition">About</a>
      <a href="#skills" class="hover:text-white transition">Skills</a>
      <a href="#experience" class="hover:text-white transition">Experience</a>
      <a href="#contact" class="hover:text-white transition">Contact</a>
    </nav>

  </div>
</header>


<!-- HERO -->
<section class="relative overflow-hidden pt-40 pb-28 text-center">
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(59,130,246,0.25),transparent_60%)]"></div>

  <div class="relative max-w-4xl mx-auto px-6">
    <img src="assets/img/profile.jpg"
         class="w-32 h-32 rounded-full mx-auto mb-6 border-4 border-blue-600 object-cover">

    <h1 class="text-4xl md:text-5xl font-bold">
      <?= $profile['name']; ?>
    </h1>

    <p class="mt-4 text-slate-400">
      <?= $profile['role']; ?>
    </p>

    <div class="mt-10 flex justify-center gap-4">
      <a href="#experience"
         class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 font-medium">
        View Experience
      </a>
      <a href="#"
         class="px-6 py-3 rounded-xl border border-slate-700 hover:bg-white/5 font-medium">
        Download CV
      </a>
    </div>
  </div>
</section>
