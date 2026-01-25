<x-app-layout>
    <style>
        /* خلفية سوداء وألوان صفراء */
        body {
            background-color: #0a0a0a !important;
            color: #f0f0f0 !important;
            min-height: 100vh;
        }

        /* حاوية رئيسية */
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* عنوان الصفحة */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem 0;
        }

        .page-header h1 {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        .page-header p {
            font-size: 1.2rem;
            color: #bbb;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* بطاقة النموذج */
        .contact-card {
            background: rgba(20, 20, 20, 0.95);
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(255, 215, 0, 0.1);
            backdrop-filter: blur(10px);
            margin-bottom: 4rem;
        }

        /* رسائل التنبيه */
        .alert-message {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.5s ease;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            border-left: 4px solid #22c55e;
            color: #22c55e;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border-left: 4px solid #ef4444;
            color: #ef4444;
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

        /* تسميات الحقول */
        .form-label {
            display: block;
            font-weight: 600;
            color: #FFD700;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        /* حقول الإدخال */
        .form-input {
            width: 100%;
            background: rgba(40, 40, 40, 0.9);
            border: 2px solid rgba(255, 215, 0, 0.2);
            border-radius: 12px;
            padding: 1rem 1.2rem;
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #FFD700;
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.1);
            background: rgba(50, 50, 50, 0.9);
        }

        .form-input::placeholder {
            color: #666;
        }

        /* زر الإرسال */
        .submit-btn {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            color: #0a0a0a;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 1rem 3rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-width: 200px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.3);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .submit-btn i {
            font-size: 1.2rem;
        }

        /* شبكة الحقول */
        .grid-form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
            .grid-form {
                grid-template-columns: 1fr;
            }
        }

        /* نصيحة الحقول */
        .field-hint {
            font-size: 0.85rem;
            color: #888;
            margin-top: 0.3rem;
            display: block;
        }

        /* رسائل الخطأ */
        .error-message {
            color: #ff6b6b;
            font-size: 0.85rem;
            margin-top: 0.3rem;
            display: block;
        }

        /* الفوتر */
        .footer {
            background: rgba(10, 10, 10, 0.95);
            border-top: 1px solid rgba(255, 215, 0, 0.2);
            padding: 3rem 0 1.5rem;
            margin-top: 4rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 1024px) {
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
        }

        .footer-section h3 {
            color: #FFD700;
            font-size: 1.2rem;
            margin-bottom: 1.2rem;
            font-weight: 700;
        }

        .footer-section p,
        .footer-section a {
            color: #bbb;
            line-height: 1.6;
            margin-bottom: 0.8rem;
            display: block;
            transition: color 0.3s;
            text-decoration: none;
        }

        .footer-section a:hover {
            color: #FFD700;
        }

        /* أيقونات التواصل */
        .social-icons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 50%;
            color: #FFD700;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background: #FFD700;
            color: #0a0a0a;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }

        /* حقوق النشر */
        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #888;
            font-size: 0.9rem;
        }

        /* تأثيرات إضافية */
        .glow-effect {
            position: relative;
        }

        .glow-effect::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #FFD700, #FFA500, #FFD700);
            border-radius: 14px;
            z-index: -1;
            filter: blur(10px);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .glow-effect:hover::after {
            opacity: 0.3;
        }

        /* تحسينات للشاشات الصغيرة */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.2rem;
            }

            .contact-card {
                padding: 1.5rem;
            }

            .submit-btn {
                width: 100%;
                padding: 1rem;
            }
        }

        /* تحميل Font Awesome إذا لم يكن مثبتًا */
        @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
    </style>

    <div class="contact-container">
        <!-- عنوان الصفحة -->
        <div class="page-header">
            <h1>Get In Touch</h1>
            <p>We're here to help and answer any questions you might have. We look forward to hearing from you.</p>
        </div>

        <!-- رسائل التنبيه -->
        @if(session('success'))
            <div class="alert-message alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-message alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin-top: 0.5rem; padding-left: 1.2rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- بطاقة النموذج -->
        <div class="contact-card glow-effect">
            <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid-form">
                    <!-- الاسم الأول -->
                    <div>
                        <label class="form-label">First Name *</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                               class="form-input" placeholder="John" required>
                        @error('first_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- الاسم الأخير -->
                    <div>
                        <label class="form-label">Last Name *</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                               class="form-input" placeholder="Doe" required>
                        @error('last_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- البريد الإلكتروني -->
                    <div>
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-input" placeholder="john@example.com" required>
                        <span class="field-hint">We'll never share your email with anyone else</span>
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- رقم الواتساب -->
                    <div>
                        <label class="form-label">WhatsApp Number *</label>
                        <div style="display: flex; gap: 10px;">
                            <select name="country_code" class="form-input" style="flex: 0 0 120px;">
                                <option value="+970" {{ old('country_code') == '+970' ? 'selected' : '' }}>🇵🇸 +970</option>
                                <option value="+20" {{ old('country_code') == '+20' ? 'selected' : '' }}>🇪🇬 +20</option>
                                <option value="+971" {{ old('country_code') == '+971' ? 'selected' : '' }}>🇦🇪 +971</option>
                                <option value="+962" {{ old('country_code') == '+962' ? 'selected' : '' }}>🇯🇴 +962</option>
                                <option value="+966" {{ old('country_code') == '+966' ? 'selected' : '' }}>🇸🇦 +966</option>
                            </select>
                            <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}"
                                   class="form-input" placeholder="123456789" style="flex: 1;" required>
                        </div>
                        <span class="field-hint">Include country code if not Palestinian (+970)</span>
                        @error('whatsapp')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- الموضوع -->
                <div>
                    <label class="form-label">Subject *</label>
                    <input type="text" name="subject" value="{{ old('subject') }}"
                           class="form-input" placeholder="How can we help you?" required>
                    @error('subject')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- الرسالة -->
                <div>
                    <label class="form-label">Your Message *</label>
                    <textarea name="message" rows="6" class="form-input"
                              placeholder="Please provide details about your inquiry..." required>{{ old('message') }}</textarea>
                    <span class="field-hint">Be as detailed as possible so we can help you better</span>
                    @error('message')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- زر الإرسال -->
                <div style="text-align: center; margin-top: 2.5rem;">
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i>
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- الفوتر -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-grid">
                <!-- معلومات الشركة -->
                <div class="footer-section">
                    <h3>SkillBridge</h3>
                    <p>Empowering learners worldwide with cutting-edge courses and expert mentorship.</p>
                    <div class="social-icons">
                        <a href="#" class="social-icon" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <!-- روابط سريعة -->
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="{{ url('/') }}">Home</a>
                    <a href="{{ url('/courses') }}">Courses</a>
                    <a href="{{ url('/about') }}">About Us</a>
                    <a href="{{ url('/pricing') }}">Pricing</a>
                    <a href="{{ url('/contact') }}">Contact</a>
                </div>

                <!-- معلومات التواصل -->
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-envelope" style="color: #FFD700; margin-right: 8px;"></i>
                       <a href="mailto:support@skillbridge.com">support@skillbridge.com</a></p>
                    <p><i class="fas fa-phone" style="color: #FFD700; margin-right: 8px;"></i>
                       <a href="tel:+970000000000">+970 000 000 000</a></p>
                    <p><i class="fas fa-map-marker-alt" style="color: #FFD700; margin-right: 8px;"></i>
                       Gaza, Palestine</p>
                    <p><i class="fas fa-clock" style="color: #FFD700; margin-right: 8px;"></i>
                       Sun - Thu: 9:00 AM - 5:00 PM</p>
                </div>

                <!-- النشرة البريدية -->
                <div class="footer-section">
                    <h3>Stay Updated</h3>
                    <p>Subscribe to our newsletter for the latest courses and offers.</p>
                    <div style="margin-top: 1rem;">
                        <input type="email" placeholder="Your email"
                               style="width: 100%; padding: 0.8rem; border-radius: 8px;
                                      background: rgba(255,255,255,0.1); border: 1px solid rgba(255,215,0,0.3);
                                      color: white; margin-bottom: 0.8rem;">
                        <button style="background: #FFD700; color: #0a0a0a; border: none;
                                      padding: 0.8rem 1.5rem; border-radius: 8px;
                                      font-weight: 600; cursor: pointer; width: 100%;">
                            Subscribe
                        </button>
                    </div>
                </div>
            </div>

            <!-- حقوق النشر -->
            <div class="copyright">
                <p>&copy; {{ date('Y') }} SkillBridge. All rights reserved.</p>
                <p style="margin-top: 0.5rem; font-size: 0.85rem; color: #666;">
                    Designed with <i class="fas fa-heart" style="color: #FFD700;"></i> for the learning community
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript للتحسينات التفاعلية -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // إضافة تأثير عند التركيز على الحقول
            const inputs = document.querySelectorAll('.form-input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });

                input.addEventListener('blur', function() {
                    if (!this.value) {
                        this.parentElement.classList.remove('focused');
                    }
                });
            });

            // إخفاء رسائل التنبيه بعد 5 ثوان
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert-message');
                alerts.forEach(alert => {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 500);
                });
            }, 5000);

            // تحسين إدخال رقم الواتساب
            const whatsappInput = document.querySelector('input[name="whatsapp"]');
            if (whatsappInput) {
                whatsappInput.addEventListener('input', function(e) {
                    this.value = this.value.replace(/[^0-9]/g, '');
                });
            }
        });
    </script>
</x-app-layout>
