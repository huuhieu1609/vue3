<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mt-2"><b>DANH SÁCH NHÂN VIÊN</b></h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Thêm Mới
                    </button>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover ">
                        <thead>
                            <tr>
                                <th colspan="100%" class="text-end">
                                    <!-- <button v-on:click="xuatExcelDsDaiLy()" class="btn btn-success"><i class="fa-regular fa-file-excel"></i> Xuất
                                        Excel</button> -->
                                </th>
                            </tr>
                        <tr></tr>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Họ Và Tên</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Số Điện Thoại</th>
                                <th class="text-center">Địa Chỉ</th>
                                <th class="text-center">Quyền</th>
                                <th class="text-center">Tình Trạng</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(value, index) in list_nhan_vien" :key="index">
                                <tr class="text-center">
                                    <th class="align-middle text-center">{{ index + 1 }}</th>
                                    <td class="align-middle">{{ value.ho_va_ten }}</td>
                                    <td class="align-middle">{{ value.email }}</td>
                                    <td class="align-middle">{{ value.so_dien_thoai }}</td>
                                    <td class="align-middle text-center">{{ value.dia_chi }}</td>
                                    <td class="align-middle">{{ value.ten_quyen }}</td>
                                    <td class="align-middle text-center">
                                        <button v-on:click="changeTrangThai(value)" v-if="value.tinh_trang == 1" class="btn btn-success w-100">Hoạt
                                            Động</button>
                                        <button v-on:click="changeTrangThai(value)" v-else class="btn btn-danger w-100">Dừng Hoạt Động</button>
                                    </td>
                                    <td class="align-middle text-center">
                                        <button v-on:click="Object.assign(edit_nhan_vien, value)"
                                            class="btn btn-primary me-2" data-bs-toggle="modal"
                                            data-bs-target="#capnhatDM">Cập nhật</button>
                                        <button v-on:click="handleDeleteClick(value)" 
                                            class="btn btn-danger">Xóa</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Thêm Mới Nhân Viên</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label>Họ Và Tên</label>
                            <input v-model="create_nhan_vien.ho_va_ten" type="text" class="form-control mt-2">
                        </div>
                        <div class="mb-2">
                            <label>Email</label>
                            <input v-on:blur="checkMail()" v-model="create_nhan_vien.email" type="email"
                                class="form-control mt-2">
                        </div>
                        <div class="mb-2">
                            <label>Password</label>
                            <input v-model="create_nhan_vien.password" type="text" class="form-control mt-2">
                        </div>
                        <div class="mb-2">
                            <label>Số Điện Thoại</label>
                            <input v-model="create_nhan_vien.so_dien_thoai" type="tel" class="form-control mt-2">
                        </div>
                        <div class="mb-2">
                            <label>Địa Chỉ</label>
                            <input v-model="create_nhan_vien.dia_chi" type="text" class="form-control mt-2">
                        </div>
                        <div class="mb-2">
                            <label>Quyền</label>
                            <select v-model="create_nhan_vien.id_quyen" class="form-control mt-2">
                                <template v-for="(v,k) in listPhanQuyen" :key="k">
                                    <option v-bind:value="v.id">{{ v.ten_quyen }}</option>
                                </template>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Tình trạng</label>
                            <select v-model="create_nhan_vien.tinh_trang" class="form-control mt-2">
                                <option value="1">Hoạt Động</option>
                                <option value="0">Dừng Hoạt Động</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button v-if="is_them_moi == 0" class="btn btn-danger" disabled>Thêm Mới</button>
                        <button v-else v-on:click="themMoiDaiLy()" class="btn btn-primary">Thêm Mới</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="delModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Xóa Nhân Viên</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div v-if="del_nhan_vien && del_nhan_vien.id === current_nhan_vien_id" class="alert alert-warning" role="alert">
                            <strong>Không thể xóa!</strong> Bạn không thể xóa tài khoản đang đăng nhập.
                        </div>
                        <div v-else class="alert alert-danger" role="alert">
                            Bạn có chắc muốn xóa Nhân Viên <b class="text-danger">{{ del_nhan_vien.ho_va_ten }}</b>
                            này
                            không?
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button v-if="del_nhan_vien && del_nhan_vien.id !== current_nhan_vien_id" 
                            v-on:click="xoaNhanVien()" type="button" class="btn btn-primary"
                            data-bs-dismiss="modal">Xác
                            nhận</button>
                        <button v-else type="button" class="btn btn-danger" disabled>Không thể xóa tài khoản đang đăng nhập</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="capnhatDM" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Cập nhật Nhân Viên</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label>Họ Và Tên</label>
                            <input v-model="edit_nhan_vien.ho_va_ten" type="text" class="form-control mt-2">
                        </div>
                        <div class="mb-2">
                            <label>Email</label>
                            <input v-model="edit_nhan_vien.email" type="email"
                                class="form-control mt-2" readonly style="background-color: #e9ecef; cursor: not-allowed;">
                        </div>
                        <div class="mb-2">
                            <label>Số Điện Thoại</label>
                            <input v-model="edit_nhan_vien.so_dien_thoai" type="tel" class="form-control mt-2">
                        </div>
                        <div class="mb-2">
                            <label>Địa Chỉ</label>
                            <input v-model="edit_nhan_vien.dia_chi" type="text" class="form-control mt-2">
                        </div>
                        <div class="mb-2">
                            <label>Quyền</label>
                            <select v-model="edit_nhan_vien.id_quyen" class="form-control mt-2">
                                <template v-for="(v,k) in listPhanQuyen" :key="k">
                                    <option v-bind:value="v.id">{{ v.ten_quyen }}</option>
                                </template>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Tình trạng</label>
                            <select v-model="edit_nhan_vien.tinh_trang" class="form-control mt-2">
                                <option value="1">Hoạt Động</option>
                                <option value="0">Dừng Hoạt Động</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button v-on:click="capnhatNhanVien()" type="button" class="btn btn-primary"
                            data-bs-dismiss="modal">Cập
                            nhật</button>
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
            list_nhan_vien: [],
            create_nhan_vien: {},
            del_nhan_vien: {},
            is_them_moi: 0,
            edit_nhan_vien: {},
            listPhanQuyen: [],
            current_nhan_vien_id: null
        }
    },
    mounted() {
        this.layDataNhanVien();
        this.layDuLieuPhanQuyen();
        this.getCurrentNhanVienId();
    },
    methods: {
        handleDeleteClick(value) {
            // Kiểm tra nếu là tài khoản đang đăng nhập
            if (this.current_nhan_vien_id && value.id === this.current_nhan_vien_id) {
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">Bạn không được phép xóa tài khoản đang đăng nhập!<span>';
                this.$toast.error(thong_bao);
                return;
            }
            // Nếu không phải tài khoản đang đăng nhập, mở modal xóa
            this.del_nhan_vien = value;
            // Sử dụng $nextTick để đảm bảo DOM đã được cập nhật, sau đó mở modal
            this.$nextTick(() => {
                const modalElement = document.getElementById('delModal');
                if (modalElement) {
                    // Sử dụng Bootstrap Modal API (Bootstrap 5)
                    let modalInstance = null;
                    if (window.bootstrap && window.bootstrap.Modal) {
                        modalInstance = new window.bootstrap.Modal(modalElement);
                    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        modalInstance = new bootstrap.Modal(modalElement);
                    }
                    
                    if (modalInstance) {
                        modalInstance.show();
                    } else {
                        // Fallback: sử dụng jQuery nếu có
                        if (typeof $ !== 'undefined' && $.fn.modal) {
                            $('#delModal').modal('show');
                        } else {
                            // Fallback cuối cùng: trigger click vào button ẩn
                            const triggerBtn = document.createElement('button');
                            triggerBtn.setAttribute('data-bs-toggle', 'modal');
                            triggerBtn.setAttribute('data-bs-target', '#delModal');
                            triggerBtn.style.display = 'none';
                            document.body.appendChild(triggerBtn);
                            triggerBtn.click();
                            setTimeout(() => {
                                document.body.removeChild(triggerBtn);
                            }, 100);
                        }
                    }
                }
            });
        },
        getCurrentNhanVienId() {
            axios
                .get("http://127.0.0.1:8000/api/admin/profile/data", {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.data && res.data.data.id) {
                        this.current_nhan_vien_id = res.data.data.id;
                    }
                })
                .catch((error) => {
                    console.error("Lỗi khi lấy thông tin nhân viên đang đăng nhập:", error);
                });
        },
        layDuLieuPhanQuyen() {
            axios
                .get('http://127.0.0.1:8000/api/admin/phan-quyen/data', {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status == false) {
                        this.$toast.error(res.data.message)
                    }
                    this.listPhanQuyen = res.data.data;
                });
        },
        checkMail() {
            axios
                .post("http://127.0.0.1:8000/api/admin/nhan-vien/check-mail", this.create_nhan_vien, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        this.is_them_moi = res.data.status;
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }

                })
                .catch((errors) => {
                    const listErrors = errors.response.data.errors;
                    Object.values(listErrors).forEach((value) => {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + value + '<span>';
                        this.$toast.error(thong_bao);
                    })
                });
        },
        layDataNhanVien() {
            axios
                .get("http://127.0.0.1:8000/api/admin/nhan-vien/data", {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    this.list_nhan_vien = res.data.data;
                })
        },
        themMoiDaiLy() {
            axios
                .post("http://127.0.0.1:8000/api/admin/nhan-vien/create", this.create_nhan_vien, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.create_nhan_vien = {},
                            this.layDataNhanVien();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
                .catch((errors) => {
                    const listErrors = errors.response.data.errors;
                    Object.values(listErrors).forEach((value) => {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + value + '<span>';
                        this.$toast.error(thong_bao);
                    })
                });
        },
        capnhatNhanVien() {
            axios
                .post("http://127.0.0.1:8000/api/admin/nhan-vien/update", this.edit_nhan_vien, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.layDataNhanVien();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
                .catch((errors) => {
                    const listErrors = errors.response.data.errors;
                    Object.values(listErrors).forEach((value) => {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + value + '<span>';
                        this.$toast.error(thong_bao);
                    })
                });
        },
        xoaNhanVien() {
            // Kiểm tra lại để đảm bảo không xóa tài khoản đang đăng nhập
            if (this.del_nhan_vien && this.del_nhan_vien.id === this.current_nhan_vien_id) {
                var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">Không thể xóa tài khoản đang đăng nhập<span>';
                this.$toast.error(thong_bao);
                return;
            }
            axios
                .post("http://127.0.0.1:8000/api/admin/nhan-vien/delete", this.del_nhan_vien, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.layDataNhanVien();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        xuatExcelDsNhanVien()
      {
         axios
                .get('http://127.0.0.1:8000/api/admin/nhan-vien/xuat-excel-nhan-vien', {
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
                    link.setAttribute('download', 'nhan_vien.xlsx');
                    document.body.appendChild(link);
                    link.click();
                });
      },
        changeTrangThai(value) {
            axios
                .post("http://127.0.0.1:8000/api/admin/nhan-vien/doi-trang-thai", value, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.layDataNhanVien();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
    },
}
</script>
<style></style>