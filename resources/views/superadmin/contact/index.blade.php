@extends('layouts.superadmin')

@section('title', 'Contact Management - Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/SuperAdminNavigateTour.css') }}">
@endsection

@section('content')
<div class="panel-container">
    <div class="panel-header">
        <h1>Contact Management</h1>
        <p>Manage contact information for Cabarroguis campus</p>
    </div>

    <div class="panel-actions">
        <a href="{{ route('superadmin.dashboard') }}" class="panel-btn secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <a href="{{ route('superadmin.contacts.create') }}" class="panel-btn primary">
            <i class="fas fa-plus"></i> Add Contact
        </a>
    </div>

    <div class="panel-content">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($contacts->count() > 0)
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                        <tr>
                            <td>{{ $contact->type }}</td>
                            <td>{{ $contact->value }}</td>
                            <td class="actions">
                                <a href="{{ route('superadmin.contacts.edit', $contact->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('superadmin.contacts.destroy', $contact->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this contact?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="contact-count">
                    <i class="fas fa-address-book"></i>
                    Showing <strong>{{ $contacts->count() }}</strong> contact{{ $contacts->count() === 1 ? '' : 's' }}.
                    These contacts are now visible on the user contact page.
                </div>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-address-book"></i>
                <h3>No Contacts Yet</h3>
                <p>Get started by adding your first contact information.</p>
                <p><strong>Note:</strong> The user contact page will remain empty until you add contacts here.</p>
                <a href="{{ route('superadmin.contacts.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create First Contact
                </a>
            </div>
        @endif
    </div>
</div>

<script src="{{ asset('js/cabarroguis/superadmin_contact.js') }}"></script>
@endsection
