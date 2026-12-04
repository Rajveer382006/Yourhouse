<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController extends Controller
{
    public function create(Request $request): View
    {
        $property = $request->query('property')
            ? Property::where('slug', $request->query('property'))->firstOrFail()
            : null;

        abort_if($property && ! $property->contact_allowed, 404);

        return view('contact', compact('property'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'property_id' => ['nullable', 'integer', 'exists:properties,id'],
        ]);

        $property = isset($validated['property_id'])
            ? Property::findOrFail($validated['property_id'])
            : null;

        if ($property && ! $property->contact_allowed) {
            throw ValidationException::withMessages([
                'property_id' => 'The owner is not accepting enquiries for this property.',
            ]);
        }

        $contactMessage = ContactMessage::create([
            ...$validated,
            'user_id' => $request->user()?->id,
        ]);
        $contactMessage->setRelation('property', $property);

        $recipient = $property?->owner_email ?: config('contact.email');

        try {
            Mail::to($recipient)->send(new ContactMessageReceived($contactMessage));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'contact' => "Your message was saved, but its email notification could not be delivered. Please email {$recipient} directly.",
                ]);
        }

        return redirect()
            ->route('contact.create', $property ? ['property' => $property->slug] : [])
            ->with('status', 'Thanks for reaching out. Your message has been sent.');
    }
}
