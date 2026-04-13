<?php
// JP IT Staffing - Job Application Page
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/mailer.php';
require_once __DIR__ . '/includes/header.php';

$page_title = 'Job Application';
$meta_description = 'Apply for IT jobs at JP IT Staffing. Submit your application for exciting career opportunities in technology, software development, cloud computing, and more.';
$meta_keywords = 'IT job application, tech careers, apply for jobs, software development jobs, IT career opportunities';

// Get job ID from URL
$job_id = intval($_GET['job_id'] ?? 0);
$job = null;

if ($job_id > 0) {
    $job = getJobById($job_id);
    if (!$job) {
        // Job not found, redirect to jobs page
        header('Location: /jobs.php');
        exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize_input($_POST['first_name'] ?? '');
    $last_name = sanitize_input($_POST['last_name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $location = sanitize_input($_POST['location'] ?? '');
    $experience = sanitize_input($_POST['experience'] ?? '');
    $salary_expectation = sanitize_input($_POST['salary_expectation'] ?? '');
    $availability = sanitize_input($_POST['availability'] ?? '');
    $linkedin = sanitize_input($_POST['linkedin'] ?? '');
    $portfolio = sanitize_input($_POST['portfolio'] ?? '');
    $cover_letter = sanitize_input($_POST['cover_letter'] ?? '');
    $job_id = intval($_POST['job_id'] ?? 0);
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    $form_error = '';
    $form_success = '';
    
    // Validate CSRF token
    if (!verify_csrf_token($csrf_token)) {
        $form_error = 'Invalid form submission. Please try again.';
    } elseif (empty($first_name) || empty($last_name) || empty($email)) {
        $form_error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_error = 'Please enter a valid email address.';
    } else {
        try {
            $db = Database::getInstance();
            
            // Handle file upload
            $resume_path = '';
            if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
                $allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                $max_size = 5 * 1024 * 1024; // 5MB
                
                if (!in_array($_FILES['resume']['type'], $allowed_types)) {
                    $form_error = 'Please upload a PDF or Word document for your resume.';
                } elseif ($_FILES['resume']['size'] > $max_size) {
                    $form_error = 'Resume file size must be less than 5MB.';
                } else {
                    // Generate unique filename
                    $file_extension = pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION);
                    $filename = 'resume_' . time() . '_' . uniqid() . '.' . $file_extension;
                    $upload_dir = __DIR__ . '/uploads/resumes/';
                    
                    // Create directory if it doesn't exist
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $upload_path = $upload_dir . $filename;
                    if (move_uploaded_file($_FILES['resume']['tmp_name'], $upload_path)) {
                        $resume_path = 'uploads/resumes/' . $filename;
                    } else {
                        $form_error = 'Failed to upload resume. Please try again.';
                    }
                }
            } else {
                $form_error = 'Please upload your resume.';
            }
            
            if (empty($form_error)) {
                // Save application to database
                $stmt = $db->prepare("
                    INSERT INTO applications (job_id, first_name, last_name, email, phone, location, experience, salary_expectation, availability, linkedin, portfolio, cover_letter, resume_path, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                $stmt->execute([
                    $job_id, $first_name, $last_name, $email, $phone, $location, 
                    $experience, $salary_expectation, $availability, $linkedin, 
                    $portfolio, $cover_letter, $resume_path
                ]);
                
                // Send email notifications
                $application_id = $db->lastInsertId();
                $job_title = $job ? $job['title'] : 'General Application';
                
                // Send notification to admin
                sendApplicationNotification($application_id, $first_name, $last_name, $email, $job_title, $resume_path);
                
                // Send confirmation to applicant
                sendApplicationConfirmation($first_name, $email, $job_title);
                
                $form_success = 'Thank you for your application! We will review your resume and contact you within 3-5 business days.';
                
                // Clear form
                $first_name = $last_name = $email = $phone = $location = $experience = $salary_expectation = $availability = $linkedin = $portfolio = $cover_letter = '';
            }
        } catch (Exception $e) {
            error_log("Application form error: " . $e->getMessage());
            $form_error = 'An error occurred while submitting your application. Please try again later.';
        }
    }
}
?>

<!-- Hero Section -->
<section id="apply-hero" class="relative min-h-[50vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-navy-dark via-electric-blue/20 to-sky-accent/20 z-0"></div>
    <div class="absolute inset-0 bg-[url('<?php echo SITE_URL; ?>/assets/images/apply-hero-bg.jpg')] bg-cover bg-center opacity-10 z-0"></div>
    
    <!-- Animated Career Icons -->
    <div class="absolute inset-0 z-0">
        <div class="floating-career-icons">
            <i class="fas fa-briefcase absolute top-20 left-10 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-laptop-code absolute top-40 right-20 text-sky-accent/20 text-5xl animate-float-delayed"></i>
            <i class="fas fa-graduation-cap absolute bottom-30 left-1/4 text-purple-500/20 text-7xl animate-float-delayed-2"></i>
            <i class="fas fa-rocket absolute bottom-20 right-1/3 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-code absolute top-1/2 left-10 text-sky-accent/20 text-5xl animate-float-delayed"></i>
        </div>
    </div>
    
    <div class="relative z-10 container mx-auto px-4 text-center">
        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                Apply for <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Position</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Take the next step in your IT career with JP IT Staffing
            </p>
        </div>
    </div>
</section>

<!-- Job Details (if applying for specific job) -->
<?php if ($job): ?>
<section id="job-details" class="py-12 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6" data-aos="fade-up">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                    <div>
                        <h2 class="text-2xl font-bold text-white mb-2"><?php echo htmlspecialchars($job['title']); ?></h2>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">
                                <?php echo htmlspecialchars($job['job_type']); ?>
                            </span>
                            <span class="px-3 py-1 bg-purple-500/20 border border-purple-500/30 rounded-full text-purple-400 text-sm">
                                <?php echo htmlspecialchars($job['experience']); ?>
                            </span>
                            <span class="px-3 py-1 bg-green-500/20 border border-green-500/30 rounded-full text-green-400 text-sm">
                                <?php echo htmlspecialchars($job['location']); ?>
                            </span>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="<?php echo SITE_URL; ?>/jobs.php" class="text-sky-accent hover:text-electric-blue transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Jobs
                        </a>
                    </div>
                </div>
                
                <?php if (!empty($job['salary_range'])): ?>
                    <div class="text-gray-300 mb-4">
                        <i class="fas fa-dollar-sign mr-2 text-sky-accent"></i>
                        Salary Range: <?php echo htmlspecialchars($job['salary_range']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="text-gray-400">
                    <i class="fas fa-calendar mr-2 text-sky-accent"></i>
                    Posted <?php echo format_date($job['posted_date']); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Application Form -->
<section id="application-form" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                    Complete Your <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Application</span>
                </h2>
                <p class="text-xl text-gray-300">
                    Fill out the form below and we'll review your application
                </p>
            </div>
            
            <?php if (!empty($form_error)): ?>
                <div class="bg-red-500/10 border border-red-500/30 rounded-lg p-4 mb-6 text-red-400" data-aos="fade-down">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php echo htmlspecialchars($form_error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($form_success)): ?>
                <div class="bg-green-500/10 border border-green-500/30 rounded-lg p-6 mb-6 text-green-400" data-aos="fade-down">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?php echo htmlspecialchars($form_success); ?>
                    <div class="mt-4">
                        <a href="<?php echo SITE_URL; ?>/jobs.php" class="text-green-300 hover:text-green-200 underline">
                            Browse more jobs →
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <form id="application-form" method="POST" enctype="multipart/form-data" class="space-y-8" data-aos="fade-up">
                    <?php echo csrf_input(); ?>
                    <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
                    
                    <!-- Personal Information -->
                    <div class="bg-gradient-to-br from-navy-dark to-blue-900/20 border border-gray-700 rounded-xl p-6">
                        <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                            <i class="fas fa-user text-sky-accent mr-3"></i>
                            Personal Information
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="first_name" class="block text-gray-300 text-sm font-medium mb-2">
                                    First Name <span class="text-red-400">*</span>
                                </label>
                                <input type="text" id="first_name" name="first_name" required
                                       value="<?php echo htmlspecialchars($first_name ?? ''); ?>"
                                       class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                       placeholder="John">
                            </div>
                            
                            <div>
                                <label for="last_name" class="block text-gray-300 text-sm font-medium mb-2">
                                    Last Name <span class="text-red-400">*</span>
                                </label>
                                <input type="text" id="last_name" name="last_name" required
                                       value="<?php echo htmlspecialchars($last_name ?? ''); ?>"
                                       class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                       placeholder="Doe">
                            </div>
                            
                            <div>
                                <label for="email" class="block text-gray-300 text-sm font-medium mb-2">
                                    Email Address <span class="text-red-400">*</span>
                                </label>
                                <input type="email" id="email" name="email" required
                                       value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                       class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                       placeholder="john.doe@example.com">
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-gray-300 text-sm font-medium mb-2">
                                    Phone Number
                                </label>
                                <input type="tel" id="phone" name="phone"
                                       value="<?php echo htmlspecialchars($phone ?? ''); ?>"
                                       class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                       placeholder="(555) 123-4567">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label for="location" class="block text-gray-300 text-sm font-medium mb-2">
                                    Current Location
                                </label>
                                <input type="text" id="location" name="location"
                                       value="<?php echo htmlspecialchars($location ?? ''); ?>"
                                       class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                       placeholder="San Francisco, CA">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Professional Information -->
                    <div class="bg-gradient-to-br from-navy-dark to-blue-900/20 border border-gray-700 rounded-xl p-6">
                        <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                            <i class="fas fa-briefcase text-sky-accent mr-3"></i>
                            Professional Information
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="experience" class="block text-gray-300 text-sm font-medium mb-2">
                                    Years of Experience
                                </label>
                                <select id="experience" name="experience"
                                        class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                                    <option value="">Select experience level</option>
                                    <option value="0-2" <?php echo ($experience ?? '') === '0-2' ? 'selected' : ''; ?>>0-2 years</option>
                                    <option value="3-5" <?php echo ($experience ?? '') === '3-5' ? 'selected' : ''; ?>>3-5 years</option>
                                    <option value="6-10" <?php echo ($experience ?? '') === '6-10' ? 'selected' : ''; ?>>6-10 years</option>
                                    <option value="10+" <?php echo ($experience ?? '') === '10+' ? 'selected' : ''; ?>>10+ years</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="salary_expectation" class="block text-gray-300 text-sm font-medium mb-2">
                                    Salary Expectation
                                </label>
                                <select id="salary_expectation" name="salary_expectation"
                                        class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                                    <option value="">Select salary range</option>
                                    <option value="$50k-$70k" <?php echo ($salary_expectation ?? '') === '$50k-$70k' ? 'selected' : ''; ?>>$50,000 - $70,000</option>
                                    <option value="$70k-$90k" <?php echo ($salary_expectation ?? '') === '$70k-$90k' ? 'selected' : ''; ?>>$70,000 - $90,000</option>
                                    <option value="$90k-$120k" <?php echo ($salary_expectation ?? '') === '$90k-$120k' ? 'selected' : ''; ?>>$90,000 - $120,000</option>
                                    <option value="$120k-$150k" <?php echo ($salary_expectation ?? '') === '$120k-$150k' ? 'selected' : ''; ?>>$120,000 - $150,000</option>
                                    <option value="$150k+" <?php echo ($salary_expectation ?? '') === '$150k+' ? 'selected' : ''; ?>>$150,000+</option>
                                    <option value="Negotiable" <?php echo ($salary_expectation ?? '') === 'Negotiable' ? 'selected' : ''; ?>>Negotiable</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="availability" class="block text-gray-300 text-sm font-medium mb-2">
                                    Availability
                                </label>
                                <select id="availability" name="availability"
                                        class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                                    <option value="">Select availability</option>
                                    <option value="Immediately" <?php echo ($availability ?? '') === 'Immediately' ? 'selected' : ''; ?>>Immediately</option>
                                    <option value="2 weeks" <?php echo ($availability ?? '') === '2 weeks' ? 'selected' : ''; ?>>2 weeks</option>
                                    <option value="1 month" <?php echo ($availability ?? '') === '1 month' ? 'selected' : ''; ?>>1 month</option>
                                    <option value="2 months" <?php echo ($availability ?? '') === '2 months' ? 'selected' : ''; ?>>2 months</option>
                                    <option value="3+ months" <?php echo ($availability ?? '') === '3+ months' ? 'selected' : ''; ?>>3+ months</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="linkedin" class="block text-gray-300 text-sm font-medium mb-2">
                                    LinkedIn Profile
                                </label>
                                <input type="url" id="linkedin" name="linkedin"
                                       value="<?php echo htmlspecialchars($linkedin ?? ''); ?>"
                                       class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                       placeholder="https://linkedin.com/in/johndoe">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label for="portfolio" class="block text-gray-300 text-sm font-medium mb-2">
                                    Portfolio/Website
                                </label>
                                <input type="url" id="portfolio" name="portfolio"
                                       value="<?php echo htmlspecialchars($portfolio ?? ''); ?>"
                                       class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors"
                                       placeholder="https://yourportfolio.com">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Resume Upload -->
                    <div class="bg-gradient-to-br from-navy-dark to-blue-900/20 border border-gray-700 rounded-xl p-6">
                        <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                            <i class="fas fa-file-upload text-sky-accent mr-3"></i>
                            Resume Upload
                        </h3>
                        
                        <div class="mb-4">
                            <label for="resume" class="block text-gray-300 text-sm font-medium mb-2">
                                Upload Resume <span class="text-red-400">*</span>
                            </label>
                            <div class="relative">
                                <input type="file" id="resume" name="resume" required
                                       accept=".pdf,.doc,.docx"
                                       class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-electric-blue file:text-white hover:file:bg-blue-700 cursor-pointer">
                            </div>
                            <p class="text-gray-400 text-sm mt-2">
                                Accepted formats: PDF, DOC, DOCX (Max size: 5MB)
                            </p>
                        </div>
                    </div>
                    
                    <!-- Cover Letter -->
                    <div class="bg-gradient-to-br from-navy-dark to-blue-900/20 border border-gray-700 rounded-xl p-6">
                        <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                            <i class="fas fa-pen text-sky-accent mr-3"></i>
                            Cover Letter
                        </h3>
                        
                        <div>
                            <label for="cover_letter" class="block text-gray-300 text-sm font-medium mb-2">
                                Tell us why you're interested in this position
                            </label>
                            <textarea id="cover_letter" name="cover_letter" rows="6"
                                      class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors resize-none"
                                      placeholder="Please describe your relevant experience and why you're interested in this opportunity..."><?php echo htmlspecialchars($cover_letter ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Submit Section -->
                    <div class="bg-gradient-to-br from-navy-dark to-blue-900/20 border border-gray-700 rounded-xl p-6">
                        <div class="flex flex-col md:flex-row items-center justify-between">
                            <div class="mb-4 md:mb-0">
                                <p class="text-gray-300 text-sm mb-2">
                                    <i class="fas fa-lock mr-2 text-sky-accent"></i>
                                    Your information is secure and will be treated confidentially
                                </p>
                                <p class="text-gray-400 text-xs">
                                    By submitting this application, you agree to our privacy policy and terms of service
                                </p>
                            </div>
                            <button type="submit" 
                                    class="bg-electric-blue hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-all duration-300 transform hover:scale-105 hover:shadow-xl hover:shadow-electric-blue/50 flex items-center">
                                <i class="fas fa-paper-plane mr-2"></i>
                                Submit Application
                            </button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section id="benefits" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Why Work With <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">JP IT Staffing</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                We connect talented IT professionals with amazing opportunities
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <div class="benefit-card text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6 hover:scale-110 transition-transform">
                    <i class="fas fa-handshake text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-4">Personalized Service</h3>
                <p class="text-gray-400">
                    We take the time to understand your skills, career goals, and preferences to find the perfect match.
                </p>
            </div>
            
            <div class="benefit-card text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6 hover:scale-110 transition-transform">
                    <i class="fas fa-users text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-4">Top Companies</h3>
                <p class="text-gray-400">
                    We partner with leading companies across various industries, offering you access to exclusive opportunities.
                </p>
            </div>
            
            <div class="benefit-card text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6 hover:scale-110 transition-transform">
                    <i class="fas fa-chart-line text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-4">Career Growth</h3>
                <p class="text-gray-400">
                    We focus on long-term career development, helping you find roles that align with your professional growth.
                </p>
            </div>
            
            <div class="benefit-card text-center" data-aos="fade-up" data-aos-delay="400">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6 hover:scale-110 transition-transform">
                    <i class="fas fa-shield-alt text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-4">Confidential Process</h3>
                <p class="text-gray-400">
                    Your job search is kept completely confidential until you're ready to move forward with an opportunity.
                </p>
            </div>
            
            <div class="benefit-card text-center" data-aos="fade-up" data-aos-delay="500">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6 hover:scale-110 transition-transform">
                    <i class="fas fa-dollar-sign text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-4">Competitive Compensation</h3>
                <p class="text-gray-400">
                    We negotiate on your behalf to ensure you receive competitive salary and benefits packages.
                </p>
            </div>
            
            <div class="benefit-card text-center" data-aos="fade-up" data-aos-delay="600">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6 hover:scale-110 transition-transform">
                    <i class="fas fa-headset text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-4">Ongoing Support</h3>
                <p class="text-gray-400">
                    We provide support throughout the entire hiring process and beyond, ensuring a smooth transition.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="apply-cta" class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue via-sky-accent to-purple-600 opacity-10"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Have Questions About <span class="bg-gradient-to-r from-sky-accent to-purple-400 bg-clip-text text-transparent">Applying</span>?
            </h2>
            <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto">
                Our team is here to help you with any questions about the application process
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" class="bg-white hover:bg-gray-100 text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-phone mr-2"></i>
                    Call Us
                </a>
                <a href="<?php echo SITE_URL; ?>/contact.php" class="border-2 border-white text-white hover:bg-white hover:text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-envelope mr-2"></i>
                    Email Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<style>
/* Floating Career Icons Animation */
.floating-career-icons i {
    animation: float 8s ease-in-out infinite;
}

.floating-career-icons i:nth-child(2) {
    animation-delay: 1s;
}

.floating-career-icons i:nth-child(3) {
    animation-delay: 2s;
}

.floating-career-icons i:nth-child(4) {
    animation-delay: 3s;
}

.floating-career-icons i:nth-child(5) {
    animation-delay: 4s;
}

/* Benefit Card Hover Effects */
.benefit-card {
    transition: transform 0.3s ease;
}

.benefit-card:hover {
    transform: translateY(-5px);
}

/* Form Section Styles */
.bg-gradient-to-br.from-navy-dark.to-blue-900\/20 {
    transition: border-color 0.3s ease;
}

.bg-gradient-to-br.from-navy-dark.to-blue-900\/20:hover {
    border-color: #38BDF8;
}

/* File Upload Styling */
input[type="file"]::file-selector-button {
    background: linear-gradient(135deg, #1E40AF, #38BDF8);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

input[type="file"]::file-selector-button:hover {
    background: linear-gradient(135deg, #1E3A8A, #0EA5E9);
    transform: translateY(-1px);
}

/* Form Input Focus Effects */
#application-form input:focus,
#application-form select:focus,
#application-form textarea:focus {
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

/* Success Message Animation */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-down {
    animation: slideDown 0.5s ease-out;
}

/* Responsive Grid */
@media (max-width: 768px) {
    .lg\:grid-cols-3 {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .lg\:grid-cols-3 {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const applicationForm = document.getElementById('application-form');
    const submitButton = applicationForm ? applicationForm.querySelector('button[type="submit"]') : null;
    
    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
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
    }
    
    // File upload validation
    const resumeInput = document.getElementById('resume');
    if (resumeInput) {
        resumeInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Check file size (5MB limit)
                const maxSize = 5 * 1024 * 1024;
                if (file.size > maxSize) {
                    showNotification('File size must be less than 5MB.', 'error');
                    e.target.value = '';
                    return;
                }
                
                // Check file type
                const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                if (!allowedTypes.includes(file.type)) {
                    showNotification('Please upload a PDF or Word document.', 'error');
                    e.target.value = '';
                    return;
                }
                
                // Show file name
                const fileName = file.name;
                const fileLabel = e.target.parentElement.querySelector('.text-gray-400');
                if (fileLabel) {
                    fileLabel.textContent = `Selected: ${fileName}`;
                    fileLabel.classList.add('text-green-400');
                }
            }
        });
    }
    
    // Form submission
    if (applicationForm) {
        applicationForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Basic validation
            const firstName = document.getElementById('first_name').value.trim();
            const lastName = document.getElementById('last_name').value.trim();
            const email = document.getElementById('email').value.trim();
            const resume = document.getElementById('resume').files[0];
            
            if (!firstName || !lastName || !email) {
                showNotification('Please fill in all required fields.', 'error');
                return;
            }
            
            if (!validateEmail(email)) {
                showNotification('Please enter a valid email address.', 'error');
                return;
            }
            
            if (!resume) {
                showNotification('Please upload your resume.', 'error');
                return;
            }
            
            // Show loading state
            if (submitButton) {
                submitButton.classList.add('btn-loading');
                submitButton.disabled = true;
            }
            
            // Simulate form submission (in real implementation, this would be an AJAX call)
            setTimeout(() => {
                if (submitButton) {
                    submitButton.classList.remove('btn-loading');
                    submitButton.disabled = false;
                }
                
                // Show success message and reload page
                showNotification('Application submitted successfully! Redirecting...', 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            }, 3000);
        });
    }
    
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
    
    // Animate benefit cards on scroll
    const benefitCards = document.querySelectorAll('.benefit-card');
    
    const benefitObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    benefitCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        benefitObserver.observe(card);
    });
    
    // URL validation for LinkedIn and Portfolio fields
    const urlInputs = document.querySelectorAll('input[type="url"]');
    urlInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && !isValidUrl(value)) {
                showNotification('Please enter a valid URL (e.g., https://example.com)', 'error');
                this.focus();
            }
        });
    });
    
    function isValidUrl(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }
});
</script>
?>
