const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

przycisk.addEventListener('click', function () {
  const otwarte = menu.classList.toggle('menu--open');
  przycisk.setAttribute('aria-expanded', otwarte);
});

// Dodatkowo: po kliknięciu linku lub klawiszu Escape menu na telefonie się zamyka
function zamknijMenu() {
  menu.classList.remove('menu--open');
  przycisk.setAttribute('aria-expanded', false);
}

menu.addEventListener('click', function (e) {
  if (e.target.closest('a')) zamknijMenu();
});

document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape' && menu.classList.contains('menu--open')) {
    zamknijMenu();
    przycisk.focus();
  }
});

// Płynny, wolniejszy zjazd do sekcji po kliknięciu linku #usługi, #cennik, #kontakt lub „↑”.
// Wbudowane przewijanie przeglądarki jest szybkie i nie da się ustawić jego czasu,
// dlatego przewijamy sami: czas zależy od odległości, a ruch łagodnie przyspiesza i zwalnia.
const mniejRuchu = window.matchMedia('(prefers-reduced-motion: reduce)');
document.documentElement.style.scrollBehavior = 'auto';   // wyłącza szybkie przewijanie z CSS
let animacjaPrzewijania = null;

function wygladzenie(t) {                                  // łagodny start i łagodne hamowanie
  return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
}

function pozycjaSekcji(cel) {
  let y = 0;
  for (let el = cel; el; el = el.offsetParent) y += el.offsetTop;   // bez wpływu animacji wjazdu
  const margines = parseFloat(getComputedStyle(cel).scrollMarginTop) || 0;
  return Math.max(0, Math.min(y - margines, document.documentElement.scrollHeight - innerHeight));
}

function przewinDo(y) {
  cancelAnimationFrame(animacjaPrzewijania);
  const start = scrollY;
  const dystans = y - start;
  const czas = Math.min(2200, Math.max(1100, Math.abs(dystans) * 0.45));   // 1,1–2,2 s
  let poczatek = null;

  function krok(teraz) {
    if (poczatek === null) poczatek = teraz;
    const postep = Math.min(1, (teraz - poczatek) / czas);
    scrollTo(0, start + dystans * wygladzenie(postep));
    if (postep < 1) animacjaPrzewijania = requestAnimationFrame(krok);
  }
  animacjaPrzewijania = requestAnimationFrame(krok);
}

// jeśli użytkownik sam zacznie przewijać, animacja od razu się zatrzymuje
['wheel', 'touchstart', 'keydown'].forEach(function (zdarzenie) {
  addEventListener(zdarzenie, function () { cancelAnimationFrame(animacjaPrzewijania); }, { passive: true });
});

document.addEventListener('click', function (e) {
  const link = e.target.closest('a[href^="#"]');
  if (!link || e.ctrlKey || e.metaKey || e.shiftKey) return;
  const hash = link.getAttribute('href');
  const cel = hash === '#' ? document.body : document.querySelector(hash);
  if (!cel) return;

  e.preventDefault();
  const y = hash === '#' ? 0 : pozycjaSekcji(cel);
  if (mniejRuchu.matches) scrollTo(0, y); else przewinDo(y);

  history.pushState(null, '', hash === '#' ? location.pathname + location.search : hash);
  if (hash !== '#') {                                      // fokus dla klawiatury i czytników ekranu
    if (!cel.hasAttribute('tabindex')) cel.setAttribute('tabindex', '-1');
    cel.focus({ preventScroll: true });
  }
});

// Etapy serwisu: przyciski przełączają opis, liczbę i pasek postępu
const proces = document.querySelector('.process');
const etapy = document.querySelectorAll('.steps-nav button');

etapy.forEach(function (btn) {
  btn.addEventListener('click', function () {
    const nr = btn.dataset.step;
    proces.style.setProperty('--p', btn.dataset.p);
    etapy.forEach(function (b) {
      b.setAttribute('aria-pressed', b === btn);
    });
    proces.querySelectorAll('.step, .process__fact').forEach(function (el) {
      if (el.dataset.step === nr) {
        el.removeAttribute('hidden');
      } else {
        el.setAttribute('hidden', '');
      }
    });
  });
});

// Filtr ceny bez przeładowania strony.
// Formularz dalej wysyła GET ?max=..., a PHP filtruje w bazie (WHERE cena <= :max).
// JavaScript pobiera gotową odpowiedź w tle i podmienia tylko tabelę i wykres,
// więc strona nie wczytuje się od nowa i nie zjeżdża z góry do cennika.
const filtrCeny = document.querySelector('.filter');

if (filtrCeny && window.fetch && window.DOMParser) {
  const poleMax = filtrCeny.querySelector('input[name="max"]');
  const komunikat = document.createElement('p');
  komunikat.className = 'visually-hidden';
  komunikat.setAttribute('role', 'status');
  filtrCeny.appendChild(komunikat);
  let opoznienie;

  function adresFiltra() {
    const dane = new URLSearchParams(new FormData(filtrCeny));
    if (!dane.get('max')) dane.delete('max');
    const zapytanie = dane.toString();
    return 'index.php' + (zapytanie ? '?' + zapytanie : '');
  }

  async function zaladujCennik(adres) {
    try {
      const odp = await fetch(adres);
      const dok = new DOMParser().parseFromString(await odp.text(), 'text/html');

      // podmień wiersze tabeli i wykres
      document.querySelector('.price-table tbody').replaceWith(dok.querySelector('.price-table tbody'));
      document.querySelector('.pricing__chart').replaceWith(dok.querySelector('.pricing__chart'));

      // pokaż lub schowaj link „Wyczyść filtr”
      const staryLink = filtrCeny.querySelector('a');
      const nowyLink = dok.querySelector('.filter a');
      if (staryLink) staryLink.remove();
      if (nowyLink) filtrCeny.insertBefore(nowyLink, komunikat);

      // adres w pasku przeglądarki zgadza się z filtrem (bez przewijania)
      history.replaceState(null, '', adres + '#cennik');

      const wiersze = document.querySelectorAll('.price-table tbody tr td.num').length;
      komunikat.textContent = 'Pokazano usługi: ' + wiersze;
    } catch (blad) {
      window.location.href = adres + '#cennik';   // awaryjnie zwykłe przeładowanie
    }
  }

  filtrCeny.addEventListener('submit', function (e) {
    e.preventDefault();
    clearTimeout(opoznienie);
    zaladujCennik(adresFiltra());
  });

  // filtruje też w trakcie pisania (chwilę po ostatnim znaku)
  poleMax.addEventListener('input', function () {
    clearTimeout(opoznienie);
    opoznienie = setTimeout(function () {
      if (poleMax.value === '' || poleMax.checkValidity()) zaladujCennik(adresFiltra());
    }, 450);
  });

  // „Wyczyść filtr” też bez przeładowania
  filtrCeny.addEventListener('click', function (e) {
    const link = e.target.closest('a');
    if (!link) return;
    e.preventDefault();
    poleMax.value = '';
    zaladujCennik(adresFiltra());
  });
}