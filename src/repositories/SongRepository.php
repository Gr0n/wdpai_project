<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Song;
use DateTimeImmutable;
use InvalidArgumentException;
use PDO;
use RuntimeException;

final class SongRepository
{
    public function __construct(private PDO $database)
    {
    }

    /**
     * @return list<Song>
     */
    public function findAll(): array
    {
        return $this->fetchSongs(
            'SELECT id, title, composer, description, difficulty, bpm, midi_path, cover_path, status, created_at, updated_at
            FROM songs
            ORDER BY created_at DESC',
            [],
        );
    }

    /**
     * @return list<Song>
     */
    public function findPublished(?string $search = null): array
    {
        if ($search === null) {
            return $this->fetchSongs(
                'SELECT id, title, composer, description, difficulty, bpm, midi_path, cover_path, status, created_at, updated_at
                FROM songs
                WHERE status = :status
                ORDER BY created_at DESC',
                ['status' => 'published'],
            );
        }

        $pattern = sprintf('%%%s%%', $search);

        return $this->fetchSongs(
            'SELECT id, title, composer, description, difficulty, bpm, midi_path, cover_path, status, created_at, updated_at
            FROM songs
            WHERE status = :status
                AND (title ILIKE :title_search OR composer ILIKE :composer_search)
            ORDER BY created_at DESC',
            [
                'status' => 'published',
                'title_search' => $pattern,
                'composer_search' => $pattern,
            ],
        );
    }

    public function find(int $id): ?Song
    {
        $statement = $this->database->prepare(
            'SELECT id, title, composer, description, difficulty, bpm, midi_path, cover_path, status, created_at, updated_at
            FROM songs
            WHERE id = :id',
        );
        $statement->execute(['id' => $id]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $this->mapRowToSong($row);
    }

    public function save(Song $song): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO songs (title, composer, description, difficulty, bpm, midi_path, cover_path, status)
            VALUES (:title, :composer, :description, :difficulty, :bpm, :midi_path, :cover_path, :status)
            RETURNING id',
        );
        $statement->execute($this->songParameters($song));

        $id = $statement->fetchColumn();
        if ($id === false) {
            throw new RuntimeException('Song insert did not return an ID.');
        }

        $song->setId((int) $id);
    }

    public function update(Song $song): void
    {
        $id = $song->getId();
        if ($id === null) {
            throw new InvalidArgumentException('Cannot update a song without an ID.');
        }

        $statement = $this->database->prepare(
            'UPDATE songs
            SET title = :title,
                composer = :composer,
                description = :description,
                difficulty = :difficulty,
                bpm = :bpm,
                midi_path = :midi_path,
                cover_path = :cover_path,
                status = :status,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id',
        );
        $statement->execute($this->songParameters($song) + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $statement = $this->database->prepare('DELETE FROM songs WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    /**
     * @param array<string, int|string> $parameters
     * @return list<Song>
     */
    private function fetchSongs(string $sql, array $parameters): array
    {
        $statement = $this->database->prepare($sql);
        $statement->execute($parameters);

        $songs = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $songs[] = $this->mapRowToSong($row);
        }

        return $songs;
    }

    /**
     * @return array{
     *     title: string,
     *     composer: ?string,
     *     description: ?string,
     *     difficulty: int,
     *     bpm: ?int,
     *     midi_path: ?string,
     *     cover_path: ?string,
     *     status: string
     * }
     */
    private function songParameters(Song $song): array
    {
        return [
            'title' => $song->getTitle(),
            'composer' => $song->getComposer(),
            'description' => $song->getDescription(),
            'difficulty' => $song->getDifficulty(),
            'bpm' => $song->getBpm(),
            'midi_path' => $song->getMidiPath(),
            'cover_path' => $song->getCoverPath(),
            'status' => $song->getStatus(),
        ];
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapRowToSong(array $row): Song
    {
        return new Song(
            id: (int) $row['id'],
            title: (string) $row['title'],
            composer: $row['composer'] === null ? null : (string) $row['composer'],
            description: $row['description'] === null ? null : (string) $row['description'],
            difficulty: (int) $row['difficulty'],
            bpm: $row['bpm'] === null ? null : (int) $row['bpm'],
            midiPath: $row['midi_path'] === null ? null : (string) $row['midi_path'],
            coverPath: $row['cover_path'] === null ? null : (string) $row['cover_path'],
            status: (string) $row['status'],
            createdAt: new DateTimeImmutable((string) $row['created_at']),
            updatedAt: new DateTimeImmutable((string) $row['updated_at']),
        );
    }
}
