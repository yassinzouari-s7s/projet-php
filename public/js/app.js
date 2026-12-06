'use strict';

const csrf = document.querySelector('meta[name="csrf-token"]').content;
const money = (v) => Number(v).toFixed(3).replace('.', ',') + ' DT';

/** Fonction AJAX centrale : toutes les requêtes passent par ici. */
async function api(route, { method = 'GET', params = {}, body } = {}) {
  const query = new URLSearchParams({ r: route, ...params });
  const response = await fetch('index.php?' + query, {
    method,
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
    body: body ? JSON.stringify(body) : undefined,
  });
  const data = await response.json();          // PHP répond en JSON
  if (!response.ok) throw new Error(data.error || 'Erreur');  // fetch ne le fait pas seul
  return data;
}

function toast(message, isError = false) {
  const box = document.getElementById('toast');
  box.textContent = message;
  box.className = 'shop-toast show' + (isError ? ' error' : '');
  setTimeout(() => box.classList.remove('show'), 2500);
}

/** Crée un élément. textContent empêche l'injection de HTML (XSS). */
function el(tag, props = {}, ...children) {
  const node = Object.assign(document.createElement(tag), props);
  node.append(...children);
  return node;
}

const setBadge = (count) => { document.getElementById('cart-count').textContent = count; };

/** Attend que l'utilisateur arrête de taper avant d'appeler le serveur. */
function debounce(fn, delay = 300) {
  let timer;
  return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), delay); };
}

/* ---------- 1. Ajouter au panier ---------- */
// Délégation : un seul écouteur, valable aussi pour les cartes créées après coup
document.addEventListener('click', async (event) => {
  const button = event.target.closest('.add-to-cart');
  if (!button) return;
  const quantity = Number(document.getElementById('qty')?.value || 1);
  button.disabled = true;
  try {
    const cart = await api('api/cart', { method: 'POST', body: { id: Number(button.dataset.id), quantity } });
    setBadge(cart.count);
    toast('Produit ajouté au panier');
  } catch (error) {
    toast(error.message, true);
  } finally {
    button.disabled = false;
  }
});

/* ---------- 2. Recherche instantanée ---------- */
const filters = document.getElementById('filters');
if (filters) {
  const grid = document.getElementById('products');
  let lastRequest = 0;

  const card = (p) => {
    const link = 'index.php?' + new URLSearchParams({ r: 'product', id: p.id });
    const soldOut = Number(p.stock) < 1;
    const button = el('button', { className: 'btn btn-brand btn-sm add-to-cart', disabled: soldOut,
      textContent: soldOut ? 'Rupture' : 'Ajouter au panier' });
    button.dataset.id = p.id;
    const box = el('div', { className: 'card h-100 product-card' },
      el('a', { href: link }, el('img', { src: 'images/products/' + p.photo, className: 'card-img-top', alt: p.name })),
      el('div', { className: 'card-body d-flex flex-column' },
        el('small', { className: 'text-muted', textContent: p.category }),
        el('a', { href: link, className: 'card-title h6 text-dark text-decoration-none', textContent: p.name }),
        el('p', { className: 'fw-bold brand-text mt-auto', textContent: money(p.price) },
          ...(Number(p.is_promo) && Number(p.old_price) > Number(p.price) ? [el('del', { className: 'old-price', textContent: money(p.old_price) })] : [])),
        button));
    if (Number(p.is_promo)) box.append(el('span', { className: 'badge text-bg-danger promo', textContent: 'Promo' }));
    return el('div', { className: 'col-6 col-md-4 col-lg-3' }, box);
  };

  const pagination = document.getElementById('pagination');

  const renderPages = (page, pages) => {
    pagination.replaceChildren();
    for (let i = 1; pages > 1 && i <= pages; i++) {
      const link = el('a', { className: 'page-link', href: '#', textContent: i });
      link.dataset.page = i;
      pagination.append(el('li', { className: 'page-item' + (i === page ? ' active' : '') }, link));
    }
  };

  const search = async (pageNumber = 1) => {
    const id = ++lastRequest;
    const params = Object.fromEntries(new FormData(filters));
    delete params.r;
    params.page = pageNumber;
    try {
      const { products, page, pages } = await api('api/products', { params });
      if (id !== lastRequest) return;   // une réponse plus récente est attendue
      grid.replaceChildren(...products.map(card));
      renderPages(page, pages);
      if (!products.length) grid.append(el('p', { className: 'text-muted', textContent: 'Aucun produit trouvé.' }));
    } catch (error) {
      toast(error.message, true);
    }
  };

  const delayedSearch = debounce(() => search(1));
  filters.addEventListener('input', delayedSearch);
  pagination.addEventListener('click', (e) => {
    const link = e.target.closest('[data-page]');
    if (!link) return;
    e.preventDefault();
    search(Number(link.dataset.page));
  });
  filters.addEventListener('submit', (e) => { e.preventDefault(); search(1); });
}

/* ---------- 3. Page panier ---------- */
const cartBody = document.getElementById('cart-body');
if (cartBody) {
  const render = (cart) => {
    setBadge(cart.count);
    document.getElementById('cart-empty').classList.toggle('d-none', cart.items.length > 0);
    document.getElementById('cart-content').classList.toggle('d-none', cart.items.length === 0);
    document.getElementById('cart-total').textContent = money(cart.total);
    cartBody.replaceChildren(...cart.items.map((item) => {
      const input = el('input', { type: 'number', min: 1, max: item.stock, value: item.quantity, className: 'form-control qty-input' });
      input.addEventListener('change', () => update('PUT', { id: item.id, quantity: Number(input.value) }));
      const remove = el('button', { className: 'btn btn-sm btn-outline-danger', textContent: 'Retirer' });
      remove.addEventListener('click', () => update('DELETE', { id: item.id }));
      return el('tr', {},
        el('td', {}, el('img', { src: 'images/products/' + item.photo, className: 'cart-thumb me-2', alt: '' }), item.name),
        el('td', { textContent: money(item.price) }),
        el('td', {}, input),
        el('td', { textContent: money(item.amount) }),
        el('td', {}, remove));
    }));
  };

  const load = async () => render(await api('api/cart'));
  const update = async (method, body) => {
    try {
      render(await api('api/cart', { method, body }));
    } catch (error) {
      toast(error.message, true);
      await load();
    }
  };
  load().catch((error) => toast(error.message, true));
}

/* ---------- 4. E-mail disponible ? ---------- */
const emailInput = document.getElementById('register-email');
if (emailInput) {
  const feedback = document.getElementById('email-feedback');
  emailInput.addEventListener('input', debounce(async () => {
    feedback.textContent = '';
    if (!emailInput.value || !emailInput.checkValidity()) return;
    try {
      const { available } = await api('api/check-email', { params: { email: emailInput.value } });
      feedback.textContent = available ? 'E-mail disponible' : 'E-mail déjà utilisé';
      feedback.className = 'form-text mb-2 ' + (available ? 'text-success' : 'text-danger');
    } catch (error) {
      toast(error.message, true);
    }
  }, 400));
}

/* ---------- 5. Confirmation avant suppression ---------- */
document.querySelectorAll('form[data-confirm]').forEach((form) => {
  form.addEventListener('submit', (e) => { if (!confirm(form.dataset.confirm)) e.preventDefault(); });
});
