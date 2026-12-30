<?php
declare(strict_types=1);

namespace App\Form;

use Cake\Form\Form;
use Cake\Form\Schema;
use Cake\Validation\Validator;

/**
 * Validates and processes quick enquiry and contact form submissions.
 */
class EnquiryForm extends Form
{
    /**
     * Define form fields.
     *
     * @param \Cake\Form\Schema $schema The schema to build.
     * @return \Cake\Form\Schema
     */
    protected function _buildSchema(Schema $schema): Schema
    {
        return $schema
            ->addField('kind', ['type' => 'string'])
            ->addField('name', ['type' => 'string'])
            ->addField('phone', ['type' => 'string'])
            ->addField('email', ['type' => 'string'])
            ->addField('store', ['type' => 'string'])
            ->addField('interest', ['type' => 'string'])
            ->addField('message', ['type' => 'text']);
    }

    /**
     * Validation rules matching the static site's enquiry.php constraints.
     *
     * @param \Cake\Validation\Validator $validator The validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('kind', true)
            ->inList('kind', ['contact', 'quick'], 'Please enter your name, phone number and required details.')
            ->requirePresence('name', true)
            ->notEmptyString('name', 'Please enter your name, phone number and required details.')
            ->maxLength('name', 280, 'Check your form entries.')
            ->requirePresence('phone', true)
            ->notEmptyString('phone', 'Please enter your name, phone number and required details.')
            ->maxLength('phone', 16, 'Check your form entries.')
            ->regex('phone', '/^\+?[0-9]{7,15}$/D', 'Please enter your name, phone number and required details.')
            ->allowEmptyString('email')
            ->maxLength('email', 100, 'Check your form entries.')
            ->email('email', false, 'Check the email address.')
            ->allowEmptyString('store')
            ->maxLength('store', 160, 'Check your form entries.')
            ->allowEmptyString('interest')
            ->maxLength('interest', 160, 'Check your form entries.')
            ->maxLength('message', 2000, 'Check your form entries.')
            ->notEmptyString('message', 'Please enter your name, phone number and required details.', function ($context) {
                return ($context['data']['kind'] ?? '') === 'contact';
            });

        return $validator;
    }

    /**
     * Execute enquiry delivery via PHP mail().
     *
     * @param array<string, mixed> $data Validated form data.
     * @return bool
     */
    protected function _execute(array $data): bool
    {
        $kind = (string)($data['kind'] ?? 'quick');
        $title = $kind === 'quick' ? 'Quick enquiry' : 'Contact form';

        $name = trim((string)($data['name'] ?? ''));
        $phone = trim((string)($data['phone'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        $store = trim((string)($data['store'] ?? ''));
        $interest = trim((string)($data['interest'] ?? ''));
        $message = trim((string)($data['message'] ?? ''));

        $body = "Punjabi Gharana | {$title}\n\n"
            . "Name: {$name}\n"
            . "Phone: {$phone}\n"
            . "Email: {$email}\n"
            . "Preferred store: {$store}\n"
            . "Product: {$interest}\n\n"
            . "Message:\n{$message}";

        $headers = [
            'From' => 'Punjabi Gharana <info@panjabigharana.in>',
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => 'base64',
        ];
        if ($email !== '') {
            $headers['Reply-To'] = $email;
        }

        if (!function_exists('mail')) {
            return false;
        }

        return @mail(
            'accenditoresoftwarepvtltd@gmail.com',
            "Punjabi Gharana - {$title}",
            chunk_split(base64_encode($body)),
            $headers
        );
    }
}
