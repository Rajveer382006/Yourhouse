@extends('layouts.app')

@section('title', 'List your property — Your House')

@section('content')
<section class="listing-wizard-page">
    <div class="wizard-shell">
        <a class="back-link wizard-back" href="{{ route('properties.index') }}"><span aria-hidden="true">←</span> Back to properties</a>
        <div class="wizard-heading">
            <div class="eyebrow"><span class="eyebrow-line"></span> Your place, your story</div>
            <h1>List your property.</h1>
            <p>Share a few details, and help someone find a place to call home.</p>
        </div>

        <div class="wizard-progress" aria-label="Property submission progress">
            <div class="wizard-progress-line"><span data-progress-bar></span></div>
            <div class="wizard-step-indicators">
                <div class="wizard-step-indicator is-active" data-step-indicator="1"><span>01</span><small>Photos</small></div>
                <div class="wizard-step-indicator" data-step-indicator="2"><span>02</span><small>Property details</small></div>
                <div class="wizard-step-indicator" data-step-indicator="3"><span>03</span><small>Price & contact</small></div>
            </div>
        </div>

        <form class="wizard-card" action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data" data-property-wizard>
            @csrf
            <div class="wizard-error" role="alert" data-wizard-error tabindex="-1" hidden></div>

            <section class="wizard-panel" data-step-panel="1">
                <div class="wizard-panel-heading">
                    <span class="wizard-kicker">STEP 01 — THE FIRST IMPRESSION</span>
                    <h2>Show us around.</h2>
                    <p>Great photos help people picture life here. Add up to 8, and choose one for the cover.</p>
                </div>
                <label class="photo-dropzone" for="property-photos" data-photo-dropzone>
                    <input id="property-photos" class="photo-file-input" type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
                    <span class="photo-upload-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none"><path d="M16 21V5m0 0-6 6m6-6 6 6M6 19v7h20v-7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <strong>Drop your photos here, or <span>browse files</span></strong>
                    <small>JPG, JPEG, PNG or WEBP · Up to 8 photos · 8 MB each</small>
                </label>
                <div class="photo-guidance"><span aria-hidden="true">✳</span> Include the exterior, living spaces, bedrooms, kitchen, bathrooms and any special details.</div>
                <div class="photo-preview-grid" data-photo-previews aria-live="polite"></div>
                <p class="wizard-inline-help">Your first photo is the cover by default. Choose another cover any time.</p>
                <div class="wizard-actions wizard-actions-end">
                    <span class="wizard-required-note">At least one photo is required.</span>
                    <button class="button button-dark wizard-next" type="button" data-next>Continue <span aria-hidden="true">→</span></button>
                </div>
            </section>

            <section class="wizard-panel" data-step-panel="2" hidden>
                <div class="wizard-panel-heading">
                    <span class="wizard-kicker">STEP 02 — THE IMPORTANT DETAILS</span>
                    <h2>Tell us about your place.</h2>
                    <p>A few thoughtful details help the right people find you.</p>
                </div>
                <div class="wizard-fields">
                    <div class="wizard-field field-span-2">
                        <label for="property-title">Property title <span>*</span></label>
                        <input id="property-title" name="title" type="text" maxlength="140" required placeholder="e.g. Sunlit family home with a garden">
                    </div>
                    <div class="wizard-field">
                        <label for="property-type">Property type <span>*</span></label>
                        <select id="property-type" name="type" required data-property-type>
                            <option value="">Choose a type</option>
                            <option value="house">House</option>
                            <option value="apartment">Apartment / Flat</option>
                            <option value="villa">Villa</option>
                            <option value="land">Plot / Land</option>
                            <option value="commercial">Commercial property</option>
                            <option value="shop">Shop</option>
                        </select>
                    </div>
                    <div class="wizard-field">
                        <label for="listing-type">Listing type <span>*</span></label>
                        <select id="listing-type" name="listing_type" required data-listing-type>
                            <option value="">Choose sale or rent</option>
                            <option value="buy">For sale</option>
                            <option value="rent">For rent</option>
                        </select>
                    </div>
                    <div class="wizard-field" data-residential-field>
                        <label for="bedrooms">Bedrooms <span>*</span></label>
                        <input id="bedrooms" name="bedrooms" type="number" min="1" max="30" placeholder="e.g. 3">
                    </div>
                    <div class="wizard-field" data-residential-field>
                        <label for="bathrooms">Bathrooms <span>*</span></label>
                        <input id="bathrooms" name="bathrooms" type="number" min="1" max="30" placeholder="e.g. 2">
                    </div>
                    <div class="wizard-field">
                        <label for="area-size">Property area <span>*</span></label>
                        <input id="area-size" name="area_size" type="number" min="1" max="10000000" step="0.01" required placeholder="e.g. 1,250">
                    </div>
                    <div class="wizard-field">
                        <label for="area-unit">Area unit <span>*</span></label>
                        <select id="area-unit" name="area_unit" required>
                            <option value="sq ft">Square feet (sq ft)</option>
                            <option value="sq yd">Square yards (sq yd)</option>
                            <option value="sq m">Square metres (sq m)</option>
                        </select>
                    </div>
                    <div class="wizard-field" data-residential-field>
                        <label for="furnishing">Furnished status <span>*</span></label>
                        <select id="furnishing" name="furnishing">
                            <option value="">Choose a status</option>
                            <option value="furnished">Furnished</option>
                            <option value="semi-furnished">Semi-furnished</option>
                            <option value="unfurnished">Unfurnished</option>
                        </select>
                    </div>
                    <div class="wizard-field">
                        <label for="property-city">City <span>*</span></label>
                        <input id="property-city" name="city" type="text" maxlength="100" required placeholder="e.g. Ahmedabad">
                    </div>
                    <div class="wizard-field">
                        <label for="property-district">District <span>*</span></label>
                        <input id="property-district" name="district" type="text" maxlength="100" required placeholder="e.g. Ahmedabad">
                    </div>
                    <div class="wizard-field">
                        <label for="property-area">Area / locality <span>*</span></label>
                        <input id="property-area" name="area" type="text" maxlength="120" required placeholder="e.g. Prahlad Nagar">
                    </div>
                    <div class="wizard-field">
                        <label for="property-village">Village <span class="field-optional">(optional)</span></label>
                        <input id="property-village" name="village" type="text" maxlength="100" placeholder="Village name">
                    </div>
                    <div class="wizard-field field-span-2">
                        <label for="property-address">Full address <span>*</span></label>
                        <textarea id="property-address" name="full_address" rows="2" maxlength="500" required placeholder="Street, building and nearby landmark"></textarea>
                    </div>
                    <div class="wizard-field">
                        <label for="property-postal-code">Postal code <span class="field-optional">(optional)</span></label>
                        <input id="property-postal-code" name="postal_code" type="text" maxlength="12" inputmode="numeric" placeholder="e.g. 380015">
                    </div>
                    <div class="wizard-field field-span-2">
                        <label for="property-description">Property description <span>*</span></label>
                        <textarea id="property-description" name="description" rows="5" minlength="30" maxlength="5000" required placeholder="What makes this place special? Share the details you would want to know as a buyer or renter."></textarea>
                        <small class="field-hint">At least 30 characters. Keep it clear, accurate and welcoming.</small>
                    </div>
                </div>
                <div class="wizard-actions">
                    <button class="button button-outline" type="button" data-previous>← Back</button>
                    <button class="button button-dark wizard-next" type="button" data-next>Continue <span aria-hidden="true">→</span></button>
                </div>
            </section>

            <section class="wizard-panel" data-step-panel="3" hidden>
                <div class="wizard-panel-heading">
                    <span class="wizard-kicker">STEP 03 — PRICE & CONTACT</span>
                    <h2>Make it yours.</h2>
                    <p>Set your price, choose how you’d like to be contacted, and review everything before it goes live.</p>
                </div>
                <div class="wizard-fields">
                    <div class="wizard-field">
                        <label for="property-price" data-price-label>Property price <span>*</span></label>
                        <div class="currency-input"><span aria-hidden="true">₹</span><input id="property-price" name="price" type="number" min="1" max="999999999999" step="1" required placeholder="Enter amount"></div>
                    </div>
                    <div class="wizard-field" data-security-deposit hidden>
                        <label for="security-deposit">Security deposit <span class="field-optional">(optional)</span></label>
                        <div class="currency-input"><span aria-hidden="true">₹</span><input id="security-deposit" name="security_deposit" type="number" min="0" max="999999999999" step="1" placeholder="Enter amount"></div>
                    </div>
                    <div class="wizard-field field-span-2">
                        <span class="wizard-label">Is the price negotiable? <span>*</span></span>
                        <div class="choice-row">
                            <label class="choice-option"><input type="radio" name="negotiable" value="1" required><span>Yes, it is</span></label>
                            <label class="choice-option"><input type="radio" name="negotiable" value="0" required><span>No, it isn’t</span></label>
                        </div>
                    </div>
                    <div class="wizard-field">
                        <label for="owner-name">Your full name <span>*</span></label>
                        <input id="owner-name" name="owner_full_name" type="text" maxlength="120" value="{{ auth()->user()?->name }}" autocomplete="name" required placeholder="Name to show to interested people">
                    </div>
                    <div class="wizard-field">
                        <label for="owner-phone">Phone number <span>*</span></label>
                        <input id="owner-phone" name="phone" type="tel" maxlength="25" value="{{ auth()->user()?->phone }}" autocomplete="tel" required placeholder="+91 98765 43210">
                    </div>
                    <div class="wizard-field">
                        <label for="owner-email">Email address <span class="field-optional">(optional)</span></label>
                        <input id="owner-email" name="owner_email" type="email" maxlength="255" value="{{ auth()->user()?->email }}" autocomplete="email" placeholder="you@example.com">
                    </div>
                    <div class="wizard-field">
                        <label for="owner-whatsapp">WhatsApp number <span class="field-optional">(optional)</span></label>
                        <input id="owner-whatsapp" name="whatsapp_number" type="tel" maxlength="25" placeholder="+91 98765 43210">
                    </div>
                </div>

                <div class="wizard-options">
                    <span class="wizard-kicker">YOUR CONTACT PREFERENCES</span>
                    <label class="toggle-option"><input type="hidden" name="contact_allowed" value="0"><input type="checkbox" name="contact_allowed" value="1" checked><span class="toggle-copy"><strong>Allow interested people to contact me</strong><small>We’ll include a contact option on your listing.</small></span></label>
                    <label class="toggle-option"><input type="hidden" name="display_phone" value="0"><input type="checkbox" name="display_phone" value="1"><span class="toggle-copy"><strong>Display my phone number on the listing</strong><small>Your number stays private unless you choose to show it.</small></span></label>
                    <label class="toggle-option"><input type="hidden" name="display_address" value="0"><input type="checkbox" name="display_address" value="1"><span class="toggle-copy"><strong>Display the full property address</strong><small>Otherwise visitors will only see your area and city.</small></span></label>
                </div>

                <div class="listing-review">
                    <div class="review-heading"><div><span class="wizard-kicker">A LAST LOOK</span><h3>Your listing preview</h3></div><span class="review-lock" aria-hidden="true">⌂</span></div>
                    <div class="review-content">
                        <div class="review-photo" data-review-photo></div>
                        <div class="review-details">
                            <strong data-review-title>Your property title</strong>
                            <span data-review-location>Your area, city</span>
                            <span data-review-price>Price to be added</span>
                            <span data-review-specs>Property details</span>
                        </div>
                    </div>
                    <p class="review-privacy">Your listing will be visible to all visitors. Private contact and address details follow the preferences you selected above.</p>
                </div>
                <div class="upload-progress" data-upload-progress hidden>
                    <div><span data-upload-label>Uploading your photos…</span><span data-upload-percent>0%</span></div>
                    <div class="upload-progress-track" role="progressbar" aria-label="Photo upload progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><span data-upload-bar></span></div>
                </div>
                <div class="wizard-actions">
                    <button class="button button-outline" type="button" data-previous>← Back / Edit</button>
                    <button class="button button-dark wizard-submit" type="submit" data-submit>Submit property <span aria-hidden="true">↗</span></button>
                </div>
            </section>
        </form>
        <p class="wizard-footnote"><span aria-hidden="true">✳</span> Your listing is saved securely and will appear in search as soon as you submit.</p>
    </div>
</section>
@endsection
