<?php /* Danly Dela Cruz | danlydelacruz@gmail.com | Activity 7: buy confirmation popup */ ?>
<dialog id="buy" class="m-auto w-80 bg-cocoa p-6 text-center text-white backdrop:bg-black/70">
  <p id="buy-text" class="text-lg"></p>
  <div class="mt-6 flex justify-center gap-3">
    <button id="buy-no" class="cursor-pointer border border-white/40 px-4 py-2">Cancel</button>
    <button id="buy-yes" class="cursor-pointer bg-roast px-4 py-2 font-bold">Confirm</button>
  </div>
</dialog>
<script>
  const dialog = document.getElementById('buy');
  const text = document.getElementById('buy-text');
  const yes = document.getElementById('buy-yes');
  const no = document.getElementById('buy-no');
  let drink = '';
  let selected;

  // Take 1 cup from the card, then refresh its badge and the totals
  function sellOne(card) {
    const stock = Number(card.dataset.stock) - 1;
    card.dataset.stock = stock;
    const badge = card.querySelector('[data-badge]');
    badge.classList.remove('bg-green-700', 'bg-amber-400', 'bg-red-700', 'text-white', 'text-black');
    const [label, ...colors] = stock === 0 ? ['Out of Stock', 'bg-red-700', 'text-white']
      : stock <= 5 ? ['Low Stock', 'bg-amber-400', 'text-black']
      : ['In Stock', 'bg-green-700', 'text-white'];
    badge.classList.add(...colors);
    card.querySelector('[data-label]').textContent = label;
    card.querySelector('[data-left]').textContent = stock + ' left';

    let cups = 0, value = 0;
    document.querySelectorAll('[data-name]').forEach(c => {
      cups += Number(c.dataset.stock);
      value += Number(c.dataset.stock) * Number(c.dataset.cost);
    });
    document.getElementById('total-cups').textContent = cups;
    document.getElementById('total-value').textContent =
      '₱' + value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }
  document.querySelectorAll('[data-name]').forEach(card => {
    const open = () => {
      selected = card;
      drink = card.dataset.name;
      const sold = card.dataset.stock === '0';
      text.textContent = sold ? 'Sorry, ' + drink + ' is out of stock.'
        : 'Buy ' + drink + ' for ' + card.dataset.price + '? (' + card.dataset.stock + ' left)';
      yes.hidden = sold;
      no.textContent = sold ? 'Close' : 'Cancel';
      dialog.showModal();
    };
    card.addEventListener('click', open);
    card.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); }
    });
  });
  no.addEventListener('click', () => dialog.close());
  yes.addEventListener('click', () => {
    sellOne(selected);
    text.textContent = 'Order confirmed: ' + drink + '. Thank you!';
    yes.hidden = true;
    no.textContent = 'Close';
  });
</script>
