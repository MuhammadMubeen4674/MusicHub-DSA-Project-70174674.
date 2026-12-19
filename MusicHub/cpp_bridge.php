<?php
require_once __DIR__ . '/config.php';

/**
 * Run the C++ DSA program and return its JSON response.
 * PHP passes arguments safely; the C++ program reads/writes text files in /data.
 */
function runCpp(array $arguments): array
{
    if (!is_file(MUSICHUB_EXE)) {
        throw new RuntimeException(
            'C++ executable not found. Compile backend/main.cpp in Visual Studio and save MusicHub.exe in the backend folder.'
        );
    }

    $parts = [escapeshellarg(MUSICHUB_EXE)];
    foreach ($arguments as $argument) {
        $parts[] = escapeshellarg((string)$argument);
    }

    $command = implode(' ', $parts);
    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w']
    ];

    $process = proc_open($command, $descriptors, $pipes, MUSICHUB_ROOT);

    if (!is_resource($process)) {
        throw new RuntimeException('Could not start the C++ program. Check PHP proc_open is enabled.');
    }

    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);

    if ($exitCode !== 0) {
        throw new RuntimeException('C++ program failed: ' . trim($stderr ?: $stdout));
    }

    $decoded = json_decode(trim($stdout), true);
    if (!is_array($decoded)) {
        throw new RuntimeException('C++ returned invalid JSON. Output: ' . trim($stdout));
    }

    if (isset($decoded['error'])) {
        throw new RuntimeException($decoded['error']);
    }

    return $decoded;
}
