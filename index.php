<?php
/*
 * Danly Dela Cruz
 * danlydelacruz@gmail.com
 * Web Programming - Activity 7 (Step 8)
 */

// Multidimensional associative array
$items = [
    ['name' => 'Espresso', 'category' => 'Hot', 'price' => 90, 'stock' => 20, 'image' => 'espresso.jpg'],
    ['name' => 'Americano', 'category' => 'Hot', 'price' => 110, 'stock' => 15, 'image' => 'americano.jpg'],
    ['name' => 'Cafe Latte', 'category' => 'Hot', 'price' => 140, 'stock' => 4, 'image' => 'cafe-latte.jpg'],
    ['name' => 'Cappuccino', 'category' => 'Hot', 'price' => 140, 'stock' => 8, 'image' => 'cappuccino.jpg'],
    ['name' => 'Iced Spanish Latte', 'category' => 'Cold', 'price' => 160, 'stock' => 12, 'image' => 'iced-spanish-latte.jpg'],
    ['name' => 'Cold Brew', 'category' => 'Cold', 'price' => 150, 'stock' => 0, 'image' => 'cold-brew.jpg'],
    ['name' => 'Iced Caramel Macchiato', 'category' => 'Cold', 'price' => 175, 'stock' => 2, 'image' => 'iced-caramel-macchiato.jpg'],
    ['name' => 'Frappuccino', 'category' => 'Cold', 'price' => 190, 'stock' => 5, 'image' => 'frappuccino.jpg'],
];

// Formatting function
function formatPrice($amount)
{
    return '₱' . number_format($amount, 2);
}

// Summary function: total cups and total inventory value
function getCatalogSummary($items)
{
    $summary = ['cups' => 0, 'value' => 0];
    foreach ($items as $item) {
        $summary['cups']  += $item['stock'];
        $summary['value'] += $item['price'] * $item['stock'];
    }
    return $summary;
}
$summary = getCatalogSummary($items);

require __DIR__ . '/partials/header.php';
?>
  <main>
    <section id="home" class="scroll-mt-24 bg-linear-to-br from-night via-cocoa to-mocha">
      <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 py-16 md:grid-cols-2">
        <div>
          <h1 class="text-4xl font-bold md:text-5xl">Quick yet Danlicious</h1>
          <p class="mt-4 max-w-md text-white/80">Expensively brewed cups for people who have too much money. But hey, it&rsquo;s fast and good at least</p>
          <a href="#menu" class="mt-8 inline-block bg-roast px-6 py-3 font-bold">See the menu</a>
        </div>
        <img src="images/logo.png" alt="" class="mx-auto w-64 rounded-full md:w-96">
      </div>
    </section>
    <section id="about" class="mx-auto max-w-3xl scroll-mt-24 px-5 py-16 text-center">
      <h2 class="text-3xl font-bold">About us</h2>
      <p class="mt-4 text-white/80">Cup of Dan was made by me and my friends since first years and we just stuck that way because why not. We have made like, nearly 10 branches towards everything for classes</p>
    </section>
    <section id="menu" class="mx-auto max-w-6xl scroll-mt-24 px-5 pb-20">
      <h2 class="text-3xl font-bold">Coffee menu</h2>
      <p class="mt-2 text-white/80">Total available cups: <strong id="total-cups"><?= $summary['cups'] ?></strong>. Total inventory value: <strong id="total-value"><?= formatPrice($summary['value']) ?></strong>.</p>
      <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($items as $item): ?>
          <?php
          if ($item['stock'] === 0) {
              $label = 'Out of Stock';
              $badge = 'bg-red-700 text-white';
          } elseif ($item['stock'] <= 5) {
              $label = 'Low Stock';
              $badge = 'bg-amber-400 text-black';
          } else {
              $label = 'In Stock';
              $badge = 'bg-green-700 text-white';
          }
          ?>
          <article class="flex flex-col gap-3 border border-white/15 bg-cocoa p-5 transition duration-200 hover:-translate-y-2 hover:shadow-[0_0_28px_rgba(255,190,120,0.45)] cursor-pointer" tabindex="0" role="button" data-name="<?= htmlspecialchars($item['name']) ?>" data-price="<?= formatPrice($item['price']) ?>" data-stock="<?= $item['stock'] ?>" data-cost="<?= $item['price'] ?>">
            <h3 class="text-xl font-bold"><?= htmlspecialchars($item['name']) ?></h3>
            <img src="images/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="800" height="600" class="aspect-[4/3] w-full object-cover">
            <div class="flex items-center justify-between text-sm font-bold">
              <span class="rounded-full border border-white/30 px-3 py-1"><?= $item['category'] ?></span>
              <span data-badge class="group relative rounded-full px-3 py-1 <?= $badge ?>" tabindex="0">
                <span data-label><?= $label ?></span>
                <span data-left class="invisible absolute bottom-full right-0 mb-2 whitespace-nowrap bg-black px-3 py-1 text-white group-hover:visible group-focus:visible"><?= $item['stock'] ?> left</span>
              </span>
            </div>
            <p class="mt-auto text-2xl font-bold"><?= formatPrice($item['price']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/partials/modal.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
