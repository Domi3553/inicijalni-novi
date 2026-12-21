<!DOCTYPE html>
<!-- TSD-4RT | DB | 20. 10. 2026. -->
<?php
$naslov = 'Kontakt — SecureLine';
$opis = 'Javite nam se za ponudu analize sigurnosti weba ili edukacije zaposlenika. Adresa: Ivana Gundulića 14, Daruvar.';
$trenutnaStranica = 'kontakt.php';

date_default_timezone_set('Europe/Zagreb');
$dan = (int) date("N");
$sat = (int) date("G");

if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
    $poruka = 'Otvoreno — radimo do 16:00';
    $klasa = 'status-otvoreno';
} elseif ($dan === 6 && $sat >= 9 && $sat < 13) {
    $poruka = 'Otvoreno — radimo do 13:00';
    $klasa = 'status-otvoreno';
} else {
    if ($dan >= 1 && $dan <= 5 && $sat < 8) {
        $poruka = 'Zatvoreno — otvaramo danas u 8:00';
    } elseif ($dan === 6 && $sat < 9) {
        $poruka = 'Zatvoreno — otvaramo danas u 9:00';
    } elseif ($dan >= 1 && $dan <= 4) {
        $poruka = 'Zatvoreno — otvaramo sutra u 8:00';
    } elseif ($dan === 5) {
        $poruka = 'Zatvoreno — otvaramo sutra u 9:00';
    } elseif ($dan === 6) {
        $poruka = 'Zatvoreno — otvaramo u ponedjeljak u 8:00';
    } else {
        $poruka = 'Zatvoreno — otvaramo sutra u 8:00';
    }
    $klasa = 'status-zatvoreno';
}

require 'podaci/usluge.php';
include 'includes/header.php';
?>

<main id="main">

  <section class="page-head">
    <div class="container">
      <h1>Kontaktirajte nas</h1>
      <p>Javite nam se za ponudu ili pitanje — odgovaramo u roku od jednog radnog dana.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="grid-2" style="align-items:start;gap:40px;">

        <div class="card">
          <h2 style="margin-bottom:20px;">Pošaljite upit</h2>
          <form data-ajax novalidate action="https://formspree.io/f/mppqjgra" method="POST" data-success-message="Hvala! Javit ćemo vam se u najkraćem mogućem roku.">

            <div class="form-row">
              <div class="form-field">
                <label for="ime">Ime <span class="req">*</span></label>
                <input type="text" id="ime" name="ime" required>
                <p class="field-error">Molimo unesite ime.</p>
              </div>
              <div class="form-field">
                <label for="prezime">Prezime <span class="req">*</span></label>
                <input type="text" id="prezime" name="prezime" required>
                <p class="field-error">Molimo unesite prezime.</p>
              </div>
            </div>

            <div class="form-row">
              <div class="form-field">
                <label for="email">E-mail <span class="req">*</span></label>
                <input type="email" id="email" name="email" required>
                <p class="field-error">Unesite ispravnu e-mail adresu.</p>
              </div>
              <div class="form-field">
                <label for="telefon">Telefon <span class="req">*</span></label>
                <input type="tel" id="telefon" name="telefon" required>
                <p class="field-error">Molimo unesite broj telefona.</p>
              </div>
            </div>

            <div class="form-row">
              <div class="form-field">
                <label for="zaposlenici">Broj zaposlenika</label>
                <select id="zaposlenici" name="zaposlenici">
                  <?php
                  for ($broj = 10; $broj <= 200; $broj += 10) {
                      echo "<option value=\"$broj\">$broj</option>\n";
                  }
                  ?>
                </select>
              </div>
              <div class="form-field">
                <label for="osnutak">Godina osnutka vaše tvrtke</label>
                <select id="osnutak" name="osnutak">
                  <?php
                  $tekucaGodina = (int) date("Y");
                  for ($g = $tekucaGodina; $g >= 1990; $g--) {
                      echo "<option value=\"$g\">$g.</option>\n";
                  }
                  ?>
                </select>
              </div>
            </div>

            <div class="form-field">
              <label for="usluga">Zanima me usluga</label>
              <select id="usluga" name="usluga">
                <?php
                foreach ($usluge as $usluga) {
                    echo "<option value=\"{$usluga['naziv']}\">{$usluga['naziv']}</option>\n";
                }
                ?>
              </select>
            </div>

            <div class="form-field">
              <label for="poruka">Poruka <span class="req">*</span></label>
              <textarea id="poruka" name="poruka" required></textarea>
              <p class="field-error">Molimo napišite poruku.</p>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Pošalji upit</button>
            <div class="form-status" role="status"></div>
          </form>
        </div>

        <div>
          <div class="card" style="margin-bottom:24px;">
            <h2 style="margin-bottom:16px;">Izravan kontakt</h2>
            <p><strong>Adresa</strong><br>Ivana Gundulića 14, 43500 Daruvar</p>
            <p><strong>E-mail</strong><br><a href="mailto:info@secureline.hr">info@secureline.hr</a></p>
            <p><strong>Telefon</strong><br><a href="tel:+38543123456">+385 43 123 456</a></p>
          </div>

          <div class="card" style="margin-bottom:24px;">
            <h2 style="margin-bottom:16px;">Radno vrijeme</h2>
            <table class="hours-table">
              <tbody>
                <?php
                for ($d = 1; $d <= 7; $d++) {
                    $naziv = match ($d) {
                        1 => 'Ponedjeljak',
                        2 => 'Utorak',
                        3 => 'Srijeda',
                        4 => 'Četvrtak',
                        5 => 'Petak',
                        6 => 'Subota',
                        7 => 'Nedjelja',
                    };
                    $vrijeme = match ($d) {
                        1, 2, 3, 4, 5 => '8:00 – 16:00',
                        6 => '9:00 – 13:00',
                        7 => 'ne radimo',
                    };
                    $danasKlasa = $d === $dan ? ' class="danas"' : '';
                    echo "<tr$danasKlasa><th scope=\"row\">$naziv</th><td>$vrijeme</td></tr>\n";
                }
                ?>
              </tbody>
            </table>
            <p class="status <?= $klasa ?>"><?= $poruka ?></p>
          </div>

          <div class="map-embed">
            <iframe
              src="https://www.google.com/maps?q=Ivana+Gundulića+14,+Daruvar&output=embed"
              title="Lokacija SecureLine — Ivana Gundulića 14, Daruvar"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="section-steel">
    <div class="container">
      <?php
      $kalMjesec = (int) date("n");
      $kalGodina = (int) date("Y");
      $danasDatum = (int) date("j");
      $prviUMjesecu = mktime(0, 0, 0, $kalMjesec, 1, $kalGodina);
      $brojDana = (int) date("t", $prviUMjesecu);
      $prviDanUTjednu = (int) date("N", $prviUMjesecu);
      $nazivMjeseca = match ($kalMjesec) {
          1 => 'siječanj', 2 => 'veljača', 3 => 'ožujak', 4 => 'travanj',
          5 => 'svibanj', 6 => 'lipanj', 7 => 'srpanj', 8 => 'kolovoz',
          9 => 'rujan', 10 => 'listopad', 11 => 'studeni', 12 => 'prosinac',
      };
      ?>
      <div class="section-head">
        <h2>Kalendar — <?= $nazivMjeseca ?> <?= $kalGodina ?>.</h2>
        <p>Subotom radimo skraćeno, a nedjeljom ne radimo.</p>
      </div>

      <div class="table-scroll">
      <table class="calendar">
        <thead>
          <tr><th>Po</th><th>Ut</th><th>Sr</th><th>Če</th><th>Pe</th><th class="vikend">Su</th><th class="vikend">Ne</th></tr>
        </thead>
        <tbody>
          <?php
          $stupac = 0;
          echo "<tr>";
          for ($i = 1; $i < $prviDanUTjednu; $i++) {
              echo "<td></td>";
              $stupac++;
          }
          for ($d = 1; $d <= $brojDana; $d++) {
              if ($stupac === 7) {
                  echo "</tr>\n<tr>";
                  $stupac = 0;
              }
              $klasa = $stupac >= 5 ? ' class="vikend"' : '';
              if ($d === $danasDatum) {
                  $klasa = ' class="danas"';
              }
              echo "<td$klasa>$d</td>";
              $stupac++;
          }
          while ($stupac < 7) {
              echo "<td></td>";
              $stupac++;
          }
          echo "</tr>\n";
          ?>
        </tbody>
      </table>
      </div>
    </div>
  </section>

</main>
<?php include 'includes/footer.php'; ?>
