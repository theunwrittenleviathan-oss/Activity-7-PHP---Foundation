<?php
/*
 * Danly Dela Cruz
 * danlydelacruz@gmail.com
 * Web Programming - Activity 7 (Step 2)
 */

// Multidimensional associative array
$items = [
    ['name' => 'Espresso', 'category' => 'Hot', 'price' => 90, 'stock' => 20],
    ['name' => 'Americano', 'category' => 'Hot', 'price' => 110, 'stock' => 15],
    ['name' => 'Cafe Latte', 'category' => 'Hot', 'price' => 140, 'stock' => 4],
    ['name' => 'Cappuccino', 'category' => 'Hot', 'price' => 140, 'stock' => 8],
    ['name' => 'Iced Spanish Latte', 'category' => 'Cold', 'price' => 160, 'stock' => 12],
    ['name' => 'Cold Brew', 'category' => 'Cold', 'price' => 150, 'stock' => 0],
    ['name' => 'Iced Caramel Macchiato', 'category' => 'Cold', 'price' => 175, 'stock' => 2],
    ['name' => 'Frappuccino', 'category' => 'Cold', 'price' => 190, 'stock' => 5],
];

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
      <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($items as $item): ?>
          <article class="flex flex-col gap-3 border border-white/15 bg-cocoa p-5">
            <h3 class="text-xl font-bold"><?= htmlspecialchars($item['name']) ?></h3>
            <p class="text-white/70"><?= $item['category'] ?></p>
            <p class="text-2xl font-bold">₱<?= $item['price'] ?></p>
            <p class="text-sm text-white/70"><?= $item['stock'] ?> left</p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/partials/footer.php'; ?>
