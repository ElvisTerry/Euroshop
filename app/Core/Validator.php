<?php
namespace App\Core;

/**
 * Validation de formulaires, chaînable :
 *   $v = Validator::make($_POST)
 *          ->required('name', 'Nom')->min('name', 'Nom', 2)
 *          ->required('email', 'Email')->email('email', 'Email');
 *   if ($v->fails()) { Session::flash('error', $v->first()); }
 * Les règles autres que required() ignorent les champs vides.
 */
class Validator
{
    private array $errors = [];

    public function __construct(private array $data)
    {
    }

    public static function make(array $data): self
    {
        return new self($data);
    }

    // Valeur nettoyée (trim) d'un champ texte
    public function get(string $field, string $default = ''): string
    {
        $value = $this->data[$field] ?? $default;
        return is_scalar($value) ? trim((string) $value) : $default;
    }

    private function fail(string $field, string $message): self
    {
        // Une seule erreur par champ (la première)
        $this->errors[$field] ??= $message;
        return $this;
    }

    public function required(string $field, string $label): self
    {
        return $this->get($field) === '' ? $this->fail($field, "$label est obligatoire.") : $this;
    }

    public function email(string $field, string $label): self
    {
        $v = $this->get($field);
        return ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) ? $this->fail($field, "$label n'est pas une adresse valide.") : $this;
    }

    public function min(string $field, string $label, int $length): self
    {
        $v = $this->get($field);
        return ($v !== '' && mb_strlen($v) < $length) ? $this->fail($field, "$label : $length caractères minimum.") : $this;
    }

    public function max(string $field, string $label, int $length): self
    {
        $v = $this->get($field);
        return mb_strlen($v) > $length ? $this->fail($field, "$label : $length caractères maximum.") : $this;
    }

    // Entier (avec bornes facultatives)
    public function integer(string $field, string $label, ?int $min = null, ?int $max = null): self
    {
        $v = $this->get($field);
        if ($v === '') {
            return $this;
        }
        if (filter_var($v, FILTER_VALIDATE_INT) === false) {
            return $this->fail($field, "$label doit être un nombre entier.");
        }
        if ($min !== null && (int) $v < $min) {
            return $this->fail($field, "$label doit être supérieur ou égal à $min.");
        }
        if ($max !== null && (int) $v > $max) {
            return $this->fail($field, "$label doit être inférieur ou égal à $max.");
        }
        return $this;
    }

    // Valeur autorisée parmi une liste
    public function in(string $field, string $label, array $allowed): self
    {
        $v = $this->get($field);
        return ($v !== '' && !in_array($v, $allowed, true)) ? $this->fail($field, "$label n'est pas valide.") : $this;
    }

    // Deux champs identiques (confirmation de mot de passe)
    public function matches(string $field, string $label, string $otherField): self
    {
        return (($this->data[$field] ?? '') !== ($this->data[$otherField] ?? '')) ? $this->fail($field, "$label ne correspond pas.") : $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    // Première erreur, ou toutes les erreurs jointes
    public function first(): ?string
    {
        return $this->errors ? reset($this->errors) : null;
    }

    public function all(string $glue = ' '): string
    {
        return implode($glue, $this->errors);
    }
}
