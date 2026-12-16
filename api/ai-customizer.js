const ALLOWED_MODELS = new Set([
  'gemini-2.5-flash',
  'gemini-2.5-pro',
  'gemini-2.0-flash',
]);

const COLOR_PRESETS = [
  { keywords: ['biru', 'sapphire', 'blue', 'navy', 'ocean'], hex: '#1d4ed8', name: 'Midnight Sapphire' },
  { keywords: ['hijau', 'emerald', 'green', 'racing'], hex: '#047857', name: 'British Racing Green' },
  { keywords: ['merah', 'rosso', 'red', 'crimson', 'ferrari', 'sporty'], hex: '#be123c', name: 'Rosso Corsa' },
  { keywords: ['ungu', 'purple', 'plum', 'violet', 'royal'], hex: '#6d28d9', name: 'Royal Plum' },
  { keywords: ['emas', 'gold', 'champagne', 'kuning', 'amber', 'mewah', 'default'], hex: '#c8962e', name: 'Champagne Gold' },
  { keywords: ['oranye', 'orange', 'tembaga', 'copper', 'bronze'], hex: '#c2410c', name: 'Burnt Copper' },
  { keywords: ['teal', 'tosca', 'cyan', 'turquoise'], hex: '#0f766e', name: 'Deep Teal' },
];

const FIELD_LIMITS = {
  brand_title: 40,
  primary_color: 7,
  hero_title: 110,
  hero_desc: 240,
  hero_btn1_text: 36,
  hero_btn2_text: 36,
  header_cta_text: 30,
  cta_title: 100,
  cta_desc: 220,
  footer_desc: 220,
  dealer_address: 140,
  phone_number: 32,
  business_hours: 70,
  wa_number: 20,
};

function cleanText(val, maxLen = 180) {
  return String(val || '')
    .replace(/<[^>]*>/g, '')
    .replace(/[\r\n\t]+/g, ' ')
    .replace(/\s{2,}/g, ' ')
    .trim()
    .slice(0, maxLen);
}

function normalizeWaNumber(raw) {
  let digits = String(raw || '').replace(/[^0-9]/g, '');
  if (!digits) return '';
  if (digits.startsWith('0')) digits = '62' + digits.slice(1);
  if (digits.length < 9 || digits.length > 16) return '';
  return digits;
}

function sanitizeChanges(rawChanges) {
  if (!rawChanges || typeof rawChanges !== 'object' || Array.isArray(rawChanges)) {
    return {};
  }
  const clean = {};
  for (const [key, maxLen] of Object.entries(FIELD_LIMITS)) {
    if (rawChanges[key] === undefined || rawChanges[key] === null) continue;
    const rawVal = String(rawChanges[key]).trim();
    if (!rawVal) continue;

    if (key === 'primary_color') {
      const m = rawVal.match(/^#?[0-9a-fA-F]{6}$/);
      if (m) clean.primary_color = (rawVal.startsWith('#') ? rawVal : '#' + rawVal).toLowerCase();
      continue;
    }
    if (key === 'wa_number') {
      const wa = normalizeWaNumber(rawVal);
      if (wa) clean.wa_number = wa;
      continue;
    }
    clean[key] = cleanText(rawVal, maxLen);
  }
  return clean;
}

async function parseJsonBody(req) {
  if (req.body && typeof req.body === 'object') return req.body;
  if (typeof req.body === 'string' && req.body.trim()) {
    try { return JSON.parse(req.body); } catch { return {}; }
  }
  const chunks = [];
  for await (const chunk of req) chunks.push(chunk);
  const raw = Buffer.concat(chunks).toString('utf8').trim();
  if (!raw) return {};
  try { return JSON.parse(raw); } catch { return {}; }
}

function runInstantFallbackEngine(prompt) {
  const lower = prompt.toLowerCase();
  const changes = {};
  const notes = [];

  if (/\b(reset|kembalikan|semula|awal)\b/i.test(prompt)) {
    return {
      reset: true,
      changes: {},
      reply: 'Siap! Saya siapkan aksi reset untuk mengembalikan seluruh warna, teks, dan kontak showroom ke tampilan default Champagne Gold.',
    };
  }

  // 1. Explicit hex color
  const hexMatch = prompt.match(/#([0-9a-fA-F]{6})\b/);
  if (hexMatch) {
    changes.primary_color = ('#' + hexMatch[1]).toLowerCase();
    notes.push(`warna utama ke ${changes.primary_color}`);
  } else if (/(warna|tema|nuansa|color|tombol|accent|biru|hijau|merah|ungu|emas|oranye|teal|sapphire|emerald|rosso|plum)/i.test(lower)) {
    for (const preset of COLOR_PRESETS) {
      if (preset.keywords.some((kw) => lower.includes(kw))) {
        changes.primary_color = preset.hex;
        notes.push(`warna utama ke ${preset.name} (${preset.hex})`);
        break;
      }
    }
  }

  // 2. Brand rename
  const brandMatch = prompt.match(/(?:brand|merek|nama\s+(?:web|website|dealer|showroom|toko))\s+(?:jadi|menjadi|ke|:)\s*["']?([^"'\n,.!?]{2,38})["']?/i);
  if (brandMatch) {
    changes.brand_title = cleanText(brandMatch[1], 40);
    notes.push(`nama brand menjadi "${changes.brand_title}"`);
  }

  // 3. Hero title
  const heroTitleMatch = prompt.match(/(?:judul\s*hero|headline|judul\s*utama|judul\s*banner)\s+(?:jadi|menjadi|ke|:)\s*["']?([^"'\n]{4,105})["']?/i);
  if (heroTitleMatch) {
    changes.hero_title = cleanText(heroTitleMatch[1], 110);
    notes.push(`judul hero menjadi "${changes.hero_title}"`);
  }

  // 4. Hero description
  const heroDescMatch = prompt.match(/(?:deskripsi\s*hero|subjudul|subtitle)\s+(?:jadi|menjadi|ke|:)\s*["']?([^"'\n]{6,220})["']?/i);
  if (heroDescMatch) {
    changes.hero_desc = cleanText(heroDescMatch[1], 240);
    notes.push('deskripsi hero diperbarui');
  }

  // 5. Primary CTA button text
  const btn1Match = prompt.match(/(?:tombol\s*(?:utama|hero|pertama|cta))\s+(?:jadi|menjadi|ke|:)\s*["']?([^"'\n,.!?]{2,34})["']?/i);
  if (btn1Match) {
    changes.hero_btn1_text = cleanText(btn1Match[1], 36);
    notes.push(`tombol utama menjadi "${changes.hero_btn1_text}"`);
  }

  // 6. WhatsApp number
  const waMatch = prompt.match(/(?:whatsapp|wa)\s*(?:jadi|menjadi|ke|:)?\s*((?:\+?62|0)[0-9\-\s]{8,16})/i);
  if (waMatch) {
    const wa = normalizeWaNumber(waMatch[1]);
    if (wa) {
      changes.wa_number = wa;
      notes.push(`nomor WhatsApp ke +${wa}`);
    }
  }

  // 7. Address
  const addrMatch = prompt.match(/(?:alamat|lokasi\s*showroom)\s+(?:jadi|menjadi|ke|:)\s*["']?([^"'\n]{6,135})["']?/i);
  if (addrMatch) {
    changes.dealer_address = cleanText(addrMatch[1], 140);
    notes.push('alamat showroom diperbarui');
  }

  // 8. Business hours
  const hoursMatch = prompt.match(/(?:jam\s*(?:buka|operasional))\s+(?:jadi|menjadi|ke|:)\s*["']?([^"'\n]{4,68})["']?/i);
  if (hoursMatch) {
    changes.business_hours = cleanText(hoursMatch[1], 70);
    notes.push('jam operasional diperbarui');
  }

  // 9. Thematic Indonesian mood shortcuts
  if (Object.keys(changes).length === 0) {
    if (/elegan|gelap|luxury|eksklusif|sultan/i.test(lower)) {
      changes.primary_color = '#c8962e';
      changes.hero_title = 'Koleksi Mobil Mewah Terkurasi untuk Klien Eksklusif';
      notes.push('nuansa Champagne Gold mewah & headline eksklusif');
    } else if (/ramah|keluarga|family|promo|ramadan|lebaran/i.test(lower)) {
      changes.primary_color = '#047857';
      changes.hero_title = 'Promo Spesial Showroom Mobil Premium Siap Pakai';
      changes.hero_btn1_text = 'Lihat Unit Promo';
      notes.push('nuansa Hijau Emerald & headline promo');
    } else if (/sport|balap|kencang|modern|futuristik/i.test(lower)) {
      changes.primary_color = '#be123c';
      changes.hero_title = 'Performa & Desain Sport Kelas Dunia';
      changes.hero_btn1_text = 'Eksplorasi Unit Sport';
      notes.push('nuansa Rosso Corsa sporty & headline performa');
    }
  }

  const sanitized = sanitizeChanges(changes);
  if (Object.keys(sanitized).length === 0) {
    return {
      reset: false,
      changes: {},
      reply: 'Saya belum menemukan perubahan spesifik di perintah tersebut. Coba contoh seperti: "Ubah tema jadi biru sapphire", "Ganti brand jadi JogjaAuto", "Ganti judul hero jadi Showroom Mobil Impian", atau masukkan Gemini API Key di Pengaturan agar AI memahami instruksi bebas yang lebih kompleks.',
    };
  }

  return {
    reset: false,
    changes: sanitized,
    reply: `Siap! Saya sudah menyusun usulan perubahan: ${notes.join(', ')}. Cek ringkasan di bawah lalu klik "Terapkan ke Website" untuk melihat hasilnya langsung di preview.`,
  };
}

async function callGeminiApi(apiKey, model, prompt, currentConfig) {
  const safeModel = ALLOWED_MODELS.has(model) ? model : 'gemini-2.5-flash';
  const systemInstruction = [
    'Anda adalah AutoElite AI Studio, asisten desain resmi untuk website dealer mobil mewah AutoElite.',
    'Tugas Anda: baca instruksi admin dalam bahasa Indonesia/Inggris lalu hasilkan JSON ketat tanpa markdown fence dengan struktur:',
    '{"reply":"penjelasan singkat & natural dalam Bahasa Indonesia (maks 2 kalimat)","reset":false,"changes":{...}}',
    'Kunci yang DIIZINKAN di dalam "changes" HANYA:',
    'brand_title, primary_color (hex 6 digit misal #1d4ed8), hero_title, hero_desc, hero_btn1_text, hero_btn2_text, header_cta_text, cta_title, cta_desc, footer_desc, dealer_address, phone_number, business_hours, wa_number (digit diawali 62).',
    'Sertakan HANYA kunci yang diminta diubah. Jika admin minta reset/kembalikan ke default, set "reset": true dan "changes": {}.',
    'Jangan pernah menyertakan tag HTML atau JavaScript.',
  ].join('\n');

  const endpoint = `https://generativelanguage.googleapis.com/v1beta/models/${encodeURIComponent(safeModel)}:generateContent?key=${encodeURIComponent(apiKey)}`;
  const payload = {
    system_instruction: { parts: [{ text: systemInstruction }] },
    contents: [
      {
        role: 'user',
        parts: [
          {
            text: `Konfigurasi saat ini: ${JSON.stringify(currentConfig || {})}\n\nInstruksi admin: ${prompt}`,
          },
        ],
      },
    ],
    generationConfig: {
      temperature: 0.35,
      maxOutputTokens: 600,
      responseMimeType: 'application/json',
    },
  };

  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), 18000);
  try {
    const resp = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
      signal: controller.signal,
    });
    const data = await resp.json().catch(() => null);
    if (!resp.ok) {
      const errMsg = data?.error?.message || `Gemini API HTTP ${resp.status}`;
      throw new Error(errMsg);
    }
    const rawText = data?.candidates?.[0]?.content?.parts?.[0]?.text || '';
    const jsonStr = rawText.replace(/^```json\s*/i, '').replace(/```\s*$/i, '').trim();
    const parsed = JSON.parse(jsonStr);
    return {
      mode: 'gemini',
      model: safeModel,
      reset: Boolean(parsed.reset),
      changes: parsed.reset ? {} : sanitizeChanges(parsed.changes),
      reply: cleanText(parsed.reply || 'Perubahan berhasil disiapkan oleh Gemini AI.', 320),
    };
  } finally {
    clearTimeout(timer);
  }
}

module.exports = async (req, res) => {
  res.setHeader('Content-Type', 'application/json; charset=utf-8');
  res.setHeader('Cache-Control', 'no-store');

  if (req.method === 'GET') {
    return res.status(200).json({
      ok: true,
      has_server_key: Boolean(process.env.GEMINI_API_KEY && process.env.GEMINI_API_KEY.trim()),
      models: Array.from(ALLOWED_MODELS),
      allowed_fields: Object.keys(FIELD_LIMITS),
    });
  }

  if (req.method !== 'POST') {
    return res.status(405).json({ ok: false, error: 'Method not allowed' });
  }

  const body = await parseJsonBody(req);
  const prompt = cleanText(body.prompt, 500);
  if (!prompt) {
    return res.status(400).json({ ok: false, error: 'Tuliskan perintah perubahan tampilan terlebih dahulu.' });
  }

  const requestedModel = cleanText(body.model, 40) || 'gemini-2.5-flash';
  const serverKey = String(process.env.GEMINI_API_KEY || '').trim();
  const userKey = String(body.apiKey || '').trim();
  const activeKey = userKey || serverKey;
  const currentConfig = sanitizeChanges(body.currentConfig || {});

  if (activeKey && body.forceDemo !== true) {
    try {
      const result = await callGeminiApi(activeKey, requestedModel, prompt, currentConfig);
      return res.status(200).json({ ok: true, ...result });
    } catch (err) {
      const fallback = runInstantFallbackEngine(prompt);
      return res.status(200).json({
        ok: true,
        mode: 'demo-fallback',
        model: requestedModel,
        warning: `Gemini API gagal (${cleanText(err.message, 120)}). Dialihkan sementara ke mode pintar lokal.`,
        ...fallback,
      });
    }
  }

  const fallback = runInstantFallbackEngine(prompt);
  return res.status(200).json({
    ok: true,
    mode: 'demo',
    model: 'instant-demo',
    ...fallback,
  });
};
