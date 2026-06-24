import "./style.scss";

document.addEventListener("DOMContentLoaded", () => {
  const wooCommerceRecentProductsEls = document.querySelectorAll(
    ".wp-block-wpp-popular-products"
  );
  wooCommerceRecentProductsEls.forEach((wooCommerceRecentProductsEl) => {
    wooCommerceRecentProductsEl?.removeAttribute("data-attributes");
  });
});
