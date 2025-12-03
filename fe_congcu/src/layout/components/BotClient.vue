<template>
    <footer class="modern-footer">
        <!-- Newsletter Section -->
       
        <!-- Main Footer Content -->
        <section class="footer-main">
            <div class="container">
                <div class="row">
                    <!-- Company Info -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="footer-brand">
                           
                            <h4 class="brand-name">TechStore</h4>
                            <p class="brand-tagline">Công nghệ số 1 Việt Nam</p>
                            <p class="brand-description">
                                Chuyên cung cấp các sản phẩm điện tử, công nghệ cao với chất lượng tốt nhất 
                                và giá cả cạnh tranh. Cam kết mang đến trải nghiệm mua sắm tuyệt vời.
                            </p>
                            <div class="social-links">
                                <a href="#" class="social-link facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                                <a href="#" class="social-link twitter">
                    <i class="fab fa-twitter"></i>
                </a>
                                <a href="#" class="social-link instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                                <a href="#" class="social-link youtube">
                                    <i class="fab fa-youtube"></i>
                </a>
                                <a href="#" class="social-link tiktok">
                                    <i class="fab fa-tiktok"></i>
                </a>
            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6 mb-4">
                        <div class="footer-section">
                            <h5 class="section-title">Sản phẩm</h5>
                            <ul class="footer-links">
                                <li><a href="#" class="footer-link">Laptop</a></li>
                                <li><a href="#" class="footer-link">Smartphone</a></li>
                                <li><a href="#" class="footer-link">Tablet</a></li>
                                <li><a href="#" class="footer-link">Tai nghe</a></li>
                                <li><a href="#" class="footer-link">Phụ kiện</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Customer Service -->
                    <div class="col-lg-2 col-md-6 mb-4">
                        <div class="footer-section">
                            <h5 class="section-title">Hỗ trợ</h5>
                            <ul class="footer-links">
                                <li><a href="#" class="footer-link">Trung tâm trợ giúp</a></li>
                                <li><a href="#" class="footer-link">Hướng dẫn mua hàng</a></li>
                                <li><a href="#" class="footer-link">Chính sách bảo hành</a></li>
                                <li><a href="#" class="footer-link">Đổi trả hàng</a></li>
                                <li><a href="#" class="footer-link">Liên hệ</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="footer-section">
                            <h5 class="section-title">Liên hệ</h5>
                            <div class="contact-info">
                                <div class="contact-item">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <div class="contact-details">
                                        <span class="contact-label">Địa chỉ</span>
                                        <span class="contact-value">123 Nguyễn Văn Linh, Hải Châu, Đà Nẵng</span>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <i class="fa-solid fa-phone"></i>
                                    <div class="contact-details">
                                        <span class="contact-label">Hotline</span>
                                        <span class="contact-value">1900 1234</span>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <i class="fa-solid fa-envelope"></i>
                                    <div class="contact-details">
                                        <span class="contact-label">Email</span>
                                        <span class="contact-value">support@techstore.vn</span>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <i class="fa-solid fa-clock"></i>
                                    <div class="contact-details">
                                        <span class="contact-label">Giờ làm việc</span>
                                        <span class="contact-value">8:00 - 22:00 (T2-CN)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer Bottom -->
        <section class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="copyright">
                            © 2025 TechStore. Tất cả quyền được bảo lưu.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <div class="payment-methods">
                            <span class="payment-label">Thanh toán:</span>
                            <div class="payment-icons">
                                <i class="fa-brands fa-cc-visa"></i>
                                <i class="fa-brands fa-cc-mastercard"></i>
                                <i class="fa-brands fa-cc-paypal"></i>
                                <i class="fa-brands fa-cc-apple-pay"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </footer>
</template>

<script>
export default {

}
</script>

<style scoped>
/* Modern Footer Styles */
.modern-footer {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    position: relative;
    overflow: hidden;
}

.modern-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
}

/* Newsletter Section */
.newsletter-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 3rem 0;
    position: relative;
    z-index: 2;
}

.newsletter-content {
    color: white;
}

.newsletter-title {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.newsletter-subtitle {
    font-size: 1rem;
    opacity: 0.9;
    margin: 0;
}

.newsletter-form {
    display: flex;
    justify-content: flex-end;
}

.newsletter-input {
    border-radius: 25px 0 0 25px !important;
    border: 2px solid rgba(255, 255, 255, 0.2) !important;
    background: rgba(255, 255, 255, 0.9) !important;
    padding: 12px 20px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    max-width: 300px;
}

.newsletter-input:focus {
    border-color: rgba(255, 255, 255, 0.5) !important;
    box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25) !important;
    background: white !important;
}

.newsletter-btn {
    border-radius: 0 25px 25px 0 !important;
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%) !important;
    border: none !important;
    color: white !important;
    padding: 12px 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.newsletter-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
}

/* Footer Main */
.footer-main {
    padding: 4rem 0 2rem;
    position: relative;
    z-index: 2;
}

.footer-brand {
    margin-bottom: 2rem;
}

.brand-logo {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 1rem;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.logo-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.brand-name {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #ecf0f1;
}

.brand-tagline {
    color: #bdc3c7;
    font-size: 1rem;
    margin-bottom: 1rem;
    font-weight: 500;
}

.brand-description {
    color: #95a5a6;
    line-height: 1.6;
    margin-bottom: 2rem;
}

.social-links {
    display: flex;
    gap: 1rem;
}

.social-link {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: white;
    font-size: 1.2rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.social-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.social-link.facebook {
    background: linear-gradient(135deg, #3b5998 0%, #2d4373 100%);
}

.social-link.twitter {
    background: linear-gradient(135deg, #1da1f2 0%, #0d8bd9 100%);
}

.social-link.instagram {
    background: linear-gradient(135deg, #e4405f 0%, #c13584 100%);
}

.social-link.youtube {
    background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
}

.social-link.tiktok {
    background: linear-gradient(135deg, #000000 0%, #333333 100%);
}

.social-link:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
}

.social-link:hover::before {
    background: rgba(255, 255, 255, 0.1);
}

/* Footer Sections */
.footer-section {
    margin-bottom: 2rem;
}

.section-title {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    color: #ecf0f1;
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 40px;
    height: 3px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 2px;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 0.8rem;
}

.footer-link {
    color: #bdc3c7;
    text-decoration: none;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    position: relative;
}

.footer-link::before {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    transition: width 0.3s ease;
}

.footer-link:hover {
    color: #ecf0f1;
    text-decoration: none;
}

.footer-link:hover::before {
    width: 100%;
}

/* Contact Info */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.contact-item i {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
    font-size: 1.1rem;
    margin-top: 2px;
}

.contact-details {
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
}

.contact-label {
    font-size: 0.8rem;
    color: #95a5a6;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.contact-value {
    font-size: 0.95rem;
    color: #ecf0f1;
    font-weight: 500;
}

/* Footer Bottom */
.footer-bottom {
    background: rgba(0, 0, 0, 0.3);
    padding: 1.5rem 0;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    position: relative;
    z-index: 2;
}

.copyright {
    color: #95a5a6;
    font-size: 0.9rem;
    margin: 0;
}

.payment-methods {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 1rem;
}

.payment-label {
    color: #95a5a6;
    font-size: 0.9rem;
    font-weight: 500;
}

.payment-icons {
    display: flex;
    gap: 0.8rem;
}

.payment-icons i {
    font-size: 1.5rem;
    color: #bdc3c7;
    transition: color 0.3s ease;
}

.payment-icons i:hover {
    color: #ecf0f1;
}

/* Responsive Design */
@media (max-width: 768px) {
    .newsletter-section {
        padding: 2rem 0;
    }
    
    .newsletter-title {
        font-size: 1.5rem;
    }
    
    .newsletter-form {
        justify-content: center;
        margin-top: 1rem;
    }
    
    .newsletter-input {
        max-width: 100%;
    }
    
    .footer-main {
        padding: 2rem 0 1rem;
    }
    
    .brand-name {
        font-size: 1.5rem;
    }
    
    .social-links {
        justify-content: center;
    }
    
    .payment-methods {
        justify-content: center;
        margin-top: 1rem;
    }
}

@media (max-width: 576px) {
    .newsletter-content {
        text-align: center;
        margin-bottom: 1rem;
    }
    
    .newsletter-form {
        justify-content: center;
    }
    
    .footer-section {
        text-align: center;
    }
    
    .contact-item {
        justify-content: center;
    }
    
    .social-links {
        justify-content: center;
        flex-wrap: wrap;
    }
}
</style>