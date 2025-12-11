@extends('layouts.superadmin')

@section('title', 'Edit Contact - Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/superadmin_contact.css') }}">
@endsection

@section('content')
    <div class="contact-header">
        <h2>
            <i class="fas fa-edit"></i>
            Edit Contact
        </h2>
        <a href="{{ route('superadmin.contacts.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            Back to Contact List
        </a>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <i class="fas fa-exclamation-triangle"></i>
            Please fix the following errors:
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('superadmin.contacts.update', $contact->id) }}" method="POST" id="contactForm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="type">Contact Type *</label>
            <select name="type" id="type" class="form-control" required>
                <option value="">Select Contact Type</option>
                <option value="Facebook" {{ old('type', $contact->type) == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                <option value="Email" {{ old('type', $contact->type) == 'Email' ? 'selected' : '' }}>Email</option>
                <option value="Mobile" {{ old('type', $contact->type) == 'Mobile' ? 'selected' : '' }}>Mobile</option>
                <option value="Telephone" {{ old('type', $contact->type) == 'Telephone' ? 'selected' : '' }}>Telephone</option>
                <option value="Location" {{ old('type', $contact->type) == 'Location' ? 'selected' : '' }}>Location</option>
                <option value="Other" {{ old('type', $contact->type) == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
            @error('type') 
                <div class="text-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="value">Contact Value *</label>
            <input type="text" name="value" id="value" class="form-control" maxlength="255" required 
                   value="{{ old('value', $contact->value) }}" placeholder="Enter contact information">
            <small class="text-muted">
                <i class="fas fa-info-circle"></i>
                Enter the actual contact information (URL, email, phone number, address, etc.)
            </small>
            @error('value') 
                <div class="text-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-success">
                <i class="fas fa-save"></i>
                Update Contact
            </button>
            <a href="{{ route('superadmin.contacts.index') }}" class="btn-secondary">
                <i class="fas fa-times"></i>
                Cancel
            </a>
        </div>
    </form>
</div>

<script src="{{ asset('js/cabarroguis/superadmin_contact.js') }}"></script>
@endsection