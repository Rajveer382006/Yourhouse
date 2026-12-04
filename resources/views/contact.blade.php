@extends('layouts.app')

@section('title', 'Contact Us — Your House')

@section('content')
<section class="contact-hero">
    <div class="contact-hero-inner">
        <div class="eyebrow"><span class="eyebrow-line"></span> We’re here to help</div>
        <h1>Contact <em>Us.</em></h1>
        <p>Have a question about a home, listing your property, or finding your next place? We’d love to hear from you.</p>
        @if ($property)
            <div class="contact-property-note"><span aria-hidden="true">⌂</span> You’re asking about <strong>{{ $property->title }}</strong></div>
        @endif
    </div>
</section>

<section class="contact-layout section-shell">
    <div class="contact-info">
        <div class="eyebrow"><span class="eyebrow-line"></span> Say hello</div>
        <h2>Let’s find a way<br>to <em>help.</em></h2>
        <p class="contact-info-intro">The quickest way to reach us is by email. For property questions, include the listing name so we can point you in the right direction.</p>
        <div class="contact-info-card">
            <span class="contact-info-icon" aria-hidden="true">✉</span>
            <div><small>EMAIL</small><a href="mailto:{{ config('contact.email') }}">{{ config('contact.email') }}</a></div>
            <span class="contact-info-arrow" aria-hidden="true">↗</span>
        </div>
        <div class="contact-info-card contact-info-unavailable">
            <span class="contact-info-icon" aria-hidden="true">⌖</span>
            <div><small>WHERE WE ARE</small><span>Online, and rooted in Gujarat.</span><small class="info-note">No public office address is listed.</small></div>
        </div>
        <div class="contact-response-note"><span aria-hidden="true">✳</span> Messages are stored securely and sent to our contact inbox.</div>
    </div>

    <div class="contact-form-card">
        <div class="contact-form-heading"><span class="wizard-kicker">DROP US A NOTE</span><h2>{{ $property ? 'Ask about this place.' : 'What’s on your mind?' }}</h2><p>We’ll get back to you as soon as we can.</p></div>
        @if ($errors->any())
            <div class="form-errors" role="alert">{{ $errors->first() }}</div>
        @endif
        <form class="contact-form" action="{{ route('contact.store') }}" method="POST" data-contact-form>
            @csrf
            @if ($property)
                <input type="hidden" name="property_id" value="{{ $property->id }}">
            @endif
            <div class="wizard-fields">
                <div class="wizard-field">
                    <label for="contact-name">Full name <span>*</span></label>
                    <input id="contact-name" name="name" type="text" maxlength="120" value="{{ old('name', auth()->user()?->name) }}" autocomplete="name" required placeholder="Your name">
                </div>
                <div class="wizard-field">
                    <label for="contact-email">Email address <span>*</span></label>
                    <input id="contact-email" name="email" type="email" maxlength="255" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" required placeholder="you@example.com">
                </div>
                <div class="wizard-field">
                    <label for="contact-phone">Phone number <span class="field-optional">(optional)</span></label>
                    <input id="contact-phone" name="phone" type="tel" maxlength="25" value="{{ old('phone', auth()->user()?->phone) }}" autocomplete="tel" placeholder="+91 98765 43210">
                </div>
                <div class="wizard-field">
                    <label for="contact-subject">Subject <span>*</span></label>
                    <input id="contact-subject" name="subject" type="text" maxlength="180" value="{{ old('subject', $property ? 'Question about '.$property->title : '') }}" required placeholder="How can we help?">
                </div>
                <div class="wizard-field field-span-2">
                    <label for="contact-message">Message <span>*</span></label>
                    <textarea id="contact-message" name="message" rows="5" minlength="10" maxlength="5000" required placeholder="Tell us a little more…">{{ old('message') }}</textarea>
                </div>
            </div>
            <button class="button button-dark contact-submit" type="submit" data-contact-submit>Send your message <span aria-hidden="true">↗</span></button>
            <p class="contact-form-note">By sending this message, you agree that we may reply to the email address you provided.</p>
        </form>
    </div>
</section>
@endsection
