// Tes logika prefix router: node --test docs/examples/webhook-router.test.mjs
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { decideTarget, orderIdOf } from './webhook-router.mjs';

test('donasi CATCPNS diteruskan ke subdomain', () => {
  assert.equal(decideTarget({
    event_type: 'payment.completed',
    data: { order_id: 'CATCPNS-DONASI-20261230223600-ABC123', amount: 10000 },
  }), 'catcpns');
});

test('order POS/aplikasi lain ke handler lama', () => {
  assert.equal(decideTarget({
    event_type: 'payment.completed',
    data: { order_id: 'POS-PRO-123', amount: 29000 },
  }), 'pos');
  assert.equal(decideTarget({ event_type: 'payment.expired', data: {} }), 'pos');
  assert.equal(decideTarget({}), 'pos');
});

test('payment.test diteruskan ke keduanya', () => {
  assert.equal(decideTarget({ event_type: 'payment.test', data: {} }), 'both');
});

test('order_id di level atas juga terbaca', () => {
  assert.equal(orderIdOf({ order_id: 'CATCPNS-DONASI-X' }), 'CATCPNS-DONASI-X');
  assert.equal(decideTarget({ type: 'payment.completed', order_id: 'CATCPNS-DONASI-X' }), 'catcpns');
});
