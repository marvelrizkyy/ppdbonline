<?php
declare(strict_types=1);

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('Permintaan tidak valid atau sesi telah berakhir. Silakan kembali dan coba lagi.');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        flash('error', 'Silakan masuk terlebih dahulu.');
        redirect('admin/login.php');
    }
}

function admin_name(): string
{
    return (string)($_SESSION['admin_name'] ?? 'Administrator');
}

function format_date(?string $date): string
{
    return $date ? date('d-m-Y', strtotime($date)) : '-';
}

function registration_code(): string
{
    return 'PPDB' . date('Y') . strtoupper(bin2hex(random_bytes(4)));
}

function statuses(): array
{
    return ['Menunggu', 'Diterima', 'Ditolak'];
}

function public_header(string $title, bool $isWelcomePage = false): void
{
    $pageTitle = $title;
    $isAdminPage = false;
    require __DIR__ . '/header.php';
}

function admin_header(string $title): void
{
    $pageTitle = $title;
    $isAdminPage = true;
    require __DIR__ . '/header.php';
}

function footer(bool $isWelcomePage = false): void
{
    require __DIR__ . '/footer.php';
}
