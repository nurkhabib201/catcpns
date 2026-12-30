// Webhook router pusat Sumopod (Node 18+, tanpa dependency).
//
// Dipasang sebagai handler mikaylatech.web.id/webhook — URL webhook yang
// SUDAH terdaftar di Sumopod tidak diubah/ditimpa. Router ini hanya
// meneruskan body apa adanya berdasarkan prefix order_id:
//   CATCPNS-*  -> https://catcpns.mikaylatech.web.id/donasi/webhook
//   lainnya    -> handler lama (POS), pindahkan handler lama ke URL internal
//                 mis. https://mikaylatech.web.id/webhook-pos atau localhost
//   payment.test (tanpa order_id) -> diteruskan ke keduanya
//
// Header X-Webhook-Token dan Svix diteruskan utuh, jadi verifikasi tetap
// dilakukan aplikasi tujuan. Tidak ada secret di file ini.
//
// Jalankan:  POS_WEBHOOK_URL=https://mikaylatech.web.id/webhook-pos \
//            node webhook-router.mjs        (PORT bawaan 3100)
// Lalu arahkan mikaylatech.web.id/webhook ke service ini (reverse proxy).

import { createServer } from 'node:http';
import { pathToFileURL } from 'node:url';

export const CATCPNS_WEBHOOK_URL =
  process.env.CATCPNS_WEBHOOK_URL || 'https://catcpns.mikaylatech.web.id/donasi/webhook';
export const POS_WEBHOOK_URL =
  process.env.POS_WEBHOOK_URL || 'https://mikaylatech.web.id/webhook-pos';

export function orderIdOf(payload) {
  return String(payload?.data?.order_id ?? payload?.order_id ?? '');
}

/** Tujuan penerusan: 'catcpns' | 'pos' | 'both' (khusus payment.test). */
export function decideTarget(payload) {
  const type = String(payload?.event_type ?? payload?.type ?? '');
  if (type === 'payment.test') return 'both';
  return orderIdOf(payload).startsWith('CATCPNS-') ? 'catcpns' : 'pos';
}

const FORWARD_HEADERS = ['content-type', 'x-webhook-token', 'svix-id', 'svix-timestamp', 'svix-signature'];

async function forward(url, rawBody, headers) {
  const out = {};
  for (const name of FORWARD_HEADERS) {
    if (headers[name]) out[name] = headers[name];
  }
  const res = await fetch(url, {
    method: 'POST',
    headers: out,
    body: rawBody,
    signal: AbortSignal.timeout(8000),
  });
  return { status: res.status, body: await res.text() };
}

export async function handleWebhook(rawBody, headers) {
  let payload = {};
  try { payload = JSON.parse(rawBody); } catch { /* body bukan JSON -> handler lama */ }
  const target = decideTarget(payload);

  if (target === 'both') {
    const results = await Promise.allSettled([
      forward(CATCPNS_WEBHOOK_URL, rawBody, headers),
      forward(POS_WEBHOOK_URL, rawBody, headers),
    ]);
    const ok = results.some((r) => r.status === 'fulfilled' && r.value.status >= 200 && r.value.status < 300);
    return { status: ok ? 200 : 502, body: JSON.stringify({ ok, test: true }) };
  }

  const url = target === 'catcpns' ? CATCPNS_WEBHOOK_URL : POS_WEBHOOK_URL;
  return forward(url, rawBody, headers);
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const port = Number(process.env.PORT || 3100);
  createServer((req, res) => {
    if (req.method !== 'POST') { res.writeHead(405).end(); return; }
    const chunks = [];
    req.on('data', (c) => chunks.push(c));
    req.on('end', async () => {
      try {
        const result = await handleWebhook(Buffer.concat(chunks).toString('utf8'), req.headers);
        res.writeHead(result.status, { 'content-type': 'application/json' }).end(result.body);
      } catch {
        res.writeHead(502, { 'content-type': 'application/json' }).end('{"ok":false}');
      }
    });
  }).listen(port, () => console.log(`webhook router jalan di :${port}`));
}
