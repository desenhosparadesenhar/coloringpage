<?php
/**
 * Template Name: Contact Us
 * The template for displaying the Contact Us page
 *
 * @package ColoringHub
 */

get_header(); ?>

<!-- CONTACT PAGE START -->
<div class="min-h-screen bg-gradient-to-b from-pink-50 to-purple-50">
    
    <!-- CONTACT HEADER START -->
    <section class="py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center">
            <!-- HERO ICON -->
            <div class="w-20 h-20 mx-auto mb-8 bg-gradient-to-r from-green-500 to-teal-600 rounded-full flex items-center justify-center shadow-lg">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                    <polyline points="22,6 12,13 2,6"/>
                </svg>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Contact Us
            </h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                We'd love to hear from you! Whether you have questions, suggestions, or just want to share your colored masterpieces, we're here to help.
            </p>
        </div>
    </section>
    <!-- CONTACT HEADER END -->
    
    <!-- CONTACT SECTION START -->
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                
                <!-- CONTACT FORM START -->
                <div class="order-2 lg:order-1">
                    <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Send us a Message</h2>
                        <p class="text-gray-600 mb-8">Fill out the form below and we'll get back to you as soon as possible!</p>
                        
                        <form id="contact-form" class="space-y-6">
                            
                            <!-- NAME FIELD -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       required 
                                       placeholder="Enter your full name"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400/50 focus:border-pink-400 placeholder:text-gray-500 bg-white/80 backdrop-blur-sm transition-all duration-200" />
                            </div>
                            
                            <!-- EMAIL FIELD -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       required 
                                       placeholder="your.email@example.com"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400/50 focus:border-pink-400 placeholder:text-gray-500 bg-white/80 backdrop-blur-sm transition-all duration-200" />
                            </div>
                            
                            <!-- SUBJECT FIELD -->
                            <div>
                                <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Subject
                                </label>
                                <select id="subject" 
                                        name="subject" 
                                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400/50 focus:border-pink-400 bg-white/80 backdrop-blur-sm transition-all duration-200">
                                    <option value="">Choose a topic...</option>
                                    <option value="general">General Question</option>
                                    <option value="suggestion">Content Suggestion</option>
                                    <option value="technical">Technical Issue</option>
                                    <option value="partnership">Partnership Inquiry</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <!-- MESSAGE FIELD -->
                            <div>
                                <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Your Message <span class="text-red-500">*</span>
                                </label>
                                <textarea id="message" 
                                          name="message" 
                                          required 
                                          rows="6" 
                                          placeholder="Tell us how we can help you, or share your thoughts about ColoringHub..."
                                          class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400/50 focus:border-pink-400 placeholder:text-gray-500 bg-white/80 backdrop-blur-sm transition-all duration-200 resize-vertical"></textarea>
                            </div>
                            
                            <!-- SUBMIT BUTTON -->
                            <button type="submit" 
                                    class="w-full inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-pink-500 to-purple-600 text-white rounded-lg hover:from-pink-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-pink-400/50 transition-all duration-200 shadow-lg font-semibold">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-2">
                                    <path d="M22 2L11 13"/>
                                    <polygon points="22,2 15,22 11,13 2,9 22,2"/>
                                </svg>
                                Send Message
                            </button>
                            
                        </form>
                        
                        <!-- SUCCESS MESSAGE -->
                        <div id="success-message" class="hidden mt-6 p-4 bg-green-100 border border-green-200 rounded-lg">
                            <div class="flex items-center">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600 mr-2">
                                    <path d="M9 12l2 2 4-4"/>
                                    <circle cx="12" cy="12" r="10"/>
                                </svg>
                                <span class="text-green-800 font-semibold">Thank you!</span>
                                <span class="text-green-700 ml-1">Your message has been sent successfully. We'll get back to you soon!</span>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <!-- CONTACT FORM END -->
                
                <!-- CONTACT INFO START -->
                <div class="order-1 lg:order-2">
                    <div class="space-y-8">
                        
                        <!-- CONTACT METHODS -->
                        <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-lg p-8">
                            <h3 class="text-xl font-bold text-gray-900 mb-6">Get in Touch</h3>
                            
                            <div class="space-y-6">
                                
                                <!-- EMAIL -->
                                <div class="flex items-start">
                                    <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-blue-600 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                            <polyline points="22,6 12,13 2,6"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-1">Email Support</h4>
                                        <p class="text-gray-600 text-sm mb-2">We typically respond within 24 hours</p>
                                        <a href="mailto:hello@coloringhub.com" class="text-blue-600 hover:text-blue-700 font-medium">
                                            hello@coloringhub.com
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- SOCIAL MEDIA -->
                                <div class="flex items-start">
                                    <div class="w-12 h-12 bg-gradient-to-r from-pink-400 to-pink-600 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                            <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-1">Social Media</h4>
                                        <p class="text-gray-600 text-sm mb-2">Follow us for updates and inspiration</p>
                                        <div class="flex space-x-3">
                                            <a href="#" class="text-pink-600 hover:text-pink-700 font-medium">Twitter</a>
                                            <a href="#" class="text-pink-600 hover:text-pink-700 font-medium">Instagram</a>
                                            <a href="#" class="text-pink-600 hover:text-pink-700 font-medium">Facebook</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- RESPONSE TIME -->
                                <div class="flex items-start">
                                    <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-green-600 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                            <circle cx="12" cy="12" r="10"/>
                                            <polyline points="12,6 12,12 16,14"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-1">Quick Response</h4>
                                        <p class="text-gray-600 text-sm mb-2">We respond to most inquiries within</p>
                                        <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold bg-green-100 border-green-200 text-green-800">
                                            &lt; 24 hours
                                        </span>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        
                        <!-- FAQ SECTION -->
                        <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-lg p-8">
                            <h3 class="text-xl font-bold text-gray-900 mb-6">Frequently Asked Questions</h3>
                            
                            <div class="space-y-4">
                                
                                <!-- FAQ 1 -->
                                <div class="pb-4 border-b border-gray-200">
                                    <h4 class="font-semibold text-gray-900 mb-2">Are all coloring pages really free?</h4>
                                    <p class="text-gray-600 text-sm">Yes! All our coloring pages are completely free to download and print. No subscriptions or hidden fees.</p>
                                </div>
                                
                                <!-- FAQ 2 -->
                                <div class="pb-4 border-b border-gray-200">
                                    <h4 class="font-semibold text-gray-900 mb-2">How often do you add new content?</h4>
                                    <p class="text-gray-600 text-sm">We add new coloring pages weekly! Follow us on social media for the latest updates.</p>
                                </div>
                                
                                <!-- FAQ 3 -->
                                <div class="pb-4 border-b border-gray-200">
                                    <h4 class="font-semibold text-gray-900 mb-2">Can I suggest coloring page themes?</h4>
                                    <p class="text-gray-600 text-sm">Absolutely! We love hearing your ideas. Use the form to suggest themes you'd like to see.</p>
                                </div>
                                
                                <!-- FAQ 4 -->
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Can I use these for commercial purposes?</h4>
                                    <p class="text-gray-600 text-sm">Our coloring pages are for personal use only. Contact us for commercial licensing inquiries.</p>
                                </div>
                                
                            </div>
                        </div>
                        
                    </div>
                </div>
                <!-- CONTACT INFO END -->
                
            </div>
            
        </div>
    </section>
    <!-- CONTACT SECTION END -->
    
    <!-- PAGE CONTENT (Gutenberg blocks if any) -->
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            if (trim(get_the_content())) :
    ?>
            <section class="py-12 px-4 sm:px-6 lg:px-8">
                <div class="max-w-4xl mx-auto">
                    <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-lg p-8">
                        <?php the_content(); ?>
                    </div>
                </div>
            </section>
    <?php
            endif;
        endwhile;
    endif;
    ?>
    
</div>
<!-- CONTACT PAGE END -->

<script>
// CONTACT FORM HANDLER
document.getElementById('contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form elements
    const submitButton = this.querySelector('button[type="submit"]');
    const successMessage = document.getElementById('success-message');
    const originalButtonText = submitButton.innerHTML;
    
    // Show loading state
    submitButton.innerHTML = `
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-2 animate-spin">
            <circle cx="12" cy="12" r="10"/>
        </svg>
        Sending...
    `;
    submitButton.disabled = true;
    
    // Simulate form submission (replace with actual backend implementation)
    setTimeout(() => {
        // Show success message
        successMessage.classList.remove('hidden');
        
        // Reset form
        this.reset();
        
        // Reset button
        submitButton.innerHTML = originalButtonText;
        submitButton.disabled = false;
        
        // Scroll to success message
        successMessage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        
        // Hide success message after 5 seconds
        setTimeout(() => {
            successMessage.classList.add('hidden');
        }, 5000);
        
    }, 2000);
});

// FORM VALIDATION STYLING
const inputs = document.querySelectorAll('input, textarea, select');
inputs.forEach(input => {
    input.addEventListener('invalid', function() {
        this.classList.add('border-red-400', 'focus:ring-red-400/50', 'focus:border-red-400');
        this.classList.remove('border-gray-200', 'focus:ring-pink-400/50', 'focus:border-pink-400');
    });
    
    input.addEventListener('input', function() {
        if (this.validity.valid) {
            this.classList.remove('border-red-400', 'focus:ring-red-400/50', 'focus:border-red-400');
            this.classList.add('border-gray-200', 'focus:ring-pink-400/50', 'focus:border-pink-400');
        }
    });
});
</script>

<style>
/* CONTACT FORM STYLES */
.animate-spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* RESPONSIVE IMPROVEMENTS */
@media (max-width: 1024px) {
    .grid-cols-1.lg\:grid-cols-2 {
        grid-template-columns: 1fr;
    }
    
    .order-1.lg\:order-2 {
        order: 1;
    }
    
    .order-2.lg\:order-1 {
        order: 2;
    }
}

/* FORM VALIDATION STYLES */
input:invalid, textarea:invalid, select:invalid {
    border-color: #f87171;
}

input:focus:invalid, textarea:focus:invalid, select:focus:invalid {
    ring-color: rgba(248, 113, 113, 0.5);
    border-color: #f87171;
}

/* SMOOTH TRANSITIONS */
* {
    transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}
</style>

<?php get_footer(); ?>
