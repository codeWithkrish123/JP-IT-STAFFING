<?php
// JP IT Staffing - Jobs/Careers Page
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$page_title = 'Jobs & Careers';
$meta_description = 'Explore exciting IT career opportunities at JP IT Staffing. Find your dream job in software development, cloud computing, cybersecurity, and more.';
$meta_keywords = 'IT jobs, tech careers, software development jobs, cloud computing jobs, cybersecurity careers, IT staffing jobs';

// Get search and filter parameters
$search = sanitize_input($_GET['search'] ?? '');
$location = sanitize_input($_GET['location'] ?? '');
$job_type = sanitize_input($_GET['job_type'] ?? '');
$technology = sanitize_input($_GET['technology'] ?? '');
$experience = sanitize_input($_GET['experience'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));

// Build filters array
$filters = [];
if (!empty($location)) $filters['location'] = $location;
if (!empty($job_type)) $filters['job_type'] = $job_type;
if (!empty($technology)) $filters['technology'] = $technology;
if (!empty($experience)) $filters['experience'] = $experience;

// Get jobs with pagination
$jobs = getJobsWithPagination($page, $filters);
$totalJobs = getTotalJobs($filters);
$totalPages = ceil($totalJobs / JOBS_PER_PAGE);
?>

<!-- Hero Section -->
<section id="jobs-hero" class="relative min-h-[50vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-navy-dark via-electric-blue/20 to-sky-accent/20 z-0"></div>
    <div class="absolute inset-0 bg-[url('<?php echo SITE_URL; ?>/assets/images/jobs-hero-bg.jpg')] bg-cover bg-center opacity-10 z-0"></div>
    
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 z-0">
        <div class="floating-job-icons">
            <i class="fas fa-code absolute top-20 left-10 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-cloud absolute top-40 right-20 text-sky-accent/20 text-5xl animate-float-delayed"></i>
            <i class="fas fa-shield-alt absolute bottom-30 left-1/4 text-purple-500/20 text-7xl animate-float-delayed-2"></i>
            <i class="fas fa-database absolute bottom-20 right-1/3 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-mobile-alt absolute top-1/2 left-10 text-sky-accent/20 text-5xl animate-float-delayed"></i>
        </div>
    </div>
    
    <div class="relative z-10 container mx-auto px-4 text-center">
        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                Find Your <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Dream Job</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Discover exciting IT career opportunities with leading companies across America
            </p>
        </div>
    </div>
</section>

<!-- Search and Filters -->
<section id="jobs-search" class="py-12 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <form id="jobs-filter-form" method="GET" class="space-y-6" data-aos="fade-up">
                <!-- Search Bar -->
                <div class="relative">
                    <input type="text" name="search" id="search-input" 
                           placeholder="Search by job title, skills, or keywords..." 
                           value="<?php echo htmlspecialchars($search); ?>"
                           class="w-full px-6 py-4 bg-navy-dark/50 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors">
                    <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-electric-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <!-- Filter Options -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Location Filter -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Location</label>
                        <select name="location" id="location-filter" 
                                class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                            <option value="">All Locations</option>
                            <option value="San Francisco" <?php echo $location === 'San Francisco' ? 'selected' : ''; ?>>San Francisco, CA</option>
                            <option value="New York" <?php echo $location === 'New York' ? 'selected' : ''; ?>>New York, NY</option>
                            <option value="Seattle" <?php echo $location === 'Seattle' ? 'selected' : ''; ?>>Seattle, WA</option>
                            <option value="Los Angeles" <?php echo $location === 'Los Angeles' ? 'selected' : ''; ?>>Los Angeles, CA</option>
                            <option value="Remote" <?php echo $location === 'Remote' ? 'selected' : ''; ?>>Remote</option>
                            <option value="Austin" <?php echo $location === 'Austin' ? 'selected' : ''; ?>>Austin, TX</option>
                            <option value="Boston" <?php echo $location === 'Boston' ? 'selected' : ''; ?>>Boston, MA</option>
                            <option value="Chicago" <?php echo $location === 'Chicago' ? 'selected' : ''; ?>>Chicago, IL</option>
                        </select>
                    </div>
                    
                    <!-- Job Type Filter -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Job Type</label>
                        <select name="job_type" id="job-type-filter" 
                                class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                            <option value="">All Types</option>
                            <option value="Contract" <?php echo $job_type === 'Contract' ? 'selected' : ''; ?>>Contract</option>
                            <option value="Full-time" <?php echo $job_type === 'Full-time' ? 'selected' : ''; ?>>Full-time</option>
                            <option value="Contract-to-Hire" <?php echo $job_type === 'Contract-to-Hire' ? 'selected' : ''; ?>>Contract-to-Hire</option>
                            <option value="Part-time" <?php echo $job_type === 'Part-time' ? 'selected' : ''; ?>>Part-time</option>
                            <option value="Remote" <?php echo $job_type === 'Remote' ? 'selected' : ''; ?>>Remote</option>
                        </select>
                    </div>
                    
                    <!-- Technology Filter -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Technology</label>
                        <select name="technology" id="technology-filter" 
                                class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                            <option value="">All Technologies</option>
                            <option value="React" <?php echo $technology === 'React' ? 'selected' : ''; ?>>React</option>
                            <option value="Node.js" <?php echo $technology === 'Node.js' ? 'selected' : ''; ?>>Node.js</option>
                            <option value="Python" <?php echo $technology === 'Python' ? 'selected' : ''; ?>>Python</option>
                            <option value="Java" <?php echo $technology === 'Java' ? 'selected' : ''; ?>>Java</option>
                            <option value="AWS" <?php echo $technology === 'AWS' ? 'selected' : ''; ?>>AWS</option>
                            <option value="Azure" <?php echo $technology === 'Azure' ? 'selected' : ''; ?>>Azure</option>
                            <option value="Docker" <?php echo $technology === 'Docker' ? 'selected' : ''; ?>>Docker</option>
                            <option value="Kubernetes" <?php echo $technology === 'Kubernetes' ? 'selected' : ''; ?>>Kubernetes</option>
                            <option value="DevOps" <?php echo $technology === 'DevOps' ? 'selected' : ''; ?>>DevOps</option>
                            <option value="Machine Learning" <?php echo $technology === 'Machine Learning' ? 'selected' : ''; ?>>Machine Learning</option>
                        </select>
                    </div>
                    
                    <!-- Experience Level Filter -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Experience Level</label>
                        <select name="experience" id="experience-filter" 
                                class="w-full px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                            <option value="">All Levels</option>
                            <option value="Entry Level" <?php echo $experience === 'Entry Level' ? 'selected' : ''; ?>>Entry Level</option>
                            <option value="Mid Level" <?php echo $experience === 'Mid Level' ? 'selected' : ''; ?>>Mid Level</option>
                            <option value="Senior Level" <?php echo $experience === 'Senior Level' ? 'selected' : ''; ?>>Senior Level</option>
                            <option value="Lead" <?php echo $experience === 'Lead' ? 'selected' : ''; ?>>Lead</option>
                            <option value="Manager" <?php echo $experience === 'Manager' ? 'selected' : ''; ?>>Manager</option>
                            <option value="Director" <?php echo $experience === 'Director' ? 'selected' : ''; ?>>Director</option>
                        </select>
                    </div>
                </div>
                
                <!-- Active Filters Display -->
                <?php if (!empty($filters)): ?>
                    <div class="flex flex-wrap gap-2 items-center">
                        <span class="text-gray-400 text-sm">Active filters:</span>
                        <?php if (!empty($location)): ?>
                            <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm flex items-center">
                                Location: <?php echo htmlspecialchars($location); ?>
                                <button type="button" onclick="removeFilter('location')" class="ml-2 hover:text-white">
                                    <i class="fas fa-times"></i>
                                </button>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($job_type)): ?>
                            <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm flex items-center">
                                Type: <?php echo htmlspecialchars($job_type); ?>
                                <button type="button" onclick="removeFilter('job_type')" class="ml-2 hover:text-white">
                                    <i class="fas fa-times"></i>
                                </button>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($technology)): ?>
                            <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm flex items-center">
                                Tech: <?php echo htmlspecialchars($technology); ?>
                                <button type="button" onclick="removeFilter('technology')" class="ml-2 hover:text-white">
                                    <i class="fas fa-times"></i>
                                </button>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($experience)): ?>
                            <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm flex items-center">
                                Level: <?php echo htmlspecialchars($experience); ?>
                                <button type="button" onclick="removeFilter('experience')" class="ml-2 hover:text-white">
                                    <i class="fas fa-times"></i>
                                </button>
                            </span>
                        <?php endif; ?>
                        <button type="button" onclick="clearAllFilters()" class="text-gray-400 hover:text-white text-sm underline">
                            Clear all filters
                        </button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<!-- Results Summary -->
<section id="results-summary" class="py-8 border-b border-gray-800">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <h2 class="text-2xl font-semibold text-white">
                    <?php echo $totalJobs; ?> Job<?php echo $totalJobs !== 1 ? 's' : ''; ?> Found
                </h2>
                <?php if (!empty($filters)): ?>
                    <p class="text-gray-400">Filtered by your criteria</p>
                <?php endif; ?>
            </div>
            
            <div class="flex items-center space-x-4">
                <label class="text-gray-400 text-sm">Sort by:</label>
                <select id="sort-jobs" class="px-4 py-2 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                    <option value="recent">Most Recent</option>
                    <option value="location">Location</option>
                    <option value="type">Job Type</option>
                    <option value="experience">Experience Level</option>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Job Listings -->
<section id="job-listings" class="py-12 relative">
    <div class="container mx-auto px-4">
        <?php if (!empty($jobs)): ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <?php foreach ($jobs as $index => $job): ?>
                    <div class="job-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20" 
                         data-aos="fade-up" 
                         data-aos-delay="<?php echo ($index % JOBS_PER_PAGE) * 50; ?>"
                         data-job-id="<?php echo $job['id']; ?>">
                        
                        <!-- Job Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <h3 class="text-xl font-semibold text-white mb-2 hover:text-sky-accent transition-colors cursor-pointer" onclick="viewJobDetails(<?php echo $job['id']; ?>)">
                                    <?php echo htmlspecialchars($job['title']); ?>
                                </h3>
                                <div class="flex flex-wrap gap-2 mb-3">
                                    <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-xs">
                                        <?php echo htmlspecialchars($job['job_type']); ?>
                                    </span>
                                    <span class="px-3 py-1 bg-purple-500/20 border border-purple-500/30 rounded-full text-purple-400 text-xs">
                                        <?php echo htmlspecialchars($job['experience']); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <button onclick="saveJob(<?php echo $job['id']; ?>)" class="text-gray-400 hover:text-red-400 transition-colors">
                                    <i class="far fa-heart text-xl"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Job Details -->
                        <div class="space-y-3 mb-4">
                            <div class="flex items-center text-gray-400 text-sm">
                                <i class="fas fa-map-marker-alt mr-3 text-sky-accent w-4"></i>
                                <span><?php echo htmlspecialchars($job['location']); ?></span>
                            </div>
                            
                            <?php if (!empty($job['salary_range'])): ?>
                                <div class="flex items-center text-gray-400 text-sm">
                                    <i class="fas fa-dollar-sign mr-3 text-sky-accent w-4"></i>
                                    <span><?php echo htmlspecialchars($job['salary_range']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="flex items-center text-gray-400 text-sm">
                                <i class="fas fa-calendar mr-3 text-sky-accent w-4"></i>
                                <span>Posted <?php echo format_date($job['posted_date']); ?></span>
                            </div>
                        </div>
                        
                        <!-- Skills -->
                        <div class="mb-4">
                            <div class="flex flex-wrap gap-2">
                                <?php 
                                $skills = explode(',', $job['skills']);
                                $displaySkills = array_slice($skills, 0, 4);
                                foreach ($displaySkills as $skill): 
                                ?>
                                    <span class="px-2 py-1 bg-navy-dark border border-gray-700 rounded text-gray-300 text-xs">
                                        <?php echo htmlspecialchars(trim($skill)); ?>
                                    </span>
                                <?php endforeach; ?>
                                <?php if (count($skills) > 4): ?>
                                    <span class="px-2 py-1 bg-navy-dark border border-gray-700 rounded text-gray-300 text-xs">
                                        +<?php echo count($skills) - 4; ?> more
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Job Description Preview -->
                        <div class="mb-4">
                            <p class="text-gray-400 text-sm line-clamp-3">
                                <?php echo htmlspecialchars(substr($job['description'], 0, 150)) . '...'; ?>
                            </p>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-700">
                            <div class="flex space-x-2">
                                <button onclick="viewJobDetails(<?php echo $job['id']; ?>)" 
                                        class="text-sky-accent hover:text-electric-blue text-sm font-medium transition-colors">
                                    View Details
                                </button>
                                <span class="text-gray-600">•</span>
                                <button onclick="shareJob(<?php echo $job['id']; ?>)" 
                                        class="text-sky-accent hover:text-electric-blue text-sm font-medium transition-colors">
                                    Share
                                </button>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/apply.php?job_id=<?php echo $job['id']; ?>" 
                               class="bg-electric-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors">
                                Apply Now
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="mt-12 flex justify-center">
                    <nav class="flex items-center space-x-2">
                        <!-- Previous Button -->
                        <?php if ($page > 1): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" 
                               class="px-4 py-2 bg-navy-dark/50 border border-gray-700 rounded-lg text-white hover:bg-electric-blue/20 hover:border-electric-blue/50 transition-colors">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php else: ?>
                            <span class="px-4 py-2 bg-navy-dark/30 border border-gray-800 rounded-lg text-gray-600">
                                <i class="fas fa-chevron-left"></i>
                            </span>
                        <?php endif; ?>
                        
                        <!-- Page Numbers -->
                        <?php 
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);
                        
                        if ($startPage > 1) {
                            echo '<a href="?' . http_build_query(array_merge($_GET, ['page' => 1])) . '" class="px-4 py-2 bg-navy-dark/50 border border-gray-700 rounded-lg text-white hover:bg-electric-blue/20 hover:border-electric-blue/50 transition-colors">1</a>';
                            if ($startPage > 2) {
                                echo '<span class="px-2 text-gray-500">...</span>';
                            }
                        }
                        
                        for ($i = $startPage; $i <= $endPage; $i++): 
                        ?>
                            <?php if ($i == $page): ?>
                                <span class="px-4 py-2 bg-electric-blue border border-electric-blue rounded-lg text-white">
                                    <?php echo $i; ?>
                                </span>
                            <?php else: ?>
                                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                                   class="px-4 py-2 bg-navy-dark/50 border border-gray-700 rounded-lg text-white hover:bg-electric-blue/20 hover:border-electric-blue/50 transition-colors">
                                    <?php echo $i; ?>
                                </a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php 
                        if ($endPage < $totalPages) {
                            if ($endPage < $totalPages - 1) {
                                echo '<span class="px-2 text-gray-500">...</span>';
                            }
                            echo '<a href="?' . http_build_query(array_merge($_GET, ['page' => $totalPages])) . '" class="px-4 py-2 bg-navy-dark/50 border border-gray-700 rounded-lg text-white hover:bg-electric-blue/20 hover:border-electric-blue/50 transition-colors">' . $totalPages . '</a>';
                        }
                        ?>
                        
                        <!-- Next Button -->
                        <?php if ($page < $totalPages): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" 
                               class="px-4 py-2 bg-navy-dark/50 border border-gray-700 rounded-lg text-white hover:bg-electric-blue/20 hover:border-electric-blue/50 transition-colors">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php else: ?>
                            <span class="px-4 py-2 bg-navy-dark/30 border border-gray-800 rounded-lg text-gray-600">
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        <?php endif; ?>
                    </nav>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <!-- No Jobs Found -->
            <div class="text-center py-20" data-aos="fade-up">
                <div class="w-24 h-24 bg-electric-blue/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-search text-sky-accent text-4xl"></i>
                </div>
                <h3 class="text-2xl font-semibold text-white mb-4">No Jobs Found</h3>
                <p class="text-gray-400 mb-8 max-w-md mx-auto">
                    We couldn't find any jobs matching your criteria. Try adjusting your filters or search terms.
                </p>
                <div class="space-y-4">
                    <button onclick="clearAllFilters()" class="bg-electric-blue hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                        Clear Filters
                    </button>
                    <div class="text-gray-400">
                        <p>Or <a href="<?php echo SITE_URL; ?>/contact.php" class="text-sky-accent hover:text-electric-blue transition-colors">contact us</a> for personalized job search assistance</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Job Alert Signup -->
<section id="job-alerts" class="py-16 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <div class="bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-2xl p-8 md:p-12">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                    Stay Updated with <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Job Alerts</span>
                </h2>
                <p class="text-xl text-gray-300 mb-8">
                    Get notified when new jobs matching your preferences are posted
                </p>
                
                <form id="job-alert-form" class="max-w-md mx-auto">
                    <div class="space-y-4">
                        <input type="email" id="alert-email" placeholder="Enter your email address" required
                               class="w-full px-6 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-sky-accent transition-colors">
                        <div class="grid grid-cols-2 gap-4">
                            <select id="alert-job-type" class="px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                                <option value="">All Job Types</option>
                                <option value="Contract">Contract</option>
                                <option value="Full-time">Full-time</option>
                                <option value="Contract-to-Hire">Contract-to-Hire</option>
                                <option value="Remote">Remote</option>
                            </select>
                            <select id="alert-location" class="px-4 py-3 bg-navy-dark/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-sky-accent transition-colors">
                                <option value="">All Locations</option>
                                <option value="Remote">Remote</option>
                                <option value="San Francisco">San Francisco</option>
                                <option value="New York">New York</option>
                                <option value="Seattle">Seattle</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-electric-blue hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                            Subscribe to Job Alerts
                        </button>
                    </div>
                </form>
                
                <div id="alert-message" class="mt-4 text-sm hidden"></div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="jobs-cta" class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue via-sky-accent to-purple-600 opacity-10"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Can't Find What You're <span class="bg-gradient-to-r from-sky-accent to-purple-400 bg-clip-text text-transparent">Looking For</span>?
            </h2>
            <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto">
                Let us help you find the perfect opportunity. Our team is here to assist you in your job search.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="<?php echo SITE_URL; ?>/contact.php" class="bg-white hover:bg-gray-100 text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-user-tie mr-2"></i>
                    Talk to a Recruiter
                </a>
                <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" class="border-2 border-white text-white hover:bg-white hover:text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-phone mr-2"></i>
                    Call Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Job Details Modal -->
<div id="job-modal" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-navy-dark border border-electric-blue/20 rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-navy-dark border-b border-gray-700 p-6 flex justify-between items-center">
            <h3 id="modal-job-title" class="text-2xl font-bold text-white"></h3>
            <button onclick="closeJobModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="modal-job-content" class="p-6">
            <!-- Job details will be loaded here -->
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<style>
/* Floating Job Icons Animation */
.floating-job-icons i {
    animation: float 6s ease-in-out infinite;
}

.floating-job-icons i:nth-child(2) {
    animation-delay: 1s;
}

.floating-job-icons i:nth-child(3) {
    animation-delay: 2s;
}

.floating-job-icons i:nth-child(4) {
    animation-delay: 3s;
}

.floating-job-icons i:nth-child(5) {
    animation-delay: 4s;
}

/* Job Card Hover Effects */
.job-card {
    position: relative;
    overflow: hidden;
}

.job-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(56, 189, 248, 0.1), transparent);
    transition: left 0.5s;
}

.job-card:hover::before {
    left: 100%;
}

/* Text Truncation */
.text-truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.text-truncate-2 {
    display: -webkit-box;
    display: -moz-box;
    display: box;
    -webkit-line-clamp: 2;
    -moz-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    -moz-box-orient: vertical;
    box-orient: vertical;
    overflow: hidden;
}

.text-truncate-3 {
    display: -webkit-box;
    display: -moz-box;
    display: box;
    -webkit-line-clamp: 3;
    -moz-line-clamp: 3;
    line-clamp: 3;
    -webkit-box-orient: vertical;
    -moz-box-orient: vertical;
    box-orient: vertical;
    overflow: hidden;
}

#job-modal .bg-navy-dark {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

/* Filter Pills Animation */
.filter-pill {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive Grid */
@media (max-width: 1024px) {
    .lg\:grid-cols-2 {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Filter Management
function removeFilter(filterName) {
    const url = new URL(window.location);
    url.searchParams.delete(filterName);
    url.searchParams.delete('page'); // Reset to first page
    window.location.href = url.toString();
}

function clearAllFilters() {
    const url = new URL(window.location);
    ['search', 'location', 'job_type', 'technology', 'experience', 'page'].forEach(param => {
        url.searchParams.delete(param);
    });
    window.location.href = url.toString();
}

// Job Details Modal
function viewJobDetails(jobId) {
    const modal = document.getElementById('job-modal');
    const titleElement = document.getElementById('modal-job-title');
    const contentElement = document.getElementById('modal-job-content');
    
    // Show loading state
    titleElement.textContent = 'Loading...';
    contentElement.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-sky-accent text-3xl"></i></div>';
    modal.classList.remove('hidden');
    
    // Fetch job details (in real implementation, this would be an API call)
    fetchJobDetails(jobId).then(job => {
        titleElement.textContent = job.title;
        contentElement.innerHTML = `
            <div class="space-y-6">
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">
                        ${job.job_type}
                    </span>
                    <span class="px-3 py-1 bg-purple-500/20 border border-purple-500/30 rounded-full text-purple-400 text-sm">
                        ${job.experience}
                    </span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center text-gray-300">
                        <i class="fas fa-map-marker-alt mr-3 text-sky-accent"></i>
                        <span>${job.location}</span>
                    </div>
                    <div class="flex items-center text-gray-300">
                        <i class="fas fa-dollar-sign mr-3 text-sky-accent"></i>
                        <span>${job.salary_range || 'Competitive'}</span>
                    </div>
                    <div class="flex items-center text-gray-300">
                        <i class="fas fa-calendar mr-3 text-sky-accent"></i>
                        <span>Posted ${formatDate(job.posted_date)}</span>
                    </div>
                    <div class="flex items-center text-gray-300">
                        <i class="fas fa-briefcase mr-3 text-sky-accent"></i>
                        <span>${job.job_type}</span>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Job Description</h4>
                    <div class="text-gray-300 leading-relaxed">
                        ${job.description.replace(/\n/g, '<br>')}
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Required Skills</h4>
                    <div class="flex flex-wrap gap-2">
                        ${job.skills.split(',').map(skill => 
                            `<span class="px-3 py-1 bg-navy-dark border border-gray-700 rounded text-gray-300 text-sm">
                                ${skill.trim()}
                            </span>`
                        ).join('')}
                    </div>
                </div>
                
                <div class="flex space-x-4 pt-6 border-t border-gray-700">
                    <a href="/apply.php?job_id=${job.id}" class="bg-electric-blue hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                        Apply Now
                    </a>
                    <button onclick="saveJob(${job.id})" class="border border-gray-600 hover:border-gray-500 text-gray-300 hover:text-white px-8 py-3 rounded-lg font-medium transition-colors">
                        Save Job
                    </button>
                    <button onclick="shareJob(${job.id})" class="border border-gray-600 hover:border-gray-500 text-gray-300 hover:text-white px-8 py-3 rounded-lg font-medium transition-colors">
                        Share
                    </button>
                </div>
            </div>
        `;
    }).catch(error => {
        titleElement.textContent = 'Error';
        contentElement.innerHTML = '<div class="text-center py-8 text-red-400">Failed to load job details. Please try again.</div>';
    });
}

function closeJobModal() {
    document.getElementById('job-modal').classList.add('hidden');
}

// Mock function to fetch job details (replace with actual API call)
async function fetchJobDetails(jobId) {
    // In a real implementation, this would fetch from the server
    const jobs = <?php echo json_encode($jobs); ?>;
    return jobs.find(job => job.id == jobId) || {};
}

// Save Job Function
function saveJob(jobId) {
    // Get saved jobs from localStorage
    let savedJobs = JSON.parse(localStorage.getItem('savedJobs') || '[]');
    
    if (savedJobs.includes(jobId)) {
        // Remove from saved jobs
        savedJobs = savedJobs.filter(id => id !== jobId);
        showNotification('Job removed from saved list', 'info');
    } else {
        // Add to saved jobs
        savedJobs.push(jobId);
        showNotification('Job saved successfully!', 'success');
    }
    
    localStorage.setItem('savedJobs', JSON.stringify(savedJobs));
    
    // Update heart icon
    const heartIcon = document.querySelector(`[data-job-id="${jobId}"] .fa-heart`);
    if (heartIcon) {
        heartIcon.classList.toggle('far');
        heartIcon.classList.toggle('fas');
        heartIcon.classList.toggle('text-red-400');
    }
}

// Share Job Function
function shareJob(jobId) {
    if (navigator.share) {
        navigator.share({
            title: 'Check out this job opportunity',
            text: 'I found this interesting job at JP IT Staffing',
            url: window.location.origin + '/jobs.php?job_id=' + jobId
        });
    } else {
        // Fallback: Copy to clipboard
        const url = window.location.origin + '/jobs.php?job_id=' + jobId;
        navigator.clipboard.writeText(url).then(() => {
            showNotification('Job link copied to clipboard!', 'success');
        });
    }
}

// Job Alert Form
document.getElementById('job-alert-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = document.getElementById('alert-email').value;
    const jobType = document.getElementById('alert-job-type').value;
    const location = document.getElementById('alert-location').value;
    const messageDiv = document.getElementById('alert-message');
    
    // Simulate API call
    setTimeout(() => {
        messageDiv.textContent = 'Thank you for subscribing! You will receive job alerts matching your preferences.';
        messageDiv.className = 'mt-4 text-sm text-green-400';
        messageDiv.classList.remove('hidden');
        
        // Reset form
        this.reset();
        
        // Hide message after 5 seconds
        setTimeout(() => {
            messageDiv.classList.add('hidden');
        }, 5000);
    }, 1000);
});

// Sort Jobs
document.getElementById('sort-jobs').addEventListener('change', function() {
    const sortBy = this.value;
    const url = new URL(window.location);
    url.searchParams.set('sort', sortBy);
    window.location.href = url.toString();
});

// Notification Function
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
    }, 3000);
}

// Initialize saved jobs on page load
document.addEventListener('DOMContentLoaded', function() {
    const savedJobs = JSON.parse(localStorage.getItem('savedJobs') || '[]');
    
    // Update heart icons for saved jobs
    savedJobs.forEach(jobId => {
        const heartIcon = document.querySelector(`[data-job-id="${jobId}"] .fa-heart`);
        if (heartIcon) {
            heartIcon.classList.remove('far');
            heartIcon.classList.add('fas', 'text-red-400');
        }
    });
    
    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeJobModal();
        }
    });
    
    // Close modal on background click
    document.getElementById('job-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeJobModal();
        }
    });
});

// Format date helper
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
}
</script>
?>
