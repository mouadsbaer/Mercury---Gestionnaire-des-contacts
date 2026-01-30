@extends('layouts.app')

@section('content')
    <!-- Search & Filter Card (Floating) -->
    <div class="card mb-4" style="margin-top: -50px;">
        <div class="card-body p-4">
            <h5 class="card-title fw-bold mb-3">Contacts</h5>
            <form action="{{ route('contacts.index') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Search contacts..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="group_id" class="form-select">
                        <option value="">All Groups</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                                {{ $group->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Search</button>
                    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Actions & Stats -->
    <div class="d-flex justify-content-between align-items-center mb-3 px-2">
        <h5 class="fw-bold text-muted mb-0">Total Contacts: {{ $contacts->count() }}</h5>
        <a class="btn btn-primary" href="{{ route('contacts.create') }}">+ Add New Contact</a>
    </div>

    <!-- Contact List -->
    <div class="card">
        <div class="card-body p-0">
            @if($contacts->isEmpty())
                <div class="text-center py-5">
                    <p class="text-muted">No contacts found. Start adding some!</p>
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach ($contacts as $contact)
                        <div class="contact-list-item">
                            <!-- Avatar -->
                            <div class="contact-avatar shrink-0">
                                {{ strtoupper(substr($contact->name, 0, 2)) }}
                            </div>

                            <!-- Info -->
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 fw-bold">{{ $contact->name }}</h6>
                                <small class="text-muted d-block">
                                    {{ $contact->group ? $contact->group->name : 'No Group' }} | {{ $contact->email }}
                                </small>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex gap-2">
                                <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-sm btn-outline-primary border-0"
                                    title="Edit">
                                    Edit
                                </a>
                                <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0"
                                        onclick="return confirm('Delete this contact?')" title="Delete">
                                        &times;
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection