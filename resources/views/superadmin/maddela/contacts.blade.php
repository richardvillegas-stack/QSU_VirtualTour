@extends('layouts.superadmin')

@section('title', 'Maddela Contacts')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Contacts - Maddela Campus</h1>
                <p class="text-gray-600 mt-2">Manage contact information for Maddela campus</p>
            </div>
            <button onclick="openAddContactModal()"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add Contact
            </button>
        </div>

        <!-- Contacts Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">All Contacts</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Facebook</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($contacts ?? [] as $contact)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                            <span class="text-white font-medium text-sm">
                                                {{ strtoupper(substr($contact->name, 0, 1)) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $contact->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $contact->position }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $contact->phone }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $contact->gmail }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($contact->fb_page)
                                    <a href="{{ $contact->fb_page }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                        Facebook Page
                                    </a>
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button onclick="editContact({{ $contact->id }}, '{{ $contact->phone }}', '{{ $contact->gmail }}', '{{ $contact->fb_page }}')"
                                       class="text-indigo-600 hover:text-indigo-900 transition duration-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    <button onclick="deleteContact({{ $contact->id }}, '{{ $contact->name }}')"
                                            class="text-red-600 hover:text-red-900 transition duration-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <p class="text-lg font-medium">No contacts found</p>
                                <p class="text-sm">Get started by adding your first contact.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Contact Modal -->
<div id="contactModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 id="contactFormTitle" class="text-xl font-semibold text-gray-800">Add New Contact</h2>
        </div>
        
        <form id="contactForm" class="p-6 space-y-4">
            <div>
                <label for="contactPhone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-600">*</span></label>
                <input type="tel" id="contactPhone" required placeholder="+1 (555) 000-0000" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="contactEmail" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-600">*</span></label>
                <input type="email" id="contactEmail" required placeholder="contact@example.com" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="contactFb" class="block text-sm font-medium text-gray-700 mb-1">Facebook Page (Optional)</label>
                <input type="url" id="contactFb" placeholder="https://facebook.com/page" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </form>

        <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
            <button onclick="closeContactModal()" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition duration-200">
                Cancel
            </button>
            <button onclick="submitContactForm()" class="px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition duration-200">
                Save Contact
            </button>
        </div>
    </div>
</div>

<script>
let currentContactId = null;

function openAddContactModal() {
    currentContactId = null;
    document.getElementById('contactFormTitle').textContent = 'Add New Contact';
    document.getElementById('contactForm').reset();
    document.getElementById('contactModal').classList.remove('hidden');
}

function editContact(id, phone, gmail, fbPage) {
    currentContactId = id;
    document.getElementById('contactFormTitle').textContent = 'Edit Contact';
    document.getElementById('contactPhone').value = phone;
    document.getElementById('contactEmail').value = gmail;
    document.getElementById('contactFb').value = fbPage || '';
    document.getElementById('contactModal').classList.remove('hidden');
}

function closeContactModal() {
    document.getElementById('contactModal').classList.add('hidden');
    currentContactId = null;
}

function submitContactForm() {
    const phone = document.getElementById('contactPhone').value.trim();
    const gmail = document.getElementById('contactEmail').value.trim();
    const fbPage = document.getElementById('contactFb').value.trim();

    if (!phone || !gmail) {
        alert('Phone and Email are required fields');
        return;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    
    if (currentContactId) {
        // Update existing contact
        form.action = `{{ route('superadmin.maddela.contacts.index') }}/${currentContactId}`;
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'PUT';
        form.appendChild(methodField);
    } else {
        // Create new contact
        form.action = `{{ route('superadmin.maddela.contacts.index') }}`;
    }

    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);

    const phoneField = document.createElement('input');
    phoneField.type = 'hidden';
    phoneField.name = 'phone';
    phoneField.value = phone;
    form.appendChild(phoneField);

    const gmailField = document.createElement('input');
    gmailField.type = 'hidden';
    gmailField.name = 'gmail';
    gmailField.value = gmail;
    form.appendChild(gmailField);

    const fbField = document.createElement('input');
    fbField.type = 'hidden';
    fbField.name = 'fb_page';
    fbField.value = fbPage;
    form.appendChild(fbField);

    document.body.appendChild(form);
    form.submit();
}

function deleteContact(id, name) {
    if (confirm(`Are you sure you want to delete contact "${name}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `{{ route('superadmin.maddela.contacts.index') }}/${id}`;

        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';

        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';

        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}

@if(session('success'))
alert('{{ session('success') }}');
@endif

@if(session('error'))
alert('{{ session('error') }}');
@endif
</script>
@endsection
