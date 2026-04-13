<?php
// JP IT Staffing - Contact Page
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/mailer.php';
require_once __DIR__ . '/includes/header.php';

$page_title = 'Contact Us';
$meta_description = 'Contact JP IT Staffing for all your IT staffing needs. Reach out to our team for contract staffing, permanent placement, and executive search services.';
$meta_keywords = 'contact JP IT Staffing, IT staffing contact, staffing agency contact, get in touch, IT recruitment contact';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $company = sanitize_input($_POST['company'] ?? '');
    $service = sanitize_input($_POST['service'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    $form_error = '';
    $form_success = '';
    
    // Validate CSRF token
    if (!verify_csrf_token($csrf_token)) {
        $form_error = 'Invalid form submission. Please try again.';
    } elseif (empty($name) || empty($email) || empty($message)) {
        $form_error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_error = 'Please enter a valid email address.';
    } else {
        // Save to database
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("
                INSERT INTO contacts (name, email, phone, company, service, message, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$name, $email, $phone, $company, $service, $message]);
            
            // Send email notification
            $email_sent = sendContactNotification($name, $email, $phone, $company, $service, $message);
            
            if ($email_sent) {
                $form_success = 'Thank you for contacting us! We will get back to you within 24 hours.';
                // Clear form
                $name = $email = $phone = $company = $service = $message = '';
            } else {
                $form_error = 'Your message was saved but we couldn\'t send the email notification. We will contact you soon.';
            }
        } catch (Exception $e) {
            error_log("Contact form error: " . $e->getMessage());
            $form_error = 'An error occurred. Please try again later.';
        }
    }
}

// Get service from URL parameter
$selected_service = sanitize_input($_GET['service'] ?? '');
?>

<!-- Hero Section -->
<section id="contact-hero" class="relative min-h-[60vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-navy-dark via-electric-blue/20 to-sky-accent/20 z-0"></div>
    <div class="absolute inset-0 bg-[url('<?php echo SITE_URL; ?>/assets/images/contact-hero-bg.jpg')] bg-cover bg-center opacity-10 z-0"></div>
    
    <!-- Animated Contact Icons -->
    <div class="absolute inset-0 z-0">
        <div class="floating-contact-icons">
            <i class="fas fa-envelope absolute top-20 left-10 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-phone absolute top-40 right-20 text-sky-accent/20 text-5xl animate-float-delayed"></i>
            <i class="fas fa-map-marker-alt absolute bottom-30 left-1/4 text-purple-500/20 text-7xl animate-float-delayed-2"></i>
            <i class="fas fa-clock absolute bottom-20 right-1/3 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-comments absolute top-1/2 left-10 text-sky-accent/20 text-5xl animate-float-delayed"></i>
        </div>
    </div>
    
    <div class="relative z-10 container mx-auto px-4 text-center">
        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                Get in <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Touch</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Ready to find the perfect IT talent for your team? Let's start the conversation
            </p>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section id="contact-info" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <!-- Phone -->
            <div class="contact-info-card text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6 hover:scale-110 transition-transform">
                    <i class="fas fa-phone text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Phone</h3>
                <p class="text-gray-300 mb-4">Call us for immediate assistance</p>
                <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" 
                   class="text-sky-accent hover:text-electric-blue text-lg font-medium transition-colors">
                    <?php echo SITE_PHONE; ?>
                </a>
            </div>
            
            <!-- Email -->
            <div class="contact-info-card text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6 hover:scale-110 transition-transform">
                    <i class="fas fa-envelope text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Email</h3>
                <p class="text-gray-300 mb-4">Send us a message anytime</p>
                <a href="mailto:<?php echo SITE_EMAIL; ?>" 
                   class="text-sky-accent hover:text-electric-blue text-lg font-medium transition-colors">
                    <?php echo SITE_EMAIL; ?>
                </a>
            </div>
            
            <!-- Office -->
            <div class="contact-info-card text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6 hover:scale-110 transition-transform">
                    <i class="fas fa-map-marker-alt text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Office</h3>
                <p class="text-gray-300 mb-4">Visit our headquarters</p>
                <p class="text-sky-accent text-lg font-medium">
                    <?php echo SITE_ADDRESS; ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form and Map -->
<section id="contact-form-section" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-6xl mx-auto">
            <!-- Contact Form -->
            <div data-aos="fade-right">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-8">
                    Send Us a <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Message</span>
                </h2>
                
                <?php if (!empty($form_error)): ?>
                    <div class="bg-red-500/10 border border-red-500/30 rounded-lg p-4 mb-6 text-red-400">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?php echo htmlspecialchars($form_error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($form_success)): ?>
                    <div class="bg-green-500/10 border border-green-500/30 rounded-lg p-4 mb-6 text-green-400">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?php echo htmlspecialchars($form_success); ?>
                    </div>
                <?php endif; ?>
                
                <form id="contact-form" method="POST" class="space-y-6">
                    <?php echo csrf_input(); ?>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-gray-300 text-sm font-medium mb-2">
                                Full Name <span class="text-red-400">*</span>
                            </label>
                            <input type="text" id="name" name="name" required
                                   value="<?php echo htmlspecialchars($name ?? ''); ?>"
                                   class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                   placeholder="John Doe">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-gray-300 text-sm font-medium mb-2">
                                Email Address <span class="text-red-400">*</span>
                            </label>
                            <input type="email" id="email" name="email" required
                                   value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                   class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                   placeholder="john@example.com">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-gray-300 text-sm font-medium mb-2">
                                Phone Number
                            </label>
                            <input type="tel" id="phone" name="phone"
                                   value="<?php echo htmlspecialchars($phone ?? ''); ?>"
                                   class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                   placeholder="(555) 123-4567">
                        </div>
                        
                        <div>
                            <label for="company" class="block text-gray-300 text-sm font-medium mb-2">
                                Company Name
                            </label>
                            <input type="text" id="company" name="company"
                                   value="<?php echo htmlspecialchars($company ?? ''); ?>"
                                   class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                   placeholder="Acme Corporation">
                        </div>
                    </div>
                    
                    <div>
                        <label for="service" class="block text-gray-300 text-sm font-medium mb-2">
                            Service Interested In
                        </label>
                        <select id="service" name="service"
                                class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                            <option value="">Select a service</option>
                            <option value="contract" <?php echo ($selected_service === 'contract' || $service === 'contract') ? 'selected' : ''; ?>>IT Contract Staffing</option>
                            <option value="permanent" <?php echo ($selected_service === 'permanent' || $service === 'permanent') ? 'selected' : ''; ?>>Permanent Placement</option>
                            <option value="executive" <?php echo ($selected_service === 'executive' || $service === 'executive') ? 'selected' : ''; ?>>Executive Search</option>
                            <option value="project" <?php echo ($selected_service === 'project' || $service === 'project') ? 'selected' : ''; ?>>Project-Based Hiring</option>
                            <option value="remote" <?php echo ($selected_service === 'remote' || $service === 'remote') ? 'selected' : ''; ?>>Remote Talent Solutions</option>
                            <option value="augmentation" <?php echo ($selected_service === 'augmentation' || $service === 'augmentation') ? 'selected' : ''; ?>>Staff Augmentation</option>
                            <option value="other" <?php echo ($selected_service === 'other' || $service === 'other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="message" class="block text-gray-300 text-sm font-medium mb-2">
                            Message <span class="text-red-400">*</span>
                        </label>
                        <textarea id="message" name="message" rows="6" required
                                  class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors resize-none"
                                  placeholder="Tell us about your staffing needs..."><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-400">
                            <i class="fas fa-lock mr-2"></i>
                            Your information is secure and will never be shared
                        </div>
                        <button type="submit" 
                                class="bg-electric-blue hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-all duration-300 transform hover:scale-105 hover:shadow-xl hover:shadow-electric-blue/50 flex items-center">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Map and Office Info -->
            <div data-aos="fade-left">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-8">
                    Visit Our <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Office</span>
                </h2>
                
                <!-- Interactive Map -->
                <div class="bg-navy-dark/50 border border-gray-700 rounded-xl overflow-hidden mb-8">
                    <div class="aspect-w-16 aspect-h-12 bg-gradient-to-br from-blue-900/20 to-purple-900/20 flex items-center justify-center h-80">
                        <div class="text-center">
                            <i class="fas fa-map-marked-alt text-sky-accent text-6xl mb-4"></i>
                            <p class="text-gray-400">Interactive Map</p>
                            <p class="text-gray-500 text-sm mt-2">123 Tech Boulevard, Suite 100<br>Silicon Valley, CA 94025</p>
                        </div>
                    </div>
                </div>
                
                <!-- Office Hours -->
                <div class="bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 mb-6">
                    <h3 class="text-xl font-semibold text-white mb-4 flex items-center">
                        <i class="fas fa-clock text-sky-accent mr-3"></i>
                        Office Hours
                    </h3>
                    <div class="space-y-3 text-gray-300">
                        <div class="flex justify-between">
                            <span>Monday - Friday</span>
                            <span class="text-sky-accent font-medium">8:00 AM - 6:00 PM PST</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Saturday</span>
                            <span class="text-sky-accent font-medium">9:00 AM - 2:00 PM PST</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Sunday</span>
                            <span class="text-gray-500">Closed</span>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Contact -->
                <div class="grid grid-cols-2 gap-4">
                    <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" 
                       class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4 text-center hover:border-sky-accent/50 transition-colors group">
                        <i class="fas fa-phone text-sky-accent text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                        <p class="text-white font-medium">Call Us</p>
                        <p class="text-gray-400 text-sm">Immediate Support</p>
                    </a>
                    
                    <a href="mailto:<?php echo SITE_EMAIL; ?>" 
                       class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4 text-center hover:border-sky-accent/50 transition-colors group">
                        <i class="fas fa-envelope text-sky-accent text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                        <p class="text-white font-medium">Email Us</p>
                        <p class="text-gray-400 text-sm">24/7 Support</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section id="contact-team" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Meet Our <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Team</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Our experienced team is ready to help you find the perfect IT talent
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Team Member 1 -->
            <div class="team-member-card text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-24 h-24 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Sarah Mitchell</h3>
                <p class="text-sky-accent mb-3">Senior Account Manager</p>
                <p class="text-gray-400 text-sm mb-4">Specializing in Healthcare IT and FinTech staffing solutions</p>
                <div class="flex justify-center space-x-3">
                    <a href="mailto:sarah@jpitstaffing.com" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="tel:555-0123" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fas fa-phone"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
            
            <!-- Team Member 2 -->
            <div class="team-member-card text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-24 h-24 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Michael Chen</h3>
                <p class="text-sky-accent mb-3">Technical Recruiter</p>
                <p class="text-gray-400 text-sm mb-4">Expert in software development and cloud engineering talent</p>
                <div class="flex justify-center space-x-3">
                    <a href="mailto:michael@jpitstaffing.com" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="tel:555-0124" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fas fa-phone"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
            
            <!-- Team Member 3 -->
            <div class="team-member-card text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="w-24 h-24 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Emily Rodriguez</h3>
                <p class="text-sky-accent mb-3">Client Relations Manager</p>
                <p class="text-gray-400 text-sm mb-4">Dedicated to building lasting client partnerships</p>
                <div class="flex justify-center space-x-3">
                    <a href="mailto:emily@jpitstaffing.com" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="tel:555-0125" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fas fa-phone"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
            
            <!-- Team Member 4 -->
            <div class="team-member-card text-center" data-aos="fade-up" data-aos-delay="400">
                <div class="w-24 h-24 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">David Kim</h3>
                <p class="text-sky-accent mb-3">Executive Search Consultant</p>
                <p class="text-gray-400 text-sm mb-4">Specializing in C-level and senior technology leadership</p>
                <div class="flex justify-center space-x-3">
                    <a href="mailto:david@jpitstaffing.com" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="tel:555-0126" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fas fa-phone"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-sky-accent transition-colors">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="contact-faq" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Frequently Asked <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Questions</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Quick answers to common questions about our services
            </p>
        </div>
        
        <div class="max-w-3xl mx-auto space-y-4">
            <!-- FAQ Items -->
            <div class="faq-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <button class="faq-header w-full px-6 py-4 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleFAQ(this)">
                    <h3 class="text-lg font-semibold text-white">How quickly can you provide candidates?</h3>
                    <i class="fas fa-plus text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-300">
                        For contract positions, we typically provide qualified candidates within 24-48 hours. For permanent placements, the process usually takes 2-4 weeks depending on the complexity of the role and your specific requirements.
                    </p>
                </div>
            </div>
            
            <div class="faq-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <button class="faq-header w-full px-6 py-4 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleFAQ(this)">
                    <h3 class="text-lg font-semibold text-white">What industries do you specialize in?</h3>
                    <i class="fas fa-plus text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-300">
                        We work across all major industries including Healthcare IT, Financial Services, Retail & E-Commerce, Government & Defense, Manufacturing, Telecommunications, Education Technology, and Cybersecurity.
                    </p>
                </div>
            </div>
            
            <div class="faq-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <button class="faq-header w-full px-6 py-4 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleFAQ(this)">
                    <h3 class="text-lg font-semibold text-white">Do you offer remote staffing solutions?</h3>
                    <i class="fas fa-plus text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-300">
                        Yes, we specialize in remote staffing solutions and have a global network of experienced remote professionals. We help companies build distributed teams and provide support for remote onboarding and collaboration.
                    </p>
                </div>
            </div>
            
            <div class="faq-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="400">
                <button class="faq-header w-full px-6 py-4 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleFAQ(this)">
                    <h3 class="text-lg font-semibold text-white">What is your replacement guarantee?</h3>
                    <i class="fas fa-plus text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-300">
                        We offer a 90-day replacement guarantee for all permanent placements. If a candidate leaves or is terminated within 90 days, we will find a replacement at no additional cost.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="contact-cta" class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue via-sky-accent to-purple-600 opacity-10"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Ready to Get <span class="bg-gradient-to-r from-sky-accent to-purple-400 bg-clip-text text-transparent">Started</span>?
            </h2>
            <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto">
                Take the first step toward finding the perfect IT talent for your team
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="#contact-form" class="bg-white hover:bg-gray-100 text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Send Message
                </a>
                <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" class="border-2 border-white text-white hover:bg-white hover:text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-phone mr-2"></i>
                    Call Now
                </a>
            </div>
            
            <!-- Emergency Contact -->
            <div class="mt-12 p-6 bg-navy-dark/50 border border-gray-700 rounded-xl max-w-md mx-auto">
                <p class="text-gray-400 text-sm mb-2">
                    <i class="fas fa-exclamation-triangle text-yellow-400 mr-2"></i>
                    Emergency Staffing Needs?
                </p>
                <p class="text-white font-medium">
                    Call our 24/7 hotline: <a href="tel:555-0000" class="text-sky-accent hover:text-electric-blue transition-colors">(555) 000-0000</a>
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<style>
/* Floating Contact Icons Animation */
.floating-contact-icons i {
    animation: float 8s ease-in-out infinite;
}

.floating-contact-icons i:nth-child(2) {
    animation-delay: 1s;
}

.floating-contact-icons i:nth-child(3) {
    animation-delay: 2s;
}

.floating-contact-icons i:nth-child(4) {
    animation-delay: 3s;
}

.floating-contact-icons i:nth-child(5) {
    animation-delay: 4s;
}

/* Contact Info Card Hover Effects */
.contact-info-card {
    transition: transform 0.3s ease;
}

.contact-info-card:hover {
    transform: translateY(-5px);
}

/* Team Member Card Hover Effects */
.team-member-card {
    transition: transform 0.3s ease;
}

.team-member-card:hover {
    transform: translateY(-5px);
}

.team-member-card .w-24 {
    transition: transform 0.3s ease;
}

.team-member-card:hover .w-24 {
    transform: scale(1.1);
}

/* FAQ Styles */
.faq-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out, padding 0.3s ease-out;
}

.faq-content.show {
    max-height: 500px;
    transition: max-height 0.5s ease-in, padding 0.3s ease-in;
}

.faq-header.active i {
    transform: rotate(45deg);
}

/* Form Styles */
#contact-form input:focus,
#contact-form select:focus,
#contact-form textarea:focus {
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.1);
}

/* Button Loading State */
.btn-loading {
    position: relative;
    color: transparent !important;
}

.btn-loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    top: 50%;
    left: 50%;
    margin-left: -10px;
    margin-top: -10px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spinner 0.8s linear infinite;
}

@keyframes spinner {
    to { transform: rotate(360deg); }
}

/* Responsive Grid */
@media (max-width: 768px) {
    .lg\:grid-cols-2 {
        grid-template-columns: 1fr;
    }
    
    .lg\:grid-cols-4 {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .lg\:grid-cols-4 {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// FAQ Toggle
function toggleFAQ(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('i');
    const allFAQs = document.querySelectorAll('.faq-content');
    const allIcons = document.querySelectorAll('.faq-header i');
    
    // Close all other FAQs
    allFAQs.forEach(item => {
        if (item !== content && item.classList.contains('show')) {
            item.classList.remove('show');
            item.previousElementSibling.classList.remove('active');
        }
    });
    
    // Toggle current FAQ
    content.classList.toggle('show');
    button.classList.toggle('active');
}

// Form Validation and Submission
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contact-form');
    const submitButton = contactForm.querySelector('button[type="submit"]');
    
    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 0) {
            if (value.length <= 3) {
                value = `(${value}`;
            } else if (value.length <= 6) {
                value = `(${value.slice(0, 3)}) ${value.slice(3)}`;
            } else {
                value = `(${value.slice(0, 3)}) ${value.slice(3, 6)}-${value.slice(6, 10)}`;
            }
        }
        e.target.value = value;
    });
    
    // Form submission
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Basic validation
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const message = document.getElementById('message').value.trim();
        
        if (!name || !email || !message) {
            showNotification('Please fill in all required fields.', 'error');
            return;
        }
        
        if (!validateEmail(email)) {
            showNotification('Please enter a valid email address.', 'error');
            return;
        }
        
        // Show loading state
        submitButton.classList.add('btn-loading');
        submitButton.disabled = true;
        
        // Simulate form submission (in real implementation, this would be an AJAX call)
        setTimeout(() => {
            submitButton.classList.remove('btn-loading');
            submitButton.disabled = false;
            
            // Show success message
            showNotification('Thank you for contacting us! We will get back to you within 24 hours.', 'success');
            
            // Reset form
            contactForm.reset();
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }, 2000);
    });
    
    // Email validation
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Notification function
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-20 right-4 z-50 px-6 py-3 rounded-lg shadow-lg animate-slide-down ${
            type === 'success' ? 'bg-green-500' : 
            type === 'error' ? 'bg-red-500' : 
            'bg-blue-500'
        } text-white`;
        notification.innerHTML = `
            <i class="fas fa-${
                type === 'success' ? 'check-circle' : 
                type === 'error' ? 'exclamation-circle' : 
                'info-circle'
            } mr-2"></i>
            ${message}
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe team member cards
    document.querySelectorAll('.team-member-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
});
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
