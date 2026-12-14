# Gestor de Tasques (Mini MVC)

Aplicació web CRUD en PHP natiu amb arquitectura Model-Vista-Controlador (MVC), connexió Singleton a MySQL amb PDO, validació de formularis, missatges flash i Bootstrap 5.

## Vídeo de demostració

- [Enllaç al vídeo a YouTube](https://youtu.be/BqR2VrYuX24) (`https://youtu.be/BqR2VrYuX24`)

## Instal·lació i execució

### Opció 1: XAMPP / Apache + MySQL en local
1. Copia la carpeta del projecte dins de `htdocs/`.
2. Importa el fitxer `database.sql` a MySQL (phpMyAdmin) per crear la base de dades `mini_mvc` i la taula `tasques` amb les dades d'exemple.
3. Si les teves credencials no són les d'XAMPP per defecte (`localhost`, usuari `root`, contrasenya buida), ajusta-les a `config/Database.php`.
4. Obre la carpeta del projecte al navegador (el `Router` detecta el `basePath` automàticament).

### Opció 2: Docker
Des de l'arrel del projecte, executa:

```bash
docker compose up --build -d
```

L'aplicació quedarà disponible a `http://localhost/` i `database.sql` s'importarà automàticament.

## Rutes implementades

| Mètode | Ruta | Acció |
| :--- | :--- | :--- |
| `GET` | `/` | Pàgina principal |
| `GET` | `/tasques` | Llistat de tasques |
| `GET` | `/tasques/create` | Formulari de creació |
| `POST` | `/tasques` | Processar creació |
| `GET` | `/tasques/{id}/edit` | Formulari d'edició |
| `POST` | `/tasques/{id}` | Processar actualització |
| `POST` | `/tasques/{id}/delete` | Eliminar tasca |
