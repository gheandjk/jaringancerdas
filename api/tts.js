module.exports = async (req, res) => {
  res.setHeader('Content-Type', 'application/json; charset=utf-8');

  try {
    let text = '';
    let lang = 'id';

    if (req.method === 'POST') {
      const body = typeof req.body === 'string' ? JSON.parse(req.body || '{}') : (req.body || {});
      text = String(body.text || '').trim();
      if (body.lang) lang = String(body.lang).trim();
    } else {
      text = String((req.query && req.query.text) || '').trim();
      if (req.query && req.query.lang) lang = String(req.query.lang).trim();
    }

    if (!text) {
      return res.status(400).json({ error: 'Teks tidak boleh kosong.' });
    }

    // Batasi panjang agar kompatibel dengan endpoint TTS
    const safeText = text.slice(0, 200);
    const safeLang = /^[a-z]{2}(-[A-Z]{2})?$/.test(lang) ? lang : 'id';
    const ttsUrl =
      'https://translate.google.com/translate_tts?ie=UTF-8&q=' +
      encodeURIComponent(safeText) +
      '&tl=' +
      encodeURIComponent(safeLang) +
      '&client=tw-ob';

    const upstream = await fetch(ttsUrl, {
      method: 'GET',
      signal: AbortSignal.timeout(8000),
      headers: {
        'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      }
    });

    if (!upstream.ok) {
      return res.status(502).json({
        error: 'Layanan TTS tidak merespons (HTTP ' + upstream.status + ').'
      });
    }

    const arrayBuf = await upstream.arrayBuffer();
    if (!arrayBuf || arrayBuf.byteLength === 0) {
      return res.status(502).json({ error: 'Data audio kosong dari server TTS.' });
    }

    const base64 = Buffer.from(arrayBuf).toString('base64');
    return res.status(200).json({
      audioBase64: 'data:audio/mp3;base64,' + base64,
      text: safeText
    });
  } catch (err) {
    return res.status(502).json({ error: 'Gagal menghubungi layanan TTS.' });
  }
};
