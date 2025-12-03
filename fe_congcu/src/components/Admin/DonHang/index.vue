<template>
    <div class="row">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4>Đơn Hàng</h4>
                <!-- <button v-on:click="xuatExcelDsDonHang()" class="btn btn-success "><i class="fa-regular fa-file-excel"></i> Xuất
                    Excel</button> -->
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Mã Đơn Hàng</th>
                                <th>Tên Sản Phẩm</th>
                                <!-- <th>Tên Đại Lý</th> -->
                                <th>Tên Người Nhận</th>
                                <th>Số Điện Thoại</th>
                                <th>Địa Chỉ</th>
                                <th>Tổng Tiền Thanh Toán</th>
                                <th>Thanh Toán</th>
                                <th>Tình Trạng Đơn Hàng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(v, k) in groupedOrders" :key="v.ma_don_hang" class="align-middle">
                                <th>{{ k + 1 }}</th>
                                <td class="text-center">{{ v.ma_don_hang }}</td>
                                <td>{{ v.ten_san_pham }}</td>
                                <!-- <td>{{ v.ten_doanh_nghiep }}</td> -->
                                <td>{{ v.ten_nguoi_nhan }}</td>
                                <td class="text-center">{{ v.so_dien_thoai }}</td>
                                <td>{{ v.dia_chi }}</td>
                                <td class="text-end">{{ v.thanh_tien }}</td>
                                <td class="text-center">
                                    <button v-if="v.is_thanh_toan == 1" class="btn btn-success w-100">Đã Thanh
                                        Toán</button>
                                    <button v-else class="btn btn-danger w-100">Chưa Thanh Toán</button>
                                </td>
                                <td class="text-center">
                                    <button v-if="v.tinh_trang == 0" class="btn btn-success w-100">Đã Đặt Hàng</button>
                                    <button v-else-if="v.tinh_trang == 1" class="btn btn-warning w-100">Đang Xử
                                        Lý</button>
                                    <button v-else-if="v.tinh_trang == 2" class="btn btn-info w-100">Đang Vận
                                        Chuyển</button>
                                    <button v-else-if="v.tinh_trang == 3" class="btn btn-primary w-100">Đã Giao</button>
                                    <button v-else class="btn btn-danger w-100">Đã Hủy</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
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
            list: [],
        }
    },
    computed: {
        groupedOrders() {
            const map = new Map();

            this.list.forEach((item) => {
                const key = item.ma_don_hang;
                if (!map.has(key)) {
                    map.set(key, {
                        ...item,
                        ten_san_pham: [item.ten_san_pham],
                        thanh_tien: Number(item.thanh_tien) || 0,
                    });
                } else {
                    const current = map.get(key);
                    current.ten_san_pham.push(item.ten_san_pham);
                    const currentTotal = Number(current.thanh_tien) || 0;
                    const newValue = Number(item.thanh_tien) || 0;
                    current.thanh_tien = currentTotal + newValue;
                }
            });

            return Array.from(map.values()).map((item) => {
                return {
                    ...item,
                    ten_san_pham: item.ten_san_pham.join(', '),
                }
            });
        }
    },
    mounted() {
        this.layData();
    },
    methods: {
        layData() {
            axios
                .get("http://127.0.0.1:8000/api/admin/lich-su-don-hang", {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    this.list = res.data.data;
                })
        },
        xuatExcelDsDonHang()
        {
            axios
                .get('http://127.0.0.1:8000/api/admin/don-hang/xuat-excel-don-hang', {
                    responseType: 'blob',
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status == false) {
                        this.$toast.error(res.data.message);
                    }
                    const url = window.URL.createObjectURL(new Blob([res.data]));
                    const link = document.createElement('a');
                    link.href = url;
                    link.setAttribute('download', 'don_hang.xlsx');
                    document.body.appendChild(link);
                    link.click();
                });
        },
    },
}
</script>
<style></style>