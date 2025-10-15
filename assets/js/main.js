// Minimal enhancements
document.addEventListener('input', (e) => {
  if (e.target.matches('[data-qty]')) {
    const price = parseFloat(e.target.getAttribute('data-price')) || 0;
    const qty = parseInt(e.target.value || '0', 10);
    const line = e.target.closest('[data-line]')?.querySelector('[data-line-total]');
    if (line) line.textContent = (price * qty).toFixed(2);
    // recompute total
    let total = 0;
    document.querySelectorAll('[data-qty]').forEach(inp => {
      const p = parseFloat(inp.getAttribute('data-price')) || 0;
      const q = parseInt(inp.value || '0', 10);
      total += p*q;
    });
    const totalEl = document.querySelector('[data-cart-total]');
    if (totalEl) totalEl.textContent = total.toFixed(2);
  }
});
