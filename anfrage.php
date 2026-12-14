<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function antwort(int $status, array $daten): never
{
    http_response_code($status);
    echo json_encode($daten, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function textfeld(string $name): string
{
    $wert = $_POST[$name] ?? '';
    return is_string($wert) ? trim($wert) : '';
}

function textlaenge(string $text): int
{
    $anzahl = preg_match_all('/./us', $text, $treffer);
    return $anzahl === false ? PHP_INT_MAX : $anzahl;
}

function ganzzahlFeld(mixed $wert): int|false
{
    if (!is_string($wert) && !is_int($wert)) {
        return false;
    }
    return filter_var($wert, FILTER_VALIDATE_INT);
}

function optionaleAuswahl(string $wert, array $erlaubt, string $feld, array &$fehler): ?string
{
    if ($wert === '') {
        return null;
    }
    if (!in_array($wert, $erlaubt, true)) {
        $fehler[$feld] = 'Bitte wähle einen gültigen Wert.';
        return null;
    }
    return $wert;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    antwort(405, ['ok' => false, 'meldung' => 'Diese Anfrage ist nur mit POST erlaubt.']);
}

$felder = [
    'first_name' => textfeld('first_name'),
    'last_name' => textfeld('last_name'),
    'nationality' => textfeld('nationality'),
    'club' => textfeld('club'),
    'strong_foot' => textfeld('strong_foot'),
    'position' => textfeld('position'),
    'market_value' => textfeld('market_value'),
    'potential' => textfeld('potential'),
    'transfer_interest' => textfeld('transfer_interest'),
    'strengths' => textfeld('strengths'),
    'weaknesses' => textfeld('weaknesses'),
    'recommendation' => textfeld('recommendation'),
    'notes' => textfeld('notes'),
];

$fehler = [];
foreach (['first_name' => 'Vorname', 'last_name' => 'Nachname'] as $feld => $bezeichnung) {
    if ($felder[$feld] === '' || textlaenge($felder[$feld]) > 100) {
        $fehler[$feld] = $bezeichnung . ' muss ausgefüllt sein und darf höchstens 100 Zeichen lang sein.';
    }
}

$alter = ganzzahlFeld($_POST['age'] ?? null);
if ($alter === false || $alter < 5 || $alter > 99) {
    $fehler['age'] = 'Das Alter muss eine ganze Zahl von 5 bis 99 sein.';
}

$positionen = [
    'Torwart', 'Innenverteidiger', 'Aussenverteidiger', 'Defensives Mittelfeld',
    'Zentrales Mittelfeld', 'Offensives Mittelfeld', 'Flügelspieler', 'Stürmer',
];
if (!in_array($felder['position'], $positionen, true)) {
    $fehler['position'] = 'Bitte wähle eine gültige Position.';
}

$bewertungen = [
    'pace' => 'Tempo', 'shooting' => 'Schuss', 'passing' => 'Passspiel',
    'dribbling' => 'Dribbling', 'defending' => 'Verteidigung',
    'physical' => 'Physis', 'technique' => 'Technik',
];
$werte = [];
foreach ($bewertungen as $feld => $bezeichnung) {
    $wert = ganzzahlFeld($_POST[$feld] ?? null);
    if ($wert === false || $wert < 1 || $wert > 99) {
        $fehler[$feld] = $bezeichnung . ' muss zwischen 1 und 99 liegen.';
    } else {
        $werte[$feld] = $wert;
    }
}

$maxLaengen = [
    'nationality' => 100, 'club' => 150, 'market_value' => 100,
    'strengths' => 5000, 'weaknesses' => 5000, 'notes' => 5000,
];
foreach ($maxLaengen as $feld => $max) {
    if (textlaenge($felder[$feld]) > $max) {
        $fehler[$feld] = 'Dieses Feld ist zu lang (maximal ' . $max . ' Zeichen).';
    }
}

foreach (['strong_foot', 'potential', 'transfer_interest', 'recommendation'] as $feld) {
    if (isset($_POST[$feld]) && !is_string($_POST[$feld])) {
        $fehler[$feld] = 'Bitte wähle einen gültigen Wert.';
    }
}

$strongFoot = optionaleAuswahl($felder['strong_foot'], ['Rechts', 'Links', 'Beidfüssig'], 'strong_foot', $fehler);
$potential = optionaleAuswahl($felder['potential'], ['Sehr hoch', 'Hoch', 'Mittel', 'Begrenzt'], 'potential', $fehler);
$interest = optionaleAuswahl($felder['transfer_interest'], ['Sehr hoch', 'Mittel', 'Gering'], 'transfer_interest', $fehler);
$recommendation = optionaleAuswahl($felder['recommendation'], [
    'Unbedingt verpflichten', 'Weiter beobachten', 'Nur bei passendem Preis', 'Nicht verpflichten',
], 'recommendation', $fehler);

if ($fehler !== []) {
    antwort(422, [
        'ok' => false,
        'meldung' => 'Bitte prüfe die markierten Angaben.',
        'fehler' => $fehler,
    ]);
}

try {
    require __DIR__ . DIRECTORY_SEPARATOR . 'db.php';
    $pdo = verbindeDatenbank();
    $stmt = $pdo->prepare(
        'INSERT INTO players (
            first_name, last_name, age, nationality, club, strong_foot, position,
            pace, shooting, passing, dribbling, defending, physical, technique,
            market_value, potential, transfer_interest, strengths, weaknesses, recommendation, notes
        ) VALUES (
            :first_name, :last_name, :age, :nationality, :club, :strong_foot, :position,
            :pace, :shooting, :passing, :dribbling, :defending, :physical, :technique,
            :market_value, :potential, :transfer_interest, :strengths, :weaknesses, :recommendation, :notes
        )'
    );
    $stmt->execute([
        ':first_name' => $felder['first_name'],
        ':last_name' => $felder['last_name'],
        ':age' => $alter,
        ':nationality' => $felder['nationality'] !== '' ? $felder['nationality'] : null,
        ':club' => $felder['club'] !== '' ? $felder['club'] : null,
        ':strong_foot' => $strongFoot,
        ':position' => $felder['position'],
        ':pace' => $werte['pace'],
        ':shooting' => $werte['shooting'],
        ':passing' => $werte['passing'],
        ':dribbling' => $werte['dribbling'],
        ':defending' => $werte['defending'],
        ':physical' => $werte['physical'],
        ':technique' => $werte['technique'],
        ':market_value' => $felder['market_value'] !== '' ? $felder['market_value'] : null,
        ':potential' => $potential,
        ':transfer_interest' => $interest,
        ':strengths' => $felder['strengths'] !== '' ? $felder['strengths'] : null,
        ':weaknesses' => $felder['weaknesses'] !== '' ? $felder['weaknesses'] : null,
        ':recommendation' => $recommendation,
        ':notes' => $felder['notes'] !== '' ? $felder['notes'] : null,
    ]);

    antwort(201, [
        'ok' => true,
        'meldung' => 'Der Scouting-Bericht wurde lokal gespeichert.',
        'id' => (int) $pdo->lastInsertId(),
    ]);
} catch (Throwable $fehler) {
    error_log('Scouting-Bericht konnte nicht gespeichert werden: ' . $fehler->getMessage());
    antwort(500, [
        'ok' => false,
        'meldung' => 'Der Bericht konnte gerade nicht gespeichert werden. Bitte starte den PHP-Server und prüfe die Datenbank.',
    ]);
}
