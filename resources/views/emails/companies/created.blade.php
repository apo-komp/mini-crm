@component('mail::message')
# {{ __('admin.mail_company_created_title') }}

{{ __('admin.mail_company_created_intro') }}

@component('mail::panel')
**{{ __('admin.name') }}:** {{ $company->name }}

**{{ __('admin.email') }}:** {{ $company->email ?? '—' }}

**{{ __('admin.website') }}:** {{ $company->website ?? '—' }}
@endcomponent

@component('mail::button', ['url' => route('admin.companies.show', $company)])
{{ __('admin.mail_company_created_view') }}
@endcomponent

{{ __('admin.mail_company_created_footer') }}

Thanks,<br>
{{ config('app.name') }}
@endcomponent
