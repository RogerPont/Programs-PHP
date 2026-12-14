<?php
declare(strict_types=1);

// Controlador de la pàgina principal
class HomeController
{
    private string $basePath;

    public function __construct(string $basePath = '')
    {
        $this->basePath = $basePath;
    }

    // Mostra la portada de l'aplicació (GET /)
    public function index(): void
    {
        $basePath = $this->basePath;
        require __DIR__ . '/../views/home/index.php';
    }
}
