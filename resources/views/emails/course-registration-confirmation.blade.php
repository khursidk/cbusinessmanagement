@component('mail::message')
# Course Registration Confirmation

Dear {{ $registration->student_name }},

Thank you for registering for our course! Your registration has been received successfully.

## Registration Details:
- **Reference Number:** {{ $registration->reference_number }}
- **Course:** {{ $courses[$registration->course] ?? $registration->course }}
- **Branch:** {{ $branches[$registration->branch] ?? $registration->branch }}
- **Date of Registration:** {{ $registration->created_at->format('F d, Y') }}

## Next Steps:
1. Our team will review your registration within 24-48 hours
2. You will receive a call/email for further details
3. Payment instructions will be shared once your registration is confirmed

## Current Status: **Pending Review**

@component('mail::button', ['url' => route('home')])
Visit Our Website
@endcomponent

If you have any questions, please contact us at {{ config('mail.from.address') }} or call {{ config('app.phone', '+91 XXXXX XXXXX') }}.

Thank you for choosing us!

Best regards,  
**{{ config('app.name') }} Team**
@endcomponent