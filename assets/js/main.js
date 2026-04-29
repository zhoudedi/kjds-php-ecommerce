// ShopFlow — Main JavaScript

document.addEventListener('DOMContentLoaded', () => {

  // Auto-dismiss flash messages
  const flashes = document.querySelectorAll('.flash');
  flashes.forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity .5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    }, 3500);
  });

  // Cart quantity: auto-submit on change (already handled via onchange in HTML)
  // Confirm before removing cart item
  document.querySelectorAll('form[action="/cart/remove"]').forEach(form => {
    form.addEventListener('submit', e => {
      if (!confirm('确认移除该商品？')) e.preventDefault();
    });
  });

  // Product image lazy load fallback
  document.querySelectorAll('img[loading="lazy"]').forEach(img => {
    img.addEventListener('error', () => {
      img.src = '/assets/images/placeholder.png';
    });
  });

});
