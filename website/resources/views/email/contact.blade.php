<x-mail::message>
# New Contact Us Form Submission {{ config('app.name') }}

Dear Admin,

A new contact us form submission has been received:

<p><strong>Name:</strong> {{ $name }}</p>
<p><strong>Email:</strong> {{ $email }}</p>
<p><strong>Phone:</strong> {{ $phone }}</p>
<p><strong>Project:</strong> {{ $project }}</p>
<p><strong>Subject:</strong> {{ $subject }}</p>
<p><strong>Message:</strong></p>
<p>{{ $message }}</p>
Thank You,<br>

Best Regards,<br>
{{ $name }}
</x-mail::message>
