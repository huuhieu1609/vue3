<template>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <div>
        <div class="cart-container">
        <div class="cart-header">
            <div class="header-content">
                <h1 class="cart-title">
                    <i class="fa-solid fa-shopping-cart me-3"></i>
                    Giỏ Hàng Của Tôi
                </h1>
                <p class="cart-subtitle">Quản lý sản phẩm trong giỏ hàng</p>
            </div>
        </div>

        <div class="cart-content">
            <div class="row">
                <div class="col-lg-8">
                    <div class="cart-card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="search-box">
                                        <i class="fa-solid fa-search search-icon"></i>
                                        <input type="text" class="search-input" placeholder="Tìm kiếm sản phẩm...">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="select-all">
                                        <label class="select-all-label">
                                            <input v-on:click="doiCheck()" v-model="checked" :checked="checked"
                                                class="form-check-input me-2" type="checkbox">
                                            <span class="select-all-text">Chọn tất cả</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="cart-items">
                            <div v-for="(value, index) in list_gio_hang" :key="index" class="cart-item">
                                <div class="item-checkbox">
                                    <input v-model="value.dang_chon" @change="tinhTongTien()"
                                        v-on:click="doiDangChon(value)" class="form-check-input"
                                        :checked="value.dang_chon" type="checkbox">
                                </div>
                                
                                <div class="item-image">
                                    <img :src="value.hinh_anh" :alt="value.ten_san_pham" class="product-image">
                                </div>
                                
                                <div class="item-details">
                                    <h5 class="product-name">{{ value.ten_san_pham }}</h5>
                                    <p class="agent-name">{{ value.ten_doanh_nghiep }}</p>
                                    <div class="price-info">
                                        <span class="unit-price">{{ formatVND(value.don_gia) }}</span>
                                    </div>
                                </div>
                                
                                <div class="item-quantity">
                                    <div class="quantity-controls">
                                        <button v-on:click="tru(value)" class="quantity-btn minus-btn">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>
                                        <input v-on:change="capNhat(value)" type="number" class="quantity-input"
                                            v-model="value.so_luong" min="1">
                                        <button v-on:click="cong(value)" class="quantity-btn plus-btn">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="item-total">
                                    <span class="total-price">{{ formatVND(value.thanh_tien) }}</span>
                                </div>
                                
                                <div class="item-notes">
                                    <input v-on:change="capNhat(value)" v-model="value.ghi_chu" type="text"
                                        class="notes-input" placeholder="Ghi chú...">
                                </div>
                                
                                <div class="item-actions">
                                    <button v-on:click="xoaGioHang(value)" class="delete-btn">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="checkout-card">
                        <div class="checkout-header">
                            <h3 class="checkout-title">
                                <i class="fa-solid fa-credit-card me-2"></i>
                                Thanh Toán
                            </h3>
                        </div>

                        <div class="checkout-content">
                            <div class="address-section">
                                <label class="section-label">
                                    <i class="fa-solid fa-map-marker-alt me-2"></i>
                                    Địa chỉ giao hàng
                                </label>
                                <select v-model="id_dia_chi" class="address-select">
                                    <option value="">Chọn địa chỉ</option>
                                    <template v-for="(value, index) in list_dia_chi" :key="index">
                                        <option :value="value.id">
                                            {{ value.ten_nguoi_nhan }} - {{ value.so_dien_thoai }} - {{ value.dia_chi }}
                                        </option>
                                    </template>
                                </select>
                            </div>

                            <div class="voucher-section">
                                <label class="section-label">
                                    <i class="fa-solid fa-ticket me-2"></i>
                                    Mã giảm giá
                                </label>
                                <div class="voucher-input-group">
                                    <input v-model="code" type="text" class="voucher-input" placeholder="Nhập mã giảm giá">
                                    <button v-on:click="apDungCode()" class="voucher-btn">
                                        <i class="fa-solid fa-check"></i>
                                        Áp dụng
                                    </button>
                                </div>
                            </div>

                            <div class="payment-section">
                                <label class="section-label">
                                    <i class="fa-solid fa-credit-card me-2"></i>
                                    Phương thức thanh toán
                                </label>
                                <div class="payment-options">
                                    <label class="payment-option">
                                        <input v-model="phuong_thuc" value="0" type="radio" name="payment">
                                        <span class="payment-label">
                                            <i class="fa-solid fa-credit-card"></i>
                                            Thanh toán online
                                        </span>
                                    </label>
                                    <label class="payment-option">
                                        <input v-model="phuong_thuc" value="1" type="radio" name="payment">
                                        <span class="payment-label">
                                            <i class="fa-solid fa-money-bill"></i>
                                            Thanh toán COD
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="summary-section">
                                <div class="summary-item">
                                    <span class="summary-label">Tổng tiền hàng:</span>
                                    <span class="summary-value">{{ formatVND(tong_tien) }}</span>
                                </div>
                                <div class="summary-item discount">
                                    <span class="summary-label">Tiền giảm:</span>
                                    <span class="summary-value">-{{ formatVND(tien_giam) }}</span>
                                </div>
                                <div class="summary-total">
                                    <span class="total-label">Tổng thanh toán:</span>
                                    <span class="total-value">{{ formatVND(tong_tien - tien_giam) }}</span>
                                </div>
                            </div>

                            <button v-on:click="muaHang()" class="checkout-btn">
                                <i class="fa-solid fa-shopping-cart me-2"></i>
                                Đặt hàng ngay
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</template>
<script>
import axios from 'axios'
export default {
    data() {
        return {
            list_gio_hang: [],
            list_dia_chi: [],
            tong_tien: 0,
            tien_giam: 0,
            id_dia_chi: null,
            code: '',
            checked: 0,
            phuong_thuc: '',
        }
    },
    mounted() {
        this.layDataGioHang();
        this.layDiaChi();
    },
    methods: {
        doiCheck() {
            if (this.checked) {
                this.checked = 0
                this.list_gio_hang.forEach((value) => {
                    value.dang_chon = 0;
                });
            } else {
                this.checked = 1
                this.list_gio_hang.forEach((value) => {
                    value.dang_chon = 1;
                });
            }
            this.tinhTongTien();
        },
        doiDangChon(payload) {
            this.list_gio_hang.forEach((value, key) => {
                if (value.id == payload.id) {
                    value.dang_chon = !value.dang_chon;
                }
            });
        },
        muaHang() {
            var list = [];
            this.list_gio_hang.forEach((v, k) => {
                if (v.dang_chon == 1) {
                    list.push(v.id);
                }
            });
            var payload = {
                'id_dia_chi': this.id_dia_chi,
                'tong_tien': this.tong_tien,
                'ma_code_giam': this.code,
                'so_tien_giam': this.tien_giam,
                'so_tien_thanh_toan': this.tong_tien - this.tien_giam,
                'ds_mua_sp': this.list_gio_hang,
                'id_dia_chi_khach_hang': this.id_dia_chi,
                'list_san_pham_can_mua': list,
                'phuong_thuc': this.phuong_thuc,
            };
            axios
                .post("http://127.0.0.1:8000/api/khach-hang/don-hang/create", payload, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.layDataGioHang();
                        this.tien_giam = 0;
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        formatVND(number) {
            return new Intl.NumberFormat('vi-VI', { style: 'currency', currency: 'VND' }).format(number);
        },
        tinhTongTien() {
            var tong = 0;
            this.list_gio_hang.forEach((value, key) => {
                if (value.dang_chon == 1) {
                    tong += value.thanh_tien;
                }
            });
            this.tong_tien = tong;
        },
        // Vì dựa vào thông tin đăng nhập => axios => header  => trên BE $user = Auth::sanctum
        apDungCode() {
            var payload = {
                'code': this.code
            };
            axios
                .post("http://127.0.0.1:8000/api/ma-giam-gia/kiem-tra", payload)
                .then((res) => {
                    if (res.data.status) {
                        var coupon = res.data.coupon;
                        // Vì mã giảm giá chỉ hoạt động với đơn hàng đã mua > tổi thiếu
                        if (this.tong_tien >= coupon.don_hang_toi_thieu) {
                            if (coupon.loai_giam_gia == 1) {
                                // giảm trực tiếp trên tiền. Nếu như so_giam_gia = 10K thì sẽ giảm luôn 10K
                                this.tien_giam = coupon.so_giam_gia;
                            } else {
                                this.tien_giam = Math.min(coupon.so_giam_gia * this.tong_tien / 100, coupon.so_tien_toi_da);
                            }
                            var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + 'Đơn hàng đã cập nhật giảm giá' + '<span>';
                            this.$toast.success(thong_bao);
                        } else {
                            var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + 'Đơn hàng chưa đủ điều kiện' + '<span>';
                            this.$toast.warning(thong_bao);
                            this.tien_giam = 0;
                        }
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                        this.tien_giam = 0;
                    }
                });
        },
        layDataGioHang() {
            axios
                .get("http://127.0.0.1:8000/api/khach-hang/gio-hang/data", {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    this.list_gio_hang = res.data.data;
                    // this.list_gio_hang.forEach((value) => {
                    //     value.dang_chon = 0;
                    // });
                    this.list_gio_hang.forEach((value, key) => {
                        if (value.id == this.$route.params.id_chi_tiet) {
                            value.dang_chon = 1;
                        }
                    });
                    this.list_gio_hang = [...this.list_gio_hang];
                    this.tinhTongTien();
                })
        },
        layDiaChi() {
            axios
                .get("http://127.0.0.1:8000/api/khach-hang/dia-chi/data", {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    this.list_dia_chi = res.data.data;
                });
        },
        xoaGioHang(payload) {
            axios
                .post("http://127.0.0.1:8000/api/khach-hang/gio-hang/delete", payload, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.layDataGioHang();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        capNhat(payload) {
            axios
                .post("http://127.0.0.1:8000/api/khach-hang/gio-hang/update", payload, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.layDataGioHang();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        tru(value) {
            value.so_luong = value.so_luong * 1 - 1;
            if (value.so_luong < 1) {
                var message = "Số lượng mua tối thiểu phải là 1 sản phẩm."
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + message + '<span>';
                this.$toast.warning(thong_bao);
                value.so_luong = 1;
                this.capNhat(value)
            } else {
                this.capNhat(value)
            }
        },
        cong(value) {
            value.so_luong = value.so_luong * 1 + 1;
            this.capNhat(value)
        },
    },
}
</script>
<style scoped>
/* Cart Container */
.cart-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 2rem 0;
}

/* Cart Header */
.cart-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem 0;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
}

.cart-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(255, 255, 255, 0.1) 0%, transparent 100%);
    z-index: 1;
}

.header-content {
    position: relative;
    z-index: 2;
    text-align: center;
}

.cart-title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 1rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.cart-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    margin: 0;
}

/* Cart Content */
.cart-content {
    position: relative;
    z-index: 2;
}

/* Cart Card */
.cart-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    overflow: hidden;
    margin-bottom: 2rem;
}

.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem 2rem;
    border: none;
}

/* Search Box */
.search-box {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    z-index: 3;
}

.search-input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 2px solid rgba(255, 255, 255, 0.2);
    border-radius: 25px;
    background: rgba(255, 255, 255, 0.9);
    color: #2c3e50;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.search-input:focus {
    border-color: rgba(255, 255, 255, 0.5);
    box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
    background: white;
    outline: none;
}

.search-input::placeholder {
    color: #6c757d;
}

/* Select All */
.select-all {
    text-align: right;
}

.select-all-label {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    cursor: pointer;
    font-weight: 600;
    color: white;
}

.select-all-text {
    font-size: 1.1rem;
}

/* Cart Items */
.cart-items {
    padding: 0;
}

.cart-item {
    display: flex;
    align-items: center;
    padding: 1.5rem 2rem;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    background: white;
}

.cart-item:hover {
    background: rgba(102, 126, 234, 0.02);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.cart-item:last-child {
    border-bottom: none;
}

/* Item Components */
.item-checkbox {
    margin-right: 1rem;
}

.item-image {
    margin-right: 1.5rem;
}

.product-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.product-image:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.item-details {
    flex: 1;
    margin-right: 1.5rem;
}

.product-name {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.5rem;
    line-height: 1.3;
}

.agent-name {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.price-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.unit-price {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.9rem;
}

/* Quantity Controls */
.item-quantity {
    margin-right: 1.5rem;
}

.quantity-controls {
    display: flex;
    align-items: center;
    background: #f8f9fa;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.quantity-btn {
    width: 40px;
    height: 40px;
    border: none;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    cursor: pointer;
}

.quantity-btn:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: scale(1.1);
}

.quantity-input {
    width: 60px;
    height: 40px;
    border: none;
    text-align: center;
    font-weight: 700;
    background: white;
    color: #2c3e50;
}

.quantity-input:focus {
    outline: none;
    box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.25);
}

/* Item Total */
.item-total {
    margin-right: 1.5rem;
    text-align: center;
}

.total-price {
    font-size: 1.3rem;
    font-weight: 800;
    color: #28a745;
    background: rgba(40, 167, 69, 0.1);
    padding: 8px 16px;
    border-radius: 20px;
    display: inline-block;
}

/* Item Notes */
.item-notes {
    margin-right: 1.5rem;
    flex: 1;
}

.notes-input {
    width: 100%;
    padding: 8px 12px;
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: 15px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.notes-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    outline: none;
}

/* Item Actions */
.item-actions {
    display: flex;
    align-items: center;
}

.delete-btn {
    width: 45px;
    height: 45px;
    border: none;
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    cursor: pointer;
}

.delete-btn:hover {
    background: linear-gradient(135deg, #c82333 0%, #a71e2a 100%);
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
}

/* Checkout Card */
.checkout-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    overflow: hidden;
    position: sticky;
    top: 2rem;
}

.checkout-header {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 1.5rem 2rem;
    text-align: center;
}

.checkout-title {
    font-size: 1.5rem;
    font-weight: 800;
    margin: 0;
}

.checkout-content {
    padding: 2rem;
}

/* Sections */
.address-section,
.voucher-section,
.payment-section {
    margin-bottom: 2rem;
}

.section-label {
    display: block;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.address-select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.9);
    font-size: 1rem;
    transition: all 0.3s ease;
}

.address-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    outline: none;
}

/* Voucher Section */
.voucher-input-group {
    display: flex;
    gap: 0.5rem;
}

.voucher-input {
    flex: 1;
    padding: 12px 15px;
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: 15px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.voucher-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    outline: none;
}

.voucher-btn {
    padding: 12px 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 15px;
    font-weight: 700;
    transition: all 0.3s ease;
    cursor: pointer;
}

.voucher-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

/* Payment Options */
.payment-options {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.payment-option {
    display: flex;
    align-items: center;
    cursor: pointer;
    padding: 1rem;
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: 15px;
    transition: all 0.3s ease;
}

.payment-option:hover {
    border-color: #667eea;
    background: rgba(102, 126, 234, 0.05);
}

.payment-option input[type="radio"] {
    margin-right: 1rem;
    transform: scale(1.2);
}

.payment-label {
    display: flex;
    align-items: center;
    font-weight: 600;
    color: #2c3e50;
}

.payment-label i {
    margin-right: 0.5rem;
    font-size: 1.2rem;
}

/* Summary Section */
.summary-section {
    background: rgba(102, 126, 234, 0.05);
    padding: 1.5rem;
    border-radius: 15px;
    margin-bottom: 2rem;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding: 0.5rem 0;
}

.summary-item.discount {
    color: #28a745;
}

.summary-label {
    font-weight: 600;
    color: #6c757d;
}

.summary-value {
    font-weight: 700;
    color: #2c3e50;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    border-top: 2px solid rgba(102, 126, 234, 0.2);
    margin-top: 1rem;
}

.total-label {
    font-size: 1.2rem;
    font-weight: 800;
    color: #2c3e50;
}

.total-value {
    font-size: 1.5rem;
    font-weight: 800;
    color: #28a745;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Checkout Button */
.checkout-btn {
    width: 100%;
    padding: 15px 30px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: 800;
    font-size: 1.2rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(40, 167, 69, 0.4);
    cursor: pointer;
}

.checkout-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.checkout-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(40, 167, 69, 0.6);
}

.checkout-btn:hover::before {
    left: 100%;
}

.checkout-btn:active {
    transform: translateY(-1px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .cart-container {
        padding: 1rem 0;
    }
    
    .cart-title {
        font-size: 2rem;
    }
    
    .cart-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .item-details {
        margin-right: 0;
        margin-bottom: 1rem;
    }
    
    .item-quantity,
    .item-total,
    .item-notes,
    .item-actions {
        margin-right: 0;
        margin-bottom: 1rem;
    }
    
    .checkout-card {
        position: static;
        margin-top: 2rem;
    }
}

@media (max-width: 576px) {
    .cart-header {
        padding: 2rem 0;
    }
    
    .cart-title {
        font-size: 1.5rem;
    }
    
    .checkout-content {
        padding: 1.5rem;
    }
    
    .voucher-input-group {
        flex-direction: column;
    }
    
    .payment-options {
        gap: 0.5rem;
    }
}

/* Animation Classes */
.fade-in {
    animation: fadeIn 0.8s ease-out;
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

.slide-in {
    animation: slideIn 0.6s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}
</style>
