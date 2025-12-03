<template>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <div class="category-page-container">
        <!-- Header Section -->
        <div class="category-header-section mb-5">
            <div class="container-fluid">
                <div class="category-header-card">
                    <div class="row align-items-center">
                        <div class="col-lg-4">
                            <div class="header-content">
                                <h2 class="page-title">
                                    <i class="fa-solid fa-grid-2 me-2"></i>
                                    Danh Mục Sản Phẩm
                                </h2>
                                <p class="page-subtitle">Khám phá các sản phẩm theo danh mục</p>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="filter-controls">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="search-box">
                                            <i class="fa-solid fa-magnifying-glass search-icon"></i>
                                            <input v-model="search_tag" type="text" class="search-input" placeholder="Tìm kiếm sản phẩm...">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="sort-dropdown">
                                            <button class="sort-btn" data-bs-toggle="dropdown">
                                                <i class="fa-solid fa-arrow-down-short-wide me-2"></i>
                                                Sắp xếp
                                                </button>
                                            <ul class="dropdown-menu">
                                                <li><a @click="sort = 1" class="dropdown-item" href="#">Giá tăng dần</a></li>
                                                <li><a @click="sort = 2" class="dropdown-item" href="#">Giá giảm dần</a></li>
                                                </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="price-filter">
                                            <button class="price-btn" data-bs-toggle="dropdown">
                                                <i class="fa-solid fa-dollar-sign me-2"></i>
                                                Khoảng giá
                                                </button>
                                            <div class="dropdown-menu price-dropdown">
                                                <div class="price-inputs">
                                                    <div class="row g-2">
                                                        <div class="col-5">
                                                            <input v-model="begin" class="form-control" placeholder="Từ" type="number">
                                                                        </div>
                                                        <div class="col-2 text-center">
                                                            <span class="price-separator">-</span>
                                                                        </div>
                                                        <div class="col-5">
                                                            <input v-model="end" class="form-control" placeholder="Đến" type="number">
                                                                </div>
                                                            </div>
                                                        </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="products-section">
            <div class="container-fluid">
                <div class="products-grid">
                    <div v-for="(value, index) in sxandgido" :key="index" class="product-card">
                        <router-link :to="`/chi-tiet-san-pham/` + value.id + `-` + value.slug_san_pham">
                        <div class="product-image-wrapper">
                            <img v-bind:src="value.hinh_anh" class="product-image" alt="Product">
                            <div class="product-badge">
                                <span v-if="value.is_flash_sale == 1" class="badge bg-warning">Sale</span>
                                <span v-if="value.is_noi_bat == 1" class="badge bg-danger">Nổi Bật</span>
                       </div>
                        </div>
                        <div class="product-info">
                            <h6 class="product-title">
                          
                                    {{ value.ten_san_pham }}
                           
                        </h6>
                            <p class="product-tag">{{ value.tag }}</p>
                            <div class="product-rating">
                                <div class="stars">
                                    <i v-for="items in value.sao_danh_gia" :key="items" class="fa-solid fa-star text-warning"></i>
                                    <i v-for="items in (5 - value.sao_danh_gia)" :key="items" class="fa-regular fa-star"></i>
                                </div>
                                <span class="rating-text">4.2(182)</span>
                            </div>
                            <div class="product-price">
                                <span class="old-price">{{ value.gia_ban }}</span>
                                <span class="new-price">{{ value.gia_khuyen_mai }}</span>
                            </div>
                        </div>
                    </router-link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import axios from 'axios';
export default {
    props: ['id_danh_muc', 'slug_danh_muc'],
    data() {
        return {
            id_danh_muc: this.$route.params.id_danh_muc,
            list_san_pham: [],
            sort : 1, // Quy ước là 1 sx giá tăng dần, 2 sẽ là giảm dần
            search_tag : '',
            begin : 0,
            end : 10000,
        }
    },
    beforeRouteUpdate(to, from, next) {
        this.id_danh_muc = to.params.id_danh_muc;
        this.layThongTinSanPhamTuDanhMuc();
        next();
    },
    mounted() {
        this.layThongTinSanPhamTuDanhMuc();
    },
    methods: {
        layThongTinSanPhamTuDanhMuc() {
            axios
                .get('http://127.0.0.1:8000/api/thong-tin-san-pham-tu-danh-muc/' + this.id_danh_muc)
                .then((res) => {
                    if (res.data.status) {
                        this.list_san_pham = res.data.data;
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                        this.$router.push('/');
                    }
                })
        },
    },
    computed: {
        sxandgido() {
            return this.list_san_pham
                       .sort((a, b) => {
                          if(this.sort == 1) {
                            return a.gia_khuyen_mai - b.gia_khuyen_mai;
                          } else {
                            return b.gia_khuyen_mai - a.gia_khuyen_mai;
                          }
                       })
                       .filter((value, index) => {
                           return (this.search_tag === '' || value.tag.toLowerCase().includes(this.search_tag.toLowerCase()))
                                && value.gia_khuyen_mai >= this.begin && value.gia_khuyen_mai <= this.end;
                       });

        }
    }
}
</script>
<style scoped>
/* Global Styles */
.category-page-container {
    position: relative;
    overflow-x: hidden;
    padding: 2rem 0;
}

.category-page-container::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.02) 0%, rgba(118, 75, 162, 0.02) 50%, rgba(255, 107, 107, 0.02) 100%);
    z-index: -1;
    pointer-events: none;
}

/* Header Section */
.category-header-section {
    margin-bottom: 3rem;
}

.category-header-card {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 25px;
    padding: 2.5rem;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    position: relative;
}

.category-header-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    opacity: 0.3;
    z-index: 1;
    border-radius: 25px;
}

.header-content {
    position: relative;
    z-index: 2;
}

.page-title {
    font-size: 2.2rem;
    font-weight: 800;
    color: #2c3e50;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.page-subtitle {
    color: #6c757d;
    font-size: 1.1rem;
    margin: 0;
    font-weight: 500;
}

/* Filter Controls */
.filter-controls {
    position: relative;
    z-index: 2;
}

.search-box {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1rem;
    z-index: 3;
}

.search-input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: 25px;
    background: rgba(255, 255, 255, 0.9);
    font-size: 0.95rem;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.search-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    background: white;
    outline: none;
}

.sort-dropdown, .price-filter {
    position: relative;
}

.sort-btn, .price-btn {
    width: 100%;
    padding: 12px 20px;
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: 25px;
    background: rgba(255, 255, 255, 0.9);
    color: #2c3e50;
    font-weight: 600;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    justify-content: center;
}

.sort-btn:hover, .price-btn:hover {
    border-color: #667eea;
    background: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
}

.dropdown-menu {
    border: none;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.95);
    padding: 1rem;
}

.dropdown-item {
    border-radius: 10px;
    padding: 10px 15px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.dropdown-item:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: translateX(5px);
}

.price-dropdown {
    min-width: 300px;
}

.price-inputs {
    padding: 1rem;
}

.price-separator {
    font-size: 1.2rem;
    font-weight: 600;
    color: #6c757d;
    line-height: 2.5;
}

/* Products Grid */
.products-section {
    margin-top: 2rem;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.product-card {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    border: 1px solid rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
}

.product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.03) 0%, rgba(118, 75, 162, 0.03) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 1;
}

.product-card:hover {
    transform: translateY(-15px) scale(1.05);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25);
    border-color: rgba(102, 126, 234, 0.3);
}

.product-card:hover::before {
    opacity: 1;
}

.product-card:hover::after {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(45deg, #667eea, #764ba2, #ff6b6b, #667eea);
    border-radius: 27px;
    z-index: -1;
    animation: borderGlow 2s linear infinite;
}

@keyframes borderGlow {
    0% {
        background: linear-gradient(45deg, #667eea, #764ba2, #ff6b6b, #667eea);
        background-size: 400% 400%;
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

.product-image-wrapper {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    filter: brightness(0.95) contrast(1.05);
}

.product-card:hover .product-image {
    transform: scale(1.1) rotate(2deg);
    filter: brightness(1.1) contrast(1.15);
}

.product-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    z-index: 2;
}

.product-badge .badge {
    font-size: 0.8rem;
    font-weight: 700;
    padding: 8px 12px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.product-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-card:hover .product-overlay {
    opacity: 1;
}

.quick-view-btn {
    border-radius: 30px;
    padding: 12px 30px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.9rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #ff6b6b 100%);
    background-size: 200% 200%;
    border: none;
    color: white;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    animation: buttonGradient 3s ease-in-out infinite;
}

@keyframes buttonGradient {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

.quick-view-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.quick-view-btn:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 12px 25px rgba(102, 126, 234, 0.6);
    animation-play-state: paused;
}

.quick-view-btn:hover::before {
    left: 100%;
}

.product-info {
    padding: 1.5rem;
    position: relative;
    z-index: 2;
}

.product-title {
    margin-bottom: 0.8rem;
    line-height: 1.4;
}

.product-title a {
    color: #2c3e50;
    text-decoration: none;
    font-weight: 700;
    font-size: 1rem;
    transition: color 0.3s ease;
}

.product-title a:hover {
    color: #667eea;
    text-decoration: none;
}

.product-tag {
    color: #6c757d;
    font-size: 0.85rem;
    margin-bottom: 1rem;
    font-style: italic;
}

.product-rating {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1rem;
}

.stars {
    display: flex;
    gap: 2px;
}

.rating-text {
    font-size: 0.9rem;
    color: #6c757d;
    font-weight: 500;
}

.product-price {
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

.old-price {
    text-decoration: line-through;
    color: #6c757d;
    font-size: 0.9rem;
    font-weight: 500;
}

.new-price {
    color: #dc3545;
    font-weight: 800;
    font-size: 1.2rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .category-header-card {
        padding: 1.5rem;
    }
    
    .page-title {
        font-size: 1.8rem;
    }
    
    .filter-controls .row {
        flex-direction: column;
    }
    
    .filter-controls .col-md-4,
    .filter-controls .col-md-3,
    .filter-controls .col-md-5 {
        width: 100%;
        margin-bottom: 1rem;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.5rem;
    }
}

@media (max-width: 576px) {
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    .product-image-wrapper {
        height: 200px;
    }
    
    .category-header-card {
        padding: 1rem;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
}

/* Animation Classes */
.fade-in {
    animation: fadeIn 1s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.slide-in-left {
    animation: slideInLeft 1s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px) rotate(-5deg);
    }
    to {
        opacity: 1;
        transform: translateX(0) rotate(0deg);
    }
}

.slide-in-right {
    animation: slideInRight 1s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px) rotate(5deg);
    }
    to {
        opacity: 1;
        transform: translateX(0) rotate(0deg);
    }
}
</style>