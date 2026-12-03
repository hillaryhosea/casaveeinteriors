<?php

use App\Http\Controllers\ContactEnquiryController;
use App\Mail\ContactEnquirySubmitted;
use Illuminate\Support\Facades\Mail;

test('submitting the contact enquiry form sends an email to info@casaveeinteriors.com', function () {
    Mail::fake();

    $response = $this->from(route('contact'))->post(route('contact.store'), [
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'whatsapp' => '+254741800092',
        'location' => 'Nairobi, Kenya',
        'project_type' => 'Luxury Residential Design',
        'property_type' => 'Residence',
        'space_size' => '350 sqm',
        'budget' => 'Bespoke',
        'commencement_date' => '2026-12-01',
        'consultation_type' => 'in_person',
        'vision' => 'We want a full interior design transformation for our living and dining spaces.',
    ]);

    $response->assertRedirect(route('contact'));
    $response->assertSessionHas('enquiry_submitted');

    Mail::assertSent(ContactEnquirySubmitted::class, function (ContactEnquirySubmitted $mail): bool {
        return $mail->hasTo(ContactEnquiryController::RECIPIENT_EMAIL)
            && $mail->enquiry['full_name'] === 'Jane Doe'
            && $mail->enquiry['email'] === 'jane@example.com';
    });
});
