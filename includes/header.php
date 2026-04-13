<?php
// JP IT Staffing - Header Component
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'JP IT Staffing'; ?> - Your Trusted IT Staffing Partner</title>
    <meta name="description" content="<?php echo $meta_description ?? 'JP IT Staffing connects top tech talent with leading companies across America. Specializing in IT contract staffing, permanent placement, and executive search.'; ?>">
    <meta name="keywords" content="<?php echo $meta_keywords ?? 'IT staffing, tech recruitment, contract staffing, permanent placement, IT jobs, tech talent, software development, cloud computing, DevOps, cybersecurity'; ?>">
    <meta name="author" content="JP IT Staffing">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo $page_title ?? 'JP IT Staffing'; ?>">
    <meta property="og:description" content="<?php echo $meta_description ?? 'Your Trusted IT Staffing Partner in the USA'; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:image" content="<?php echo SITE_URL; ?>/assets/images/logo-og.jpg">
    <meta property="og:site_name" content="JP IT Staffing">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $page_title ?? 'JP IT Staffing'; ?>">
    <meta name="twitter:description" content="<?php echo $meta_description ?? 'Your Trusted IT Staffing Partner in the USA'; ?>">
    <meta name="twitter:image" content="<?php echo SITE_URL; ?>/assets/images/logo-twitter.jpg">
    
    <!-- Favicon (removed - file doesn't exist) -->
    <!-- <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>/assets/images/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo SITE_URL; ?>/assets/images/apple-touch-icon.png"> -->
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- AOS Animation Library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/custom.css">
    
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'navy-dark': '#0A0F1E',
                        'navy-mid': '#0D1526',
                        'electric-blue': '#2563EB',
                        'sky-accent': '#06B6D4',
                        'violet-accent': '#7C3AED',
                        'glass-white': 'rgba(255, 255, 255, 0.95)',
                        'glass-dark': 'rgba(10, 15, 30, 0.95)'
                    },
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif']
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out infinite 2s',
                        'float-delayed-2': 'float 6s ease-in-out infinite 4s',
                        'pulse-slow': 'pulse 3s ease-in-out infinite',
                        'gradient': 'gradient 8s ease infinite',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                        'scale-in': 'scaleIn 0.3s ease-out',
                        'fade-in': 'fadeIn 0.5s ease-out'
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' }
                        },
                        gradient: {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' }
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' }
                        },
                        slideDown: {
                            '0%': { transform: 'translateY(-20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' }
                        },
                        scaleIn: {
                            '0%': { transform: 'scale(0.9)', opacity: '0' },
                            '100%': { transform: 'scale(1)', opacity: '1' }
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        }
                    },
                    backdropBlur: {
                        'xs': '2px',
                    }
                }
            }
        }
    </script>
    
    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "JP IT Staffing",
        "url": "<?php echo SITE_URL; ?>",
        "logo": "<?php echo SITE_URL; ?>/assets/images/logo.png",
        "description": "Your Trusted IT Staffing Partner in the USA - Connecting top tech talent with leading companies across America",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?php echo SITE_ADDRESS; ?>"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "<?php echo SITE_PHONE; ?>",
            "contactType": "Customer Service",
            "email": "<?php echo SITE_EMAIL; ?>"
        },
        "sameAs": [
            "https://www.linkedin.com/company/jp-it-staffing",
            "https://twitter.com/jpitstaffing",
            "https://www.facebook.com/jpitstaffing"
        ]
    }
    </script>
</head>
<body class="font-inter bg-navy-dark text-white overflow-x-hidden">
    <!-- Navigation Header -->
    <header id="navbar" class="fixed top-0 left-0 right-0 z-40 transition-all duration-300">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-electric-blue to-sky-accent rounded-lg flex items-center justify-center">
                        <i class="fas fa-briefcase text-white text-lg"></i>
                    </div>
                    <a href="<?php echo SITE_URL; ?>" class="text-xl font-bold text-white hover:text-sky-accent transition-colors">
                        JP IT Staffing
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-6">
                    <a href="<?php echo SITE_URL; ?>" class="nav-link <?php echo $current_page === 'index' ? 'text-sky-accent' : 'text-white hover:text-sky-accent'; ?> transition-colors">
                        Home
                    </a>
                    <a href="<?php echo SITE_URL; ?>/about.php" class="nav-link <?php echo $current_page === 'about' ? 'text-sky-accent' : 'text-white hover:text-sky-accent'; ?> transition-colors">
                        About
                    </a>
                    <a href="<?php echo SITE_URL; ?>/services.php" class="nav-link <?php echo $current_page === 'services' ? 'text-sky-accent' : 'text-white hover:text-sky-accent'; ?> transition-colors">
                        Services
                    </a>
                    <a href="<?php echo SITE_URL; ?>/jobs.php" class="nav-link <?php echo $current_page === 'jobs' ? 'text-sky-accent' : 'text-white hover:text-sky-accent'; ?> transition-colors">
                        Jobs
                    </a>
                    <a href="<?php echo SITE_URL; ?>/industries.php" class="nav-link <?php echo $current_page === 'industries' ? 'text-sky-accent' : 'text-white hover:text-sky-accent'; ?> transition-colors">
                        Industries
                    </a>
                    <a href="<?php echo SITE_URL; ?>/testimonials.php" class="nav-link <?php echo $current_page === 'testimonials' ? 'text-sky-accent' : 'text-white hover:text-sky-accent'; ?> transition-colors">
                        Testimonials
                    </a>
                    <a href="<?php echo SITE_URL; ?>/contact.php" class="nav-link <?php echo $current_page === 'contact' ? 'text-sky-accent' : 'text-white hover:text-sky-accent'; ?> transition-colors">
                        Contact
                    </a>
                </div>

                <!-- CTA Button & Mobile Menu Toggle -->
                <div class="flex items-center space-x-4">
                    <a href="<?php echo SITE_URL; ?>/contact.php" class="hidden md:block bg-electric-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:shadow-electric-blue/50">
                        Post a Job
                    </a>
                    
                    <!-- Mobile Menu Toggle -->
                    <button id="mobile-menu-toggle" class="mobile-menu-btn lg:hidden text-white hover:text-sky-accent transition-colors p-2 rounded-lg hover:bg-white/10" style="cursor: pointer; background: none; border: none;" onclick="var menu = document.getElementById('mobile-menu'); var icon = this.querySelector('i'); if (menu.style.display === 'block') { menu.style.display = 'none'; icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); document.body.style.overflow = ''; } else { menu.style.display = 'block'; icon.classList.remove('fa-bars'); icon.classList.add('fa-times'); document.body.style.overflow = 'hidden'; }">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="hidden absolute top-full left-0 right-0 bg-navy-dark/98 backdrop-blur-xl border-t border-sky-accent/20 shadow-2xl z-50 lg:hidden" style="display: none;">
                <div class="px-4 py-6 space-y-2 max-h-[calc(100vh-80px)] overflow-y-auto">
                    <button onclick="var menu = document.getElementById('mobile-menu'); var btn = document.getElementById('mobile-menu-toggle'); var icon = btn.querySelector('i'); menu.style.display = 'none'; icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); document.body.style.overflow = '';" style="position: absolute; top: 16px; right: 16px; color: white; font-size: 24px; background: none; border: none; cursor: pointer;">
                        <i class="fas fa-times"></i>
                    </button>
                    <a href="<?php echo SITE_URL; ?>" class="mobile-nav-link <?php echo $current_page === 'index' ? 'text-sky-accent bg-electric-blue/10' : 'text-white hover:text-sky-accent hover:bg-electric-blue/10'; ?> transition-all duration-300 py-3 px-4 rounded-lg flex items-center" onclick="var menu = document.getElementById('mobile-menu'); var btn = document.getElementById('mobile-menu-toggle'); var icon = btn.querySelector('i'); menu.style.display = 'none'; icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); document.body.style.overflow = '';">
                        <i class="fas fa-home mr-3 w-5"></i>
                        Home
                    </a>
                    <a href="<?php echo SITE_URL; ?>/about.php" class="mobile-nav-link <?php echo $current_page === 'about' ? 'text-sky-accent bg-electric-blue/10' : 'text-white hover:text-sky-accent hover:bg-electric-blue/10'; ?> transition-all duration-300 py-3 px-4 rounded-lg flex items-center" onclick="var menu = document.getElementById('mobile-menu'); var btn = document.getElementById('mobile-menu-toggle'); var icon = btn.querySelector('i'); menu.style.display = 'none'; icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); document.body.style.overflow = '';">
                        <i class="fas fa-info-circle mr-3 w-5"></i>
                        About
                    </a>
                    <a href="<?php echo SITE_URL; ?>/services.php" class="mobile-nav-link <?php echo $current_page === 'services' ? 'text-sky-accent bg-electric-blue/10' : 'text-white hover:text-sky-accent hover:bg-electric-blue/10'; ?> transition-all duration-300 py-3 px-4 rounded-lg flex items-center" onclick="var menu = document.getElementById('mobile-menu'); var btn = document.getElementById('mobile-menu-toggle'); var icon = btn.querySelector('i'); menu.style.display = 'none'; icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); document.body.style.overflow = '';">
                        <i class="fas fa-cogs mr-3 w-5"></i>
                        Services
                    </a>
                    <a href="<?php echo SITE_URL; ?>/jobs.php" class="mobile-nav-link <?php echo $current_page === 'jobs' ? 'text-sky-accent bg-electric-blue/10' : 'text-white hover:text-sky-accent hover:bg-electric-blue/10'; ?> transition-all duration-300 py-3 px-4 rounded-lg flex items-center" onclick="var menu = document.getElementById('mobile-menu'); var btn = document.getElementById('mobile-menu-toggle'); var icon = btn.querySelector('i'); menu.style.display = 'none'; icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); document.body.style.overflow = '';">
                        <i class="fas fa-briefcase mr-3 w-5"></i>
                        Jobs
                    </a>
                    <a href="<?php echo SITE_URL; ?>/industries.php" class="mobile-nav-link <?php echo $current_page === 'industries' ? 'text-sky-accent bg-electric-blue/10' : 'text-white hover:text-sky-accent hover:bg-electric-blue/10'; ?> transition-all duration-300 py-3 px-4 rounded-lg flex items-center" onclick="var menu = document.getElementById('mobile-menu'); var btn = document.getElementById('mobile-menu-toggle'); var icon = btn.querySelector('i'); menu.style.display = 'none'; icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); document.body.style.overflow = '';">
                        <i class="fas fa-industry mr-3 w-5"></i>
                        Industries
                    </a>
                    <a href="<?php echo SITE_URL; ?>/testimonials.php" class="mobile-nav-link <?php echo $current_page === 'testimonials' ? 'text-sky-accent bg-electric-blue/10' : 'text-white hover:text-sky-accent hover:bg-electric-blue/10'; ?> transition-all duration-300 py-3 px-4 rounded-lg flex items-center" onclick="var menu = document.getElementById('mobile-menu'); var btn = document.getElementById('mobile-menu-toggle'); var icon = btn.querySelector('i'); menu.style.display = 'none'; icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); document.body.style.overflow = '';">
                        <i class="fas fa-quote-left mr-3 w-5"></i>
                        Testimonials
                    </a>
                    <a href="<?php echo SITE_URL; ?>/contact.php" class="mobile-nav-link <?php echo $current_page === 'contact' ? 'text-sky-accent bg-electric-blue/10' : 'text-white hover:text-sky-accent hover:bg-electric-blue/10'; ?> transition-all duration-300 py-3 px-4 rounded-lg flex items-center" onclick="var menu = document.getElementById('mobile-menu'); var btn = document.getElementById('mobile-menu-toggle'); var icon = btn.querySelector('i'); menu.style.display = 'none'; icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); document.body.style.overflow = '';">
                        <i class="fas fa-envelope mr-3 w-5"></i>
                        Contact
                    </a>
                    <div class="pt-4 border-t border-electric-blue/20 mt-4">
                        <a href="<?php echo SITE_URL; ?>/contact.php" class="btn-gradient-glow w-full text-center px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105" onclick="var menu = document.getElementById('mobile-menu'); var btn = document.getElementById('mobile-menu-toggle'); var icon = btn.querySelector('i'); menu.style.display = 'none'; icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); document.body.style.overflow = '';">
                            <i class="fas fa-plus mr-2"></i>
                            Post a Job
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="pt-16">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="fixed top-20 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg animate-slide-down" id="success-message">
                <i class="fas fa-check-circle mr-2"></i>
                <?php 
                echo htmlspecialchars($_SESSION['success_message']);
                unset($_SESSION['success_message']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="fixed top-20 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg animate-slide-down" id="error-message">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php 
                echo htmlspecialchars($_SESSION['error_message']);
                unset($_SESSION['error_message']);
                ?>
            </div>
        <?php endif; ?>
    </main>

    <!-- Mobile Menu Toggle Script -->
    <script>
    function toggleMobileMenu() {
        console.log('toggleMobileMenu called');
        var mobileMenu = document.getElementById('mobile-menu');
        var mobileMenuBtnIcon = document.getElementById('mobile-menu-toggle').querySelector('i');
        console.log('Mobile menu element:', mobileMenu);
        console.log('Current display style:', mobileMenu ? mobileMenu.style.display : 'not found');
        if (mobileMenu.style.display === 'block') {
            console.log('Closing menu');
            mobileMenu.style.display = 'none';
            mobileMenuBtnIcon.classList.remove('fa-times');
            mobileMenuBtnIcon.classList.add('fa-bars');
            document.body.style.overflow = '';
        } else {
            console.log('Opening menu');
            mobileMenu.style.display = 'block';
            mobileMenuBtnIcon.classList.remove('fa-bars');
            mobileMenuBtnIcon.classList.add('fa-times');
            document.body.style.overflow = 'hidden';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        var mobileMenu = document.getElementById('mobile-menu');
        var mobileMenuBtnIcon = mobileMenuToggle ? mobileMenuToggle.querySelector('i') : null;

        if (mobileMenuToggle && mobileMenu) {
            mobileMenuToggle.addEventListener('click', function(e) {
                e.preventDefault();
                if (mobileMenu.style.display === 'block') {
                    mobileMenu.style.display = 'none';
                    if (mobileMenuBtnIcon) {
                        mobileMenuBtnIcon.classList.remove('fa-times');
                        mobileMenuBtnIcon.classList.add('fa-bars');
                    }
                    document.body.style.overflow = '';
                } else {
                    mobileMenu.style.display = 'block';
                    if (mobileMenuBtnIcon) {
                        mobileMenuBtnIcon.classList.remove('fa-bars');
                        mobileMenuBtnIcon.classList.add('fa-times');
                    }
                    document.body.style.overflow = 'hidden';
                }
            });

            var mobileLinks = mobileMenu.querySelectorAll('a');
            mobileLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    mobileMenu.style.display = 'none';
                    if (mobileMenuBtnIcon) {
                        mobileMenuBtnIcon.classList.remove('fa-times');
                        mobileMenuBtnIcon.classList.add('fa-bars');
                    }
                    document.body.style.overflow = '';
                });
            });
        }

        var navbar = document.getElementById('navbar');
        if (navbar) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('backdrop-blur-md', 'bg-navy-dark/90', 'shadow-lg', 'shadow-electric-blue/10');
                } else {
                    navbar.classList.remove('backdrop-blur-md', 'bg-navy-dark/90', 'shadow-lg', 'shadow-electric-blue/10');
                }
            });
        }
    });
    </script>

    <!-- Background Decorative Elements -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-20 left-10 w-64 h-64 bg-electric-blue/10 rounded-full blur-3xl animate-float"></div>
        <div class="absolute top-40 right-20 w-96 h-96 bg-sky-accent/10 rounded-full blur-3xl animate-float-delayed"></div>
        <div class="absolute bottom-20 left-1/4 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl animate-float-delayed-2"></div>
    </div>
