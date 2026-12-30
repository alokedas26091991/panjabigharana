<?php

declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function respond(int $status, string $message): void
{
    http_response_code($status);
    echo json_encode(['ok' => $status === 200, 'message' => $message]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(405, 'Please use the enquiry form.');
if (($_SERVER['HTTP_X_PG_FORM'] ?? '') !== '1' || !empty($_POST['website'])) respond(403, 'Please reload the page and try again.');
function field(string $key, int $max): string
{
    $v = $_POST[$key] ?? '';
    if (!is_string($v) || strlen($v) > $max || !preg_match('//u', $v) || str_contains($v, chr(0))) respond(422, 'Check your form entries.');
    return trim($v);
}
$name = field('name', 280);
$phone = field('phone', 16);
$email = field('email', 100);
$message = field('message', 2000);
$store = field('store', 160);
$interest = field('interest', 160);
$type = field('kind', 10);
if (!in_array($type, ['contact', 'quick'], true) || !$name || !preg_match('/^\+?[0-9]{7,15}$/D', $phone) || ($type === 'contact' && $message === '')) respond(422, 'Please enter your name, phone number and required details.');
if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email))) respond(422, 'Check the email address.');
$failure = 'We could not send your enquiry. Please call +91 98361 16907 or email info@panjabigharana.in.';
$lock = fopen(sys_get_temp_dir() . '/pg-' . hash('sha256', __DIR__ . $_SERVER['REMOTE_ADDR']), 'c+');
if (!$lock || !flock($lock, LOCK_EX)) respond(503, $failure);
$recent = array_filter(explode(',', stream_get_contents($lock)), fn($v) => (int)$v > time() - 600);
if (count($recent) >= 8) respond(429, 'Too many requests. Please wait ten minutes or call us.');
$recent[] = time();
rewind($lock);
ftruncate($lock, 0);
fwrite($lock, implode(',', $recent));
fclose($lock);
$title = $type === 'quick' ? 'Quick enquiry' : 'Contact form';
$body = "Punjabi Gharana | $title\n\nName: $name\nPhone: $phone\nEmail: $email\nPreferred store: $store\nProduct: $interest\n\nMessage:\n$message";
$headers = ['From' => 'Punjabi Gharana <info@panjabigharana.in>', 'MIME-Version' => '1.0', 'Content-Type' => 'text/plain; charset=UTF-8', 'Content-Transfer-Encoding' => 'base64'];
if ($email !== '') $headers['Reply-To'] = $email;
if (!function_exists('mail') || !@mail('accenditoresoftwarepvtltd@gmail.com', "Punjabi Gharana - $title", chunk_split(base64_encode($body)), $headers)) respond(503, $failure);
respond(200, 'Thank you. Your enquiry has been submitted.');
