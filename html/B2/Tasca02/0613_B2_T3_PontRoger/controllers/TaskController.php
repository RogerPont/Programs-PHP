<?php
declare(strict_types=1);

// Controlador que gestiona les operacions CRUD de tasques amb validació i missatges flash
class TaskController
{
    private string $basePath;

    public function __construct(string $basePath = '')
    {
        $this->basePath = $basePath;
    }

    // Mostra el llistat de totes les tasques (GET /tasques)
    public function index(): void
    {
        $tasques = [];

        try {
            $model = new Tasca();
            $tasques = $model->getAll();
        } catch (Exception $e) {
            FlashMessages::error('No s\'han pogut carregar les tasques de la base de dades.');
        }

        $basePath = $this->basePath;
        require __DIR__ . '/../views/tasques/index.php';
    }

    // Mostra el formulari per crear una nova tasca (GET /tasques/create)
    public function create(): void
    {
        $errors = [];
        $old = ['nom' => ''];
        $basePath = $this->basePath;

        require __DIR__ . '/../views/tasques/create.php';
    }

    // Valida les dades del formulari i guarda la tasca nova (POST /tasques)
    public function store(): void
    {
        $validator = new Validator();
        $nom = $_POST['nom'] ?? '';

        if (!$validator->validateNom($nom)) {
            $errors = $validator->getErrors();
            $old = ['nom' => $validator->getClean('nom')];
            $basePath = $this->basePath;
            FlashMessages::error($validator->getFirstError() ?? 'Revisa les dades del formulari.');
            require __DIR__ . '/../views/tasques/create.php';
            return;
        }

        try {
            $model = new Tasca();
            $model->create($validator->getClean('nom'));
            FlashMessages::success('Tasca creada correctament.');
        } catch (Exception $e) {
            FlashMessages::error('Error en guardar la tasca.');
        }

        header('Location: ' . $this->basePath . '/tasques');
        exit;
    }

    // Mostra el formulari d'edició d'una tasca o 404 si l'ID no existeix (GET /tasques/{id}/edit)
    public function edit(string $id): void
    {
        $idValid = Validator::parseId($id);
        if ($idValid === null) {
            $this->mostrar404();
            return;
        }

        try {
            $model = new Tasca();
            $tasca = $model->find($idValid);
        } catch (Exception $e) {
            FlashMessages::error('Error en consultar la tasca.');
            header('Location: ' . $this->basePath . '/tasques');
            exit;
        }

        if ($tasca === null) {
            $this->mostrar404();
            return;
        }

        $errors = [];
        $old = ['nom' => $tasca['nom']];
        $basePath = $this->basePath;

        require __DIR__ . '/../views/tasques/edit.php';
    }

    // Valida i actualitza una tasca existent (POST /tasques/{id})
    public function update(string $id): void
    {
        $idValid = Validator::parseId($id);
        if ($idValid === null) {
            $this->mostrar404();
            return;
        }

        try {
            $model = new Tasca();
            $tasca = $model->find($idValid);
        } catch (Exception $e) {
            FlashMessages::error('Error en accedir a la base de dades.');
            header('Location: ' . $this->basePath . '/tasques');
            exit;
        }

        if ($tasca === null) {
            $this->mostrar404();
            return;
        }

        $validator = new Validator();
        $nom = $_POST['nom'] ?? '';

        if (!$validator->validateNom($nom)) {
            $errors = $validator->getErrors();
            $old = ['nom' => $validator->getClean('nom')];
            $basePath = $this->basePath;
            FlashMessages::error($validator->getFirstError() ?? 'Revisa les dades del formulari.');
            require __DIR__ . '/../views/tasques/edit.php';
            return;
        }

        try {
            $model->update($idValid, $validator->getClean('nom'));
            FlashMessages::success('Tasca actualitzada correctament.');
        } catch (Exception $e) {
            FlashMessages::error('Error en actualitzar la tasca.');
        }

        header('Location: ' . $this->basePath . '/tasques');
        exit;
    }

    // Elimina una tasca o mostra 404 si l'ID no és vàlid o no existeix (POST /tasques/{id}/delete)
    public function delete(string $id): void
    {
        $idValid = Validator::parseId($id);
        if ($idValid === null) {
            $this->mostrar404();
            return;
        }

        try {
            $model = new Tasca();
            $eliminada = $model->delete($idValid);

            if (!$eliminada) {
                $this->mostrar404();
                return;
            }

            FlashMessages::success('Tasca eliminada correctament.');
        } catch (Exception $e) {
            FlashMessages::error('Error en eliminar la tasca.');
        }

        header('Location: ' . $this->basePath . '/tasques');
        exit;
    }

    // Carrega la vista d'error 404
    private function mostrar404(): void
    {
        $basePath = $this->basePath;
        http_response_code(404);
        require __DIR__ . '/../views/home/404.php';
    }
}
