const dns = require('dns').promises;
const net = require('net');

function isPrivateOrBlockedHost(host) {
  const lower = host.toLowerCase();
  if (lower === 'localhost' || lower.endsWith('.local') || lower === '::1') {
    return true;
  }
  if (/^(127\.|10\.|192\.168\.|169\.254\.|0\.)/.test(lower)) {
    return true;
  }
  const m = lower.match(/^172\.(\d+)\./);
  if (m && Number(m[1]) >= 16 && Number(m[1]) <= 31) {
    return true;
  }
  return false;
}

function measureTcpLatency(host, port, timeoutMs = 2500) {
  return new Promise((resolve) => {
    const start = Date.now();
    const socket = net.createConnection({ host, port });
    let done = false;

    const finish = (ms) => {
      if (done) return;
      done = true;
      socket.destroy();
      resolve(ms);
    };

    socket.setTimeout(timeoutMs);
    socket.on('connect', () => finish(Date.now() - start));
    socket.on('timeout', () => finish(-1));
    socket.on('error', () => finish(-1));
  });
}

module.exports = async (req, res) => {
  res.setHeader('Content-Type', 'application/json; charset=utf-8');

  try {
    let rawUrl = '';
    if (req.method === 'POST') {
      const body = typeof req.body === 'string' ? JSON.parse(req.body || '{}') : (req.body || {});
      rawUrl = String(body.url || '').trim();
    } else {
      rawUrl = String((req.query && req.query.url) || '').trim();
    }

    if (!rawUrl) {
      return res.status(400).json({ error: 'Silakan masukkan URL atau domain target.' });
    }

    let targetUrl = rawUrl;
    if (!/^https?:\/\//i.test(targetUrl)) {
      targetUrl = 'https://' + targetUrl;
    }

    let parsed;
    try {
      parsed = new URL(targetUrl);
    } catch {
      return res.status(400).json({ error: 'Domain tidak valid. Silakan masukkan URL yang benar.' });
    }

    if (parsed.protocol !== 'http:' && parsed.protocol !== 'https:') {
      return res.status(400).json({ error: 'Hanya protokol HTTP dan HTTPS yang didukung.' });
    }

    const domain = parsed.hostname;
    if (!domain || !domain.includes('.') || isPrivateOrBlockedHost(domain)) {
      return res.status(400).json({ error: 'Domain tidak valid atau tidak diizinkan untuk dipindai.' });
    }

    // 1. Deteksi Jaringan (IP & Latensi TCP)
    let ip = 'Tidak ditemukan';
    try {
      const resolved = await dns.lookup(domain);
      ip = resolved.address;
      if (isPrivateOrBlockedHost(ip)) {
        return res.status(400).json({ error: 'Alamat IP privat tidak diizinkan untuk dipindai.' });
      }
    } catch {
      return res.status(400).json({ error: 'Domain tidak ditemukan (DNS lookup gagal).' });
    }

    const port = parsed.port ? Number(parsed.port) : (parsed.protocol === 'https:' ? 443 : 80);
    const latency = await measureTcpLatency(domain, port, 2500);

    // 2. Deteksi Hardware & Server (Header Fingerprinting)
    let httpCode = 0;
    let serverSoftware = 'Unknown / Hidden';

    try {
      let response = await fetch(targetUrl, {
        method: 'HEAD',
        redirect: 'follow',
        signal: AbortSignal.timeout(5000),
        headers: { 'User-Agent': 'AI-Network-Scanner/1.0' }
      });

      if (response.status === 405 || response.status === 501) {
        response = await fetch(targetUrl, {
          method: 'GET',
          redirect: 'follow',
          signal: AbortSignal.timeout(5000),
          headers: { 'User-Agent': 'AI-Network-Scanner/1.0' }
        });
      }

      httpCode = response.status;
      serverSoftware = response.headers.get('server') || 'Unknown / Hidden';
    } catch {
      httpCode = 0;
      serverSoftware = 'Unknown / Hidden';
    }

    // 3. Rule-Based AI Estimator Hardware & Jaringan
    let aiScore = 100;
    let predictedHardware = 'Standard Cloud Instance (2 vCPU, 4GB RAM)';
    let networkQuality = 'Excellent';

    if (latency > 300 || latency === -1) {
      aiScore = 40;
      networkQuality = 'Poor / High Congestion';
    } else if (latency > 150) {
      aiScore = 70;
      networkQuality = 'Moderate / Average';
    }

    const lowerServer = serverSoftware.toLowerCase();
    if (lowerServer.includes('cloudflare')) {
      predictedHardware = 'Edge CDN Network (Distributed Proxy)';
    } else if (lowerServer.includes('nginx') && latency >= 0 && latency < 90) {
      predictedHardware = 'High-Performance Dedicated Server (SSD, Optimized RAM)';
    } else if (httpCode >= 400 || httpCode === 0) {
      aiScore = 30;
      predictedHardware = 'Server Down / Restricted Access';
    }

    return res.status(200).json({
      domain,
      ip,
      latency,
      http_code: httpCode,
      server_software: serverSoftware,
      ai_score: aiScore,
      network_quality: networkQuality,
      predicted_hardware: predictedHardware
    });
  } catch (err) {
    return res.status(500).json({ error: 'Terjadi kesalahan saat memindai target.' });
  }
};
