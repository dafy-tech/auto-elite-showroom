function cleanText(val, maxLen = 200) {
  return String(val || '')
    .replace(/<[^>]*>/g, '')
    .trim()
    .slice(0, maxLen);
}

async function parseBody(req) {
  if (req.body && typeof req.body === 'object') {
    return req.body;
  }
  if (typeof req.body === 'string' && req.body.length > 0) {
    const params = new URLSearchParams(req.body);
    return Object.fromEntries(params.entries());
  }
  const chunks = [];
  for await (const chunk of req) {
    chunks.push(chunk);
  }
  const raw = Buffer.concat(chunks).toString('utf8');
  if (!raw) return {};
  if (raw.trim().startsWith('{')) {
    try {
      return JSON.parse(raw);
    } catch {
      return {};
    }
  }
  const params = new URLSearchParams(raw);
  return Object.fromEntries(params.entries());
}

module.exports = async (req, res) => {
  res.setHeader('Content-Type', 'application/json; charset=utf-8');
  res.setHeader('Cache-Control', 'no-store');

  if (req.method !== 'POST') {
    return res.status(405).json({ success: false, data: { message: 'Metode tidak diizinkan.' } });
  }

  const body = await parseBody(req);
  const action = cleanText(body.action, 64);

  if (action === 'submit_test_drive' || action === 'autoelite_submit_test_drive') {
    const nama = cleanText(body.nama || body.name, 80);
    const telepon = cleanText(body.telepon || body.phone, 32);
    const mobil = cleanText(body.mobil || body.car, 120) || 'Unit Pilihan Anda';
    if (!nama || !telepon) {
      return res.status(400).json({
        success: false,
        data: { message: 'Mohon lengkapi nama dan nomor telepon/WhatsApp Anda.' },
      });
    }
    return res.status(200).json({
      success: true,
      data: {
        message: `Terima kasih ${nama}! Jadwal VIP Test Drive untuk ${mobil} telah diterima. Konsultan kami akan segera menghubungi Anda via WhatsApp.`,
      },
    });
  }

  if (action === 'submit_review' || action === 'autoelite_submit_review') {
    const nama = cleanText(body.nama || body.reviewer_name, 80);
    const ulasan = cleanText(body.ulasan || body.review_text, 500);
    if (!nama || !ulasan) {
      return res.status(400).json({
        success: false,
        data: { message: 'Mohon isi nama dan ulasan Anda.' },
      });
    }
    return res.status(200).json({
      success: true,
      data: {
        message: `Terima kasih ${nama}! Ulasan Anda berhasil dikirim dan menunggu moderasi tim AutoElite.`,
      },
    });
  }

  return res.status(400).json({
    success: false,
    data: { message: 'Permintaan tidak dikenali.' },
  });
};
