@extends('layouts.superadmin')

@section('title', 'Feedback Management - Maddela')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Feedback Management - Maddela Campus</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Rating</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feedbacks as $feedback)
                                    <tr>
                                        <td>{{ $feedback->id }}</td>
                                        <td>{{ $feedback->name }}</td>
                                        <td>{{ $feedback->email }}</td>
                                        <td>
                                            <div class="rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $feedback->rating ? 'text-warning' : 'text-muted' }}"></i>
                                                @endfor
                                                <span class="ms-1">({{ $feedback->rating }})</span>
                                            </div>
                                        </td>
                                        <td>{{ $feedback->subject }}</td>
                                        <td>
                                            <div class="message-preview">
                                                {{ Str::limit($feedback->message, 50) }}
                                                @if(strlen($feedback->message) > 50)
                                                    <button class="btn btn-sm btn-link p-0 ms-1" onclick="showFullMessage({{ $feedback->id }})">Read more</button>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($feedback->is_read)
                                                <span class="badge bg-success">Read</span>
                                            @else
                                                <span class="badge bg-warning">Unread</span>
                                            @endif
                                        </td>
                                        <td>{{ $feedback->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if(!$feedback->is_read)
                                                    <form action="{{ route('superadmin.maddela.feedbacks.markAsRead', $feedback->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('POST')
                                                        <button type="submit" class="btn btn-sm btn-info" title="Mark as Read">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('superadmin.maddela.feedbacks.destroy', $feedback->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this feedback?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No feedback found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($feedbacks->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $feedbacks->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for full message -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Feedback Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="fullMessage"></div>
            </div>
        </div>
    </div>
</div>

<script>
function showFullMessage(feedbackId) {
    // Find the feedback message by ID
    const feedbackRow = document.querySelector(`tr[data-feedback-id="${feedbackId}"]`);
    if (feedbackRow) {
        const message = feedbackRow.querySelector('.message-preview').textContent;
        document.getElementById('fullMessage').textContent = message;
        new bootstrap.Modal(document.getElementById('messageModal')).show();
    }
}
</script>

<style>
.rating {
    display: inline-flex;
    align-items: center;
}

.message-preview {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.btn-group .btn {
    margin-right: 5px;
}

.badge {
    font-size: 0.8em;
}
</style>
@endsection
