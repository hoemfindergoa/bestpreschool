/* Shared admin helpers: picture upload + repeating rows */
(function () {
  const csrf = () => document.querySelector('input[name=csrf]').value;
  document.addEventListener('change', async e => {
    const inp = e.target;
    if (inp.matches('[data-upload]') && inp.files[0]) {
      const box = inp.closest('.imgbox'), btn = inp.parentElement, fd = new FormData();
      fd.append('file', inp.files[0]); fd.append('csrf', csrf());
      btn.classList.add('busy');
      try {
        const r = await (await fetch('upload.php', { method: 'POST', body: fd, credentials: 'same-origin' })).json();
        if (!r.ok) throw new Error(r.message);
        setImg(box, r.path);
      } catch (err) { alert(err.message || 'The picture could not be uploaded.'); }
      btn.classList.remove('busy'); inp.value = '';
    } else if (inp.matches('[data-img]')) setImg(inp.closest('.imgbox'), inp.value.trim());
  });
  function setImg(box, path) {
    const im = box.querySelector('img');
    box.querySelector('[data-img]').value = path;
    im.hidden = !path; if (path) im.src = /^https:/.test(path) ? path : '../' + path; else im.removeAttribute('src');
    window.dirty = true;
  }
  const renumber = list => [...list.children].forEach((row, i) => row.querySelectorAll('[name]').forEach(el => { el.name = el.name.replace(/\]\[(\d+|__i__)\]\[/, '][' + i + ']['); }));
  document.addEventListener('click', e => {
    const b = e.target.closest('button'); if (!b) return;
    if (b.matches('[data-clear]')) return setImg(b.closest('.imgbox'), '');
    if (b.matches('[data-add]')) {
      const w = b.closest('.rows'), list = w.querySelector('.rows-list');
      list.insertAdjacentHTML('beforeend', w.querySelector('template').innerHTML); renumber(list); window.dirty = true;
      const f = list.lastElementChild.querySelector('input,textarea'); f && f.focus(); return;
    }
    const row = b.closest('.row-item'); if (!row) return;
    const list = row.parentElement;
    if (b.matches('[data-del]')) row.remove();
    else if (b.matches('[data-up]')) row.previousElementSibling && list.insertBefore(row, row.previousElementSibling);
    else if (b.matches('[data-down]')) row.nextElementSibling && list.insertBefore(row.nextElementSibling, row);
    else return;
    renumber(list); window.dirty = true;
  });
  const lvl = s => s.closest('.row-item').classList.toggle('sub', s.value === 'sub');
  document.addEventListener('change', e => { if (e.target.matches('select[name$="[level]"]')) lvl(e.target); });
  document.querySelectorAll('.rows-list select[name$="[level]"]').forEach(lvl);
  document.querySelectorAll('form.cform').forEach(f => { f.addEventListener('input', () => window.dirty = true); f.addEventListener('submit', () => window.dirty = false); });
  window.addEventListener('beforeunload', e => { if (window.dirty && document.querySelector('form.cform')) { e.preventDefault(); e.returnValue = ''; } });
})();
