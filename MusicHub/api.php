<?php
require_once __DIR__ . '/cpp_bridge.php';

header('Content-Type: application/json; charset=utf-8');

function respond($data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function requiredString(string $key): string
{
    $value = trim((string)($_POST[$key] ?? ''));
    if ($value === '') {
        respond(['error' => "Missing required field: $key"], 400);
    }
    // The C++ storage format is one field per line, separated by |.
    if (strpbrk($value, "|\r\n") !== false) {
        respond(['error' => "$key cannot contain | or line breaks."], 400);
    }
    return $value;
}

try {
    $action = (string)($_GET['action'] ?? $_POST['action'] ?? 'list');

    switch ($action) {
        case 'list':
            $result = runCpp(['list']);
            break;

        case 'add':
            $title = requiredString('title');
            $artist = requiredString('artist');
            $duration = requiredString('duration');
            $filename = requiredString('filename');

            // Only accept a simple MP3 filename. Files must be placed in /songs.
            $filename = basename(str_replace('\\', '/', $filename));
            if (!preg_match('/^[A-Za-z0-9 _.-]+\.mp3$/i', $filename)) {
                respond(['error' => 'Enter an MP3 filename such as song6.mp3.'], 400);
            }

            $songPath = __DIR__ . DIRECTORY_SEPARATOR . 'songs' . DIRECTORY_SEPARATOR . $filename;
            if (!is_file($songPath)) {
                respond(['error' => "Audio file not found in the songs folder: $filename"], 400);
            }

            $result = runCpp(['add', $title, $artist, $duration, $filename]);
            break;

        case 'delete':
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id || $id < 1) respond(['error' => 'A valid song ID is required.'], 400);
            $result = runCpp(['delete', (string)$id]);
            break;

        case 'search':
            $keyword = trim((string)($_GET['q'] ?? ''));
            if (strpbrk($keyword, "|\r\n") !== false) {
                respond(['error' => 'Invalid search text.'], 400);
            }
            $result = runCpp(['search', $keyword]);
            break;

        case 'sort':
            $result = runCpp(['sort']);
            break;

        case 'play':
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id || $id < 1) respond(['error' => 'A valid song ID is required.'], 400);
            $result = runCpp(['play', (string)$id]);
            break;

        case 'next':
            $result = runCpp(['next']);
            break;

        case 'previous':
            $result = runCpp(['previous']);
            break;

        case 'history':
            $result = runCpp(['history']);
            break;

        case 'queue':
            $result = runCpp(['queue']);
            break;

        case 'queue_add':
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id || $id < 1) respond(['error' => 'A valid song ID is required.'], 400);
            $result = runCpp(['queue_add', (string)$id]);
            break;

        case 'queue_play':
            $result = runCpp(['queue_play']);
            break;

        default:
            respond(['error' => 'Unknown action.'], 404);
    }

    respond($result);
} catch (Throwable $e) {
    respond(['error' => $e->getMessage()], 500);
}
