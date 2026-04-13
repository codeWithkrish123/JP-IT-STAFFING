<?php
// JP IT Staffing - Footer Component
require_once __DIR__ . '/../config.php';
?>
    </main>

    <!-- Footer -->
    <footer class="bg-navy-dark border-t border-electric-blue/20 mt-20 relative">
        <!-- Animated Gradient Border -->
        <div class="h-1 bg-gradient-to-r from-electric-blue via-sky-accent to-purple-500 animate-gradient"></div>
        
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-electric-blue to-sky-accent rounded-lg flex items-center justify-center">
                            <i class="fas fa-briefcase text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-bold text-white">JP IT Staffing</span>
                    </div>
                    <p class="text-gray-400 leading-relaxed">
                        Your trusted IT staffing partner in the USA. Connecting top tech talent with leading companies across America.
                    </p>
                    <div class="flex space-x-4">
                        <a href="https://www.linkedin.com/company/jp-it-staffing" target="_blank" class="text-gray-400 hover:text-sky-accent transition-colors transform hover:scale-110">
                            <i class="fab fa-linkedin text-xl"></i>
                        </a>
                        <a href="https://twitter.com/jpitstaffing" target="_blank" class="text-gray-400 hover:text-sky-accent transition-colors transform hover:scale-110">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="https://www.facebook.com/jpitstaffing" target="_blank" class="text-gray-400 hover:text-sky-accent transition-colors transform hover:scale-110">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="https://www.instagram.com/jpitstaffing" target="_blank" class="text-gray-400 hover:text-sky-accent transition-colors transform hover:scale-110">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white">Quick Links</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="<?php echo SITE_URL; ?>" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/about.php" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                About Us
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/services.php" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Services
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/jobs.php" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Careers
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/testimonials.php" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Testimonials
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/contact.php" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Contact
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white">Services</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="<?php echo SITE_URL; ?>/services.php#contract-staffing" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                IT Contract Staffing
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/services.php#permanent-placement" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Permanent Placement
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/services.php#executive-search" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Executive Search
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/services.php#project-based" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Project-Based Hiring
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/services.php#remote-talent" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Remote Talent Solutions
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/services.php#staff-augmentation" class="text-gray-400 hover:text-sky-accent transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Staff Augmentation
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white">Get in Touch</h3>
                    <div class="space-y-3">
                        <div class="flex items-start space-x-3 group">
                            <div class="w-8 h-8 bg-electric-blue/20 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-electric-blue/30 transition-colors">
                                <i class="fas fa-map-marker-alt text-sky-accent text-sm"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Office Address</p>
                                <p class="text-white"><?php echo SITE_ADDRESS; ?></p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-3 group">
                            <div class="w-8 h-8 bg-electric-blue/20 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-electric-blue/30 transition-colors">
                                <i class="fas fa-phone text-sky-accent text-sm"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Phone</p>
                                <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" class="text-white hover:text-sky-accent transition-colors">
                                    <?php echo SITE_PHONE; ?>
                                </a>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-3 group">
                            <div class="w-8 h-8 bg-electric-blue/20 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-electric-blue/30 transition-colors">
                                <i class="fas fa-envelope text-sky-accent text-sm"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Email</p>
                                <a href="mailto:<?php echo SITE_EMAIL; ?>" class="text-white hover:text-sky-accent transition-colors">
                                    <?php echo SITE_EMAIL; ?>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Newsletter Signup -->
                    <div class="mt-6">
                        <p class="text-gray-400 text-sm mb-3">Subscribe to our newsletter</p>
                        <form id="newsletter-form" class="flex">
                            <input type="email" id="newsletter-email" placeholder="Your email" required
                                   class="flex-1 px-3 py-2 bg-navy-dark border border-gray-700 rounded-l-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors">
                            <button type="submit" class="bg-electric-blue hover:bg-blue-700 text-white px-4 py-2 rounded-r-lg transition-colors">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                        <div id="newsletter-message" class="mt-2 text-sm hidden"></div>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <div class="text-gray-400 text-sm">
                        &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.
                    </div>
                    
                    <div class="flex flex-wrap items-center space-x-6 text-sm">
                        <a href="#" class="text-gray-400 hover:text-sky-accent transition-colors">Privacy Policy</a>
                        <a href="#" class="text-gray-400 hover:text-sky-accent transition-colors">Terms of Service</a>
                        <a href="#" class="text-gray-400 hover:text-sky-accent transition-colors">Cookie Policy</a>
                        <a href="#" class="text-gray-400 hover:text-sky-accent transition-colors">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="back-to-top" class="fixed bottom-8 right-8 bg-electric-blue hover:bg-blue-700 text-white w-12 h-12 rounded-full shadow-lg transition-all duration-300 transform hover:scale-110 opacity-0 invisible z-30">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Cookie Consent Banner -->
    <div id="cookie-banner" class="fixed bottom-0 left-0 right-0 bg-navy-dark border-t border-gray-700 p-4 z-50 hidden">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0">
                <div class="flex-1">
                    <p class="text-gray-300 text-sm">
                        <i class="fas fa-cookie-bite text-sky-accent mr-2"></i>
                        We use cookies to enhance your experience. By continuing to visit this site you agree to our use of cookies.
                    </p>
                </div>
                <div class="flex space-x-4">
                    <button id="cookie-accept" class="bg-electric-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors text-sm">
                        Accept All
                    </button>
                    <button id="cookie-decline" class="border border-gray-600 hover:border-gray-500 text-gray-400 hover:text-white px-6 py-2 rounded-lg transition-colors text-sm">
                        Essential Only
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    
    <!-- Main JavaScript -->
    <script src="<?php echo SITE_URL; ?>/assets/js/script.js"></script>

    <!-- Initialize AOS -->
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'ease-out-cubic'
        });
    </script>

    <!-- Schema.org Structured Data for Footer -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "JP IT Staffing",
        "url": "<?php echo SITE_URL; ?>",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "<?php echo SITE_URL; ?>/jobs.php?q={search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>
</body>
</html>
