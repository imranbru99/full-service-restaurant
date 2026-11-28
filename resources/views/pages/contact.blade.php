@extends('layouts.app')
@section('title', 'Contact Marlow')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (312) 555-0284, WhatsApp, or send a note — Chicago, IL crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (312) 555-0284</p>
                <p><strong>Email:</strong> hello@marlowandfinch.example</p>
                <p><strong>Address:</strong> 412 West Randolph Street, Chicago, IL 60606</p>
                <p><strong>Hours:</strong> Tue–Thu 5–10pm · Fri–Sat 5–11pm · Sun brunch 10am–2pm · Closed Mon</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
