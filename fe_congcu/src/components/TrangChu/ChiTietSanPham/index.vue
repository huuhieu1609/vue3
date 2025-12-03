<template>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <div class="product-detail-container">
        <!-- Product Main Section -->
        <div class="product-main-section mb-5">
            <div class="container-fluid">
                <div class="product-detail-card">
                    <div class="row g-4">
                        <!-- Product Image -->
                        <div class="col-lg-5">
                            <div class="product-image-section">
                                <img v-bind:src="san_pham.hinh_anh" class="product-main-image" alt="Product">
                                    <div class="product-badge">
                                        <span v-if="san_pham.is_flash_sale == 1" class="badge bg-warning">Sale</span>
                                        <span v-if="san_pham.is_noi_bat == 1" class="badge bg-danger">Nổi Bật</span>
                                   </div>
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="col-lg-7">
                            <div class="product-info-section">
                                <div class="product-header">
                                    <h1 class="product-title">{{ san_pham.ten_san_pham }}</h1>
                                    <div class="product-rating-section">
                                        <div class="rating-stars">
                                            <i class="fa-solid fa-star text-warning"></i>
                                            <i class="fa-solid fa-star text-warning"></i>
                                            <i class="fa-solid fa-star text-warning"></i>
                                            <i class="fa-solid fa-star text-warning"></i>
                                            <i class="fa-regular fa-star text-warning"></i>
                                        </div>
                                        <span class="rating-count">{{ dem }} đánh giá</span>
                                        <span class="order-count">
                                            <i class="fa-solid fa-shopping-cart me-1"></i>
                                            {{ order }} đã bán
                                        </span>
                                    </div>
                            </div>

                                <div class="product-pricing">
                                    <div class="price-container">
                                        <span class="old-price">{{ san_pham.gia_ban }}</span>
                                        <span class="current-price">{{ san_pham.gia_khuyen_mai }}</span>
                                    </div>
                                </div>

                                <div class="product-description">
                                    <p class="description-text">{{ san_pham.mo_ta_ngan }}</p>
                                </div>

                                <div class="product-options">
                                    <div class="quantity-section">
                                        <label class="quantity-label">Số lượng</label>
                                        <div class="quantity-controls">
                                            <button @click="tru()" class="quantity-btn">
                                                <i class="fa-solid fa-minus"></i>
                                            </button>
                                            <input v-model="san_pham.so_luong_mua" @change="doi()" type="number" 
                                                   class="quantity-input" min="1" :max="san_pham.so_luong">
                                            <button @click="cong()" class="quantity-btn">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>

                                   
                                </div>

                                <div class="product-actions">
                                    <button @click="muaNgay()" class="btn-buy-now">
                                        <i class="fa-solid fa-bolt me-2"></i>
                                        Mua ngay
                                    </button>
                                    <button @click="themGioHang()" class="btn-add-cart">
                                        <i class="fa-solid fa-cart-plus me-2"></i>
                                        Thêm vào giỏ hàng
                                    </button>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Details Tabs -->
        <div class="product-tabs-section">
            <div class="container-fluid">
                <div class="product-tabs-card">
                    <div class="tabs-navigation">
                        <button class="tab-btn active" data-tab="description">
                            <i class="fa-solid fa-file-text me-2"></i>
                            Mô tả sản phẩm
                        </button>
                        <button class="tab-btn" data-tab="reviews">
                            <i class="fa-solid fa-star me-2"></i>
                            Đánh giá ({{ dem }})
                        </button>
                                    </div>

                    <div class="tabs-content">
                        <!-- Description Tab -->
                        <div class="tab-panel active" id="description">
                            <div class="description-content">
                                <div class="description-header">
                                    <div class="section-chip">
                                        <i class="fa-solid fa-circle-info me-2"></i>
                                        Thông tin chi tiết
                                    </div>
                                    <p class="section-subtitle">
                                        {{ san_pham.mo_ta_ngan }}
                                    </p>
                                </div>
                                <div class="description-body">
                                    <div class="description-scroll">
                                        <p class="description-text">
                                            {{ san_pham.mo_ta_chi_tiet }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reviews Tab -->
                        <div class="tab-panel" id="reviews">
                            <div class="reviews-content">
                                <div class="review-form">
                                    <h3 class="content-title">Viết đánh giá</h3>
                                    <div class="review-input-group">
                                        <input v-model="danh_gia.noi_dung" @keyup.enter="themDanhGia()" 
                                               type="text" class="review-input" placeholder="Nhập đánh giá của bạn...">
                                        <button @click="themDanhGia()" class="btn-submit-review">
                                            <i class="fa-solid fa-paper-plane me-2"></i>
                                            Gửi
                                        </button>
                                    </div>
                                </div>

                                <div class="reviews-list">
                                    <h3 class="content-title">Đánh giá khách hàng</h3>
                                    <div class="reviews-container">
                                        <div v-for="(v, k) in list_danh_gia" :key="k" class="review-item">
                                            <div class="review-avatar">
                                                <img v-bind:src="v.hinh_anh" class="avatar-image" alt="User">
                                            </div>
                                            <div class="review-content">
                                                <div class="review-header">
                                                    <h5 class="reviewer-name">{{ v.ho_va_ten }}</h5>
                                                    <div class="review-rating">
                                                        <i class="fa-solid fa-star text-warning"></i>
                                                        <i class="fa-solid fa-star text-warning"></i>
                                                        <i class="fa-solid fa-star text-warning"></i>
                                                        <i class="fa-solid fa-star text-warning"></i>
                                                        <i class="fa-solid fa-star text-warning"></i>
                                                    </div>
                        </div>
                                                <p class="review-text">{{ v.noi_dung }}</p>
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
</template>
<script>
import axios from 'axios';
export default {
    props: ['id_san_pham', 'slug_san_pham'],
    data() {
        return {
            id_san_pham: this.$route.params.id_san_pham,
            san_pham: {},
            list_danh_gia: [],
            danh_gia: {},
            so_danh_gia : 0,
            dem         : 0,
            order       : 0,
        }
    },
    mounted() {
        this.layThongTinSanPham();
        this.getDataCMT();
    },
    methods: {
        themDanhGia() {
            var payload = {
                'noi_dung' : this.danh_gia.noi_dung,
                'id_san_pham' : this.id_san_pham
            }
            axios
                .post('http://127.0.0.1:8000/api/khach-hang/danh-gia/create', payload, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.getDataCMT();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        getDataCMT() {
            var payload = {
                'id_san_pham': this.id_san_pham
            }
            axios
                .post('http://127.0.0.1:8000/api/khach-hang/danh-gia/data', payload)
                .then((res) => {
                    this.list_danh_gia = res.data.data;
                    this.dem = res.data.dem;
                })
        },
        doi() {
            if (this.san_pham.so_luong_mua < 1) {
                var message = "Số lượng mua tối thiểu phải là 1 sản phẩm."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
                this.san_pham.so_luong_mua = 1;
            } else if (this.san_pham.so_luong_mua > this.san_pham.so_luong) {
                this.san_pham.so_luong_mua = this.san_pham.so_luong;
                var message = "Số lượng mua tối đa chỉ được " + this.san_pham.so_luong + " sản phẩm."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
            }
        },
        tru() {
            this.san_pham.so_luong_mua = this.san_pham.so_luong_mua * 1 - 1;
            if (this.san_pham.so_luong_mua < 1) {
                var message = "Số lượng mua tối thiểu phải là 1 sản phẩm."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
                this.san_pham.so_luong_mua = 1;
            }
        },
        cong() {
            this.san_pham.so_luong_mua = this.san_pham.so_luong_mua * 1 + 1;
            if (this.san_pham.so_luong_mua > this.san_pham.so_luong) {
                this.san_pham.so_luong_mua = this.san_pham.so_luong;
                var message = "Số lượng mua tối đa chỉ được " + this.san_pham.so_luong + " sản phẩm."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
            }
        },
        layThongTinSanPham() {
            axios
                .get('http://127.0.0.1:8000/api/chi-tiet-san-pham/' + this.id_san_pham)
                .then((res) => {
                    if (res.data.status) {
                        this.san_pham = res.data.data;
                        this.order = res.data.order;
                        this.san_pham.so_luong_mua = 1;
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                        this.$router.push('/');
                    }
                })
        },
        themGioHang() {
            axios
                .post("http://127.0.0.1:8000/api/khach-hang/gio-hang/create", this.san_pham, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                        this.$router.push('/khach-hang/dang-nhap');
                    }
                })
        },

        muaNgay() {
            axios
                .post("http://127.0.0.1:8000/api/khach-hang/gio-hang/create", this.san_pham, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.$router.push({ name: 'gioHang', params: { id_chi_tiet: res.data.chi_tiet.id } });
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                        this.$router.push('/khach-hang/dang-nhap');
                    }
                })
        }
    },
}
</script>
<style scoped>
/* Global Styles */
.product-detail-container {
    position: relative;
    overflow-x: hidden;
    padding: 2rem 0;
}

.product-detail-container::before {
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

/* Product Main Section */
.product-main-section {
    margin-bottom: 4rem;
}

.product-detail-card {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 30px;
    padding: 3rem;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    position: relative;
    overflow: hidden;
}

.product-detail-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    opacity: 0.3;
    z-index: 1;
}

/* Product Image Section */
.product-image-section {
    position: relative;
    z-index: 2;
}

.product-image-wrapper {
    position: relative;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    background: white;
    padding: 2rem;
}

.product-main-image {
    width: 100%;
    height: 500px;
    object-fit: contain;
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    filter: brightness(0.95) contrast(1.05);
}

.product-image-wrapper:hover .product-main-image {
    transform: scale(1.05);
    filter: brightness(1.1) contrast(1.15);
}

.product-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    z-index: 3;
}

.product-badge .badge {
    font-size: 0.9rem;
    font-weight: 800;
    padding: 10px 15px;
    border-radius: 25px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

/* Product Info Section */
.product-info-section {
    position: relative;
    z-index: 2;
    padding-left: 2rem;
}

.product-header {
    margin-bottom: 2rem;
}

.product-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #2c3e50;
    margin-bottom: 1rem;
    line-height: 1.2;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.product-rating-section {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 1rem;
}

.rating-stars {
    display: flex;
    gap: 3px;
}

.rating-stars i {
    font-size: 1.2rem;
}

.rating-count, .order-count {
    color: #6c757d;
    font-weight: 600;
    font-size: 1rem;
}

.order-count {
    color: #28a745;
}

/* Product Pricing */
.product-pricing {
    margin-bottom: 2rem;
}

.price-container {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.old-price {
    text-decoration: line-through;
    color: #6c757d;
    font-size: 1.2rem;
    font-weight: 500;
}

.current-price {
    color: #dc3545;
    font-weight: 900;
    font-size: 2.2rem;
    text-shadow: 0 2px 4px rgba(220, 53, 69, 0.2);
}

/* Product Description */
.product-description {
    margin-bottom: 2rem;
}

.description-text {
    color: #495057;
    font-size: 1.1rem;
    line-height: 1.6;
    margin: 0;
}

/* Product Options */
.product-options {
    margin-bottom: 2.5rem;
}

.quantity-section, .color-options {
    margin-bottom: 1.5rem;
}

.quantity-section {
    max-width: 320px;
    width: fit-content;
}

.quantity-label, .color-label {
    display: block;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.8rem;
    font-size: 1rem;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 0;
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: 25px;
    overflow: hidden;
    background: white;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    width: fit-content;
    min-width: 160px;
}

.quantity-btn {
    width: 50px;
    height: 50px;
    border: none;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-size: 1.2rem;
    font-weight: 700;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.quantity-btn:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: scale(1.05);
}

.quantity-input {
    width: 100px;
    height: 50px;
    border: none;
    text-align: center;
    font-weight: 700;
    font-size: 1.1rem;
    background: white;
    color: #2c3e50;
}

.quantity-input:focus {
    outline: none;
    box-shadow: none;
}

.color-selector {
    display: flex;
    gap: 1rem;
}

.color-option {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 3px solid transparent;
    position: relative;
}

.color-option:hover {
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.color-option.active {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3);
}

/* Product Actions */
.product-actions {
    display: flex;
    gap: 1.5rem;
}

.btn-buy-now, .btn-add-cart {
    padding: 15px 30px;
    border-radius: 25px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 1rem;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    border: none;
    cursor: pointer;
}

.btn-buy-now {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    color: white;
    box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
    flex: 1;
}

.btn-buy-now:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(255, 107, 107, 0.6);
}

.btn-add-cart {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    flex: 1;
}

.btn-add-cart:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.6);
}

.btn-buy-now::before, .btn-add-cart::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-buy-now:hover::before, .btn-add-cart:hover::before {
    left: 100%;
}

/* Product Tabs Section */
.product-tabs-section {
    margin-top: 3rem;
}

.product-tabs-card {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 25px;
    padding: 2rem;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
}

.tabs-navigation {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
    border-bottom: 2px solid rgba(102, 126, 234, 0.1);
    padding-bottom: 1rem;
}

.tab-btn {
    padding: 12px 25px;
    border: none;
    background: transparent;
    color: #6c757d;
    font-weight: 600;
    font-size: 1rem;
    border-radius: 15px;
    transition: all 0.3s ease;
    cursor: pointer;
    display: flex;
    align-items: center;
}

.tab-btn.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.tab-btn:hover:not(.active) {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
}

.tabs-content {
    position: relative;
}

.tab-panel {
    display: none;
    animation: fadeIn 0.5s ease-in-out;
}

.tab-panel.active {
    display: block;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.content-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 1.5rem;
}

.content-text {
    color: #495057;
    line-height: 1.8;
    font-size: 1.1rem;
}

/* Description Enhancements */
.description-content {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
    border-radius: 24px;
    padding: 2rem;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.8);
    position: relative;
    overflow: hidden;
}

.description-content::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 24px;
    padding: 2px;
    background: linear-gradient(135deg, #667eea, #764ba2, #ff6b6b);
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
            mask-composite: exclude;
    pointer-events: none;
}

.description-header {
    position: relative;
    z-index: 1;
}

.section-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.4rem 1rem;
    border-radius: 999px;
    background: rgba(102, 126, 234, 0.15);
    color: #4c5bd4;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.9rem;
}

.section-subtitle {
    margin-top: 1rem;
    margin-bottom: 0;
    color: #4c4b63;
    font-size: 1rem;
    line-height: 1.6;
}

.description-body {
    margin-top: 1.5rem;
    background: #ffffff;
    border-radius: 18px;
    padding: 1.5rem;
    box-shadow: inset 0 0 0 1px rgba(102, 126, 234, 0.1);
}

.description-scroll {
    max-height: 400px;
    overflow-y: auto;
    padding-right: 1rem;
}

.description-scroll::-webkit-scrollbar {
    width: 8px;
}

.description-scroll::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #667eea, #764ba2);
    border-radius: 999px;
}

.description-text {
    color: #495057;
    line-height: 1.9;
    font-size: 1.05rem;
    text-align: justify;
    column-count: 2;
    column-gap: 2rem;
}

.description-text::first-letter {
    font-size: 2.8rem;
    font-weight: 700;
    float: left;
    line-height: 1;
    padding-right: 0.4rem;
    color: #667eea;
}

/* Review Form */
.review-form {
    margin-bottom: 3rem;
    padding: 2rem;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    border-radius: 20px;
}

.review-input-group {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.review-input {
    flex: 1;
    padding: 15px 20px;
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: 25px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
}

.review-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    outline: none;
}

.btn-submit-review {
    padding: 15px 25px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: 700;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-submit-review:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

/* Reviews List */
.reviews-container {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.review-item {
    display: flex;
    gap: 1.5rem;
    padding: 1.5rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.review-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.review-avatar {
    flex-shrink: 0;
}

.avatar-image {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid rgba(102, 126, 234, 0.2);
}

.review-content {
    flex: 1;
}

.review-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 0.8rem;
}

.reviewer-name {
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
    font-size: 1.1rem;
}

.review-rating {
    display: flex;
    gap: 2px;
}

.review-rating i {
    font-size: 0.9rem;
}

.review-text {
    color: #495057;
    line-height: 1.6;
    margin: 0;
    font-size: 1rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .product-detail-card {
        padding: 1.5rem;
    }
    
    .quantity-section {
        max-width: 240px;
    }
    
    .product-title {
        font-size: 2rem;
    }
    
    .product-info-section {
        padding-left: 0;
        margin-top: 2rem;
    }
    
    .product-actions {
        flex-direction: column;
    }
    
    .tabs-navigation {
        flex-direction: column;
    }
    
    .review-input-group {
        flex-direction: column;
    }
    
    .review-item {
        flex-direction: column;
        text-align: center;
    }
    
    .description-text {
        column-count: 1;
    }
}

@media (max-width: 576px) {
    .product-detail-card {
        padding: 1rem;
    }
    
    .product-title {
        font-size: 1.5rem;
    }
    
    .current-price {
        font-size: 1.8rem;
    }
    
    .product-main-image {
        height: 300px;
    }
    
    .quantity-section {
        max-width: 200px;
    }
    
    .color-selector {
        justify-content: center;
    }
}
</style>