<?php
declare(strict_types=1);

namespace App\Controller;

use App\Utility\AntiBot;
use Cake\Core\Configure;
use Cake\Http\Response;
use Cake\Log\Log;
use Cake\Mailer\Mailer;
use Throwable;

/**
 * Handles AJAX enquiry submissions from the Quick Enquiry modal and Contact Us form.
 * Performs strict validation, anti-bot verification, database persistence, and SMTP email delivery.
 */
class EnquiriesController extends AppController
{
    /**
     * Process an enquiry POST request, save to database, send email, and return JSON.
     *
     * @return \Cake\Http\Response
     */
    public function submit(): Response
    {
        $this->request->allowMethod(['post', 'get']);

        if (!$this->request->is('post')) {
            return $this->jsonResponse(405, 'Please use the enquiry form.');
        }

        if ($this->request->getHeaderLine('X-PG-Form') !== '1') {
            return $this->jsonResponse(403, 'Please reload the page and try again.');
        }

        // Anti-bot verification (honeypot, time-trap, JS token, HMAC math challenge)
        $botError = AntiBot::verify(
            (string)$this->request->getData('_pg_ts', ''),
            (string)$this->request->getData('_pg_token', ''),
            (string)$this->request->getData('bot_answer', ''),
            (string)$this->request->getData('_pg_js', ''),
            (string)$this->request->getData('website', '')
        );
        if ($botError !== null) {
            return $this->jsonResponse(403, $botError);
        }

        // Sanitize & check encoding of fields
        $rawData = $this->request->getData();
        $clean = [];
        foreach (['name', 'phone', 'email', 'message', 'store', 'interest', 'kind'] as $key) {
            $val = $rawData[$key] ?? '';
            if (!is_string($val) || !preg_match('//u', $val) || str_contains($val, "\0")) {
                return $this->jsonResponse(422, 'Check your form entries.');
            }
            $clean[$key] = trim($val);
        }

        // Rate limit per IP (max 8 submissions per 10 minutes)
        $failure = 'We could not send your enquiry. Please call +91 98361 16907 or email info@panjabigharana.in.';
        $ip = (string)$this->request->clientIp();
        $lockPath = sys_get_temp_dir() . '/pg-' . hash('sha256', ROOT . $ip);
        $lock = @fopen($lockPath, 'c+');
        if ($lock && flock($lock, LOCK_EX)) {
            $recent = array_filter(
                explode(',', (string)stream_get_contents($lock)),
                static fn(string $v): bool => (int)$v > time() - 600
            );
            if (count($recent) >= 8) {
                flock($lock, LOCK_UN);
                fclose($lock);

                return $this->jsonResponse(429, 'Too many requests. Please wait ten minutes or call us.');
            }
            $recent[] = (string)time();
            rewind($lock);
            ftruncate($lock, 0);
            fwrite($lock, implode(',', $recent));
            flock($lock, LOCK_UN);
            fclose($lock);
        }

        // Validate and save to database
        $enquiriesTable = $this->fetchTable('Enquiries');
        $enquiry = $enquiriesTable->newEntity([
            'kind' => $clean['kind'] ?: 'quick',
            'name' => $clean['name'],
            'phone' => $clean['phone'],
            'email' => $clean['email'],
            'store' => $clean['store'] !== '' ? $clean['store'] : null,
            'interest' => $clean['interest'] !== '' ? $clean['interest'] : null,
            'message' => $clean['message'],
            'ip_address' => $ip,
            'status' => 'new',
            'email_sent' => false,
        ]);

        if ($enquiry->hasErrors()) {
            $firstMessage = 'Please check your name, email, phone number and message.';
            foreach ($enquiry->getErrors() as $fieldErrors) {
                if (is_array($fieldErrors) && $fieldErrors !== []) {
                    $firstMessage = (string)reset($fieldErrors);
                    break;
                }
            }

            return $this->jsonResponse(422, $firstMessage);
        }

        if (!$enquiriesTable->save($enquiry)) {
            return $this->jsonResponse(503, $failure);
        }

        // Send email notification to admin via configured SMTP
        $emailSent = false;
        $adminEmail = (string)Configure::read('PunjabiGharana.adminEmail', 'info@panjabigharana.in');
        $title = $enquiry->kind === 'quick' ? 'Quick enquiry' : 'Contact form';
        $body = "Punjabi Gharana | {$title}\n\n"
            . "Enquiry ID: #{$enquiry->id}\n"
            . "Name: {$enquiry->name}\n"
            . "Phone: {$enquiry->phone}\n"
            . "Email: " . ($enquiry->email ?? '—') . "\n"
            . "Preferred store: " . ($enquiry->store ?? '—') . "\n"
            . "Product / Interest: " . ($enquiry->interest ?? '—') . "\n\n"
            . "Message:\n" . ($enquiry->message ?? '—');

        try {
            $mailer = new Mailer('default');
            $mailer->setTo($adminEmail)
                ->setSubject("Punjabi Gharana - {$title} (#{$enquiry->id})");
            if ($enquiry->email) {
                $mailer->setReplyTo($enquiry->email, $enquiry->name);
            }
            $mailer->deliver($body);
            $emailSent = true;
        } catch (Throwable $e) {
            Log::error('Enquiry #' . $enquiry->id . ' email failed: ' . $e->getMessage());
        }

        if ($emailSent) {
            $enquiry->email_sent = true;
            $enquiriesTable->save($enquiry);
        }

        return $this->jsonResponse(200, 'Thank you. Your enquiry has been submitted.');
    }

    /**
     * Build a JSON response matching the static enquiry.php contract.
     *
     * @param int $status HTTP status code.
     * @param string $message Response message.
     * @return \Cake\Http\Response
     */
    private function jsonResponse(int $status, string $message): Response
    {
        return $this->response
            ->withStatus($status)
            ->withHeader('Cache-Control', 'no-store')
            ->withType('application/json')
            ->withStringBody((string)json_encode(['ok' => $status === 200, 'message' => $message]));
    }
}
