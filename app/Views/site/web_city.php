<?php
use App\Core\View;

/** „Creare site web în {oraș}”: pagină locală a serviciului de creare site-uri. Fără cifre sau clienți inventați. */
$n = $city['name'];
$builds = [
    ['globe', 'Site de prezentare', 'Pentru firme de servicii, clinici, producători și restaurante. Clar, rapid, făcut întâi pentru telefon.', '/servicii/site-uri-web'],
    ['pen', 'Site WordPress', 'Temă construită pentru firma ta, puține module, ușor de editat de echipa ta.', '/servicii/creare-site-wordpress'],
    ['shopping', 'Magazin online', 'WooCommerce sau platformă proprie, cu plată online, curier și facturare.', '/servicii/creare-magazin-online'],
    ['code', 'Platformă pe cod propriu', 'Programări, abonamente, configuratoare, portal pentru clienți, CRM legat de site.', '/servicii/site-uri-custom-cod-propriu'],
    ['search', 'SEO și GEO din start', 'Structură, date structurate și datele firmei pregătite pentru Google și pentru asistenții AI.', '/servicii/seo'],
    ['shield', 'Mentenanță', 'Actualizări, backup verificat și monitorizare după lansare.', '/servicii/site-uri-web'],
];
echo View::partial('site/partials/page_hero', [
    'crumbs' => [['Servicii', '/servicii'], ['Creare site-uri web', '/servicii/site-uri-web'], [$n, '/creare-site-web/' . $city['slug']]],
    'eyebrow' => icon('globe') . ' Creare site-uri web · ' . e($n),
    'title' => 'Creare site web ' . e($city['in']) . ': WordPress și cod propriu',
    'lead' => 'Construim site-uri de prezentare, magazine online și platforme web pentru firme din ' . $n . '. ' . $meet,
    'actions' => '<a class="btn btn-primary btn-lg" href="#oferta">Solicită o ofertă ' . icon('arrow-right', 'ico ico-move') . '</a><a class="btn btn-ghost btn-lg" href="' . e(url('/proiecte')) . '">Vezi proiectele</a>',
]);
?>
<section class="section-sm">
  <div class="container">
    <div class="section-head" data-reveal><span class="eyebrow">Ce construim</span><h2>Site-uri pentru firme din <?= e($n) ?></h2></div>
    <div class="feature-grid">
      <?php foreach ($builds as $i => [$ic, $t, $d, $href]): ?>
      <div class="feature" data-reveal data-delay="<?= ($i % 3) * 70 ?>"><?= icon($ic) ?><h3><a href="<?= e(url($href)) ?>"><?= e($t) ?></a></h3><p><?= e($d) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section-sm">
  <div class="container" style="max-width:880px">
    <article class="prose" data-reveal>
      <h2>Cum lucrăm cu o firmă din <?= e($n) ?></h2>
      <p><?= e($meet) ?> Pornim de la ce vinzi și cui, stabilim paginile și alegem împreună tehnologia: <a href="<?= e(url('/servicii/creare-site-wordpress')) ?>">WordPress</a>, când un site curat și ușor de editat rezolvă problema, sau <a href="<?= e(url('/servicii/site-uri-custom-cod-propriu')) ?>">cod propriu</a>, când site-ul trebuie să urmeze un mod de lucru specific firmei.</p>
      <ol>
        <li><strong>Analizăm</strong> ce caută clienții tăi în Google și ce face concurența din <?= e($n) ?>.</li>
        <li><strong>Construim</strong> site-ul și ți-l arătăm pe o adresă de test, pe calculator și pe telefon.</li>
        <li><strong>Lansăm</strong> cu redirecționări pentru adresele vechi, măsurarea cererilor și instruire pentru echipa ta.</li>
        <li><strong>Administrăm</strong>: actualizări, backup și modificări, în abonament sau la cerere.</li>
      </ol>
      <h2>Căutările locale din <?= e($n) ?></h2>
      <p>Pentru o firmă care lucrează local contează să apară când cineva caută serviciul ei împreună cu numele orașului. De aceea fiecare site pleacă de la noi cu datele firmei completate corect (adresă, telefon, program, zonă deservită), cu date structurate și cu pagini care răspund la întrebările pe care oamenii le pun cu adevărat. Aceleași date îi ajută și pe asistenții AI să găsească informații corecte despre firmă. Detalii pe pagina de <a href="<?= e(url('/servicii/seo')) ?>">SEO</a>.</p>
    </article>
  </div>
</section>

<?php if ($projects): ?>
<section class="section bg-alt">
  <div class="container">
    <div class="section-head" data-reveal><span class="eyebrow">Proiecte</span><h2><?= $local ? 'Site-uri construite pentru firme din zonă' : 'Exemple de site-uri construite de VITIM' ?></h2></div>
    <div class="grid-3">
      <?php foreach ($projects as $i => $p): ?>
      <article class="card" data-reveal data-delay="<?= ($i % 3) * 70 ?>">
        <?php if (!empty($p['cover'])): ?><a href="<?= e(url('/proiecte/' . $p['slug'])) ?>" aria-label="<?= e($p['client']) ?>"><?= View::partial('site/partials/showcase', ['p' => $p, 'size' => 'sm']) ?></a><?php endif; ?>
        <h3 style="margin-top:14px"><a href="<?= e(url('/proiecte/' . $p['slug'])) ?>"><?= e($p['client']) ?></a></h3>
        <p><?= e($p['summary']) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container" style="max-width:880px">
    <div class="section-head center" data-reveal><span class="eyebrow">Întrebări frecvente</span><h2>Creare site web <?= e($city['in']) ?> – întrebări frecvente</h2></div>
    <?= View::partial('site/partials/faq', ['faq' => $faq]) ?>
  </div>
</section>

<section class="section-sm">
  <div class="container">
    <p class="muted" style="text-align:center;font-size:15px">Creare site web și în:
      <?php $links = []; foreach ($cities as $c) { if ($c['slug'] !== $city['slug']) { $links[] = '<a class="link" href="' . e(url('/creare-site-web/' . $c['slug'])) . '">' . e($c['name']) . '</a>'; } } echo implode(' · ', $links); ?>
    </p>
  </div>
</section>

<section class="section" id="oferta">
  <div class="container"><?= View::partial('site/partials/cta_form', ['title' => 'Vrei un site pentru firma ta din ' . $n . '?', 'text' => 'Spune-ne în câteva cuvinte ce ai nevoie. Revenim în aceeași zi lucrătoare, cu întrebări clare și apoi cu o ofertă fixă.', 'service' => 'site-uri-web']) ?></div>
</section>
