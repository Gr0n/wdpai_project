<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class Song
{
    public function __construct(
        private ?int $id,
        private string $title,
        private ?string $composer,
        private ?string $description,
        private int $difficulty,
        private ?int $bpm,
        private ?string $midiPath,
        private ?string $coverPath,
        private string $status,
        private ?DateTimeImmutable $createdAt = null,
        private ?DateTimeImmutable $updatedAt = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getComposer(): ?string
    {
        return $this->composer;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDifficulty(): int
    {
        return $this->difficulty;
    }

    public function getBpm(): ?int
    {
        return $this->bpm;
    }

    public function getMidiPath(): ?string
    {
        return $this->midiPath;
    }

    public function getCoverPath(): ?string
    {
        return $this->coverPath;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
