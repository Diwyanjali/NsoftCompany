
<x-mail::message>
# A new job application has been submitted.{{ config('app.name') }}

Dear Admin,

A new job application has been submitted:

<p><strong>Name:</strong> {{ $application->name }}</p>
<p><strong>Email:</strong> {{ $application->email }}</p>
<p><strong>Phone:</strong> {{ $application->phone }}</p>

<p><strong>Download CV:</strong> 
    <a href="{{ asset('storage/' . $application->cv) }}" target="_blank">Click here</a>
</p>

Thank You,<br>

Best Regards,<br>
{{ $name }}
</x-mail::message>