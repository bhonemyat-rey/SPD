<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('contact|127.0.0.1');
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->from(route('contact.create'))
            ->post(route('contact.store'), []);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_contact_form_rejects_honeypot_submissions(): void
    {
        Mail::fake();

        $response = $this->from(route('contact.create'))
            ->post(route('contact.store'), [
                'name' => 'Bot Sender',
                'email' => 'bot@example.org',
                'subject' => 'Spam Offer',
                'message' => 'This automated submission filled the hidden field.',
                'website' => 'https://spam.invalid',
            ]);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHasErrors(['website']);
        Mail::assertNothingSent();
    }

    public function test_contact_form_reports_unavailable_without_leaking_smtp_details_when_unconfigured(): void
    {
        Mail::fake();
        config([
            'mail.default' => 'log',
            'portfolio.contact.recipient_email' => null,
        ]);

        $response = $this->from(route('contact.create'))
            ->post(route('contact.store'), [
                'name' => 'Alex Rivera',
                'email' => 'alex@example.org',
                'subject' => 'Website Collaboration',
                'message' => 'Hello, I would like to discuss building a custom web application.',
                'website' => '',
            ]);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHas('contact_status', 'unavailable');
        $this->assertStringNotContainsString('SMTP', (string) session('contact_message'));
        Mail::assertNothingSent();
    }

    public function test_contact_form_sends_mail_when_smtp_and_recipient_are_configured(): void
    {
        Mail::fake();
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => 'smtp.mailprovider.test',
            'portfolio.contact.recipient_email' => 'owner@portfolio.test',
        ]);

        $response = $this->from(route('contact.create'))
            ->post(route('contact.store'), [
                'name' => 'Sam Taylor',
                'email' => 'sam@company.test',
                'subject' => 'Project Inquiry',
                'message' => 'Interested in working together on a Laravel web application.',
                'website' => '',
            ]);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHas('contact_status', 'sent');

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail): bool {
            return $mail->hasTo('owner@portfolio.test')
                && $mail->senderName === 'Sam Taylor'
                && $mail->senderEmail === 'sam@company.test'
                && $mail->inquirySubject === 'Project Inquiry';
        });
    }

    public function test_contact_form_enforces_rate_limiting(): void
    {
        config([
            'mail.default' => 'log',
            'portfolio.contact.recipient_email' => null,
            'portfolio.contact.rate_limit_per_minute' => 2,
        ]);

        $payload = [
            'name' => 'Jordan Lee',
            'email' => 'jordan@example.org',
            'subject' => 'Quick Question',
            'message' => 'Testing rate limiting on the contact endpoint safely.',
            'website' => '',
        ];

        $this->post(route('contact.store'), $payload)->assertRedirect(route('contact.create'));
        $this->post(route('contact.store'), $payload)->assertRedirect(route('contact.create'));

        $throttled = $this->post(route('contact.store'), $payload);
        $throttled->assertRedirect(route('contact.create'));
        $throttled->assertSessionHasErrors(['form']);
    }
}
