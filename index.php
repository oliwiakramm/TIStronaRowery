<?php
require __DIR__ . '/baza.php';

// Filtr ceny z adresu, np. index.php?max=100 (bez parametru pokazuje wszystko)
$max = filter_var($_GET['max'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

// Cennik z bazy (tabelę uslugi tworzy setup.php)
try {
    $z = $pdo->prepare('SELECT nazwa, cena, popularnosc FROM uslugi WHERE cena <= :max ORDER BY id');
    $z->execute(['max' => $max === false ? PHP_INT_MAX : $max]);
    $cennik = $z->fetchAll();
} catch (PDOException $e) {
    $cennik = [];   // baza jeszcze nie utworzona lub bez kolumny popularnosc: uruchom php setup.php
}

// Bonus: powitanie z adresu, np. index.php?imie=Ola
$imie = (isset($_GET['imie']) && is_string($_GET['imie']) && trim($_GET['imie']) !== '')
    ? trim($_GET['imie'])
    : 'Gościu';

// Bonus: wykres SVG liczony z tej samej tablicy co cennik (kolumna popularnosc)
$wiersz = 52;                                       // wysokość jednego wiersza wykresu
$wys    = count($cennik) * $wiersz;
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Szprycha – serwis rowerowy w Bydgoszczy. Przeglądy, naprawy, regulacje i cennik usług.">
  <title>Szprycha – serwis rowerowy</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="app.js" defer></script>
</head>
<body>

  <header class="site-header">
    <a class="logo" href="#">
      <svg viewBox="0 0 120 64" width="56" height="30" role="img" aria-labelledby="logo-tytul"
           fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round">
        <title id="logo-tytul">Szprycha</title>
        <circle cx="28" cy="42" r="18"/>
          <circle cx="92" cy="42" r="18"/>
          <polyline points="28,42 46,20 82,20 54,42 28,42" stroke="#8a737a"/>
          <polyline points="82,20 92,42" stroke="#8a737a"/>
      </svg>
      <span>szprycha</span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu" aria-label="Menu">
      <span class="menu-toggle__bar" aria-hidden="true"></span>
      <span class="menu-toggle__bar" aria-hidden="true"></span>
      <span class="menu-toggle__bar" aria-hidden="true"></span>
    </button>
    <nav class="menu" id="menu" aria-label="Menu główne">
      <a href="#uslugi">Usługi</a>
      <a href="#cennik">Cennik</a>
      <a href="#kontakt">Kontakt</a>
    </nav>
    <a class="btn btn-contact" href="tel:+48500100200">Zadzwoń <i aria-hidden="true">↗</i></a>
  </header>

  <div class="hero">
    <div class="hero__grid">
      <div>
        <p class="greeting"><span class="badge badge--sage" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.6 5.6 4.4 9.4 10 10-5.6.6-9.4 4.4-10 10-.6-5.6-4.4-9.4-10-10 5.6-.6 9.4-4.4 10-10z"/></svg></span>Cześć, <?= htmlspecialchars($imie) ?>!</p>
        <h1 class="hero__title">Serwisujemy <svg class="squiggle" viewBox="0 0 100 40" aria-hidden="true" focusable="false"><path d="M4 22 C14 2 28 4 30 20 S44 38 54 22 L94 22 M82 10 L94 22 L82 34"/></svg> rowery <span class="badge badge--spin" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9"/></svg></span> z&nbsp;pasją <span class="badge badge--sage" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.6 5.6 4.4 9.4 10 10-5.6.6-9.4 4.4-10 10-.6-5.6-4.4-9.4-10-10 5.6-.6 9.4-4.4 10-10z"/></svg></span></h1>
      </div>
      <div class="hero__aside">
        <p class="caps">Szprycha to serwis rowerowy w Bydgoszczy. Przeglądy, naprawy i regulacje rowerów szosowych, gravelowych i miejskich.</p>
        <a class="link-arrow" href="#uslugi">Zobacz usługi <span aria-hidden="true">→</span></a>
      </div>
    </div>

    <div class="ticker" aria-hidden="true"><div class="ticker__track"><span class="caps">Start</span><span class="caps">Diagnoza</span><span class="caps">Przegląd</span><span class="caps">Regulacja</span><span class="caps">Napęd</span><span class="caps">Hamulce</span><span class="caps">Koła</span><span class="caps">Odbiór</span><span class="caps">Start</span><span class="caps">Diagnoza</span><span class="caps">Przegląd</span><span class="caps">Regulacja</span><span class="caps">Napęd</span><span class="caps">Hamulce</span><span class="caps">Koła</span><span class="caps">Odbiór</span></div></div>

    <div class="stage">
      <svg viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" role="img" aria-labelledby="stage-tytul">
          <title id="stage-tytul">Ilustracja: rower szosowy gotowy do jazdy, obok unoszą się klucz i dętka</title>
          <path class="cloud" d="M70 190c0-34 30-58 62-50 10-34 58-46 84-20 30-14 66 6 66 40 26 4 40 26 34 50H84c-12-4-14-12-14-20z"/>
          <path class="cloud" d="M880 120c0-30 28-52 58-44 12-30 56-38 78-14 28-10 58 10 58 38 22 6 32 24 26 42H896c-10-6-16-14-16-22z"/>
          <path class="cloud" d="M1000 300c0-24 22-40 46-34 10-24 46-30 62-10 24-8 46 8 46 30 18 4 26 20 20 34h-158c-10-4-16-10-16-20z"/>
          <!-- ziemia i cień -->
          <line class="ground" x1="40" y1="542" x2="1160" y2="542"/>
          <ellipse class="shadow" cx="580" cy="544" rx="300" ry="10"/>
          <!-- rower szosowy: koła na jednej linii, rama w proporcjach -->
          <circle class="tyre" cx="360" cy="440" r="100"/><circle class="rim" cx="360" cy="440" r="88"/><g class="sp spin"><line x1="360" y1="440" x2="448.0" y2="440.0"/><line x1="360" y1="440" x2="445.8" y2="459.6"/><line x1="360" y1="440" x2="439.3" y2="478.2"/><line x1="360" y1="440" x2="428.8" y2="494.9"/><line x1="360" y1="440" x2="414.9" y2="508.8"/><line x1="360" y1="440" x2="398.2" y2="519.3"/><line x1="360" y1="440" x2="379.6" y2="525.8"/><line x1="360" y1="440" x2="360.0" y2="528.0"/><line x1="360" y1="440" x2="340.4" y2="525.8"/><line x1="360" y1="440" x2="321.8" y2="519.3"/><line x1="360" y1="440" x2="305.1" y2="508.8"/><line x1="360" y1="440" x2="291.2" y2="494.9"/><line x1="360" y1="440" x2="280.7" y2="478.2"/><line x1="360" y1="440" x2="274.2" y2="459.6"/><line x1="360" y1="440" x2="272.0" y2="440.0"/><line x1="360" y1="440" x2="274.2" y2="420.4"/><line x1="360" y1="440" x2="280.7" y2="401.8"/><line x1="360" y1="440" x2="291.2" y2="385.1"/><line x1="360" y1="440" x2="305.1" y2="371.2"/><line x1="360" y1="440" x2="321.8" y2="360.7"/><line x1="360" y1="440" x2="340.4" y2="354.2"/><line x1="360" y1="440" x2="360.0" y2="352.0"/><line x1="360" y1="440" x2="379.6" y2="354.2"/><line x1="360" y1="440" x2="398.2" y2="360.7"/><line x1="360" y1="440" x2="414.9" y2="371.2"/><line x1="360" y1="440" x2="428.8" y2="385.1"/><line x1="360" y1="440" x2="439.3" y2="401.8"/><line x1="360" y1="440" x2="445.8" y2="420.4"/></g><circle class="dk" cx="360" cy="440" r="9"/>
          <circle class="tyre" cx="800" cy="440" r="100"/><circle class="rim" cx="800" cy="440" r="88"/><g class="sp spin"><line x1="800" y1="440" x2="888.0" y2="440.0"/><line x1="800" y1="440" x2="885.8" y2="459.6"/><line x1="800" y1="440" x2="879.3" y2="478.2"/><line x1="800" y1="440" x2="868.8" y2="494.9"/><line x1="800" y1="440" x2="854.9" y2="508.8"/><line x1="800" y1="440" x2="838.2" y2="519.3"/><line x1="800" y1="440" x2="819.6" y2="525.8"/><line x1="800" y1="440" x2="800.0" y2="528.0"/><line x1="800" y1="440" x2="780.4" y2="525.8"/><line x1="800" y1="440" x2="761.8" y2="519.3"/><line x1="800" y1="440" x2="745.1" y2="508.8"/><line x1="800" y1="440" x2="731.2" y2="494.9"/><line x1="800" y1="440" x2="720.7" y2="478.2"/><line x1="800" y1="440" x2="714.2" y2="459.6"/><line x1="800" y1="440" x2="712.0" y2="440.0"/><line x1="800" y1="440" x2="714.2" y2="420.4"/><line x1="800" y1="440" x2="720.7" y2="401.8"/><line x1="800" y1="440" x2="731.2" y2="385.1"/><line x1="800" y1="440" x2="745.1" y2="371.2"/><line x1="800" y1="440" x2="761.8" y2="360.7"/><line x1="800" y1="440" x2="780.4" y2="354.2"/><line x1="800" y1="440" x2="800.0" y2="352.0"/><line x1="800" y1="440" x2="819.6" y2="354.2"/><line x1="800" y1="440" x2="838.2" y2="360.7"/><line x1="800" y1="440" x2="854.9" y2="371.2"/><line x1="800" y1="440" x2="868.8" y2="385.1"/><line x1="800" y1="440" x2="879.3" y2="401.8"/><line x1="800" y1="440" x2="885.8" y2="420.4"/></g><circle class="dk" cx="800" cy="440" r="9"/>
          <g class="ln" stroke-width="5">
            <line x1="360" y1="432" x2="560" y2="426"/>
            <line x1="360" y1="448" x2="560" y2="478"/>
          </g>
          <circle class="dk" cx="360" cy="440" r="14"/>
          <g class="ln" stroke-width="12">
            <polyline points="360,440 560,452 509,285"/>
            <polyline points="360,440 512,294"/>
            <polyline points="506,292 735,274"/>
            <polyline points="560,452 752,322"/>
            <polyline points="735,272 752,322"/>
            <path d="M752 322 L786 414 Q792 432 800 440"/>
            <path d="M509 285 L499 250"/>
            <path d="M738 270 L744 254 L774 250"/>
          </g>
          <g class="ln" stroke-width="10">
            <path d="M466 246 Q500 236 536 250"/>
            <path d="M774 250 Q808 250 808 282 Q808 312 784 314"/>
          </g>
          <circle class="ln" cx="560" cy="452" r="28" stroke-width="9"/>
          <g class="ln spin" stroke-width="9"><path d="M560 408 V496 M542 408 H578 M542 496 H578"/></g>
          <!-- klucz z prawej, z dala od roweru -->
          <g class="float">
            <path class="dk" transform="translate(170 80)" d="M920 300a34 34 0 0 0-44 44l-58 58 26 26 58-58a34 34 0 0 0 44-44l-20 20-20-6-6-20z"/>
          </g>
          <!-- dętka z lewej -->
          <g class="float" style="animation-delay:-2s"><circle class="ln" cx="140" cy="430" r="58" stroke-width="16"/><circle class="ln" cx="140" cy="430" r="36" stroke-width="3"/></g>
          <path class="spark" style="animation-delay:0s" transform="translate(300 130) scale(1.6)" d="M0-12c.7 6.6 5.4 11.3 12 12-6.6.7-11.3 5.4-12 12-.7-6.6-5.4-11.3-12-12 6.6-.7 11.3-5.4 12-12z"/>
          <path class="spark" style="animation-delay:-1s" transform="translate(700 90) scale(1.1)" d="M0-12c.7 6.6 5.4 11.3 12 12-6.6.7-11.3 5.4-12 12-.7-6.6-5.4-11.3-12-12 6.6-.7 11.3-5.4 12-12z"/>
          <path class="spark" style="animation-delay:-2s" transform="translate(1100 210) scale(1.6)" d="M0-12c.7 6.6 5.4 11.3 12 12-6.6.7-11.3 5.4-12 12-.7-6.6-5.4-11.3-12-12 6.6-.7 11.3-5.4 12-12z"/>
          <path class="spark" style="animation-delay:-1.5s" transform="translate(160 300) scale(1.1)" d="M0-12c.7 6.6 5.4 11.3 12 12-6.6.7-11.3 5.4-12 12-.7-6.6-5.4-11.3-12-12 6.6-.7 11.3-5.4 12-12z"/>
        </svg>
      <p class="stage__chip"><span class="badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9"/></svg></span>Po przeglądzie: gotowy do jazdy</p>
    </div>
  </div>

  <main>
    <div class="words" aria-hidden="true"><div class="words__track"><span>Jeździsz</span> <svg class="squiggle" viewBox="0 0 100 40" aria-hidden="true" focusable="false"><path d="M4 22 C14 2 28 4 30 20 S44 38 54 22 L94 22 M82 10 L94 22 L82 34"/></svg> <b>my</b> <span class="badge badge--spin" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9"/></svg></span> <b>dbamy</b> <span class="badge badge--sage" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.6 5.6 4.4 9.4 10 10-5.6.6-9.4 4.4-10 10-.6-5.6-4.4-9.4-10-10 5.6-.6 9.4-4.4 10-10z"/></svg></span> <span>o resztę</span> <span class="badge badge--slate badge--spin" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9"/></svg></span> <span>Jeździsz</span> <svg class="squiggle" viewBox="0 0 100 40" aria-hidden="true" focusable="false"><path d="M4 22 C14 2 28 4 30 20 S44 38 54 22 L94 22 M82 10 L94 22 L82 34"/></svg> <b>my</b> <span class="badge badge--spin" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9"/></svg></span> <b>dbamy</b> <span class="badge badge--sage" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.6 5.6 4.4 9.4 10 10-5.6.6-9.4 4.4-10 10-.6-5.6-4.4-9.4-10-10 5.6-.6 9.4-4.4 10-10z"/></svg></span> <span>o resztę</span> <span class="badge badge--slate badge--spin" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9"/></svg></span> </div></div>

    <section id="uslugi" class="reveal">
      <div class="section-head">
        <div>
          <span class="caps">(01) Co robimy</span>
          <h2>Usługi</h2>
        </div>
        <p>Od szybkiej regulacji po pełny serwis. Każdy rower wraca do Ciebie sprawdzony punkt po punkcie.</p>
      </div>

      <div class="cards">
        <article class="card">
          <div class="card__top"><span>01</span><span aria-hidden="true">(+)</span></div>
          <svg class="card__icon" viewBox="0 0 56 56" aria-hidden="true" focusable="false"><g class="ln"><path d="M36 10a10 10 0 0 0-13 13L9 37l10 10 14-14a10 10 0 0 0 13-13l-6 6-6-2-2-6z"/></g></svg>
          <h3>Przegląd</h3>
          <p>Hamulce i przerzutki.</p>
          <p class="card__price"><span>od</span> 120 <span>zł</span></p>
        </article>

        <article class="card card--highlight">
          <div class="card__top"><span>02</span><span aria-hidden="true">(+)</span></div>
          <svg class="card__icon" viewBox="0 0 56 56" aria-hidden="true" focusable="false"><g class="ln"><circle cx="28" cy="28" r="16"/><circle cx="28" cy="28" r="5"/><line x1="44.0" y1="28.0" x2="49.0" y2="28.0"/><line x1="42.8" y1="34.1" x2="47.4" y2="36.0"/><line x1="39.3" y1="39.3" x2="42.8" y2="42.8"/><line x1="34.1" y1="42.8" x2="36.0" y2="47.4"/><line x1="28.0" y1="44.0" x2="28.0" y2="49.0"/><line x1="21.9" y1="42.8" x2="20.0" y2="47.4"/><line x1="16.7" y1="39.3" x2="13.2" y2="42.8"/><line x1="13.2" y1="34.1" x2="8.6" y2="36.0"/><line x1="12.0" y1="28.0" x2="7.0" y2="28.0"/><line x1="13.2" y1="21.9" x2="8.6" y2="20.0"/><line x1="16.7" y1="16.7" x2="13.2" y2="13.2"/><line x1="21.9" y1="13.2" x2="20.0" y2="8.6"/><line x1="28.0" y1="12.0" x2="28.0" y2="7.0"/><line x1="34.1" y1="13.2" x2="36.0" y2="8.6"/><line x1="39.3" y1="16.7" x2="42.8" y2="13.2"/><line x1="42.8" y1="21.9" x2="47.4" y2="20.0"/></g></svg>
          <p class="card__badge">Najczęściej wybierane</p>
          <h3>Przegląd generalny</h3>
          <p>Pełna regulacja, smarowanie, centrowanie kół i sprawdzenie ramy.</p>
          <p class="card__price"><span>od</span> 250 <span>zł</span></p>
        </article>

        <article class="card">
          <div class="card__top"><span>03</span><span aria-hidden="true">(+)</span></div>
          <svg class="card__icon" viewBox="0 0 56 56" aria-hidden="true" focusable="false"><g class="ln"><circle cx="28" cy="28" r="22"/><circle cx="28" cy="28" r="15"/><circle cx="28" cy="28" r="3"/></g></svg>
          <h3>Wymiana opon</h3>
          <p>Demontaż, wymiana opony lub dętki i napompowanie kół.</p>
          <p class="card__price"><span>od</span> 40 <span>zł</span></p>
        </article>

        <article class="card">
          <div class="card__top"><span>04</span><span aria-hidden="true">(+)</span></div>
          <svg class="card__icon" viewBox="0 0 56 56" aria-hidden="true" focusable="false"><g class="ln"><circle cx="28" cy="28" r="22"/><line x1="28" y1="28" x2="49.0" y2="28.0"/><line x1="28" y1="28" x2="46.2" y2="38.5"/><line x1="28" y1="28" x2="38.5" y2="46.2"/><line x1="28" y1="28" x2="28.0" y2="49.0"/><line x1="28" y1="28" x2="17.5" y2="46.2"/><line x1="28" y1="28" x2="9.8" y2="38.5"/><line x1="28" y1="28" x2="7.0" y2="28.0"/><line x1="28" y1="28" x2="9.8" y2="17.5"/><line x1="28" y1="28" x2="17.5" y2="9.8"/><line x1="28" y1="28" x2="28.0" y2="7.0"/><line x1="28" y1="28" x2="38.5" y2="9.8"/><line x1="28" y1="28" x2="46.2" y2="17.5"/></g></svg>
          <h3>Centrowanie koła</h3>
          <p>Prostowanie obręczy i równe naciągnięcie szprych.</p>
          <p class="card__price"><span>od</span> 60 <span>zł</span></p>
        </article>
      </div>

      <div class="list">
        <details>
          <summary><span class="no">01</span><span class="plus" aria-hidden="true"></span><span class="name">Przegląd podstawowy</span></summary>
          <p>Regulacja hamulców i przerzutek, kontrola luzów i dokręcenie śrub.</p>
        </details>
        <details>
          <summary><span class="no">02</span><span class="plus" aria-hidden="true"></span><span class="name">Przegląd generalny</span></summary>
          <p>Pełna regulacja, czyszczenie i smarowanie napędu, centrowanie kół i sprawdzenie ramy.</p>
        </details>
        <details>
          <summary><span class="no">03</span><span class="plus" aria-hidden="true"></span><span class="name">Hamulce</span></summary>
          <p>Wymiana klocków, odpowietrzanie hydrauliki i regulacja hamulców tarczowych lub szczękowych.</p>
        </details>
        <details>
          <summary><span class="no">04</span><span class="plus" aria-hidden="true"></span><span class="name">Przerzutki</span></summary>
          <p>Ustawienie zakresu i napięcia linki, wymiana linek i pancerzy.</p>
        </details>
        <details>
          <summary><span class="no">05</span><span class="plus" aria-hidden="true"></span><span class="name">Opony i dętki</span></summary>
          <p>Wymiana opony lub dętki, montaż systemu bezdętkowego, dobór ciśnienia.</p>
        </details>
        <details>
          <summary><span class="no">06</span><span class="plus" aria-hidden="true"></span><span class="name">Koła</span></summary>
          <p>Centrowanie obręczy, wymiana szprych, serwis piast.</p>
        </details>
        <details>
          <summary><span class="no">07</span><span class="plus" aria-hidden="true"></span><span class="name">Amortyzatory</span></summary>
          <p>Podstawowy serwis widelca i dobór ustawień pod wagę rowerzysty.</p>
        </details>
        <details>
          <summary><span class="no">08</span><span class="plus" aria-hidden="true"></span><span class="name">Rower na zimę</span></summary>
          <p>Przegląd po sezonie, konserwacja łańcucha i przechowanie.</p>
        </details>
      </div>
    </section>

    <section class="process reveal" aria-labelledby="proces-tytul">
      <div class="process__bar">
        <div>
          <span class="caps" style="color:var(--muted)">(02) Jak pracujemy</span>
          <h2 id="proces-tytul">Od diagnozy do odbioru</h2>
        </div>
        <div>
          <div class="progress" aria-hidden="true"><div class="progress__fill"></div></div>
          <div class="steps-nav" role="group" aria-label="Etapy serwisu"><button type="button" data-step="0" data-p="25%" aria-pressed="true">01 · Diagnoza</button><button type="button" data-step="1" data-p="50%" aria-pressed="false">02 · Wycena</button><button type="button" data-step="2" data-p="75%" aria-pressed="false">03 · Naprawa</button><button type="button" data-step="3" data-p="100%" aria-pressed="false">04 · Odbiór</button><span class="pct caps" aria-hidden="true">postęp</span></div>
        </div>
      </div>
      <div class="process__panel">
        <div>
          <div class="step" data-step="0">
            <h3>Diagnoza</h3>
            <p>Oglądamy rower razem z Tobą i sprawdzamy, co naprawdę wymaga uwagi.</p>
            <ul><li>Bezpłatna, ok. 10 minut</li><li>Jazda próbna na miejscu</li><li>Lista usterek od ręki</li></ul>
          </div>
          <div class="step" data-step="1" hidden>
            <h3>Wycena</h3>
            <p>Dostajesz jasną cenę przed naprawą. Bez dopisków na końcu.</p>
            <ul><li>Cena za każdy punkt osobno</li><li>SMS z wyceną</li><li>Ty decydujesz, co robimy</li></ul>
          </div>
          <div class="step" data-step="2" hidden>
            <h3>Naprawa</h3>
            <p>Pracujemy na częściach, które sam(a) wybierasz. Zwykle w ciągu 48 godzin.</p>
            <ul><li>Oryginalne lub tańsze zamienniki</li><li>Zdjęcia wymienionych części</li><li>Termin do 48 h</li></ul>
          </div>
          <div class="step" data-step="3" hidden>
            <h3>Odbiór</h3>
            <p>Odbierasz rower gotowy do jazdy, z krótkim opisem tego, co zrobiliśmy.</p>
            <ul><li>Jazda próbna przy odbiorze</li><li>Gwarancja na usługę</li><li>Przypomnienie o kolejnym przeglądzie</li></ul>
          </div>
        </div>
        <div class="process__art">
            <div class="process__fact" data-step="0">
              <span class="caps">Etap 01 / 04</span>
              <strong>10 min</strong>
              <span>tyle trwa bezpłatna diagnoza</span>
            </div>
            <div class="process__fact" data-step="1" hidden>
              <span class="caps">Etap 02 / 04</span>
              <strong>0 zł</strong>
              <span>dopłat, o których nie wiesz przed naprawą</span>
            </div>
            <div class="process__fact" data-step="2" hidden>
              <span class="caps">Etap 03 / 04</span>
              <strong>48 h</strong>
              <span>na większość napraw</span>
            </div>
            <div class="process__fact" data-step="3" hidden>
              <span class="caps">Etap 04 / 04</span>
              <strong>1</strong>
              <span>jazda próbna przy każdym odbiorze</span>
            </div>
        </div>
      </div>
    </section>

    <section id="cennik" class="reveal">
      <div class="pricing">
        <div>
          <div class="section-head" style="grid-template-columns:1fr">
            <div>
              <span class="caps">(03) Ceny</span>
              <h2>Cennik</h2>
            </div>
          </div>
          <form class="filter" method="get" action="index.php#cennik">
            <?php if (isset($_GET['imie']) && is_string($_GET['imie'])): ?>
            <input type="hidden" name="imie" value="<?= htmlspecialchars($_GET['imie']) ?>">
            <?php endif; ?>
            <div>
              <label for="max">Maksymalna cena (zł)</label>
              <input id="max" name="max" type="number" min="1" placeholder="np. 100" value="<?= $max === false ? '' : (int) $max ?>">
            </div>
            <button class="btn" type="submit">Filtruj <i aria-hidden="true">↗</i></button>
            <?php if ($max !== false): ?><a href="index.php#cennik">Wyczyść filtr</a><?php endif; ?>
          </form>

          <table class="price-table">
            <caption class="visually-hidden">Cennik usług serwisowych</caption>
            <thead>
              <tr><th scope="col">Usługa</th><th scope="col" class="num">Cena</th></tr>
            </thead>
            <tbody>
            <?php foreach ($cennik as $usluga): ?>
            <tr>
              <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
              <td class="num"><?= $usluga['cena'] ?> zł</td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$cennik): ?>
            <tr><td colspan="2"><?= $max !== false ? 'Brak usług w tej cenie.' : 'Cennik jest chwilowo niedostępny.' ?></td></tr>
            <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="pricing__chart">
          <h3 class="chart-title">Popularność usług</h3>
          <p class="chart-note">Jak często klienci wybierają daną usługę (0–100).</p>
        <?php if ($cennik): ?>
        <svg class="chart" viewBox="0 0 360 <?= $wys ?>" role="img" aria-labelledby="wykres-tytul">
          <title id="wykres-tytul">Wykres słupkowy popularności usług</title>
          <?php foreach ($cennik as $i => $usluga):
            $y     = $i * $wiersz;
            $pop   = (int) $usluga['popularnosc'];
            $pop   = max(0, min(100, $pop));                 // popularność to skala 0–100
            $szer  = round(300 * $pop / 100);                // 100 = pełny pasek, 70 = 70% paska
            $klasa = $pop < 50 ? 'chart__bar chart__bar--low' : 'chart__bar';
          ?>
          <text class="chart__label" x="0" y="<?= $y + 18 ?>"><?= htmlspecialchars($usluga['nazwa']) ?></text>
          <rect class="chart__track" x="0" y="<?= $y + 26 ?>" width="300" height="12" rx="6"/>
          <rect class="<?= $klasa ?>" style="--i:<?= (int) $i ?>" x="0" y="<?= $y + 26 ?>" width="<?= $szer ?>" height="12" rx="6"/>
          <text class="chart__value" x="360" y="<?= $y + 36 ?>" text-anchor="end"><?= $pop ?></text>
          <?php endforeach; ?>
        </svg>
        <?php else: ?>
        <p class="chart-note">Brak danych do wykresu.</p>
        <?php endif; ?>
          <ul class="legend">
            <li><i aria-hidden="true"></i>Często wybierane</li>
            <li><i class="low" aria-hidden="true"></i>Rzadziej wybierane</li>
          </ul>
        </div>
      </div>
    </section>
  </main>

  <footer id="kontakt">
    <div class="contact">
      <p class="contact__big">Umówmy Twój <br>rower na serwis <svg class="squiggle" viewBox="0 0 100 40" aria-hidden="true" focusable="false"><path d="M4 22 C14 2 28 4 30 20 S44 38 54 22 L94 22 M82 10 L94 22 L82 34"/></svg> <span class="badge badge--spin" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9"/></svg></span> <span class="badge badge--sage" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.6 5.6 4.4 9.4 10 10-5.6.6-9.4 4.4-10 10-.6-5.6-4.4-9.4-10-10 5.6-.6 9.4-4.4 10-10z"/></svg></span></p>
      <div class="contact__grid">
        <div>
          <p class="contact__note">Diagnoza jest bezpłatna. Zadzwoń albo napisz, a ustalimy termin, który Ci pasuje.</p>
          <a class="btn btn--light" href="tel:+48500100200">Umów serwis <i aria-hidden="true">↗</i></a>
        </div>
        <div>
          <h2>Kontakt</h2>
          <address>
            ul. Gdańska 12, 85-006 Bydgoszcz<br>
            Telefon: <a href="tel:+48500100200">500 100 200</a><br>
            E-mail: <a href="mailto:serwis@szprycha.pl">serwis@szprycha.pl</a>
          </address>
        </div>
      </div>
      <div class="road" aria-hidden="true">
        <div class="road__rider">
          <svg viewBox="0 0 120 64" aria-hidden="true" focusable="false">
            <g class="ln">
              <circle cx="28" cy="42" r="18"/>
              <circle cx="92" cy="42" r="18"/>
              <polyline points="28,42 46,20 82,20 54,42 28,42"/>
              <polyline points="82,20 92,42"/>
              <path d="M42 14 H54 M82 20 L78 10 H90"/>
            </g>
            <g class="ln spin"><path d="M28 26 V58 M12 42 H44"/></g>
            <g class="ln spin"><path d="M92 26 V58 M76 42 H108"/></g>
          </svg>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <a class="logo" href="#"><span>szprycha</span></a>
      <ul aria-label="Na skróty">
        <li><a href="#uslugi">Usługi</a></li>
        <li><a href="#cennik">Cennik</a></li>
        <li><a href="mailto:serwis@szprycha.pl">Napisz do nas</a></li>
      </ul>
      <a class="to-top" href="#" aria-label="Wróć na górę strony">↑</a>
    </div>
    <p class="copy">&copy; 2026 Szprycha · Serwis rowerowy · Bydgoszcz</p>
  </footer>

</body>
</html>