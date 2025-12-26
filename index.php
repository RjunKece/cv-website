<?php
require __DIR__ . '/data/profile.php';
require __DIR__ . '/partials/header.php';
?>

<main class="max-w-5xl mx-auto px-6">

<section class="grid md:grid-cols-3 gap-8">

  <!-- LEFT COLUMN -->
  <div class="space-y-6">

    <div id="about" class="card">
      <h3 class="section-title">Profil</h3>
      <p class="section-text mt-3"><?= $profile['about']; ?></p>
    </div>

    <div class="card">
      <h3 class="section-title">Kontak</h3>
      <ul class="mt-3 space-y-2 text-slate-300">
        <li>📧 <?= $profile['email']; ?></li>
        <li>📍 <?= $profile['location']; ?></li>
        <li>💻 github.com/RjunKece</li>
      </ul>
    </div>

    <div class="card">
      <h3 class="section-title">Pendidikan</h3>
      <p class="mt-3 font-medium"><?= $profile['education']['campus']; ?></p>
      <p class="text-slate-400 text-sm">
        <?= $profile['education']['major']; ?> • <?= $profile['education']['year']; ?>
      </p>
    </div>

    <div id="skills" class="card">
      <h3 class="section-title">Kemampuan</h3>
      <div class="flex flex-wrap gap-2 mt-3">
        <?php foreach ($profile['skills'] as $skill): ?>
          <span class="pill"><?= $skill; ?></span>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

  <!-- RIGHT COLUMN -->
  <div id="experience" class="md:col-span-2 space-y-6">

    <div class="card">
      <h3 class="section-title">Pengalaman & Organisasi</h3>

      <?php foreach ($profile['experiences'] as $exp): ?>
        <div class="mt-4">
          <p class="font-medium"><?= $exp['title']; ?></p>
          <p class="text-slate-400 text-sm">
            <?= $exp['role']; ?> • <?= $exp['year']; ?>
          </p>
          <p class="text-slate-300 mt-1"><?= $exp['desc']; ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="card">
      <h3 class="section-title">Kursus & Pelatihan</h3>
      <ul class="list-disc ml-5 mt-3 text-slate-300">
        <?php foreach ($profile['courses'] as $course): ?>
          <li><?= $course; ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

  </div>
</section>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
