const fs = require('node:fs');
const path = require('node:path');

let cachedMeta = null;
function loadMeta() {
  if (!cachedMeta) {
    const filePath = path.join(__dirname, 'data', 'meta.json');
    cachedMeta = JSON.parse(fs.readFileSync(filePath, 'utf8'));
  }
  return cachedMeta;
}

module.exports = (req, res) => {
  res.setHeader('Content-Type', 'application/json; charset=utf-8');
  res.setHeader('Cache-Control', 'public, s-maxage=30, stale-while-revalidate=60');

  if (req.method !== 'GET' && req.method !== 'HEAD') {
    return res.status(405).json({ message: 'Method not allowed' });
  }

  const base = loadMeta();
  const now = new Date();
  const wibMs = now.getTime() + 7 * 60 * 60 * 1000;
  const wibDate = new Date(wibMs);
  const hour = wibDate.getUTCHours();
  const hh = String(hour).padStart(2, '0');
  const mm = String(wibDate.getUTCMinutes()).padStart(2, '0');
  const isOpenNow = hour >= 8 && hour < 20;

  return res.status(200).json({
    total_cars: base.total_cars,
    total_reviews: base.total_reviews,
    categories: base.categories,
    is_open_now: isOpenNow,
    time_wib: `${hh}:${mm} WIB`,
    status_label: isOpenNow ? 'Showroom Buka Sekarang' : 'Layanan WhatsApp 24 Jam',
    business_hours: base.business_hours || 'Senin - Minggu: 08.00 - 20.00',
  });
};
