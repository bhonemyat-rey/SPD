<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactSubmissionRequest;
use App\Mail\ContactInquiryMail;
use App\Support\PortfolioRepository;
use App\Support\SiteSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function __construct(
        private readonly PortfolioRepository $portfolio,
        private readonly SiteSettingsService $settings,
    ) {}

    public function create(): View
    {
        return view('pages.contact', [
            'profile' => $this->settings->profile(),
            'contact' => $this->settings->contact(),
            'pages' => $this->settings->pages(),
            'socials' => $this->portfolio->socials(),
            'pageSeo' => $this->settings->pageSeo('contact'),
        ]);
    }

    public function store(ContactSubmissionRequest $request): RedirectResponse
    {
        $contact = $this->settings->contact();

        if (! $contact['form_enabled']) {
            return redirect()
                ->route('contact.create')
                ->withErrors(['form' => 'The contact form is currently disabled.']);
        }

        if ($request->triggeredHoneypot()) {
            return redirect()
                ->route('contact.create')
                ->withErrors(['form' => 'Unable to process this submission.']);
        }

        $validated = $request->validated();

        if (! $this->portfolio->isContactMailConfigured()) {
            Log::warning('Public contact form submitted while SMTP delivery is unavailable.', [
                'sender_name' => $validated['name'],
                'subject' => $validated['subject'],
            ]);

            $fallbackMessage = $contact['public_email']
                ? 'The online contact form is temporarily unavailable. Please reach out directly via email instead.'
                : 'The online contact form is temporarily unavailable. Please try again later.';

            return redirect()
                ->route('contact.create')
                ->with('contact_status', 'unavailable')
                ->with('contact_message', $fallbackMessage);
        }

        try {
            $recipient = (string) $this->portfolio->contactRecipientEmail();

            Mail::to($recipient)->send(new ContactInquiryMail(
                senderName: $validated['name'],
                senderEmail: $validated['email'],
                inquirySubject: $validated['subject'],
                inquiryMessage: $validated['message'],
            ));
        } catch (Throwable $exception) {
            Log::error('Portfolio contact form mail delivery failed.', [
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('contact.create')
                ->withInput($request->except('website'))
                ->withErrors([
                    'form' => 'Your message could not be delivered right now. Please try again later.',
                ]);
        }

        return redirect()
            ->route('contact.create')
            ->with('contact_status', 'sent')
            ->with('contact_message', $contact['success_message']);
    }
}
