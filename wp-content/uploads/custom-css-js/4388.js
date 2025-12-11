<!-- start Simple Custom CSS and JS -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const observer = new MutationObserver(() => {
    const returnButton = document.querySelector('.wc-block-components-checkout-return-to-cart-button');
    if (returnButton) {
      returnButton.setAttribute('href', 'https://produits.shopradar.app/cart');

      returnButton.textContent = '← Retour à la boutique';

      observer.disconnect();
    }
  });

  observer.observe(document.body, { childList: true, subtree: true });
});
</script>
<!-- end Simple Custom CSS and JS -->
