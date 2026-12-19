<?php
use App\Core\Paginator;

$p = new Paginator(95, 20, 1);
same(5, $p->pages, '95 éléments / 20 = 5 pages');
same(0, $p->offset(), 'offset de la page 1');
same(40, (new Paginator(95, 20, 3))->offset(), 'offset de la page 3');
same(5, (new Paginator(95, 20, 99))->page, 'page trop grande ramenée à la dernière');
same(1, (new Paginator(95, 20, -4))->page, 'page négative ramenée à 1');

$empty = new Paginator(0, 20, 1);
same(1, $empty->pages, 'au moins une page');
same('', $empty->render(), 'aucune navigation si une seule page');

same([4, 5, 6], (new Paginator(10, 3, 2))->slice(range(1, 10)), 'slice() extrait la bonne page');
same([1, null, 8, 9, 10, 11, 12, null, 20], (new Paginator(200, 10, 10))->window(), 'fenêtre avec points de suspension');

$_SERVER['REQUEST_URI'] = '/admin/orders?status=payee';
$_GET = ['status' => 'payee'];
$html = (new Paginator(50, 10, 2))->render();
ok(str_contains($html, 'class="active"'), 'la page courante est marquée active');
ok(str_contains($html, 'status=payee'), 'les filtres de l\'URL sont conservés');
ok(str_contains($html, 'page=3'), 'lien vers la page suivante');
