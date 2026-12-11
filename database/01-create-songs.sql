CREATE TABLE songs (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    composer VARCHAR(150) NULL,
    description TEXT NULL,
    difficulty SMALLINT NOT NULL DEFAULT 1
        CONSTRAINT songs_difficulty_check CHECK (difficulty BETWEEN 1 AND 5),
    bpm SMALLINT NULL,
    midi_path VARCHAR(255) NULL,
    cover_path VARCHAR(255) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending'
        CONSTRAINT songs_status_check CHECK (status IN ('pending', 'published', 'rejected')),
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_songs_status ON songs (status);
CREATE INDEX idx_songs_created_at_desc ON songs (created_at DESC);
