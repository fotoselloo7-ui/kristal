<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Support\ProjectDocuments;
use App\Support\ProjectQuote;
use App\Support\InquiryNotifier;
use App\Support\Site;
use App\Support\SiteMetrics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class InquiryController
{
    public function store(Request $request): RedirectResponse
    {
        $site = $request->attributes->get('inquirySite');
        $kind = $request->route('kind');
        $quote = $kind === 'quote';
        $support = $kind === 'support';
        $quoteSite = $quote ? ($site ?? new Site(path: '/teklif')) : null;
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'required_without:phone', 'email:rfc', 'max:254'],
            'phone' => ['nullable', 'required_without:email', 'string', 'regex:/^\+?[0-9() .-]{7,25}$/', 'regex:/^(?:\D*\d){7,15}\D*$/'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'privacy' => ['accepted'],
            'website' => ['prohibited'],
            'source' => ['nullable', Rule::in(['home', 'quote', 'product', 'service', 'other'])],
        ];
        $labels = [
            'name' => 'ad soyad', 'company' => 'firma', 'email' => 'e-posta', 'phone' => 'telefon',
            'subject' => 'konu', 'message' => 'mesaj', 'privacy' => 'bilgilendirme onayı',
        ];
        if ($support) {
            // Answers go by e-mail, so a support request needs an address and a subject.
            $rules['email'] = ['required', 'email:rfc', 'max:254'];
            $rules['phone'] = ['nullable', 'string', 'regex:/^\+?[0-9() .-]{7,25}$/', 'regex:/^(?:\D*\d){7,15}\D*$/'];
            $rules['subject'] = ['required', 'string', 'max:150'];
        }
        if ($quoteSite) {
            $rules += ProjectQuote::rules($quoteSite);
            $rules['subject'] = ['prohibited'];
            $rules['product'] = ['nullable', 'string', Rule::in($quoteSite->records('product')->pluck('slug')->all())];
            $labels['product'] = $quoteSite->text('quote_product');
            foreach ([...ProjectQuote::FIELDS, 'message', 'attachments', 'attachments.*'] as $field) {
                $labels[$field] = $quoteSite->text('quote_'.strtok($field, '.'));
            }
        }
        // The homepage form returns to its own anchor; no visitor-supplied URL is followed.
        $fromHome = $quote && $request->input('source') === 'home';
        $return = fn (): string => $fromHome ? $quoteSite->link('/').'#teklif-formu'
            : ($site instanceof Site ? $site->link($site->path) : ($quote ? $quoteSite->link('/teklif') : ($support ? '/destek' : '/iletisim')));

        try {
            $data = $quoteSite
                ? $request->validateWithBag('quote', $rules, [], $labels)
                : $request->validate($rules, [], $labels);
        } catch (ValidationException $error) {
            if ($site instanceof Site) {
                $messages = array_fill_keys(array_keys($error->errors()), $site->text('form_error'));
                throw ValidationException::withMessages($messages)->errorBag($quote ? 'quote' : 'default')->redirectTo($return());
            }
            if ($quoteSite) {
                throw $error->redirectTo($return());
            }

            throw $error;
        }

        $source = match (true) {
            $support => 'support',
            ! $quote => 'contact',
            $fromHome => 'home',
            filled($data['product'] ?? null) => 'product',
            default => $data['source'] ?? 'quote',
        };
        $base = Arr::only($data, ['name', 'company', 'email', 'phone', 'subject', 'message']) + ['kind' => $kind, 'source' => $source];
        $inquiry = $quoteSite
            ? $this->storeQuote($quoteSite, $base, $data)
            : Inquiry::create($base + ['reference' => Inquiry::newReference()]);
        rescue(fn () => SiteMetrics::record($request, 'inquiry'), report: false);
        InquiryNotifier::send($inquiry);

        return redirect()->to($return())
            ->with($quote ? ['quote_received' => $inquiry->reference] : ['inquiry_received' => $inquiry->reference]);
    }

    private function storeQuote(Site $site, array $base, array $data): Inquiry
    {
        $reference = Inquiry::newReference();
        $project = Arr::only($data, ProjectQuote::FIELDS);
        if (filled($project['service'] ?? null)) {
            $project['service_title'] = $site->record('service', $project['service'])->label();
        }

        if (filled($data['product'] ?? null)) {
            $project['product'] = $data['product'];
            $project['product_title'] = $site->record('product', $data['product'])->label();
        }

        $documents = new ProjectDocuments;
        $attachments = $documents->store($data['attachments'] ?? [], $reference);
        try {
            return DB::transaction(fn () => Inquiry::create($base + [
                'reference' => $reference,
                'project' => $project,
                'attachments' => $attachments,
                'status' => 'new',
                'status_history' => [['status' => 'new', 'at' => now()->toIso8601String()]],
            ]));
        } catch (Throwable $error) {
            $documents->discard($attachments);

            throw $error;
        }
    }
}
