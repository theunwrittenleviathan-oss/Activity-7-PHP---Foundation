<?php
/*
 * Danly Dela Cruz
 * danlydelacruz@gmail.com
 * Web Programming - Activity 7 (Step 1)
 */

require __DIR__ . '/partials/header.php';
?>
  <main>
    <section id="home" class="scroll-mt-24 bg-linear-to-br from-night via-cocoa to-mocha">
      <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 py-16 md:grid-cols-2">
        <div>
          <h1 class="text-4xl font-bold md:text-5xl">Good coffee, done quickly</h1>
          <p class="mt-4 max-w-md text-white/80">Freshly brewed cups for students and busy people who need a recharge between classes.</p>
          <a href="#menu" class="mt-8 inline-block bg-roast px-6 py-3 font-bold">See the menu</a>
        </div>
        <img src="images/logo.png" alt="" class="mx-auto w-64 rounded-full md:w-96">
      </div>
    </section>
    <section id="about" class="mx-auto max-w-3xl scroll-mt-24 px-5 py-16 text-center">
      <h2 class="text-3xl font-bold">About us</h2>
      <p class="mt-4 text-white/80">Cup of Dan is a small coffee shop built around one idea: your drink should be good and it should not make you late. Pick a cup, check if it is available, and get going.</p>
    </section>
    <section id="menu" class="mx-auto max-w-6xl scroll-mt-24 px-5 pb-20">
      <h2 class="text-3xl font-bold">Coffee menu</h2>
    </section>
  </main>

<?php require __DIR__ . '/partials/footer.php'; ?>
