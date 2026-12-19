<?php
use App\Core\Validator;

$v = Validator::make(['name' => 'Jo', 'email' => 'pas-un-email', 'age' => 'abc', 'pwd' => 'a', 'pwd2' => 'b', 'role' => 'zzz'])
    ->required('name', 'Nom')->min('name', 'Nom', 3)
    ->email('email', 'Email')
    ->integer('age', 'Âge', 1, 120)
    ->matches('pwd2', 'Confirmation', 'pwd')
    ->in('role', 'Rôle', ['admin', 'client'])
    ->required('missing', 'Champ');
ok($v->fails(), 'détecte les données invalides');
same(6, count($v->errors()), 'une erreur par champ invalide');

$v = Validator::make(['name' => '  Alice ', 'email' => 'alice@example.com'])
    ->required('name', 'Nom')->min('name', 'Nom', 3)->email('email', 'Email');
ok(!$v->fails(), 'accepte des données valides');
same('Alice', $v->get('name'), 'get() retire les espaces');

ok(!Validator::make(['email' => ''])->email('email', 'Email')->fails(), 'un champ facultatif vide est ignoré');
same('Le champ est obligatoire.', Validator::make([])->required('x', 'Le champ')->first(), 'message de required()');
ok(Validator::make(['n' => '5'])->integer('n', 'N', 10)->fails(), 'integer() respecte le minimum');
ok(!Validator::make(['n' => '5'])->integer('n', 'N', 1, 10)->fails(), 'integer() accepte une valeur dans les bornes');
ok(Validator::make(['s' => 'ééé'])->max('s', 'S', 2)->fails(), 'max() compte les caractères UTF-8');
