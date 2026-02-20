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
        <div class="course-content">
            <!-- Duration -->
            <div class="duration-chip">
                <i class="far fa-clock me-1"></i>
                <span>{{ $course['duration'] ?? '3 Months' }}</span>
            </div>
            
            <!-- Title -->
            <h3 class="course-title">
                <a href="{{ url('/courses/' . ($course['id'] ?? '#')) }}">
                    {{ $course['title'] ?? 'Course Title' }}
                </a>
            </h3>
            
            <!-- Description -->
            <p class="course-description">
                {{ Str::limit($course['description'] ?? 'Course description goes here', 100) }}
            </p>
            
            <!-- Highlights -->
            @if(isset($course['highlights']) && is_array($course['highlights']))
                <div class="highlights">
                    @foreach(array_slice($course['highlights'], 0, 2) as $highlight)
                        <div class="highlight-item">
                            <i class="fas fa-check-circle" style="color: {{ $colors['color'] }};"></i>
                            <span>{{ $highlight }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
            
            <!-- Action Buttons -->
            <div class="action-buttons">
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
            
            <!-- Footer Stats -->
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
    /* Action Buttons - Responsive but stays in line on most screens */
.action-buttons {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    align-items: center;
}

.detail-btn,
.register-btn {
    flex: 1;
    padding: 12px 15px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    text-align: center;
    min-height: 48px;
}

.detail-btn {
    background: transparent;
    border: 2px solid #e0e0e0;
    color: #333;
}

.register-btn {
    background: var(--category-color, #667eea);
    color: white;
    box-shadow: 0 4px 15px rgba(var(--category-color-rgb, 102, 126, 234), 0.3);
    border: none;
    cursor: pointer;
}

/* Stack only on very small screens */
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

/* For medium and large screens, ensure buttons stay in line */
@media (min-width: 577px) {
    .detail-btn,
    .register-btn {
        min-width: 140px;
    }
}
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
    
    /* Course Content */
    .course-content {
        padding: 25px;
        position: relative;
    }
    
    /* Duration Chip */
    .duration-chip {
        display: inline-flex;
        align-items: center;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 20px;
    }
    
    /* Course Title */
    .course-title {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.4;
        margin-bottom: 15px;
        color: #1a1a1a;
    }
    
    .course-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .course-title a:hover {
        color: var(--category-color, #667eea);
    }
    
    /* Description */
    .course-description {
        color: #111010;
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    
    /* Highlights */
    .highlights {
        margin-bottom: 25px;
    }
    
    .highlight-item {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 14px;
    }
    
    .highlight-item i {
        flex-shrink: 0;
    }
    
    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
    }
    
    .detail-btn {
        flex: 1;
        background: transparent;
        border: 2px solid #e0e0e0;
        color: #151313;
    padding: 12px 5px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .detail-btn:hover {
        border-color: var(--category-color, #667eea);
        color: var(--category-color, #667eea);
        transform: translateY(-2px);
    }
    
    .register-btn {
        flex: 1;
        background: var(--category-color, #667eea);
        color: white;
         padding: 12px 5px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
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
    
    /* Footer Stats */
    .course-footer {
        display: flex;
        justify-content: space-between;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }
    
    .stat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        color: #888;
    }
    
    .stat-item i {
        font-size: 18px;
        color: var(--category-color, #667eea);
        margin-bottom: 5px;
    }
    
    /* Animation for card entrance */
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
    
    /* Hover effects for stat items */
    .stat-item {
        transition: all 0.3s ease;
    }
    
    .modern-course-card:hover .stat-item {
        transform: scale(1.1);
    }
    /* For screens between 992px and 1080px (laptops/tablets in landscape) */
@media (min-width: 992px) and (max-width: 1080px) {
     
    .action-buttons {
            flex-direction: column;
        }
    .detail-btn, .register-btn {
        font-size: 14px !important;  
        min-height: 46px !important;
    }
    
    .detail-btn i, .register-btn i {
        font-size: 14px !important;
        margin-right: 4px !important;
    }
    
    /* Adjust text inside buttons to prevent wrapping */
    .detail-btn span, .register-btn span,
    .detail-btn, .register-btn {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
     .price-tag span {
        font-size: 18px;
 
    }
    .price-tag {
        position: absolute;
        top: 20px;
        right: 20px;
        background: white;
        color: #28a745;
        padding: 8px;
        border-radius: 15px;
        text-align: center;
        z-index: 2;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        min-width: 60px;
    }
}
@media (min-width: 1081px) and (max-width: 1180px) {
    .action-buttons {
        gap: 10px;
    }
    .action-buttons {
            flex-direction: column;
        }
    .detail-btn, .register-btn {
        font-size: 12px !important;
        padding: 11px 6px !important;
        min-height: 46px !important;
    }
    
    .detail-btn i, .register-btn i {
        font-size: 12px !important;
        margin-right: 4px !important;
    }
      .price-tag span {
        font-size: 18px;
 
    }
    
    /* Adjust text inside buttons to prevent wrapping */
    .detail-btn span, .register-btn span,
    .detail-btn, .register-btn {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
}
    /* Responsive Design */
    @media (max-width: 992px) {
        .course-image-container {
            height: 200px;
        }
        
        .course-content {
            padding: 20px;
        }
        
        .course-title {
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
        
        .course-footer {
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .stat-item {
            flex: 1;
            min-width: 80px;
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
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add CSS variables for category colors
        const courseCards = document.querySelectorAll('.modern-course-card');
        
        courseCards.forEach(card => {
            const categoryColor = card.querySelector('.register-btn')?.style.backgroundColor;
            if (categoryColor) {
                card.style.setProperty('--category-color', categoryColor);
                
                // Convert RGB to RGB values for box-shadow
                const rgb = categoryColor.match(/\d+/g);
                if (rgb && rgb.length >= 3) {
                    card.style.setProperty('--category-color-rgb', `${rgb[0]}, ${rgb[1]}, ${rgb[2]}`);
                }
            }
            
            // Add hover delay effect
            card.addEventListener('mouseenter', function() {
                clearTimeout(this.hoverTimer);
                this.hoverTimer = setTimeout(() => {
                    this.style.transform = 'translateY(-15px)';
                }, 100);
            });
            
            card.addEventListener('mouseleave', function() {
                clearTimeout(this.hoverTimer);
                this.style.transform = 'translateY(0)';
            });
            
            // Register button click effect
            const registerBtn = card.querySelector('.register-btn');
            if (registerBtn) {
                registerBtn.addEventListener('click', function(e) {
                    // Ripple effect
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.5);
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        width: ${size}px;
                        height: ${size}px;
                        top: ${y}px;
                        left: ${x}px;
                        pointer-events: none;
                    `;
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            }
        });
    });
</script>

<style>
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
</style>