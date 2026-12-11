<?php

declare(strict_types=1);

require_once __DIR__ . '/AppController.php';


final class DefaultController extends AppController
{
    public function index(): void
    {
        $this->render('home', [
            'pageTitle' => 'MidiWarrior',
            'intro' => 'Odkrywaj muzykę.',
            'platformDescription' => 'MidiWarrior to interaktywny odtwarzacz nut.',
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->render('404', [
            'pageTitle' => 'Nie znaleziono strony',
        ]);
    }

    public function badRequest(): void
    {
        http_response_code(400);
        $this->render('bad-request', [
            'pageTitle' => 'Nieprawidłowy identyfikator utworu',
        ]);
    }

    public function serverError(\RuntimeException $exception): void
    {
        $this->renderServerError($exception);
    }
}