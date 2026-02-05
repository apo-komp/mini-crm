<?php

namespace App\Mail;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewCompanyCreated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Company $company)
    {
    }

    public function build()
    {
        return $this
            ->subject(__('admin.mail_company_created_subject', ['name' => $this->company->name]))
            ->markdown('emails.companies.created', [
                'company' => $this->company,
            ]);
    }
}
