<template>
    <header>
        <div class="topbar d-flex align-items-center">
            <nav class="navbar navbar-expand">
               <router-link to="/">
                <div class="topbar-logo-header d-flex align-items-center">
                    <div class="logo-container">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                             class="logo-image" alt="TechStore Logo">
                    </div>
                    <div class="brand-info">
                        <h4 class="brand-name">TechStore</h4>
                        <p class="brand-tagline">Công nghệ số 1</p>
                    </div>
                </div>
               </router-link>
                <div class="mobile-toggle-menu"><i class='bx bx-menu'></i></div>
                <div class="search-bar flex-grow-1">
                    <div class="position-relative search-bar-box input-group w-100">
                        <input v-on:keyup.enter="timKiem()" v-model="noi_dung_tim" type="text"
                            class="form-control search-control border border-1 border-secondary radius-30"
                            placeholder="Search..."> <span
                            class="position-absolute top-50 search-show translate-middle-y"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <span class="position-absolute top-50 search-close translate-middle-y"><i
                                class='bx bx-x'></i></span>
                        <button v-on:click="timKiem()" class="btn btn-outline-secondary radius-30" type="button"
                            id="button-addon2">Tìm
                            Kiếm</button>
                    </div>
                </div>
                <template v-if="auth">
                    <div class="top-menu ms-3">
                        <ul class="navbar-nav align-items-center">
                            <li class="nav-item mobile-search-icon">
                                <a class="nav-link" href="#"> <i class='bx bx-search'></i>
                                </a>
                            </li>
                            <li class="nav-item dropdown dropdown-large">
                                <router-link to="/khach-hang/gio-hang">
                                    <a class="nav-link position-relative"> <span class="alert-count">7</span>
                                       <i class="fa-solid fa-cart-shopping"></i>
                                    </a>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                    <div class="user-box dropdown">
                        <a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret" href="#"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                     class="user-img" alt="user avatar">
                            </div>
                            <div class="user-info ps-3">
                                <p class="user-name mb-0">{{ name_kh }}</p>
                                <p class="designattion mb-0">Khách Hàng</p>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <router-link to="/khach-hang/profile">
                                    <a class="dropdown-item" href="/khach-hang/profile">
                                       <i class="fa-solid fa-user"></i><span>Profile</span>
                                    </a>
                                </router-link>
                            </li>
                            <li>
                                <router-link to="/khach-hang/don-hang">
                                    <a class="dropdown-item" href="/khach-hang/don-hang">
                                        <i class="fa-solid fa-box-archive"></i><span>Đơn Hàng</span>
                                    </a>
                                </router-link>
                            </li>
                            <li>
                                <div class="dropdown-divider mb-0"></div>
                            </li>
                            <li><a v-on:click="dangXuat()" class="dropdown-item"><i class="fa-solid fa-right-from-bracket"></i><span>Đăng
                                        Xuất</span></a>
                            </li>
                            <li><a v-on:click="dangXuatAll()" class="dropdown-item"><i class="fa-solid fa-right-from-bracket"></i><span>Đăng Xuất Tất
                                        Cả</span></a>
                            </li>
                        </ul>
                    </div>
                </template>
                <template v-else>
                    <div class="user-box dropdown">
                        <router-link to="/khach-hang/dang-nhap">
                            <button type="button"
                                class="btn btn-outline-dark px-5 radius-30 me-2 d-flex align-items-center"><i
                                    class="fa-regular fa-user me-2"></i>Đăng Nhập</button>
                        </router-link>
                        <router-link to="/khach-hang/dang-ky">
                            <button type="button" class="btn btn-dark px-5 radius-30 d-flex align-items-center"><i
                                    class="fa-solid fa-arrow-right-to-bracket me-2"></i>Đăng Ký</button>
                        </router-link>
                    </div>
                </template>
            </nav>
        </div>
    </header>
</template>
<script>
import axios from 'axios';
export default {
    data() {
        return {
            noi_dung_tim: '',
            auth: false,
            name_kh: '',
        }
    },
    mounted() {
        this.checkLogin();
        this.name_kh = localStorage.getItem('ten_kh')
    },
    methods: {
        dangXuat() {
            axios
                .post('http://127.0.0.1:8000/api/khach-hang/dang-xuat', {}, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.$router.push('/khach-hang/dang-nhap')
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        dangXuatAll() {
            axios
                .get('http://127.0.0.1:8000/api/khach-hang/dang-xuat-tat-ca', {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.$router.push('/khach-hang/dang-nhap')
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        timKiem() {
            this.$router.push({
                name: 'name_tim_kiem',
                params: {
                    thong_tin: this.noi_dung_tim,
                }
            });
        },
        checkLogin() {
            axios
                .get('http://127.0.0.1:8000/api/kiem-tra-khachhang', {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        this.auth = true
                    }
                })
        },
    },
}
</script>
<style scoped>
/* Header Styles */
header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 900;
}

.topbar {
    padding: 1rem 2rem;
    min-height: 80px;
}

/* Logo Container */
.logo-container {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    overflow: hidden;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    position: relative;
}

.logo-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    border-radius: 15px;
}

.logo-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 15px;
    position: relative;
    z-index: 1;
}

/* Brand Info */
.brand-info {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.brand-name {
    color: #2c3e50;
    font-weight: 700;
    font-size: 1.5rem;
    margin: 0;
    text-shadow: 0 1px 2px rgba(255, 255, 255, 0.3);
}

.brand-tagline {
    color: #6c757d;
    font-size: 0.8rem;
    margin: 0;
    font-weight: 400;
}

/* Search Bar */
.search-bar-box {
    max-width: 500px;
    margin: 0 auto;
}

.search-control {
    border-radius: 25px !important;
    border: 2px solid rgba(255, 255, 255, 0.2) !important;
    background: rgba(255, 255, 255, 0.9) !important;
    padding: 12px 20px 12px 45px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.search-control:focus {
    border-color: rgba(255, 255, 255, 0.5) !important;
    box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25) !important;
    background: white !important;
}

.search-show {
    left: 15px;
    color: #667eea;
    font-size: 1.1rem;
}

.search-close {
    right: 15px;
    color: #999;
    cursor: pointer;
}

.btn-outline-secondary {
    border-radius: 25px !important;
    border: 2px solid rgba(255, 255, 255, 0.3) !important;
    color: white !important;
    background: rgba(255, 255, 255, 0.1) !important;
    padding: 10px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-secondary:hover {
    background: rgba(255, 255, 255, 0.2) !important;
    border-color: rgba(255, 255, 255, 0.5) !important;
    transform: translateY(-1px);
}

/* Top Menu */
.top-menu .navbar-nav {
    gap: 1rem;
}

.top-menu .nav-link {
    color: #2c3e50 !important;
    font-size: 1.2rem;
    padding: 10px 15px;
    border-radius: 10px;
    transition: all 0.3s ease;
    position: relative;
    background: rgba(255, 255, 255, 0.8);
}

.top-menu .nav-link:hover {
    background: rgba(255, 255, 255, 0.95);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.alert-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ff4757;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 0.7rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

/* User Box */
.user-box .nav-link {
    color: #2c3e50 !important;
    padding: 8px 15px;
    border-radius: 15px;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
}

.user-box .nav-link:hover {
    background: rgba(255, 255, 255, 1);
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.user-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.user-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-info .user-name {
    color: #2c3e50;
    font-weight: 600;
    font-size: 0.95rem;
}

.user-info .designattion {
    color: #6c757d;
    font-size: 0.8rem;
}

/* Dropdown Menu */
.dropdown-menu {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    padding: 10px 0;
    margin-top: 10px;
    background: white;
}

.dropdown-item {
    padding: 12px 20px;
    color: #333;
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 8px;
    margin: 2px 10px;
}

.dropdown-item:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: translateX(5px);
}

.dropdown-item i {
    margin-right: 10px;
    width: 20px;
    text-align: center;
}

/* Auth Buttons */
.btn-outline-dark {
    border-radius: 25px !important;
    border: 2px solid rgba(44, 62, 80, 0.3) !important;
    color: #2c3e50 !important;
    background: rgba(255, 255, 255, 0.9) !important;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-dark:hover {
    background: rgba(255, 255, 255, 1) !important;
    border-color: rgba(44, 62, 80, 0.5) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.btn-dark {
    border-radius: 25px !important;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border: none !important;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-dark:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

/* Mobile Toggle */
.mobile-toggle-menu {
    color: #2c3e50;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 10px;
    border-radius: 10px;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
}

.mobile-toggle-menu:hover {
    background: rgba(255, 255, 255, 1);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Responsive */
@media (max-width: 768px) {
    .topbar {
        padding: 1rem;
    }
    
    .brand-name {
        font-size: 1.2rem;
    }
    
    .brand-tagline {
        font-size: 0.7rem;
    }
    
    .search-bar-box {
        max-width: 100%;
    }
    
    .logo-container {
        width: 50px;
        height: 50px;
    }
}

@media (max-width: 576px) {
    .topbar-logo-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .brand-info {
        margin-top: 5px;
    }
    
    .user-info {
        display: none;
    }
}
</style>