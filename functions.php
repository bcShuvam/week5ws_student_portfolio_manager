<?php

const STUDENTS_FILE = __DIR__ . '/students.txt';
const UPLOAD_DIR = __DIR__ . '/uploads';
const MAX_UPLOAD_SIZE = 2 * 1024 * 1024;
const ALLOWED_MIME = [
    'application/pdf',
    'image/jpeg',
    'image/png',
];

function ensureStorage(): void
{
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }
    if (!file_exists(STUDENTS_FILE)) {
        touch(STUDENTS_FILE);
    }
}

function formatName(string $name): string
{
    $clean = trim($name);
    return ucwords(strtolower($clean));
}

function validateEmail(string $email): string
{
    $clean = filter_var(trim($email), FILTER_VALIDATE_EMAIL);
    if (!$clean) {
        throw new InvalidArgumentException('Please provide a valid email address.');
    }
    return $clean;
}

function cleanSkills(string $string): array
{
    $parts = explode(',', $string);
    $skills = [];
    foreach ($parts as $part) {
        $skill = trim($part);
        if ($skill !== '') {
            $skills[] = $skill;
        }
    }
    if (empty($skills)) {
        throw new InvalidArgumentException('Please enter at least one skill.');
    }
    return $skills;
}

function saveStudent(string $name, string $email, array $skillsArray): void
{
    ensureStorage();
    $line = implode('|', [
        $name,
        $email,
        implode(',', $skillsArray),
    ]) . PHP_EOL;

    if (false === file_put_contents(STUDENTS_FILE, $line, FILE_APPEND | LOCK_EX)) {
        throw new RuntimeException('Unable to save student information.');
    }
}

function uploadPortfolioFile(array $file): string
{
    ensureStorage();

    if (!isset($file['error']) || is_array($file['error'])) {
        throw new RuntimeException('Invalid file upload parameters.');
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            throw new RuntimeException('No file uploaded.');
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            throw new RuntimeException('File is too large.');
        default:
            throw new RuntimeException('Unexpected upload error.');
    }

    if ($file['size'] > MAX_UPLOAD_SIZE) {
        throw new RuntimeException('File exceeds the 2MB limit.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, ALLOWED_MIME, true)) {
        throw new RuntimeException('Invalid file type. Only PDF, JPG, or PNG allowed.');
    }

    $extension = match ($mime) {
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        default => 'bin',
    };

    $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '', pathinfo($file['name'], PATHINFO_FILENAME));
    $safeBase = $safeBase ?: 'portfolio';
    $newName = sprintf('%s_%s.%s', $safeBase, time(), $extension);
    $destination = UPLOAD_DIR . DIRECTORY_SEPARATOR . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Failed to move uploaded file.');
    }

    return $newName;
}


