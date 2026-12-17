<?php

// Сверяем содержимое индекса, даже если в рабочей копии уже другие правки.
function reject(string $text): never
{
    fwrite(STDERR, "$text\n");
    exit(1);
}
$files = explode("\0", (string) shell_exec('git diff --cached --name-only -z --diff-filter=ACMR'));
foreach (array_filter($files) as $path) {
    $name = basename($path);
    if (str_starts_with($name, '.env') && $name !== '.env.example') {
        reject("$path:1 — файл окружения не должен попадать в Git");
    }
    $ref = escapeshellarg(':'.$path);
    if ((int) shell_exec("git cat-file -s $ref") > 1048576) {
        reject("$path:1 — файл больше 1 МБ");
    }
    if (! str_ends_with($name, '.php')) {
        continue;
    }
    $code = (string) shell_exec("git show $ref");
    if (preg_match('/(?<![\w$])(dd|dump|var_dump|ray)\s*\(/i', $code, $match, PREG_OFFSET_CAPTURE)) {
        $line = substr_count(substr($code, 0, $match[0][1]), "\n") + 1;
        reject("$path:$line — отладочный вызов");
    }
    $file = 'ecocity/.staged-'.bin2hex(random_bytes(8)).'.php';
    if (file_put_contents($file, $code) === false) {
        reject("Не удалось проверить $path");
    }
    $status = 0;
    try {
        passthru('php -l '.escapeshellarg($file), $status);
        if (! $status && ! str_ends_with($name, '.blade.php')) {
            passthru('php ecocity/vendor/bin/pint --test '.escapeshellarg($file), $status);
        }
    } finally {
        unlink($file);
    }
    if ($status) {
        reject("$path — проверьте синтаксис и стиль с помощью Pint");
    }
}
