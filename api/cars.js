const fs = require('node:fs');
const path = require('node:path');

let cachedCars = null;
function loadCars() {
  if (!cachedCars) {
    const filePath = path.join(__dirname, 'data', 'cars.json');
    cachedCars = JSON.parse(fs.readFileSync(filePath, 'utf8'));
  }
  return cachedCars;
}

module.exports = (req, res) => {
  res.setHeader('Content-Type', 'application/json; charset=utf-8');
  res.setHeader('Cache-Control', 'public, s-maxage=60, stale-while-revalidate=300');

  if (req.method !== 'GET' && req.method !== 'HEAD') {
    return res.status(405).json({ message: 'Method not allowed' });
  }

  const allCars = loadCars();
  const query = req.query || {};

  // Single car endpoint: /wp-json/autoelite/v1/cars/:id -> /api/cars?id=:id
  if (query.id !== undefined && String(query.id).trim() !== '') {
    const id = parseInt(String(query.id), 10);
    const car = allCars.find((item) => Number(item.id) === id);
    if (!car) {
      return res.status(404).json({ message: 'Unit mobil tidak ditemukan.' });
    }
    return res.status(200).json(car);
  }

  const search = String(query.search || '').trim().toLowerCase();
  const brand = String(query.brand || '').trim().toLowerCase();
  const category = String(query.category || '').trim().toLowerCase();
  const price = String(query.price || '').trim().toLowerCase();
  const sort = String(query.sort || 'default').trim().toLowerCase();
  const page = Math.max(1, parseInt(String(query.page || '1'), 10) || 1);
  const perPage = Math.min(24, Math.max(1, parseInt(String(query.per_page || '12'), 10) || 12));

  let filtered = allCars.filter((item) => {
    if (category) {
      const slugs = Array.isArray(item.category_slugs) ? item.category_slugs : [item.category_slug];
      if (!slugs.includes(category)) return false;
    }
    if (search) {
      const hay = `${item.title} ${item.brand} ${item.category_name} ${item.fuel} ${item.trans}`.toLowerCase();
      if (!hay.includes(search)) return false;
    }
    if (brand && String(item.brand || '').toLowerCase() !== brand) {
      return false;
    }
    const p = Number(item.price_num) || 0;
    if (price === 'under-400' && p >= 400) return false;
    if (price === '400-800' && (p < 400 || p > 800)) return false;
    if (price === 'over-800' && p <= 800) return false;
    return true;
  });

  if (sort === 'price-asc') {
    filtered = [...filtered].sort((a, b) => (a.price_num || 0) - (b.price_num || 0));
  } else if (sort === 'price-desc') {
    filtered = [...filtered].sort((a, b) => (b.price_num || 0) - (a.price_num || 0));
  } else if (sort === 'rating-desc') {
    filtered = [...filtered].sort((a, b) => (b.rating || 0) - (a.rating || 0));
  }

  const total = filtered.length;
  const totalPages = Math.max(1, Math.ceil(total / perPage));
  const offset = (page - 1) * perPage;
  const items = filtered.slice(offset, offset + perPage);

  return res.status(200).json({
    items,
    total,
    page,
    per_page: perPage,
    total_pages: totalPages,
    has_more: page < totalPages,
  });
};
