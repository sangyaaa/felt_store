// Felt Store - Main JavaScript File
// Smooth interactions and UI enhancements

document.addEventListener('DOMContentLoaded', function() {
    // ============================================
    // CART FUNCTIONALITY
    // ============================================
    
    // Add to cart animation
    const addToCartForms = document.querySelectorAll('.add-to-cart-form');
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('.add-to-cart-btn');
            if (button) {
                const originalHTML = button.innerHTML;
                const originalBg = button.style.background;
                
                // Animation
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                button.style.background = 'var(--success)';
                button.disabled = true;
                
                // Success animation
                setTimeout(() => {
                    button.innerHTML = '<i class="fas fa-check"></i>';
                    
                    // Update cart badge
                    updateCartBadge(1);
                    
                    // Show toast notification
                    showToast('Product added to cart!', 'success');
                    
                    // Reset button
                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                        button.style.background = originalBg;
                        button.disabled = false;
                    }, 1500);
                }, 500);
            }
        });
    });
    
    // Update cart badge
    function updateCartBadge(increment) {
        const badge = document.querySelector('.badge');
        if (badge) {
            let count = parseInt(badge.textContent) || 0;
            count += increment;
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
            
            // Pulse animation
            badge.style.animation = 'none';
            setTimeout(() => {
                badge.style.animation = 'pulse 2s infinite';
            }, 10);
        }
    }
    
    // Quantity controls
    const quantityControls = document.querySelectorAll('.quantity-control');
    quantityControls.forEach(control => {
        const minusBtn = control.querySelector('.quantity-btn:first-child');
        const plusBtn = control.querySelector('.quantity-btn:last-child');
        const display = control.querySelector('.quantity-display');
        
        if (minusBtn && plusBtn && display) {
            minusBtn.addEventListener('click', () => {
                let value = parseInt(display.textContent) || 1;
                if (value > 1) {
                    display.textContent = value - 1;
                    animateValueChange(display, -1);
                }
            });
            
            plusBtn.addEventListener('click', () => {
                let value = parseInt(display.textContent) || 1;
                display.textContent = value + 1;
                animateValueChange(display, 1);
            });
        }
    });
    
    function animateValueChange(element, change) {
        element.style.transform = change > 0 ? 'scale(1.2)' : 'scale(0.8)';
        setTimeout(() => {
            element.style.transform = 'scale(1)';
        }, 200);
    }
    
    // ============================================
    // PRODUCT FILTERS
    // ============================================
    
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const filterValue = this.dataset.filter;
            
            // Filter products with animation
            productCards.forEach(card => {
                const category = card.dataset.category;
                
                if (filterValue === 'all' || category === filterValue) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 50);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
    
    // ============================================
    // PAYMENT OPTIONS
    // ============================================
    
    const paymentOptions = document.querySelectorAll('.payment-option');
    paymentOptions.forEach(option => {
        option.addEventListener('click', function() {
            paymentOptions.forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
            
            // Update hidden radio button
            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
            }
        });
    });
    
    // Set first payment option as selected by default
    if (paymentOptions.length > 0 && !document.querySelector('.payment-option.selected')) {
        paymentOptions[0].classList.add('selected');
        const firstRadio = paymentOptions[0].querySelector('input[type="radio"]');
        if (firstRadio) {
            firstRadio.checked = true;
        }
    }
    
    // ============================================
    // FORM VALIDATION & ENHANCEMENTS
    // ============================================
    
    // Form validation with visual feedback
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        const inputs = form.querySelectorAll('.form-control[required]');
        
        inputs.forEach(input => {
            // Real-time validation
            input.addEventListener('input', function() {
                validateInput(this);
            });
            
            // Focus effects
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
                validateInput(this);
            });
        });
    });
    
    function validateInput(input) {
        const isValid = input.checkValidity();
        const parent = input.parentElement;
        
        if (input.value.trim() === '') {
            parent.classList.remove('valid', 'invalid');
        } else if (isValid) {
            parent.classList.add('valid');
            parent.classList.remove('invalid');
        } else {
            parent.classList.add('invalid');
            parent.classList.remove('valid');
        }
    }
    
    // Auto-resize textareas
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    });
    
    // ============================================
    // IMAGE LAZY LOADING
    // ============================================
    
    const lazyImages = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.add('loaded');
                observer.unobserve(img);
            }
        });
    }, {
        rootMargin: '50px',
        threshold: 0.1
    });
    
    lazyImages.forEach(img => imageObserver.observe(img));
    
    // ============================================
    // SMOOTH SCROLLING
    // ============================================
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href !== '#' && href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // ============================================
    // TOAST NOTIFICATIONS
    // ============================================
    
    function showToast(message, type = 'info') {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-${getToastIcon(type)}"></i>
                <span>${message}</span>
            </div>
            <button class="toast-close">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        // Add styles
        const style = document.createElement('style');
        style.textContent = `
            .toast {
                position: fixed;
                top: 20px;
                right: 20px;
                background: white;
                padding: 1rem 1.5rem;
                border-radius: var(--radius);
                box-shadow: var(--shadow-lg);
                display: flex;
                align-items: center;
                gap: 1rem;
                z-index: 9999;
                transform: translateX(120%);
                transition: transform 0.3s ease;
                max-width: 350px;
            }
            .toast.show {
                transform: translateX(0);
            }
            .toast-content {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                flex: 1;
            }
            .toast-close {
                background: none;
                border: none;
                color: var(--gray);
                cursor: pointer;
                padding: 0.25rem;
                font-size: 1rem;
            }
            .toast-success { border-left: 4px solid var(--success); }
            .toast-error { border-left: 4px solid var(--error); }
            .toast-warning { border-left: 4px solid var(--warning); }
            .toast-info { border-left: 4px solid var(--info); }
        `;
        
        if (!document.querySelector('#toast-styles')) {
            style.id = 'toast-styles';
            document.head.appendChild(style);
        }
        
        // Add to DOM
        document.body.appendChild(toast);
        
        // Show toast
        setTimeout(() => toast.classList.add('show'), 10);
        
        // Close button
        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.addEventListener('click', () => hideToast(toast));
        
        // Auto-remove after 5 seconds
        setTimeout(() => hideToast(toast), 5000);
    }
    
    function hideToast(toast) {
        toast.classList.remove('show');
        setTimeout(() => {
            if (toast.parentElement) {
                toast.parentElement.removeChild(toast);
            }
        }, 300);
    }
    
    function getToastIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }
    
    // ============================================
    // LOAD MORE PRODUCTS
    // ============================================
    
    const loadMoreBtn = document.getElementById('loadMore');
    if (loadMoreBtn) {
        let visibleProducts = 8;
        const allProducts = Array.from(productCards);
        
        // Hide products beyond initial limit
        allProducts.forEach((product, index) => {
            if (index >= visibleProducts) {
                product.style.display = 'none';
            }
        });
        
        loadMoreBtn.addEventListener('click', function() {
            // Show next batch of products
            const nextProducts = allProducts.slice(visibleProducts, visibleProducts + 4);
            nextProducts.forEach(product => {
                product.style.display = 'block';
                setTimeout(() => {
                    product.style.opacity = '1';
                    product.style.transform = 'translateY(0)';
                }, 50);
            });
            
            visibleProducts += 4;
            
            // Hide button if all products are visible
            if (visibleProducts >= allProducts.length) {
                this.style.display = 'none';
            }
            
            // Smooth scroll to new products
            nextProducts[0]?.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        });
    }
    
    // ============================================
    // STICKY HEADER
    // ============================================
    
    let lastScroll = 0;
    const header = document.querySelector('.header');
    
    if (header) {
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll <= 0) {
                header.style.transform = 'translateY(0)';
                return;
            }
            
            if (currentScroll > lastScroll && currentScroll > 100) {
                // Scrolling down
                header.style.transform = 'translateY(-100%)';
            } else {
                // Scrolling up
                header.style.transform = 'translateY(0)';
            }
            
            lastScroll = currentScroll;
        });
    }
    
    // ============================================
    // IMAGE PREVIEW FOR ADMIN
    // ============================================
    
    const imageInput = document.getElementById('image');
    if (imageInput) {
        const imagePreview = document.getElementById('imagePreview');
        
        imageInput.addEventListener('input', function() {
            const imageUrl = this.value.trim();
            
            if (imageUrl) {
                if (imageUrl.match(/\.(jpeg|jpg|gif|png|webp|svg)$/i)) {
                    imagePreview.innerHTML = `
                        <img src="${imageUrl}" alt="Preview" onerror="showImageError(this)">
                        <p class="mt-2">Image Preview</p>
                    `;
                } else {
                    showImageError();
                }
            } else {
                showDefaultPreview();
            }
        });
        
        function showImageError(img) {
            imagePreview.innerHTML = `
                <div class="preview-placeholder">
                    <i class="fas fa-exclamation-triangle" style="color: var(--error); font-size: 2rem;"></i>
                    <p class="mt-2">Invalid image URL or image cannot be loaded</p>
                </div>
            `;
            if (img) img.style.display = 'none';
        }
        
        function showDefaultPreview() {
            imagePreview.innerHTML = `
                <div class="preview-placeholder">
                    <i class="fas fa-image" style="font-size: 3rem; color: var(--gray);"></i>
                    <p class="mt-2">Image preview will appear here</p>
                </div>
            `;
        }
    }
    
    // ============================================
    // INITIALIZATION
    // ============================================
    
    console.log('Felt Store loaded successfully!');
    
    // Add loading animation to page
    document.body.classList.add('loaded');
});

// Add CSS for form validation states
const style = document.createElement('style');
style.textContent = `
    .focused .form-control {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(156, 137, 184, 0.1);
    }
    .valid .form-control {
        border-color: var(--success);
    }
    .invalid .form-control {
        border-color: var(--error);
    }
    .valid::after, .invalid::after {
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
    }
    .valid::after {
        content: "\\f00c";
        color: var(--success);
    }
    .invalid::after {
        content: "\\f00d";
        color: var(--error);
    }
    body.loaded * {
        animation-duration: 0.3s !important;
    }
`;
document.head.appendChild(style);