<?php
// JP IT Staffing - 404 Error Page
require_once __DIR__ . '/includes/header.php';

$page_title = '404 - Page Not Found';
$meta_description = 'The page you are looking for could not be found. JP IT Staffing - Your trusted IT staffing partner.';
?>

<!-- 404 Hero Section -->
<section id="error-404" class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-navy-dark via-electric-blue/20 to-sky-accent/20 z-0"></div>
    <div class="absolute inset-0 bg-[url('<?php echo SITE_URL; ?>/assets/images/404-bg.jpg')] bg-cover bg-center opacity-10 z-0"></div>
    
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 z-0">
        <div class="floating-404-elements">
            <i class="fas fa-code absolute top-20 left-10 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-laptop-code absolute top-40 right-20 text-sky-accent/20 text-5xl animate-float-delayed"></i>
            <i class="fas fa-server absolute bottom-30 left-1/4 text-purple-500/20 text-7xl animate-float-delayed-2"></i>
            <i class="fas fa-database absolute bottom-20 right-1/3 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-cloud absolute top-1/2 left-10 text-sky-accent/20 text-5xl animate-float-delayed"></i>
            <i class="fas fa-shield-alt absolute top-60 right-1/4 text-purple-500/20 text-6xl animate-float-delayed-2"></i>
            <i class="fas fa-network-wired absolute bottom-40 left-1/3 text-electric-blue/20 text-5xl animate-float"></i>
            <i class="fas fa-microchip absolute top-1/3 right-10 text-sky-accent/20 text-7xl animate-float-delayed"></i>
        </div>
    </div>
    
    <div class="relative z-10 container mx-auto px-4 text-center">
        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <!-- 404 Number -->
            <div class="mb-8">
                <div class="text-9xl md:text-[12rem] font-bold bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent leading-none">
                    404
                </div>
                <div class="text-2xl md:text-3xl text-gray-400 mt-4">
                    Oops! Page Not Found
                </div>
            </div>
            
            <!-- Error Message -->
            <div class="mb-12" data-aos="fade-up" data-aos-delay="200">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    Lost in the <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Digital Space</span>?
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-8">
                    The page you're looking for seems to have vanished into the digital void. 
                    Don't worry though, our expert IT staffing solutions are right here!
                </p>
                
                <!-- Search Bar -->
                <div class="max-w-md mx-auto mb-8" data-aos="fade-up" data-aos-delay="300">
                    <form action="/search.php" method="GET" class="relative">
                        <input type="text" 
                               name="q" 
                               placeholder="Search for jobs, services, or information..." 
                               class="w-full px-6 py-4 bg-navy-dark/50 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors pr-14">
                        <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-electric-blue hover:bg-blue-700 text-white p-3 rounded-lg transition-colors">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-6 justify-center mb-16" data-aos="fade-up" data-aos-delay="400">
                <a href="<?php echo SITE_URL; ?>" class="bg-white hover:bg-gray-100 text-navy-dark px-8 py-4 rounded-xl text-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-home mr-2"></i>
                    Go Home
                </a>
                <a href="<?php echo SITE_URL; ?>/jobs.php" class="border-2 border-white text-white hover:bg-white hover:text-navy-dark px-8 py-4 rounded-xl text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-briefcase mr-2"></i>
                    Browse Jobs
                </a>
                <a href="<?php echo SITE_URL; ?>/contact.php" class="border-2 border-sky-accent text-sky-accent hover:bg-sky-accent hover:text-white px-8 py-4 rounded-xl text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-headset mr-2"></i>
                    Contact Support
                </a>
            </div>
            
            <!-- Helpful Links -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="500">
                <a href="<?php echo SITE_URL; ?>/about.php" class="group text-center p-4 bg-navy-dark/30 rounded-xl hover:bg-navy-dark/50 transition-all duration-300">
                    <i class="fas fa-users text-sky-accent text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                    <div class="text-white font-medium">About Us</div>
                </a>
                <a href="<?php echo SITE_URL; ?>/services.php" class="group text-center p-4 bg-navy-dark/30 rounded-xl hover:bg-navy-dark/50 transition-all duration-300">
                    <i class="fas fa-cogs text-sky-accent text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                    <div class="text-white font-medium">Services</div>
                </a>
                <a href="<?php echo SITE_URL; ?>/industries.php" class="group text-center p-4 bg-navy-dark/30 rounded-xl hover:bg-navy-dark/50 transition-all duration-300">
                    <i class="fas fa-industry text-sky-accent text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                    <div class="text-white font-medium">Industries</div>
                </a>
                <a href="<?php echo SITE_URL; ?>/testimonials.php" class="group text-center p-4 bg-navy-dark/30 rounded-xl hover:bg-navy-dark/50 transition-all duration-300">
                    <i class="fas fa-quote-left text-sky-accent text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                    <div class="text-white font-medium">Testimonials</div>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Animated Binary Code Background -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="binary-rain">
            <div class="binary-column" style="left: 5%; animation-delay: 0s;">01010100</div>
            <div class="binary-column" style="left: 15%; animation-delay: 1s;">11001010</div>
            <div class="binary-column" style="left: 25%; animation-delay: 2s;">00110101</div>
            <div class="binary-column" style="left: 35%; animation-delay: 3s;">10101001</div>
            <div class="binary-column" style="left: 45%; animation-delay: 4s;">01101011</div>
            <div class="binary-column" style="left: 55%; animation-delay: 5s;">10010110</div>
            <div class="binary-column" style="left: 65%; animation-delay: 6s;">01011001</div>
            <div class="binary-column" style="left: 75%; animation-delay: 7s;">10100101</div>
            <div class="binary-column" style="left: 85%; animation-delay: 8s;">11010100</div>
            <div class="binary-column" style="left: 95%; animation-delay: 9s;">00101011</div>
        </div>
    </div>
</section>

<!-- Contact CTA Section -->
<section id="contact-cta" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                Still Can't Find What You're <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Looking For</span>?
            </h2>
            <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto">
                Our team is here to help you find the perfect IT talent or career opportunity. Don't hesitate to reach out!
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="<?php echo SITE_URL; ?>/contact.php" class="bg-white hover:bg-gray-100 text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-envelope mr-2"></i>
                    Contact Us
                </a>
                <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" class="border-2 border-white text-white hover:bg-white hover:text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-phone mr-2"></i>
                    Call Now
                </a>
            </div>
            
            <!-- Quick Contact Info -->
            <div class="mt-12 flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-8">
                <div class="flex items-center text-gray-300">
                    <i class="fas fa-envelope text-sky-accent mr-3"></i>
                    <a href="mailto:<?php echo SITE_EMAIL; ?>" class="hover:text-white transition-colors">
                        <?php echo SITE_EMAIL; ?>
                    </a>
                </div>
                <div class="flex items-center text-gray-300">
                    <i class="fas fa-phone text-sky-accent mr-3"></i>
                    <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" class="hover:text-white transition-colors">
                        <?php echo SITE_PHONE; ?>
                    </a>
                </div>
                <div class="flex items-center text-gray-300">
                    <i class="fas fa-clock text-sky-accent mr-3"></i>
                    <span>Mon-Fri: 8AM-6PM PST</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<style>
/* Floating 404 Elements Animation */
.floating-404-elements i {
    animation: float 8s ease-in-out infinite;
}

.floating-404-elements i:nth-child(2) {
    animation-delay: 1s;
}

.floating-404-elements i:nth-child(3) {
    animation-delay: 2s;
}

.floating-404-elements i:nth-child(4) {
    animation-delay: 3s;
}

.floating-404-elements i:nth-child(5) {
    animation-delay: 4s;
}

.floating-404-elements i:nth-child(6) {
    animation-delay: 5s;
}

.floating-404-elements i:nth-child(7) {
    animation-delay: 6s;
}

.floating-404-elements i:nth-child(8) {
    animation-delay: 7s;
}

/* Binary Rain Effect */
.binary-rain {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    pointer-events: none;
}

.binary-column {
    position: absolute;
    top: -100px;
    color: rgba(56, 189, 248, 0.1);
    font-family: 'Courier New', monospace;
    font-size: 14px;
    animation: binaryFall 10s linear infinite;
}

@keyframes binaryFall {
    0% {
        transform: translateY(-100px);
        opacity: 0;
    }
    10% {
        opacity: 1;
    }
    90% {
        opacity: 1;
    }
    100% {
        transform: translateY(calc(100vh + 100px));
        opacity: 0;
    }
}

/* Glitch Effect for 404 */
@keyframes glitch {
    0%, 100% {
        text-shadow: 
            0.05em 0 0 rgba(255, 0, 0, 0.75),
            -0.05em -0.025em 0 rgba(0, 255, 0, 0.75),
            0.025em 0.05em 0 rgba(0, 0, 255, 0.75);
    }
    14% {
        text-shadow: 
            0.05em 0 0 rgba(255, 0, 0, 0.75),
            -0.05em -0.025em 0 rgba(0, 255, 0, 0.75),
            0.025em 0.05em 0 rgba(0, 0, 255, 0.75);
    }
    15% {
        text-shadow: 
            -0.05em -0.025em 0 rgba(255, 0, 0, 0.75),
            0.025em 0.025em 0 rgba(0, 255, 0, 0.75),
            -0.05em -0.05em 0 rgba(0, 0, 255, 0.75);
    }
    49% {
        text-shadow: 
            -0.05em -0.025em 0 rgba(255, 0, 0, 0.75),
            0.025em 0.025em 0 rgba(0, 255, 0, 0.75),
            -0.05em -0.05em 0 rgba(0, 0, 255, 0.75);
    }
    50% {
        text-shadow: 
            0.025em 0.05em 0 rgba(255, 0, 0, 0.75),
            0.05em 0 0 rgba(0, 255, 0, 0.75),
            0 -0.05em 0 rgba(0, 0, 255, 0.75);
    }
    99% {
        text-shadow: 
            0.025em 0.05em 0 rgba(255, 0, 0, 0.75),
            0.05em 0 0 rgba(0, 255, 0, 0.75),
            0 -0.05em 0 rgba(0, 0, 255, 0.75);
    }
}

.text-9xl {
    animation: glitch 2s infinite;
}

/* Search Bar Focus Effect */
.search-bar:focus-within {
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.1);
    transform: scale(1.02);
}

/* Button Hover Effects */
.btn-404 {
    position: relative;
    overflow: hidden;
}

.btn-404::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-404:hover::before {
    left: 100%;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .text-9xl {
        font-size: 6rem;
    }
    
    .text-\[12rem\] {
        font-size: 8rem;
    }
    
    .binary-column {
        font-size: 12px;
    }
}

@media (max-width: 480px) {
    .text-9xl {
        font-size: 4rem;
    }
    
    .text-\[12rem\] {
        font-size: 6rem;
    }
    
    .binary-column {
        font-size: 10px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add some interactive effects to the 404 page
    
    // Glitch effect on hover for the 404 number
    const errorNumber = document.querySelector('.text-9xl');
    if (errorNumber) {
        errorNumber.addEventListener('mouseenter', function() {
            this.style.animation = 'glitch 0.3s infinite';
        });
        
        errorNumber.addEventListener('mouseleave', function() {
            this.style.animation = 'glitch 2s infinite';
        });
    }
    
    // Random binary code generation
    function generateBinary() {
        return Math.random() > 0.5 ? '1' : '0';
    }
    
    // Update binary columns periodically
    const binaryColumns = document.querySelectorAll('.binary-column');
    setInterval(() => {
        binaryColumns.forEach(column => {
            let binary = '';
            for (let i = 0; i < 8; i++) {
                binary += generateBinary();
            }
            column.textContent = binary;
        });
    }, 2000);
    
    // Add keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            const searchInput = document.querySelector('input[name="q"]');
            if (searchInput && document.activeElement !== searchInput) {
                e.preventDefault();
                searchInput.focus();
            }
        }
        
        if (e.key === 'Escape') {
            window.location.href = '<?php echo SITE_URL; ?>';
        }
    });
    
    // Easter egg: Konami code for fun
    const konamiCode = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'];
    let konamiIndex = 0;
    
    document.addEventListener('keydown', function(e) {
        if (e.key === konamiCode[konamiIndex]) {
            konamiIndex++;
            if (konamiIndex === konamiCode.length) {
                activateEasterEgg();
                konamiIndex = 0;
            }
        } else {
            konamiIndex = 0;
        }
    });
    
    function activateEasterEgg() {
        // Create a fun animation
        const body = document.body;
        body.style.animation = 'rainbow 2s linear';
        
        setTimeout(() => {
            body.style.animation = '';
        }, 2000);
        
        // Show a fun message
        const message = document.createElement('div');
        message.innerHTML = '🎉 You found the secret! Now back to finding great IT talent! 🎉';
        message.style.cssText = `
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: linear-gradient(45deg, #ff0080, #ff8c00, #40e0d0);
            color: white;
            padding: 20px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            z-index: 10000;
            animation: bounce 0.5s ease;
        `;
        
        document.body.appendChild(message);
        
        setTimeout(() => {
            message.remove();
        }, 3000);
    }
    
    // Add rainbow animation for easter egg
    const style = document.createElement('style');
    style.textContent = `
        @keyframes rainbow {
            0% { filter: hue-rotate(0deg); }
            100% { filter: hue-rotate(360deg); }
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translate(-50%, -50%) translateY(0); }
            40% { transform: translate(-50%, -50%) translateY(-30px); }
            60% { transform: translate(-50%, -50%) translateY(-15px); }
        }
    `;
    document.head.appendChild(style);
    
    // Track 404 errors for analytics
    if (typeof gtag !== 'undefined') {
        gtag('event', '404_page_view', {
            'page_path': window.location.pathname,
            'page_title': '404 - Page Not Found'
        });
    }
    
    // Log the error for debugging
    console.log('404 Error: Page not found -', window.location.pathname);
    
    // Suggest similar pages based on URL
    suggestSimilarPages();
});

function suggestSimilarPages() {
    const path = window.location.pathname.toLowerCase();
    const suggestions = [];
    
    // Check for common typos and suggest corrections
    const pageMap = {
        'job': '/jobs.php',
        'career': '/jobs.php',
        'service': '/services.php',
        'aboutus': '/about.php',
        'contactus': '/contact.php',
        'testimonial': '/testimonials.php',
        'industry': '/industries.php',
        'apply': '/apply.php',
        'admin': '/admin/login.php'
    };
    
    for (const [key, value] of Object.entries(pageMap)) {
        if (path.includes(key)) {
            suggestions.push(value);
        }
    }
    
    // If we have suggestions, show them after a delay
    if (suggestions.length > 0) {
        setTimeout(() => {
            const suggestionBox = document.createElement('div');
            suggestionBox.innerHTML = `
                <div class="bg-yellow-500/20 border border-yellow-500/50 rounded-lg p-4 mb-4 text-yellow-300">
                    <i class="fas fa-lightbulb mr-2"></i>
                    <strong>Did you mean:</strong> 
                    ${suggestions.map(s => `<a href="${s}" class="underline hover:text-yellow-200">${s}</a>`).join(' or ')}
                </div>
            `;
            
            const container = document.querySelector('.container');
            if (container) {
                container.insertBefore(suggestionBox, container.firstChild);
            }
        }, 3000);
    }
}
</script>

<!-- Rainbow animation style -->
<style id="rainbow-style">
@keyframes rainbow {
    0% { filter: hue-rotate(0deg); }
    100% { filter: hue-rotate(360deg); }
}
</style>
