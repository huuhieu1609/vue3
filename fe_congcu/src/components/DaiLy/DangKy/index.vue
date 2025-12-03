<template>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <div class="daily-register-container">
        <div class="register-background">
            <div class="background-pattern"></div>
            <div class="floating-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
                <div class="shape shape-4"></div>
            </div>
        </div>
        
        <div class="register-content">
        <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <div class="register-card">
                            <div class="register-header">
                                <div class="logo-container">
                                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                         alt="Daily Logo" class="logo-image">
                                </div>
                                <h2 class="register-title">Đăng Ký Đại Lý</h2>
                                <p class="register-subtitle">Tham gia hệ thống đại lý TechStore</p>
                            </div>
                            
                            <div class="register-form">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fa-solid fa-user me-2"></i>
                                                Họ và tên
                                            </label>
                                            <div class="input-wrapper">
                                                <input v-model="create_dai_ly.ho_va_ten" type="text" class="form-input" 
                                                       placeholder="Nhập họ và tên">
                                                <div class="input-icon">
                                                    <i class="fa-solid fa-user"></i>
                                                </div>
                                </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fa-solid fa-envelope me-2"></i>
                                                Email
                                            </label>
                                            <div class="input-wrapper">
                                                <input v-model="create_dai_ly.email" type="email" class="form-input" 
                                                       placeholder="Nhập email">
                                                <div class="input-icon">
                                                    <i class="fa-solid fa-envelope"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fa-solid fa-phone me-2"></i>
                                                Số điện thoại
                                            </label>
                                            <div class="input-wrapper">
                                                <input v-model="create_dai_ly.so_dien_thoai" type="text" class="form-input" 
                                                       placeholder="Nhập số điện thoại">
                                                <div class="input-icon">
                                                    <i class="fa-solid fa-phone"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fa-solid fa-calendar me-2"></i>
                                                Ngày sinh
                                            </label>
                                            <div class="input-wrapper">
                                                <input v-model="create_dai_ly.ngay_sinh" type="date" class="form-input">
                                                <div class="input-icon">
                                                    <i class="fa-solid fa-calendar"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fa-solid fa-lock me-2"></i>
                                                Mật khẩu
                                            </label>
                                            <div class="input-wrapper">
                                                <input v-model="create_dai_ly.password" type="password" class="form-input" 
                                                       placeholder="Nhập mật khẩu">
                                                <div class="input-icon">
                                                    <i class="fa-solid fa-lock"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fa-solid fa-lock me-2"></i>
                                                Nhập lại mật khẩu
                                            </label>
                                            <div class="input-wrapper">
                                                <input v-model="create_dai_ly.re_password" type="password" class="form-input" 
                                                       placeholder="Nhập lại mật khẩu">
                                                <div class="input-icon">
                                                    <i class="fa-solid fa-lock"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fa-solid fa-building me-2"></i>
                                                Tên doanh nghiệp
                                            </label>
                                            <div class="input-wrapper">
                                                <input v-model="create_dai_ly.ten_doanh_nghiep" type="text" class="form-input" 
                                                       placeholder="Nhập tên doanh nghiệp">
                                                <div class="input-icon">
                                                    <i class="fa-solid fa-building"></i>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fa-solid fa-receipt me-2"></i>
                                                Mã số thuế
                                            </label>
                                            <div class="input-wrapper">
                                                <input v-model="create_dai_ly.ma_so_thue" type="text" class="form-input" 
                                                       placeholder="Nhập mã số thuế">
                                                <div class="input-icon">
                                                    <i class="fa-solid fa-receipt"></i>
                                        </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa-solid fa-map-marker-alt me-2"></i>
                                        Địa chỉ kinh doanh
                                    </label>
                                    <div class="input-wrapper">
                                        <textarea v-model="create_dai_ly.dia_chi_kinh_doanh" class="form-input textarea-input" 
                                                  rows="3" placeholder="Nhập địa chỉ kinh doanh"></textarea>
                                        <div class="input-icon textarea-icon">
                                            <i class="fa-solid fa-map-marker-alt"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-actions">
                                    <button @click="createDaiLy()" class="register-btn">
                                        <i class="fa-solid fa-user-plus me-2"></i>
                                        Đăng ký
                                    </button>
                                </div>
                                
                                <div class="form-links">
                                    <router-link to="/dai-ly/dang-nhap" class="back-link">
                                        <i class="fa-solid fa-arrow-left me-2"></i>
                                        Quay lại đăng nhập
                                    </router-link>
                                </div>
                            </div>
                            
                            <div class="register-footer">
                                <p class="footer-text">
                                    <i class="fa-solid fa-building me-2"></i>
                                    Hệ thống đại lý TechStore
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>

import axios from 'axios';
export default {
    data() {
        return {
            create_dai_ly: {},
        }
    },
    methods: {
        createDaiLy() {
            axios
                .post('http://127.0.0.1:8000/api/dai-ly/dang-ky', this.create_dai_ly)
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message +'<span>';
                        this.$toast.success(thong_bao);
                        this.create_dai_ly = {};
                        this.$router.push('/dai-ly/dang-nhap')

                    }
                })
                .catch((errors) => {
                    const listErrors = errors.response.data.errors;
                    Object.values(listErrors).forEach((value) => {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + value + '<span>';
                        this.$toast.error(thong_bao);
                    })
                });
        }
    },
}
</script>
<style scoped>
/* Daily Register Container */
.daily-register-container {
    min-height: 100vh;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 0;
}

/* Background */
.register-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

.background-pattern {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #ff6b6b 0%, #4ecdc4 50%, #45b7d1 100%);
    opacity: 0.9;
}

.background-pattern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

/* Floating Shapes */
.floating-shapes {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.shape {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    animation: float 6s ease-in-out infinite;
}

.shape-1 {
    width: 80px;
    height: 80px;
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.shape-2 {
    width: 120px;
    height: 120px;
    top: 60%;
    right: 15%;
    animation-delay: 2s;
}

.shape-3 {
    width: 60px;
    height: 60px;
    bottom: 20%;
    left: 20%;
    animation-delay: 4s;
}

.shape-4 {
    width: 100px;
    height: 100px;
    top: 30%;
    right: 30%;
    animation-delay: 1s;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    50% {
        transform: translateY(-20px) rotate(180deg);
    }
}

/* Register Content */
.register-content {
    position: relative;
    z-index: 2;
    width: 100%;
}

/* Register Card */
.register-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 30px;
    padding: 3rem;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
}

.register-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255, 107, 107, 0.1) 0%, rgba(78, 205, 196, 0.1) 100%);
    z-index: 1;
}

/* Register Header */
.register-header {
    text-align: center;
    margin-bottom: 2.5rem;
    position: relative;
    z-index: 2;
}

.logo-container {
    width: 100px;
    height: 100px;
    margin: 0 auto 1.5rem;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    position: relative;
}

.logo-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.register-title {
    font-size: 2.2rem;
    font-weight: 800;
    color: #2c3e50;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.register-subtitle {
    color: #6c757d;
    font-size: 1.1rem;
    margin: 0;
    font-weight: 500;
}

/* Register Form */
.register-form {
    position: relative;
    z-index: 2;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.8rem;
    font-size: 1rem;
}

.input-wrapper {
    position: relative;
}

.form-input {
    width: 100%;
    padding: 15px 20px 15px 50px;
    border: 2px solid rgba(255, 107, 107, 0.2);
    border-radius: 25px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
}

.form-input:focus {
    border-color: #ff6b6b;
    box-shadow: 0 0 0 0.2rem rgba(255, 107, 107, 0.25);
    background: white;
    outline: none;
}

.textarea-input {
    padding: 15px 20px 15px 50px;
    resize: vertical;
    min-height: 100px;
}

.input-icon {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1.1rem;
    z-index: 3;
}

.textarea-icon {
    top: 20px;
    transform: none;
}

/* Form Actions */
.form-actions {
    margin-top: 2.5rem;
    text-align: center;
}

.register-btn {
    width: 100%;
    max-width: 300px;
    padding: 15px 30px;
    background: linear-gradient(135deg, #ff6b6b 0%, #4ecdc4 100%);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: 800;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
}

.register-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.register-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(255, 107, 107, 0.6);
}

.register-btn:hover::before {
    left: 100%;
}

.register-btn:active {
    transform: translateY(-1px);
}

/* Form Links */
.form-links {
    margin-top: 2rem;
    text-align: center;
}

.back-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
    border: 2px solid rgba(108, 117, 125, 0.2);
}

.back-link:hover {
    background: rgba(108, 117, 125, 0.2);
    border-color: rgba(108, 117, 125, 0.4);
    color: #495057;
    text-decoration: none;
    transform: translateY(-2px);
}

/* Register Footer */
.register-footer {
    text-align: center;
    margin-top: 2rem;
    position: relative;
    z-index: 2;
}

.footer-text {
    color: #6c757d;
    font-size: 0.9rem;
    margin: 0;
    font-weight: 500;
}

/* Responsive Design */
@media (max-width: 768px) {
    .daily-register-container {
        padding: 1rem 0;
    }
    
    .register-card {
        padding: 2rem;
        margin: 1rem;
    }
    
    .register-title {
        font-size: 1.8rem;
    }
    
    .logo-container {
        width: 80px;
        height: 80px;
    }
    
    .form-input {
        padding: 12px 15px 12px 45px;
    }
    
    .textarea-input {
        padding: 12px 15px 12px 45px;
    }
}

@media (max-width: 576px) {
    .register-card {
        padding: 1.5rem;
    }
    
    .register-title {
        font-size: 1.5rem;
    }
    
    .register-btn {
        padding: 12px 25px;
        font-size: 1rem;
    }
    
    .form-group {
        margin-bottom: 1rem;
    }
}

/* Animation Classes */
.fade-in {
    animation: fadeIn 1s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.slide-in {
    animation: slideIn 0.8s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}
</style>