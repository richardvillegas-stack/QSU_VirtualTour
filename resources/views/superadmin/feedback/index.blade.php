@extends('layouts.superadmin')

@section('title', 'Feedback Management - QSU Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/SuperAdminFeedback.css') }}">
@endsection

@section('content')
        <div class="feedback-container">
            <!-- Header Section -->
            <div class="feedback-header">
                <h1><i class="fas fa-comments"></i> Feedback Management</h1>
                <div class="header-actions">
                    <button class="refresh-btn" id="refreshBtn">
                        <i class="fas fa-sync-alt"></i> Refresh Data
                    </button>
                    <span class="last-updated">Last updated: <span id="lastUpdated">Just now</span></span>
                </div>
            </div>

            <!-- Real-time Feedback Section -->
            <div class="real-time-feedback-section">
                <div class="section-header">
                    <h2><i class="fas fa-chart-bar"></i> Real-time Feedback Analytics</h2>
                    <div class="section-controls">
                        <div class="filter-controls">
                            <button class="filter-btn active" data-filter="all">All</button>
                            <button class="filter-btn" data-filter="unread">Unread</button>
                            <button class="filter-btn" data-filter="high-rating">High Rating</button>
                            <button class="filter-btn" data-filter="low-rating">Low Rating</button>
                        </div>
                        <div class="search-controls">
                            <input type="text" class="search-input" placeholder="Search feedbacks..." id="searchInput">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="feedback-stats-cards">
                    <div class="feedback-stat-card total">
                        <div class="stat-icon">
                            <i class="fas fa-comment-dots"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="totalFeedbackCount">{{ $feedbacks->total() }}</h3>
                            <p>Total Feedbacks</p>
                        </div>
                    </div>

                    <div class="feedback-stat-card positive">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="positiveFeedbackCount">{{ $feedbacks->where('rating', '>=', 4)->count() }}</h3>
                            <p>Positive (4-5★)</p>
                        </div>
                    </div>

                    <div class="feedback-stat-card average">
                        <div class="stat-icon">
                            <i class="fas fa-meh"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="averageFeedbackCount">{{ $feedbacks->where('rating', '=', 3)->count() }}</h3>
                            <p>Average (3★)</p>
                        </div>
                    </div>

                    <div class="feedback-stat-card negative">
                        <div class="stat-icon">
                            <i class="fas fa-frown"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="negativeFeedbackCount">{{ $feedbacks->where('rating', '<=', 2)->count() }}</h3>
                            <p>Negative (1-2★)</p>
                        </div>
                    </div>
                </div>

                <!-- Feedback Charts -->
                <div class="feedback-charts">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h4><i class="fas fa-chart-pie"></i> Rating Distribution</h4>
                        </div>
                        <div class="chart-container">
                            <canvas id="ratingChart"></canvas>
                        </div>
                    </div>

                    <div class="chart-card">
                        <div class="chart-header">
                            <h4><i class="fas fa-chart-line"></i> Feedback Trends</h4>
                        </div>
                        <div class="chart-container">
                            <canvas id="trendChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Feedback List -->
                <div class="feedback-list-container">
                    <div class="feedback-list-header">
                        <h3><i class="fas fa-list"></i> Recent Feedbacks</h3>
                        <span class="feedback-count" id="feedbackCount">
                            Showing {{ $feedbacks->count() }} of {{ $feedbacks->total() }} feedbacks
                        </span>
                    </div>
                    
                    <div class="feedback-list" id="feedbackList">
                        @foreach($feedbacks as $feedback)
                        <div class="feedback-item {{ $feedback->rating >= 4 ? 'positive' : ($feedback->rating <= 2 ? 'negative' : 'average') }} {{ $feedback->is_read ? '' : 'unread' }}" 
                             data-feedback-id="{{ $feedback->id }}">
                            <div class="feedback-header">
                                <div class="feedback-user">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($feedback->name, 0, 1)) }}
                                    </div>
                                    <div class="user-info">
                                        <h4>{{ $feedback->name }}</h4>
                                        <div class="department">
                                            <i class="fas fa-building"></i>
                                            {{ $feedback->department_or_office }}
                                        </div>
                                    </div>
                                </div>
                                <div class="feedback-rating">
                                    <div class="rating-display">
                                        <span class="rating-number">{{ $feedback->rating }}/5</span>
                                        <div class="rating-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $feedback->rating)
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    <span class="feedback-time">{{ $feedback->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            
                            <div class="feedback-message">
                                <p>{{ $feedback->message }}</p>
                            </div>
                            
                            <div class="feedback-actions">
                                <span class="email-badge">
                                    <i class="fas fa-envelope"></i> {{ $feedback->email }}
                                </span>
                                <div class="action-buttons">
                                    <button class="btn btn-primary view-message" data-message="{{ $feedback->message }}">
                                        <i class="fas fa-eye"></i> View Full
                                    </button>
                                    <form action="{{ route('superadmin.feedbacks.destroy', $feedback->id) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this feedback?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                    @if(!$feedback->is_read)
                                    <!-- FIXED: CHANGED TO POST METHOD -->
                                    <form action="{{ route('superadmin.feedbacks.markAsRead', $feedback->id) }}" method="POST" class="read-form">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-check"></i> Mark Read
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pagination -->
                @if($feedbacks->hasPages())
                <div class="pagination">
                    {{ $feedbacks->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Message Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Full Message</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <p id="modalMessage"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" id="closeModalBtn">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/cabarroguis/superadmin_feedback.js') }}"></script>

    <script>
        // Pass PHP data to JavaScript for real-time updates
        window.feedbackData = @json($feedbacks->items());
        window.feedbackStats = {
            total: {{ $feedbacks->total() }},
            positive: {{ $feedbacks->where('rating', '>=', 4)->count() }},
            average: {{ $feedbacks->where('rating', '=', 3)->count() }},
            negative: {{ $feedbacks->where('rating', '<=', 2)->count() }}
        };

        // Initialize modal functionality
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('messageModal');
            const closeBtn = document.querySelector('.close');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const viewMessageBtns = document.querySelectorAll('.view-message');

            // View full message functionality
            viewMessageBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const message = this.getAttribute('data-message');
                    document.getElementById('modalMessage').textContent = message;
                    modal.style.display = 'block';
                });
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    modal.style.display = 'none';
                });
            }

            if (closeModalBtn) {
                closeModalBtn.addEventListener('click', function() {
                    modal.style.display = 'none';
                });
            }

            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && modal.style.display === 'block') {
                    modal.style.display = 'none';
                }
            });
        });
    </script>
@endsection
