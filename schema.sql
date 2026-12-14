PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS players (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    first_name TEXT NOT NULL CHECK (length(first_name) BETWEEN 1 AND 100),
    last_name TEXT NOT NULL CHECK (length(last_name) BETWEEN 1 AND 100),
    age INTEGER NOT NULL CHECK (age BETWEEN 5 AND 99),
    nationality TEXT,
    club TEXT,
    strong_foot TEXT CHECK (strong_foot IS NULL OR strong_foot IN ('Rechts', 'Links', 'Beidfüssig')),
    position TEXT NOT NULL CHECK (position IN (
        'Torwart', 'Innenverteidiger', 'Aussenverteidiger',
        'Defensives Mittelfeld', 'Zentrales Mittelfeld',
        'Offensives Mittelfeld', 'Flügelspieler', 'Stürmer'
    )),
    pace INTEGER NOT NULL CHECK (pace BETWEEN 1 AND 99),
    shooting INTEGER NOT NULL CHECK (shooting BETWEEN 1 AND 99),
    passing INTEGER NOT NULL CHECK (passing BETWEEN 1 AND 99),
    dribbling INTEGER NOT NULL CHECK (dribbling BETWEEN 1 AND 99),
    defending INTEGER NOT NULL CHECK (defending BETWEEN 1 AND 99),
    physical INTEGER NOT NULL CHECK (physical BETWEEN 1 AND 99),
    technique INTEGER NOT NULL CHECK (technique BETWEEN 1 AND 99),
    market_value TEXT,
    potential TEXT CHECK (potential IS NULL OR potential IN ('Sehr hoch', 'Hoch', 'Mittel', 'Begrenzt')),
    transfer_interest TEXT CHECK (transfer_interest IS NULL OR transfer_interest IN ('Sehr hoch', 'Mittel', 'Gering')),
    strengths TEXT,
    weaknesses TEXT,
    recommendation TEXT CHECK (recommendation IS NULL OR recommendation IN (
        'Unbedingt verpflichten', 'Weiter beobachten',
        'Nur bei passendem Preis', 'Nicht verpflichten'
    )),
    notes TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_players_name ON players (last_name, first_name);