const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const crypto = require('node:crypto');
const fs = require('node:fs');
const vm = require('node:vm');

const root = 'absensi-qr/';
const read = name => fs.readFileSync(root + name, 'utf8');
const qr = read('Qr.html').match(/<script>([\s\S]*?)<\/script>/)[1];
const codes = ['AS1-' + '0'.repeat(26), 'AS1-' + 'f'.repeat(26), ...Array.from({ length: 48 }, () => 'AS1-' + crypto.randomBytes(13).toString('hex'))];
const generated = vm.runInNewContext(qr + '; codes.map(qrMatrix);', { codes });
const reference = JSON.parse(execFileSync('php', ['scratch/absensi-qr-reference.php'], { input: JSON.stringify(codes) }));
for (let i = 0; i < codes.length; i++) {
  const differing = generated[i].flatMap((row, y) => row.flatMap((value, x) => value === reference[i][y][x] ? [] : [`${x},${y}`]));
  assert(differing.length === 0, `${codes[i]} differs at ${differing.length} modules: ${differing.slice(0, 35)}`);
}
console.log(`${codes.length} QR matrices match BaconQrCode`);

const rows = {
  SISWA: [['NIS', 'Nama', 'Kelas', 'Kode QR', 'Aktif'], ['00017', 'Intan Lestari', '9A', '', 'TRUE']],
  ABSENSI: [['Tanggal', 'Jam', 'NIS', 'Nama', 'Kelas', 'Status']]
};
function range(tab, first, col, count, width) {
  const rows = Array.from({ length: count }, (_, index) => first + index);
  const self = {
    getRow: () => first,
    getDisplayValues: () => rows.map(i => Array.from({ length: width }, (_, j) => tab[i - 1]?.[col - 1 + j] ?? '')),
    setValue(value) { return self.setRichTextValues([[value]]); },
    setNumberFormat() { return self; },
    setRichTextValues(values) {
      rows.forEach((i, index) => {
        tab[i - 1] ??= [];
        values[index].forEach((value, j) => tab[i - 1][col - 1 + j] = value);
      });
      return self;
    },
    createTextFinder(value) {
      return { matchEntireCell: () => ({ findAll: () => rows.filter(i => tab[i - 1]?.[col - 1] === value).map(i => range(tab, i, col, 1, 1)) }) };
    }
  };
  return self;
}
const book = {
  getSheetByName(name) {
    return {
      getLastRow: () => rows[name].length,
      getMaxRows: () => 100,
      getRange: (r, c, n = 1, w = 1) => range(rows[name], r, c, n, w)
    };
  },
  getSpreadsheetTimeZone: () => 'Asia/Makassar'
};
let day = '2026-11-20';
let held = false;
const teacher = 'guru@example.com';
let activeEmail = '';
const context = vm.createContext({
  console,
  SpreadsheetApp: {
    openById: id => (assert.equal(id, 'fixture-sheet-id'), book),
    flush: () => assert(held),
    newRichTextValue: () => ({ setText: value => ({ build: () => value }) })
  },
  LockService: { getScriptLock: () => ({
    tryLock: () => (assert.equal(held, false), held = true),
    releaseLock: () => (assert(held), held = false)
  }) },
  PropertiesService: { getScriptProperties: () => ({ getProperties: () => ({
    SHEET_ID: 'fixture-sheet-id', TEACHER_EMAIL: teacher
  }) }) },
  Session: { getActiveUser: () => ({ getEmail: () => activeEmail }) },
  Utilities: {
    getUuid: crypto.randomUUID,
    formatDate: (_, zone, format) => (assert.equal(zone, 'Asia/Makassar'), format === 'yyyy-MM-dd' ? day : '07:25:00')
  }
});
vm.runInContext(read('Code.gs'), context);
const api = context.request;
assert.equal(api('summary').ok, false);
activeEmail = 'akun-lain@example.com';
assert.equal(api('students').ok, false);
assert.equal(api('add', { nis: '04000', name: 'Tanpa Akses', grade: '9A' }).ok, false);
assert.equal(rows.SISWA.length, 2);
activeEmail = teacher.toUpperCase();
assert.equal(api('summary', '').value.pending, 1);
assert.equal(api('students').value[0].code, undefined);
assert.equal(api('add', { nis: '00017', name: 'Duplikat', grade: '9A' }).ok, false);
assert.equal(api('add', { nis: '00002', name: 'Tanpa Kelas', grade: '' }).ok, false);
const added = api('add', { nis: '00002', name: '=teks & contoh', grade: '9A' });
assert.equal(added.ok, true);
assert.equal(added.value.nis, '00002');
assert.match(added.value.code, /^AS1-[a-f0-9]{26}$/);
assert.equal(added.value.code, api('card', '00002').value.code);
assert.equal(rows.SISWA[2][1], '=teks & contoh');
const code = api('card', '00017').value.code;
assert.equal(code, api('card', '00017').value.code);
assert.equal(api('scan', 'kode-salah').ok, false);
assert.equal(api('scan', 'AS1-' + '0'.repeat(26)).ok, false);
assert.equal(api('scan', code).value.duplicate, false);
assert.equal(api('scan', code).value.duplicate, true);
assert.equal(rows.ABSENSI.length, 2);
assert.equal(rows.ABSENSI[1][2], '00017');
assert.equal(api('summary', '').value.pending, 1);
day = '2026-11-21';
assert.equal(api('scan', code).value.duplicate, false);
assert.equal(api('summary', '2026-11-20').value.present, 1);
assert.equal(api('summary', '2026-11-20').value.pending, null);
rows.SISWA[1][4] = 'FALSE';
assert.equal(api('scan', code).ok, false);
assert.equal(api('card', '00017').ok, false);
assert.equal(rows.ABSENSI.length, 3);
assert.equal(held, false);
console.log('Auth, NIS, controlled writes, card creation, duplicate scan, rollover, recap and inactive card passed');

const index = read('Index.html').replace('<?!= qrSource ?>', read('Qr.html')).replace('<?= teacherEmail ?>', teacher);
for (const [, script] of index.matchAll(/<script>([\s\S]*?)<\/script>/g)) new vm.Script(script);
assert.deepEqual(JSON.parse(read('appsscript.json')).webapp, { access: 'MYSELF', executeAs: 'USER_DEPLOYING' });
fs.writeFileSync('scratch/absensi-qr-preview.html', index);
console.log('Frontend scripts and manifest parse');

async function verifyForm() {
  const elements = new Map();
  const calls = [];
  const code = 'AS1-' + 'a'.repeat(26);
  const student = { nis: '00041', name: 'Raka Pratama', grade: '9B', active: true };
  const messages = [];
  const events = {};
  const cameraUrl = 'https://kelas.blogspot.com/p/absensi-siswa.html';
  const appOrigin = 'https://n-fixture-script.googleusercontent.com';
  const popup = { closed: false, postMessage: (data, target) => messages.push({ data, target }) };
  let opened;
  const empty = { today: day, date: day, zone: 'Asia/Makassar', present: 0, pending: 0, total: 0, log: [] };
  function element(id) {
    if (!elements.has(id)) elements.set(id, {
      events: {}, value: '', disabled: false, hidden: false, open: false,
      dataset: { cameraUrl }, querySelector: () => ({}),
      addEventListener(event, listener) { this.events[event] = listener; },
      reset() { this.wasReset = true; },
      close() { this.open = false; },
      showModal() { this.open = true; },
      replaceChildren() {}
    });
    return elements.get(id);
  }
  const frontend = vm.createContext({
    window: { addEventListener: (name, fn) => events[name] = fn, open: url => (opened = new URL(url), popup), setTimeout() {} },
    URL, URLSearchParams, crypto: crypto.webcrypto, location: { origin: appOrigin },
    document: { getElementById: element, createElement: () => ({ toDataURL: () => 'data:image/png;base64,fixture' }) },
    FormData: class { constructor() { return Object.entries(student); } },
    drawQr: (_, payload) => assert.equal(payload, code),
    google: { script: { run: { withSuccessHandler(success) { return { withFailureHandler() { return { request(action, data) {
      calls.push(action);
      if (action === 'add') assert.equal(data.nis, student.nis);
      if (action === 'scan') assert.equal(data, code);
      const responses = { add: { ...student, code }, summary: empty, scan: { ...student, time: '07:30:00', duplicate: false } };
      if (action !== 'students') success({ ok: true, value: responses[action] });
    } }; } }; } } } }
  });
  vm.runInContext([...index.matchAll(/<script>([\s\S]*?)<\/script>/g)].at(-1)[1], frontend);
  const form = element('student-form');
  const button = {};
  await form.events.submit({ preventDefault() {}, currentTarget: form, submitter: button });
  assert.deepEqual(calls, ['summary', 'add', 'students']);
  assert.equal(form.wasReset, true);
  assert.equal(button.disabled, false);
  assert.equal(element('card-dialog').open, true);
  assert.equal(element('card-name').textContent, student.name);
  assert.equal(element('download-qr').download, 'qr-00041.png');
  console.log('Saving the student immediately opens the matching QR card while the roster refreshes');

  element('scan-camera').events.click();
  const params = new URLSearchParams(opened.hash.slice(1));
  const nonce = params.get('absensi-camera');
  assert.match(nonce, /^[a-f0-9]{32}$/);
  assert.equal(params.get('origin'), appOrigin);
  assert.equal(opened.origin, 'https://kelas.blogspot.com');
  const send = (type, extra = {}, sender = popup, origin = opened.origin) => events.message({ source: sender, origin, data: { type, nonce, ...extra } });
  await send('absensi-camera-ready', {}, {});
  await send('absensi-camera-ready', {}, popup, 'https://other.example.com');
  await send('absensi-camera-ready', { nonce: 'wrong' });
  assert.equal(messages.length, 0);
  await send('absensi-camera-ready');
  assert.equal(messages.at(-1).data.type, 'absensi-camera-connected');
  await send('absensi-camera-code', { id: 4, code });
  assert.equal(messages.at(-1).data.id, 4);
  assert.equal(messages.at(-1).data.message, 'Kehadiran berhasil dicatat.');
  assert.equal(calls.filter(action => action === 'scan').length, 1);
  console.log('Dashboard authenticates the Blogger popup and records a camera scan');
}

async function verifyBloggerCamera() {
  const source = read('Blogger.html').match(/<script>([\s\S]*?)<\/script>/)[1];
  const appOrigin = 'https://n-fixture-script.googleusercontent.com';
  const nonce = 'a'.repeat(32);
  const code = 'AS1-' + 'f'.repeat(26);
  const parsed = new URL(`https://kelas.blogspot.com/p/absensi-siswa.html#absensi-camera=${nonce}&origin=${encodeURIComponent(appOrigin)}`);
  const callbacks = {};
  const sent = [];
  let captureCount = 0;
  let stoppedCount = 0;
  const app = { postMessage: (data, target) => sent.push({ data, target }) };
  const wnd = { opener: app, addEventListener: (name, fn) => callbacks[name] = fn, close() {}, jsQR: () => ({ data: code }) };
  const elements = new Map();
  function element(id) {
    if (!elements.has(id)) elements.set(id, { style: {}, addEventListener: (event, fn) => callbacks[`${id}:${event}`] = fn,
      readyState: 2, videoWidth: 1280, videoHeight: 720, play: async () => {} });
    return elements.get(id);
  }
  vm.runInNewContext(source, {
    location: parsed, URLSearchParams, window: wnd, history: { replaceState() {} },
    setTimeout() { return 0; }, clearTimeout() {},
    document: { getElementById: element, head: { append: script => script.onload() }, createElement: () => ({
      getContext: () => ({ drawImage() {}, getImageData: () => ({ data: [] }) })
    }) },
    navigator: { mediaDevices: { async getUserMedia(constraints) {
      captureCount++;
      assert.equal(constraints.video.facingMode.ideal, 'environment');
      assert.equal(constraints.audio, false);
      return { getTracks: () => [{ stop: () => ++stoppedCount }] };
    } } }
  });

  assert.equal(sent[0].data.type, 'absensi-camera-ready');
  assert.equal(captureCount, 0);
  const receive = (type, rest = {}, origin = appOrigin) => callbacks.message({ source: app, origin, data: { type, nonce, ...rest } });
  receive('absensi-camera-connected', {}, 'https://wrong.example');
  assert.equal(captureCount, 0);
  receive('absensi-camera-connected');
  await new Promise(resolve => setImmediate(resolve));
  assert.equal(captureCount, 1);
  assert.equal(sent[1].data.code, code);
  assert.equal(sent[1].target, appOrigin);
  assert.equal(Object.keys(sent[1].data).sort().join(','), 'code,id,nonce,type');
  receive('absensi-camera-result', { id: 2, message: 'stale' });
  assert.notEqual(element('absensi-camera-status').textContent, 'stale');
  receive('absensi-camera-result', { id: 1, message: 'Berhasil' });
  assert.equal(element('absensi-camera-status').textContent, 'Berhasil');
  callbacks['absensi-close-camera:click']();
  assert.equal(stoppedCount, 1);
  console.log('Blogger starts and stops camera, sends only QR text, and handles scan acknowledgements');
}

(async () => { await verifyForm(); await verifyBloggerCamera(); })().catch(error => { console.error(error); process.exitCode = 1; });
