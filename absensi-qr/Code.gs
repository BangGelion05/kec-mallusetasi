const TABS = {
  SISWA: ['NIS', 'Nama', 'Kelas', 'Kode QR', 'Aktif'],
  ABSENSI: ['Tanggal', 'Jam', 'NIS', 'Nama', 'Kelas', 'Status']
};
const CARD_CODE = /^AS1-[a-f0-9]{26}$/;

function onOpen() {
  SpreadsheetApp.getUi().createMenu('Absensi QR')
    .addItem('Siapkan absensi dan akun guru', 'setupAbsensi_')
    .addItem('Hubungkan kamera Blogger', 'setupCamera_')
    .addToUi();
}

function setupAbsensi_() {
  const book = SpreadsheetApp.getActiveSpreadsheet();
  const ui = SpreadsheetApp.getUi();
  const teacher = activeEmail_();
  if (!teacher) return ui.alert('Masuk dengan akun Google guru untuk menyiapkan absensi.');
  locked_(() => {
    const props = PropertiesService.getScriptProperties();
    const current = props.getProperty('SHEET_ID');
    const registered = props.getProperty('TEACHER_EMAIL');
    if (registered && registered !== teacher) fail_('Absensi sudah terhubung ke satu akun guru lain.');
    if (current && current !== book.getId()) fail_('Proyek ini sudah terhubung ke spreadsheet lain.');
    for (const [name, headers] of Object.entries(TABS)) {
      const sheet = book.getSheetByName(name);
      if (sheet && sheet.getLastRow() &&
          JSON.stringify(sheet.getRange(1, 1, 1, headers.length).getDisplayValues()[0]) !== JSON.stringify(headers)) {
        fail_(`Header tab ${name} berbeda. Gunakan spreadsheet baru atau ubah nama tab lama.`);
      }
    }
    for (const [name, headers] of Object.entries(TABS)) {
      const sheet = book.getSheetByName(name) || book.insertSheet(name);
      sheet.getRange(1, 1, 1, headers.length).setValues([headers])
        .setBackground('#15392d').setFontColor('#ffffff').setFontWeight('bold');
      sheet.setFrozenRows(1);
      sheet.getRange(2, 1, sheet.getMaxRows() - 1, headers.length).setNumberFormat('@');
      const widths = name === 'SISWA' ? [120, 245, 125, 290, 90] : [130, 110, 120, 245, 125, 110];
      widths.forEach((width, i) => sheet.setColumnWidth(i + 1, width));
    }
    if (!current) book.setSpreadsheetTimeZone('Asia/Makassar');
    props.setProperties({ SHEET_ID: book.getId(), TEACHER_EMAIL: teacher });
  });
  ui.alert('Absensi siap', `Akun guru yang terhubung: ${teacher}`, ui.ButtonSet.OK);
}

function activeEmail_() {
  return Session.getActiveUser().getEmail().trim().toLowerCase();
}

function setupCamera_() {
  teacherAccess_();
  const ui = SpreadsheetApp.getUi();
  const response = ui.prompt('Hubungkan kamera Blogger', 'Tempel URL HTTPS halaman Absensi Siswa yang sudah dipublikasikan, tanpa parameter atau # di akhir.', ui.ButtonSet.OK_CANCEL);
  if (response.getSelectedButton() !== ui.Button.OK) return;
  const url = response.getResponseText().trim();
  if (!/^https:\/\/[a-z0-9.-]+\.[a-z]{2,}\/p\/[a-z0-9._-]+\.html$/i.test(url)) {
    return ui.alert('Gunakan link halaman Blogger, misalnya https://nama-blog.blogspot.com/p/absensi-siswa.html.');
  }
  PropertiesService.getScriptProperties().setProperty('BLOGGER_CAMERA_URL', url);
  ui.alert('Kamera Blogger tersambung. Muat ulang dashboard absensi dan klik Buka kamera.');
}

function teacherAccess_() {
  const props = PropertiesService.getScriptProperties().getProperties();
  if (!props.SHEET_ID || !props.TEACHER_EMAIL) fail_('Buka Google Sheets dan pilih Absensi QR → Siapkan absensi dan akun guru.');
  if (activeEmail_() !== props.TEACHER_EMAIL) fail_('Buka aplikasi menggunakan akun Google guru yang terdaftar.');
  return { sheetId: props.SHEET_ID, email: props.TEACHER_EMAIL, cameraUrl: props.BLOGGER_CAMERA_URL || '' };
}

function doGet() {
  let access;
  try {
    access = teacherAccess_();
  } catch (error) {
    if (error.name !== 'InputError') throw error;
    const blocked = HtmlService.createTemplate('<!doctype html><html lang="id"><head><meta charset="utf-8"></head><body style="font:16px system-ui;max-width:28rem;margin:56px auto;padding:0 20px;color:#182721"><h1>Absensi Siswa</h1><p><?= message ?></p></body></html>');
    blocked.message = error.message;
    return blocked.evaluate().setTitle('Akses Absensi Siswa').addMetaTag('viewport', 'width=device-width, initial-scale=1');
  }
  const page = HtmlService.createTemplateFromFile('Index');
  page.teacherEmail = access.email;
  page.cameraUrl = access.cameraUrl;
  page.qrSource = HtmlService.createHtmlOutputFromFile('Qr').getContent();
  return page.evaluate().setTitle('Absensi Siswa')
    .addMetaTag('viewport', 'width=device-width, initial-scale=1');
}

function request(action, data) {
  try {
    const { sheetId } = teacherAccess_();
    const book = SpreadsheetApp.openById(sheetId);
    switch (action) {
      case 'summary': return { ok: true, value: summary_(book, data) };
      case 'students': return { ok: true, value: students_(book).map(studentView_) };
      case 'add': return { ok: true, value: locked_(() => addStudent_(book, data)) };
      case 'card': return { ok: true, value: locked_(() => card_(book, data)) };
      case 'scan': return { ok: true, value: locked_(() => scan_(book, data)) };
      default: fail_('Operasi tidak tersedia.');
    }
  } catch (error) {
    if (error.name === 'InputError') return { ok: false, message: error.message };
    console.error(error);
    return { ok: false, message: 'Layanan sedang bermasalah. Coba kembali atau hubungi pengelola spreadsheet.' };
  }
}

function students_(book) {
  const sheet = book.getSheetByName('SISWA');
  return rows_(sheet, 5).map(([nis, name, grade, code, active], index) => ({
    row: index + 2, nis: nis.trim(), name: name.trim(),
    grade: grade.trim(), code: code.trim(), active: active.trim().toUpperCase() === 'TRUE'
  })).filter(student => student.nis);
}

function studentView_({ nis, name, grade, active }) {
  return { nis, name, grade, active };
}

function summary_(book, selection) {
  const { date: today } = clock_(book);
  const date = selection || today;
  if (typeof date !== 'string' || !/^\d{4}-\d{2}-\d{2}$/.test(date) || date > today) fail_('Tanggal rekap tidak valid.');
  const iso = new Date(`${date}T00:00:00Z`);
  if (isNaN(iso.getTime()) || iso.toISOString().slice(0, 10) !== date) fail_('Tanggal rekap tidak valid.');
  const log = logOnDate_(book, date).reverse().map(([, time, nis, name, grade, status]) => ({
    time, nis, name, grade, status
  }));
  const recorded = new Set(log.map(row => row.nis));
  const roster = students_(book).filter(student => student.active);
  return { date, today, zone: book.getSpreadsheetTimeZone(), total: roster.length,
    present: log.length, pending: date === today ? roster.filter(student => !recorded.has(student.nis)).length : null, log };
}

function addStudent_(book, data) {
  const nis = required_(data && data.nis, 24, 'NIS');
  if (!/^[A-Za-z0-9][A-Za-z0-9.-]*$/.test(nis)) fail_('NIS hanya boleh berisi huruf, angka, titik, atau tanda hubung.');
  const name = required_(data.name, 90, 'Nama siswa');
  const grade = required_(data.grade, 30, 'Kelas');
  if (students_(book).some(student => student.nis.toLowerCase() === nis.toLowerCase())) {
    fail_('NIS sudah terdaftar. Buka kartu dari daftar siswa.');
  }
  const sheet = book.getSheetByName('SISWA');
  const row = sheet.getLastRow() + 1;
  ensureRow_(sheet, row);
  const code = newCardCode_();
  writeText_(sheet, row, [nis, name, grade, code, 'TRUE']);
  return { nis, name, grade, active: true, code };
}

function card_(book, nis) {
  const roster = students_(book);
  const student = roster.find(item => item.nis === nis);
  if (!student || !student.active) fail_('Kartu hanya tersedia untuk siswa aktif.');
  if (roster.filter(item => item.nis.toLowerCase() === student.nis.toLowerCase()).length !== 1) fail_('NIS ganda di tab SISWA.');
  if (!CARD_CODE.test(student.code) || roster.some(item => item.row !== student.row && item.code === student.code)) {
    if (student.code) fail_('Kode QR tidak valid atau ganda. Periksa tab SISWA.');
    student.code = newCardCode_();
    book.getSheetByName('SISWA').getRange(student.row, 4).setValue(student.code);
  }
  return { ...studentView_(student), code: student.code };
}

function scan_(book, raw) {
  const code = typeof raw === 'string' ? raw.trim() : '';
  if (!CARD_CODE.test(code)) fail_('Format kode tidak sesuai dengan kartu absensi.');
  const roster = students_(book);
  const matches = roster.filter(item => item.code === code);
  if (matches.length !== 1 || !matches[0].active) fail_('Kartu tidak terdaftar, ganda, atau tidak aktif.');
  const { nis, name, grade } = matches[0];
  if (roster.filter(item => item.nis.toLowerCase() === nis.toLowerCase()).length !== 1) fail_('NIS ganda di tab SISWA.');
  const { date, time } = clock_(book);
  const old = logOnDate_(book, date).find(row => row[2].toLowerCase() === nis.toLowerCase());
  if (old) return { duplicate: true, name, grade, time: old[1] };
  const sheet = book.getSheetByName('ABSENSI');
  const row = sheet.getLastRow() + 1;
  ensureRow_(sheet, row);
  writeText_(sheet, row, [date, time, nis, name, grade, 'Hadir']);
  return { duplicate: false, name, grade, time };
}

function logOnDate_(book, date) {
  const sheet = book.getSheetByName('ABSENSI');
  const count = sheet.getLastRow() - 1;
  if (count < 1) return [];
  const matches = sheet.getRange(2, 1, count, 1).createTextFinder(date).matchEntireCell(true).findAll();
  if (!matches.length) return [];
  const indices = matches.map(match => match.getRow()).sort((a, b) => a - b);
  const first = indices[0];
  const block = sheet.getRange(first, 1, indices[indices.length - 1] - first + 1, 6).getDisplayValues();
  return indices.map(index => block[index - first]);
}

function rows_(sheet, columns) {
  const count = sheet.getLastRow() - 1;
  return count > 0 ? sheet.getRange(2, 1, count, columns).getDisplayValues() : [];
}

function ensureRow_(sheet, row) {
  if (row > sheet.getMaxRows()) sheet.insertRowsAfter(sheet.getMaxRows(), 100);
}

function clock_(book) {
  const now = new Date();
  const zone = book.getSpreadsheetTimeZone();
  return { date: Utilities.formatDate(now, zone, 'yyyy-MM-dd'), time: Utilities.formatDate(now, zone, 'HH:mm:ss') };
}

function required_(value, limit, label) {
  const clean = typeof value === 'string' ? value.trim() : '';
  if (!clean || clean.length > limit || /[\r\n\t]/.test(clean)) fail_(`${label} wajib diisi (maksimal ${limit} karakter).`);
  return clean;
}

function writeText_(sheet, row, values) {
  sheet.getRange(row, 1, 1, values.length).setNumberFormat('@').setRichTextValues([
    values.map(value => SpreadsheetApp.newRichTextValue().setText(value).build())
  ]);
}

function locked_(task) {
  const lock = LockService.getScriptLock();
  if (!lock.tryLock(15000)) fail_('Aplikasi sedang sibuk. Silakan coba lagi.');
  try {
    const result = task();
    SpreadsheetApp.flush();
    return result;
  } finally {
    lock.releaseLock();
  }
}

function newCardCode_() {
  return `AS1-${Utilities.getUuid().replace(/-/g, '').toLowerCase().slice(0, 26)}`;
}

function fail_(message) {
  const error = new Error(message);
  error.name = 'InputError';
  throw error;
}
