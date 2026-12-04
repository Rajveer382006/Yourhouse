<h1>New Your House enquiry</h1>
<p><strong>From:</strong> {{ $contactMessage->name }} ({{ $contactMessage->email }})</p>
@if ($contactMessage->phone)
    <p><strong>Phone:</strong> {{ $contactMessage->phone }}</p>
@endif
<p><strong>Subject:</strong> {{ $contactMessage->subject }}</p>
@if ($contactMessage->property)
    <p><strong>Property:</strong> {{ $contactMessage->property->title }} ({{ route('properties.show', $contactMessage->property) }})</p>
@endif
<p>{{ $contactMessage->message }}</p>
