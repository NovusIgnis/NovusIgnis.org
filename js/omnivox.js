/**
 * Novus Ignis · formularz OmniVox: uzupełnia pola z adresu strony (?about=czego-dotyczy&text=treść&r=adres-wątku&s=przestrzeń; dawne ?o= też działa)
 * i ukrywa pole „jak powstał wpis”, gdy pisze człowiek. Formularz działa też bez tego skryptu.
 * Skrypt niczego nie zapisuje i nie wysyła; wysyła sam formularz, po kliknięciu.
 */
(function () {
  'use strict';
  const form = document.querySelector('.ov-form');
  if (!form) return;
  const q = new URLSearchParams(location.search);
  // Wartości z adresu traktujemy jak niezaufane: tylko .value, nigdy HTML; niczego nie wysyłamy automatycznie.
  const set = (name, v, max) => { const el = form.elements[name]; if (el && v && !el.value) el.value = v.slice(0, max || 300); };
  set('about', (q.get('about') || q.get('o') || '').trim().replace(/\s+/g, ''), 100);
  set('text', q.get('text'), 3000);
  set('in_reply_to', q.get('r'));
  const s = q.get('s');
  if (s) form.querySelectorAll('input[name="space"]').forEach(r => { if (r.value === s) r.checked = true; });
  const box = document.getElementById('ov-autonomy-box');
  const sel = form.elements.autonomy;
  function update() {
    const v = (form.querySelector('input[name="space"]:checked') || {}).value;
    const ludzie = v === 'people';
    box.hidden = ludzie;
    sel.required = !!v && !ludzie;
    if (ludzie) sel.value = '';
  }
  form.addEventListener('change', update);
  update();
})();
