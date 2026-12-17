<x-mail::message>
# New estimate enquiry

A new request was submitted from the contact form.

**Full name:** {{ $enquiry->full_name }}  
**Email:** {{ $enquiry->email }}  
**Phone:** {{ $enquiry->phone ?: '—' }}  
**Service:** {{ $enquiry->service }}  
**Location:** {{ $enquiry->project_location ?: '—' }}  
**Preferred contact:** {{ ucfirst($enquiry->preferred_contact) }}

**Project details**

{{ $enquiry->description }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
