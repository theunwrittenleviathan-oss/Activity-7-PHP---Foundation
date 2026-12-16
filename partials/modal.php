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
  document.querySelectorAll('[data-name]').forEach(card => {
    const open = () => {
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
    text.textContent = 'Order confirmed: ' + drink + '. Thank you!';
    yes.hidden = true;
    no.textContent = 'Close';
  });
</script>
