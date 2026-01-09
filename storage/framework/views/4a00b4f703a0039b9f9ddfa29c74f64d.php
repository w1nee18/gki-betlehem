

<?php $__env->startSection('title', 'Contact Us - Church Community'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Get in Touch</h1>
            <p class="hero-subtitle">We'd love to hear from you</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto;">
                <div class="content-box">
                    <h2 class="subsection-title">Contact Information</h2>
                    
                    <div class="contact-grid">
                        <div class="contact-item">
                            <h3 class="contact-label">Address</h3>
                            <p class="contact-value">123 Faith Street<br>Church City, ST 12345</p>
                        </div>
                        
                        <div class="contact-item">
                            <h3 class="contact-label">Phone</h3>
                            <p class="contact-value"><a href="tel:+1234567890">(123) 456-7890</a></p>
                        </div>
                        
                        <div class="contact-item">
                            <h3 class="contact-label">Email</h3>
                            <p class="contact-value"><a href="mailto:info@church.com">info@church.com</a></p>
                        </div>
                        
                        <div class="contact-item">
                            <h3 class="contact-label">Service Hours</h3>
                            <p class="contact-value">Sunday: 10:00 AM - 12:00 PM<br>Wednesday: 7:00 PM - 8:30 PM</p>
                        </div>
                    </div>
                </div>

                <div class="content-box">
                    <h2 class="subsection-title">Send us a Message</h2>
                    
                    <form class="contact-form" method="POST" action="<?php echo e(route('contact.submit')); ?>">
                        <?php echo csrf_field(); ?>
                        
                        <div class="form-group">
                            <label for="name" class="form-label">Your Name *</label>
                            <input type="text" id="name" name="name" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Your Email *</label>
                            <input type="email" id="email" name="email" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label for="subject" class="form-label">Subject *</label>
                            <input type="text" id="subject" name="subject" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label for="message" class="form-label">Message *</label>
                            <textarea id="message" name="message" class="form-input form-textarea" rows="6" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/contact.blade.php ENDPATH**/ ?>