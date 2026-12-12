<?php
declare(strict_types=1);

// Gestiona missatges flash a la sessió que es mostren un sol cop amb alertes de Bootstrap 5
class FlashMessages
{
    private const SESSION_KEY = 'flash_messages';

    // Mapa de tipus de missatge a classes d'alerta de Bootstrap 5
    private const BOOTSTRAP_MAP = [
        'success' => 'success',
        'error'   => 'danger',
        'warning' => 'warning',
        'info'    => 'info',
    ];

    // Icones de Bootstrap Icons segons el tipus de missatge
    private const ICON_MAP = [
        'success' => 'bi-check-circle-fill',
        'error'   => 'bi-exclamation-octagon-fill',
        'warning' => 'bi-exclamation-triangle-fill',
        'info'    => 'bi-info-circle-fill',
    ];

    // Inicia la sessió si encara no està activa
    private static function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
    }

    // Afegeix un missatge flash a la sessió (success, error, warning o info)
    public static function add(string $tipus, string $missatge): void
    {
        self::ensureSession();

        $tipusNormalitzat = array_key_exists($tipus, self::BOOTSTRAP_MAP) ? $tipus : 'info';

        $_SESSION[self::SESSION_KEY][] = [
            'tipus'    => $tipusNormalitzat,
            'missatge' => $missatge,
        ];
    }

    // Afegeix un missatge d'èxit
    public static function success(string $missatge): void
    {
        self::add('success', $missatge);
    }

    // Afegeix un missatge d'error
    public static function error(string $missatge): void
    {
        self::add('error', $missatge);
    }

    // Afegeix un missatge d'avís
    public static function warning(string $missatge): void
    {
        self::add('warning', $missatge);
    }

    // Afegeix un missatge informatiu
    public static function info(string $missatge): void
    {
        self::add('info', $missatge);
    }

    // Comprova si hi ha missatges flash pendents
    public static function has(): bool
    {
        self::ensureSession();
        return !empty($_SESSION[self::SESSION_KEY]);
    }

    // Retorna tots els missatges pendents i els esborra de la sessió
    public static function getAll(): array
    {
        self::ensureSession();

        $missatges = $_SESSION[self::SESSION_KEY] ?? [];
        unset($_SESSION[self::SESSION_KEY]);

        return $missatges;
    }

    // Genera l'HTML de les alertes de Bootstrap 5 per a tots els missatges pendents
    public static function render(): string
    {
        $missatges = self::getAll();
        if (empty($missatges)) {
            return '';
        }

        $html = '<div class="flash-container mb-3">';
        foreach ($missatges as $item) {
            $tipus = $item['tipus'];
            $classe = self::BOOTSTRAP_MAP[$tipus] ?? 'info';
            $icona = self::ICON_MAP[$tipus] ?? 'bi-info-circle-fill';
            $text = htmlspecialchars($item['missatge'], ENT_QUOTES, 'UTF-8');

            $html .= <<<HTML
<div class="alert alert-{$classe} alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
    <i class="bi {$icona} me-2 fs-5"></i>
    <div>{$text}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tancar"></button>
</div>
HTML;
        }
        $html .= '</div>';

        return $html;
    }
}
