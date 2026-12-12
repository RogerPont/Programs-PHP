<?php
declare(strict_types=1);

// Centralitza la validació de les dades dels formularis i dels paràmetres de les rutes
class Validator
{
    public const MAX_NOM_LENGTH = 255;

    // Llista d'errors de validació indexats per camp
    private array $errors = [];

    // Dades validades i netejades
    private array $dadesNetes = [];

    // Valida el nom d'una tasca: obligatori (després de trim) i màxim 255 caràcters
    public function validateNom(mixed $nom): bool
    {
        $valor = is_string($nom) ? trim($nom) : '';
        $this->dadesNetes['nom'] = $valor;

        if ($valor === '') {
            $this->errors['nom'] = 'El nom de la tasca és obligatori.';
            return false;
        }

        $longitud = function_exists('mb_strlen') ? mb_strlen($valor, 'UTF-8') : strlen($valor);
        if ($longitud > self::MAX_NOM_LENGTH) {
            $this->errors['nom'] = 'El nom de la tasca no pot superar els ' . self::MAX_NOM_LENGTH . ' caràcters.';
            return false;
        }

        return true;
    }

    // Comprova que un identificador sigui un enter positiu (> 0)
    public static function isValidId(mixed $id): bool
    {
        if (is_int($id)) {
            return $id > 0;
        }

        if (is_string($id) && preg_match('/^[1-9]\d*$/', $id) === 1) {
            return filter_var($id, FILTER_VALIDATE_INT) !== false && (int) $id > 0;
        }

        return false;
    }

    // Converteix un identificador vàlid a enter positiu, o retorna null si no ho és
    public static function parseId(mixed $id): ?int
    {
        return self::isValidId($id) ? (int) $id : null;
    }

    // Indica si hi ha algun error de validació
    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    // Retorna tots els errors de validació
    public function getErrors(): array
    {
        return $this->errors;
    }

    // Retorna l'error d'un camp concret, o null si no en té
    public function getError(string $camp): ?string
    {
        return $this->errors[$camp] ?? null;
    }

    // Retorna el primer error registrat, o null si no n'hi ha cap
    public function getFirstError(): ?string
    {
        if (empty($this->errors)) {
            return null;
        }

        return reset($this->errors) ?: null;
    }

    // Retorna un valor netejat per guardar-lo o repoblar el formulari
    public function getClean(string $camp, string $default = ''): string
    {
        return isset($this->dadesNetes[$camp]) ? (string) $this->dadesNetes[$camp] : $default;
    }
}
