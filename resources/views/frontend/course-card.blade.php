@php
    $course = $course ?? [];
    $defaultImage = 'assets/images/courses/default.jpg';
    
    // Color schemes for different categories
    $categoryColors = [
        'computer' => ['gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)', 'color' => '#667eea'],
        'accounting' => ['gradient' => 'linear-gradient(135deg, #28a745 0%, #20c997 100%)', 'color' => '#28a745'],
        'language' => ['gradient' => 'linear-gradient(135deg, #17a2b8 0%, #20c997 100%)', 'color' => '#17a2b8'],
        'professional' => ['gradient' => 'linear-gradient(135deg, #ff6b6b 0%, #ffa8a8 100%)', 'color' => '#ff6b6b'],
        'default' => ['gradient' => 'linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%)', 'color' => '#6c5ce7'],
    ];
    
    $category = $course['category'] ?? 'default';
    $colors = $categoryColors[$category] ?? $categoryColors['default'];
@endphp

<div class="col-lg-4 col-md-6">
    <div class="modern-course-card">
        <!-- Course Image with Overlay -->
        <div class="course-image-container">
            <img src="{{ asset($course['image'] ?? $defaultImage) }}" 
                 class="course-image" 
                 alt="{{ $course['title'] }}"
                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
            
            <!-- Category Badge -->
            <div class="category-badge" style="background: {{ $colors['color'] }};">
                <i class="{{ $category == 'computer' ? 'fas fa-laptop-code' : 
                           ($category == 'accounting' ? 'fas fa-calculator' : 
                           ($category == 'language' ? 'fas fa-comments' : 'fas fa-graduation-cap')) }}"></i>
                <span>{{ ucfirst($category) }}</span>
            </div>
            
            <!-- Price Tag -->
            <div class="price-tag">
                <span>{{ $course['fees'] ?? '₹2,000' }}</span>
                <small>Only</small>
            </div>
            
            <!-- Overlay Gradient -->
            <div class="image-overlay" style="background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 50%);"></div>
        </div>
        
        <!-- Course Content -->
        <!-- Course Content - Fixed Height Structure -->
<div class="course-content d-flex flex-column">
    <!-- Duration Chip - Always at top -->
    <div class="duration-chip">
        <i class="far fa-clock me-1"></i>
        <span>{{ $course['duration'] ?? '3 Months' }}</span>
    </div>
    
    <!-- Title - Fixed min-height to accommodate 1-2 lines -->
    <h3 class="course-title fixed-title-height">
        <a href="{{ url('/courses/' . ($course['id'] ?? '#')) }}">
            {{ $course['title'] ?? 'Course Title' }}
        </a>
    </h3>
    
    <!-- Description - Fixed height with scroll for overflow -->
    <div class="description-container fixed-description-height">
        <p class="course-description">
            {{ Str::limit($course['description'] ?? 'Course description goes here', 120) }}
        </p>
    </div>
    
    <!-- Highlights - Fixed min-height -->
    @if(isset($course['highlights']) && is_array($course['highlights']))
        <div class="highlights fixed-highlights-height">
            @foreach(array_slice($course['highlights'], 0, 2) as $highlight)
                <div class="highlight-item">
                    <i class="fas fa-check-circle" style="color: {{ $colors['color'] }};"></i>
                    <span>{{ $highlight }}</span>
                </div>
            @endforeach
        </div>
    @else
        <!-- Placeholder to maintain height when no highlights -->
        <div class="highlights fixed-highlights-height placeholder-highlights">
            <div class="highlight-item invisible">
                <i class="fas fa-check-circle"></i>
                <span>Placeholder</span>
            </div>
        </div>
    @endif
    
    <!-- Action Buttons - Always at bottom with consistent spacing -->
    <div class="action-buttons mt-auto">
        <a href="{{ url('/courses/' . ($course['id'] ?? '#')) }}" 
           class="detail-btn">
            <i class="fas fa-eye me-2"></i>View Details
        </a>
        <a href="tel:+919861961511" 
           class="register-btn"
           data-course-id="{{ $course['id'] ?? '' }}"
           data-course-title="{{ $course['title'] ?? '' }}"
           style="background: {{ $colors['color'] }};">
            <i class="fas fa-phone-alt me-2"></i>Register Now
        </a>
    </div>
    
    <!-- Footer Stats - Always at bottom -->
    <div class="course-footer">
        <div class="stat-item">
            <i class="fas fa-user-graduate"></i>
            <span>100+ Students</span>
        </div>
        <div class="stat-item">
            <i class="fas fa-star"></i>
            <span>4.8 Rating</span>
        </div>
        <div class="stat-item">
            <i class="fas fa-certificate"></i>
            <span>Certificate</span>
        </div>
    </div>
</div>
    </div>
</div>

<style>
 /* Modern Course Card Styles */
.modern-course-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    height: 100%;
    position: relative;
    border: 1px solid rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
}

.modern-course-card:hover {
    transform: translateY(-15px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
}

/* Image Container */
.course-image-container {
    position: relative;
    height: 220px;
    overflow: hidden;
    flex-shrink: 0;
}

.course-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.modern-course-card:hover .course-image {
    transform: scale(1.1);
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

/* Category Badge */
.category-badge {
    position: absolute;
    top: 20px;
    left: 20px;
    background: var(--category-color, #667eea);
    color: white;
    padding: 8px 16px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    z-index: 2;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.category-badge i {
    font-size: 16px;
}

/* Price Tag */
.price-tag {
    position: absolute;
    top: 20px;
    right: 20px;
    background: white;
    color: #28a745;
    padding: 12px;
    border-radius: 15px;
    text-align: center;
    z-index: 2;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    min-width: 90px;
}

.price-tag span {
    font-size: 24px;
    font-weight: 800;
    display: block;
    line-height: 1;
}

.price-tag small {
    font-size: 11px;
    opacity: 0.8;
    font-weight: 500;
}

/* ========== FIXED HEIGHT COURSE CONTENT - KEY FOR BUTTON ALIGNMENT ========== */
.course-content {
    padding: 25px;
    position: relative;
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    height: 100%;
}

/* Fixed Title Height - Accommodates 1-2 lines */
.fixed-title-height {
    min-height: 120px;
    max-height: 120px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    line-height: 1.4;
    margin-bottom: 12px;
}

/* Fixed Description Container */
.description-container {
    min-height: 100px;
    max-height: 100px;
    overflow-y: auto;
    margin-bottom: 15px;
    padding-right: 5px;
}

/* Custom scrollbar for description */
.description-container::-webkit-scrollbar {
    width: 4px;
}

.description-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.description-container::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 4px;
}

.description-container::-webkit-scrollbar-thumb:hover {
    background: #999;
}

.course-description {
    color: #111010;
    font-size: 15px;
    line-height: 1.6;
    margin-bottom: 0;
}

/* Fixed Highlights Height */
.fixed-highlights-height {
    min-height: 52px;
    max-height: 52px;
    margin-bottom: 20px;
}

.highlight-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
    font-size: 14px;
}

.highlight-item i {
    flex-shrink: 0;
}

.placeholder-highlights {
    opacity: 0;
}

/* Duration Chip - Fixed */
.duration-chip {
    display: inline-flex;
    align-items: center;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 15px;
    align-self: flex-start;
}

/* Action Buttons - Fixed at bottom */
.action-buttons {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    align-items: center;
    flex-wrap: nowrap;
    margin-top: auto;
    flex-shrink: 0;
}

.detail-btn,
.register-btn {
    flex: 1;
    padding: 12px 15px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    text-align: center;
    min-height: 48px;
    white-space: nowrap;
}

.detail-btn {
    background: transparent;
    border: 2px solid #e0e0e0;
    color: #333;
}

.detail-btn:hover {
    border-color: var(--category-color, #667eea);
    color: var(--category-color, #667eea);
    transform: translateY(-2px);
}

.register-btn {
    background: var(--category-color, #667eea);
    color: white;
    box-shadow: 0 4px 15px rgba(var(--category-color-rgb, 102, 126, 234), 0.3);
    border: none;
    cursor: pointer;
}

.register-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(var(--category-color-rgb, 102, 126, 234), 0.4);
    color: white;
    filter: brightness(110%);
}

/* Footer Stats - Fixed at bottom */
.course-footer {
    display: flex;
    justify-content: space-between;
    padding-top: 20px;
    border-top: 1px solid #f0f0f0;
    flex-shrink: 0;
}

.stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    color: #888;
    transition: all 0.3s ease;
}

.stat-item i {
    font-size: 18px;
    color: var(--category-color, #667eea);
    margin-bottom: 5px;
}

.modern-course-card:hover .stat-item {
    transform: scale(1.1);
}

/* ========== RESPONSIVE FIXES FOR BUTTON ALIGNMENT ========== */
@media (min-width: 992px) and (max-width: 1199px) {
    .action-buttons {
        gap: 8px;
    }
    
    .detail-btn,
    .register-btn {
        padding: 10px 8px;
        font-size: 13px;
        min-height: 42px;
        white-space: nowrap;
        flex: 1 1 0;
        min-width: 0;
    }
    
    .detail-btn i,
    .register-btn i {
        font-size: 13px;
        margin-right: 5px;
        flex-shrink: 0;
    }
    
    .detail-btn span,
    .register-btn span,
    .detail-btn,
    .register-btn {
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .price-tag {
        padding: 10px;
        min-width: 75px;
    }
    
    .price-tag span {
        font-size: 20px;
    }
    
    .course-content {
        padding: 20px 18px;
    }
    
    .fixed-title-height {
        min-height: 50px;
        max-height: 50px;
        font-size: 18px;
    }
    
    .description-container {
        min-height: 66px;
        max-height: 66px;
    }
    
    .course-description {
        font-size: 14px;
    }
    
    .fixed-highlights-height {
        min-height: 48px;
        max-height: 48px;
    }
}

@media (min-width: 1081px) and (max-width: 1199px) {
    .detail-btn,
    .register-btn {
        padding: 10px 12px;
        font-size: 14px;
    }
}

@media (min-width: 992px) and (max-width: 1080px) {
    .detail-btn,
    .register-btn {
        padding: 10px 6px;
        font-size: 12.5px;
    }
    
    .detail-btn i,
    .register-btn i {
        font-size: 12px;
        margin-right: 4px;
    }
}

@media (max-width: 991px) {
    .course-image-container {
        height: 200px;
    }
    
    .course-content {
        padding: 20px;
    }
    
    .fixed-title-height {
        min-height: 50px;
        max-height: 50px;
        font-size: 18px;
    }
}

@media (max-width: 768px) {
    .modern-course-card {
        margin-bottom: 25px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .detail-btn,
    .register-btn {
        width: 100%;
        padding: 14px 20px;
        font-size: 15px;
    }
    
    .course-footer {
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .stat-item {
        flex: 1;
        min-width: 80px;
    }
    
    .fixed-title-height {
        min-height: auto;
        max-height: none;
    }
    
    .description-container {
        min-height: auto;
        max-height: none;
    }
    
    .fixed-highlights-height {
        min-height: auto;
        max-height: none;
    }
}

@media (max-width: 576px) {
    .action-buttons {
        flex-direction: column;
        gap: 10px;
    }
    
    .detail-btn,
    .register-btn {
        width: 100%;
        padding: 14px 20px;
        font-size: 15px;
    }
}

@media (max-width: 480px) {
    .course-image-container {
        height: 180px;
    }
    
    .price-tag {
        padding: 10px;
        min-width: 80px;
    }
    
    .price-tag span {
        font-size: 20px;
    }
}

/* Animation */
@keyframes cardEntrance {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modern-course-card {
    animation: cardEntrance 0.6s ease-out forwards;
}

@keyframes ripple {
    to {
        transform: scale(4);
        opacity: 0;
    }
}
    
</style>