<script>
  const fixtureStudents = [{ nis: '00017', name: 'Intan Lestari', grade: '9A', active: true }];
  const fixtureLog = [];
  window.google = { script: { run: { withSuccessHandler(success) {
    return { withFailureHandler() {
      return { request(action, token, data) {
        const responses = {
          login: () => 'mock-session',
          summary: () => ({ date: data || '2026-11-20', today: '2026-11-20', zone: 'Asia/Makassar', total: fixtureStudents.length,
            present: fixtureLog.length, pending: fixtureStudents.length - fixtureLog.length, log: fixtureLog }),
          students: () => [...fixtureStudents],
          add: () => fixtureStudents.push({ ...data, active: true }),
          card: () => ({ ...fixtureStudents.find(s => s.nis === data), code: 'AS1-' + 'f'.repeat(26) }),
          scan: () => {
            const entry = { ...fixtureStudents[0], time: '07:30:00', status: 'Hadir' };
            const duplicate = Boolean(fixtureLog.length);
            if (!duplicate) fixtureLog.push(entry);
            return { ...entry, duplicate };
          }
        };
        queueMicrotask(() => success({ ok: true, value: responses[action]() }));
      } };
    } };
  } } } };

  async function test() {
    const check = (value, label) => { if (!value) throw new Error(label); };
    const tick = () => new Promise(resolve => setTimeout(resolve, 0));
    const checks = [];
    $('operator-key').value = 'a'.repeat(64);
    $('login-form').requestSubmit($('login-form').querySelector('button'));
    await tick();
    check(!$('overview').hidden && $('pending').textContent === '1', 'login and overview');
    check(document.documentElement.scrollWidth <= window.innerWidth, 'overview width');
    $('scan-code').value = 'AS1-' + 'f'.repeat(26);
    $('scan-form').requestSubmit($('scan-form').querySelector('button'));
    await tick();
    check($('present').textContent === '1' && $('history-rows').textContent.includes('Intan Lestari'), 'record scan');
    $('scan-code').value = 'AS1-' + 'f'.repeat(26);
    $('scan-form').requestSubmit($('scan-form').querySelector('button'));
    await tick();
    check($('scan-message').textContent.includes('Sudah tercatat') && $('history-rows').rows.length === 1, 'duplicate scan');
    $('go-students').click();
    await tick();
    $('add-student').click();
    $('nis').value = '00018';
    $('name').value = 'Raka Pratama';
    $('grade').value = '9B';
    $('student-form').requestSubmit($('student-form').querySelector('button'));
    await tick();
    check($('student-rows').rows.length === 2, 'add student');
    $('student-search').value = 'Raka';
    $('student-search').dispatchEvent(new Event('input'));
    check($('student-rows').rows.length === 1, 'search filter');
    $('student-rows').querySelector('button').click();
    await tick();
    check($('card-dialog').open && $('download-qr').href.startsWith('data:image/png') && $('card-name').textContent === 'Raka Pratama', 'card preview and PNG');
    window.print = () => checks.push($('print-area').textContent.includes('Raka Pratama'));
    $('print-card').click();
    check(checks[0], 'print area');
    $('card-dialog').close();
    await tick();
    $('sign-out').click();
    check(!$('login').hidden && !$('student-rows').rows.length, 'logout and reset');
    document.body.dataset.browserTest = 'passed';
  }
  test().catch(error => document.body.dataset.browserTest = error.message);
</script>
