<?php

declare(strict_types=1);

use App\Repository\SongRepository;

require_once __DIR__ . '/AppController.php';

final class SongController extends AppController
{
    public function __construct(private SongRepository $songRepository)
    {
    }

    public function index(): void
    {
        $searchTerm = isset($_GET['q']) && is_string($_GET['q'])
            ? trim($_GET['q'])
            : '';

        try {
            $songs = $this->songRepository->findPublished($searchTerm === '' ? null : $searchTerm);
        } catch (\RuntimeException $exception) {
            $this->renderServerError($exception);
            return;
        }

        $this->render('songs', [
            'pageTitle' => 'Utwory',
            'songs' => $songs,
            'searchTerm' => $searchTerm,
        ]);
    }

    public function show(int $id): void
    {
        if ($id <= 0) {
            $this->badRequest();
            return;
        }

        try {
            $song = $this->songRepository->find($id);
        } catch (\RuntimeException $exception) {
            $this->renderServerError($exception);
            return;
        }

        if ($song === null) {
            http_response_code(404);
            $this->render('404', [
                'pageTitle' => 'Nie znaleziono utworu',
            ]);
            return;
        }

        $this->render('song', [
            'pageTitle' => $song->getTitle(),
            'song' => $song,
        ]);
    }

    public function badRequest(): void
    {
        http_response_code(400);
        $this->render('bad-request', [
            'pageTitle' => 'Nieprawidłowy identyfikator utworu',
        ]);
    }
}
