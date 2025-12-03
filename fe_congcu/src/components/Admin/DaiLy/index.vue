<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6><b>DANH SÁCH ĐẠI LÝ</b></h6>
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
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Tên Doanh Nghiệp</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Số Điện Thoại</th>
                                <th class="text-center">Ngày Sinh</th>
                                <th class="text-center"> Tên Đại Diện</th>
                                <th class="text-center">Mã Số Thuế</th>
                                <th class="text-center">Địa Chỉ Kinh Doanh</th>
                                <th class="text-center">Tình Trạng</th>
                                <th class="text-center">VIP</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(value, index) in list_dai_ly" :key="index">
                                <tr class="text-center">
                                    <th class="align-middle text-center">{{ index + 1 }}</th>
                                    <td class="align-middle">{{ value.ten_doanh_nghiep }}</td>
                                    <td class="align-middle">{{ value.email }}</td>
                                    <td class="align-middle">{{ value.so_dien_thoai }}</td>
                                    <td class="align-middle text-center">{{ value.ngay_sinh }}</td>
                                    <td class="align-middle"> {{ value.ho_va_ten }}</td>
                                    <td class="align-middle">{{ value.ma_so_thue }}</td>
                                    <td class="align-middle">{{ value.dia_chi_kinh_doanh }}</td>
                                    <td class="align-middle text-center">
                                        <button v-on:click="changeTrangThai(value)" v-if="value.is_active == 1" class="btn btn-success w-100">Đã Kích
                                            Hoạt</button>
                                        <button v-on:click="changeTrangThai(value)" v-else class="btn btn-danger w-100">Chưa Kích Hoạt</button>
                                    </td>
                                    <td class="align-middle text-center">
                                        <button v-on:click="changeVip(value)" v-if="value.is_vip == 1" class="btn btn-success w-100">Mở</button>
                                        <button v-on:click="changeVip(value)" v-else class="btn btn-danger w-100">Đóng</button>
                                    </td>
                                    <td class="align-middle text-center">
                                        <button v-on:click="Object.assign(edit_dai_ly, value)"
                                            class="btn btn-primary me-2" data-bs-toggle="modal"
                                            data-bs-target="#capnhatDM">Cập nhật</button>
                                        <button v-on:click="del_dai_ly = value" class="btn btn-danger"
                                            data-bs-toggle="modal" data-bs-target="#delModal">Xóa</button>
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
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Thêm Mới Đại Lý</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label>Tên Đại Diện</label>
                            <input v-model="create_dai_ly.ho_va_ten" @input="validateField('ho_va_ten')" type="text" class="form-control mt-2">
                            <div v-if="errorsCreate.ho_va_ten" class="text-danger small mt-1">{{ errorsCreate.ho_va_ten }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Email</label>
                            <input v-on:blur="checkMail()" v-model="create_dai_ly.email" @input="validateField('email')" type="email"
                                class="form-control mt-2">
                            <div v-if="errorsCreate.email" class="text-danger small mt-1">{{ errorsCreate.email }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Số Điện Thoại</label>
                            <input v-model="create_dai_ly.so_dien_thoai" @input="validateField('so_dien_thoai')" type="tel" class="form-control mt-2">
                            <div v-if="errorsCreate.so_dien_thoai" class="text-danger small mt-1">{{ errorsCreate.so_dien_thoai }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Ngày Sinh</label>
                            <input v-model="create_dai_ly.ngay_sinh" @input="validateField('ngay_sinh')" type="date" class="form-control mt-2">
                            <div v-if="errorsCreate.ngay_sinh" class="text-danger small mt-1">{{ errorsCreate.ngay_sinh }}</div>
                        </div>
                        <!-- <div class="mb-2">
                            <label>Password</label>
                            <input v-model="create_dai_ly.password" type="text" class="form-control mt-2">
                        </div> -->
                        <div class="mb-2">
                            <label>Tên Doanh Nghiệp</label>
                            <input v-model="create_dai_ly.ten_doanh_nghiep" @input="validateField('ten_doanh_nghiep')" type="text" class="form-control mt-2">
                            <div v-if="errorsCreate.ten_doanh_nghiep" class="text-danger small mt-1">{{ errorsCreate.ten_doanh_nghiep }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Mã Số Thuế</label>
                            <input v-model="create_dai_ly.ma_so_thue" @input="validateField('ma_so_thue')" type="text" class="form-control mt-2">
                            <div v-if="errorsCreate.ma_so_thue" class="text-danger small mt-1">{{ errorsCreate.ma_so_thue }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Địa Chỉ Kinh Doanh</label>
                            <input v-model="create_dai_ly.dia_chi_kinh_doanh" @input="validateField('dia_chi_kinh_doanh')" type="text" class="form-control mt-2">
                            <div v-if="errorsCreate.dia_chi_kinh_doanh" class="text-danger small mt-1">{{ errorsCreate.dia_chi_kinh_doanh }}</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button v-if="is_them_moi == 0" class="btn btn-danger" disabled>Thêm Mới</button>
                        <button v-else v-on:click="themMoiDaiLy()" class="btn btn-primary" data-bs-dismiss="modal">Thêm Mới</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="delModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Xóa Đại Lý</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger" role="alert">
                            Bạn có chắc muốn xóa đại lý <b class="text-danger">{{ del_dai_ly.ho_va_ten }}</b> này
                            không?
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button v-on:click="xoaDaiLy()" type="button" class="btn btn-primary"
                            data-bs-dismiss="modal">Xác
                            nhận</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="capnhatDM" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Cập nhật Đại Lý</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label>Tên Đại Diện</label>
                            <input v-model="edit_dai_ly.ho_va_ten" @input="validateField('ho_va_ten', true)" type="text" class="form-control mt-2">
                            <div v-if="errorsEdit.ho_va_ten" class="text-danger small mt-1">{{ errorsEdit.ho_va_ten }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Email</label>
                            <input v-model="edit_dai_ly.email" @input="validateField('email', true)" type="email" class="form-control mt-2">
                            <div v-if="errorsEdit.email" class="text-danger small mt-1">{{ errorsEdit.email }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Số Điện Thoại</label>
                            <input v-model="edit_dai_ly.so_dien_thoai" @input="validateField('so_dien_thoai', true)" type="tel" class="form-control mt-2">
                            <div v-if="errorsEdit.so_dien_thoai" class="text-danger small mt-1">{{ errorsEdit.so_dien_thoai }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Ngày Sinh</label>
                            <input v-model="edit_dai_ly.ngay_sinh" @input="validateField('ngay_sinh', true)" type="date" class="form-control mt-2">
                            <div v-if="errorsEdit.ngay_sinh" class="text-danger small mt-1">{{ errorsEdit.ngay_sinh }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Tên Doanh Nghiệp</label>
                            <input v-model="edit_dai_ly.ten_doanh_nghiep" @input="validateField('ten_doanh_nghiep', true)" type="text" class="form-control mt-2">
                            <div v-if="errorsEdit.ten_doanh_nghiep" class="text-danger small mt-1">{{ errorsEdit.ten_doanh_nghiep }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Mã Số Thuế</label>
                            <input v-model="edit_dai_ly.ma_so_thue" @input="validateField('ma_so_thue', true)" type="text" class="form-control mt-2">
                            <div v-if="errorsEdit.ma_so_thue" class="text-danger small mt-1">{{ errorsEdit.ma_so_thue }}</div>
                        </div>
                        <div class="mb-2">
                            <label>Địa Chỉ Kinh Doanh</label>
                            <input v-model="edit_dai_ly.dia_chi_kinh_doanh" @input="validateField('dia_chi_kinh_doanh', true)" type="text" class="form-control mt-2">
                            <div v-if="errorsEdit.dia_chi_kinh_doanh" class="text-danger small mt-1">{{ errorsEdit.dia_chi_kinh_doanh }}</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button v-on:click="capnhatDaiLy()" type="button" class="btn btn-primary"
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
            list_dai_ly: [],
            create_dai_ly: {},
            del_dai_ly: {},
            is_them_moi: 0,
            edit_dai_ly: {},
            errorsCreate: {},
            errorsEdit: {},
        }
    },
    mounted() {
        this.layDataDaiLy();
    },
    methods: {
        isValidEmail(email) {
            const re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(".+"))@(([^<>()[\]\\.,;:\s@\"]+\.)+[^<>()[\]\\.,;:\s@\"]{2,})$/i;
            return re.test(String(email).toLowerCase());
        },
        checkMail() {
            axios
                .post("http://127.0.0.1:8000/api/admin/dai-ly/check-mail", this.create_dai_ly, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        this.is_them_moi = res.data.status;
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        // clear server-unique error if any
                        if (this.errorsCreate.email && this.errorsCreate.email.includes('tồn tại')) {
                            delete this.errorsCreate.email;
                        }
                    } else {
                        // backend might return message explaining duplicate email
                        if (res.data.message) {
                            this.errorsCreate.email = res.data.message;
                        }
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + (res.data.message || 'Lỗi') + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        validateField(field, isEdit = false) {
            const target = isEdit ? this.edit_dai_ly : this.create_dai_ly;
            const errors = isEdit ? this.errorsEdit : this.errorsCreate;
            const val = (target[field] || '').toString().trim();
            // clear existing
            if (errors[field]) delete errors[field];

            switch (field) {
                case 'ho_va_ten':
                    if (!val) errors[field] = 'Họ và tên không được để trống';
                    else if (val.length < 3) errors[field] = 'Họ và tên phải có ít nhất 3 ký tự';
                    break;
                case 'email':
                    if (!val) errors[field] = 'Email không được để trống';
                    else if (!this.isValidEmail(val)) errors[field] = 'Email không đúng định dạng';
                    else if (val.length > 255) errors[field] = 'Email không được vượt quá 255 ký tự';
                    break;
                case 'so_dien_thoai':
                    if (!val) errors[field] = 'Số điện thoại không được để trống';
                    else if (val.replace(/\D/g, '').length < 10) errors[field] = 'Số điện thoại không được ít hơn 10 ký tự';
                    break;
                case 'ngay_sinh':
                    if (!val) errors[field] = 'Không được để trống ngày tháng';
                    break;
                case 'ten_doanh_nghiep':
                    if (!val) errors[field] = 'Không được để trống tên doanh nghiệp';
                    else if (val.length < 3) errors[field] = 'Tên doanh nghiệp phải có ít nhất 3 ký tự';
                    break;
                case 'ma_so_thue':
                    if (!val) errors[field] = 'Không được để trống mã số thuế';
                    else if (val.length < 10) errors[field] = 'Mã số thuế phải có ít nhất 10 ký tự';
                    else if (val.length > 13) errors[field] = 'Mã số thuế phải có ít hơn 14 ký tự';
                    break;
                case 'dia_chi_kinh_doanh':
                    if (!val) errors[field] = 'Không được để trống địa chỉ kinh doanh';
                    break;
                default:
                    break;
            }
        },
        validateAllCreate() {
            const fields = ['ho_va_ten', 'email', 'so_dien_thoai', 'ngay_sinh', 'ten_doanh_nghiep', 'ma_so_thue', 'dia_chi_kinh_doanh'];
            fields.forEach(f => this.validateField(f, false));
            return Object.keys(this.errorsCreate).length === 0;
        },
        validateAllEdit() {
            const fields = ['ho_va_ten', 'email', 'so_dien_thoai', 'ngay_sinh', 'ten_doanh_nghiep', 'ma_so_thue', 'dia_chi_kinh_doanh'];
            fields.forEach(f => this.validateField(f, true));
            return Object.keys(this.errorsEdit).length === 0;
        },
        layDataDaiLy() {
            axios
                .get("http://127.0.0.1:8000/api/admin/dai-ly/data", {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    this.list_dai_ly = res.data.data;
                })
        },
        themMoiDaiLy() {
            if (!this.validateAllCreate()) {
                this.$toast.error('Vui lòng sửa lỗi trước khi gửi');
                return;
            }

            axios
                .post("http://127.0.0.1:8000/api/admin/dai-ly/create", this.create_dai_ly, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.create_dai_ly = {};
                        this.errorsCreate = {};
                        this.layDataDaiLy();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        capnhatDaiLy() {
            if (!this.validateAllEdit()) {
                this.$toast.error('Vui lòng sửa lỗi trước khi gửi');
                return;
            }

            axios
                .post("http://127.0.0.1:8000/api/admin/dai-ly/update", this.edit_dai_ly, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.errorsEdit = {};
                        this.layDataDaiLy();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        xoaDaiLy() {
            axios
                .post("http://127.0.0.1:8000/api/admin/dai-ly/delete", this.del_dai_ly, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.layDataDaiLy();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },

        changeTrangThai(value) {
            axios
                .post("http://127.0.0.1:8000/api/admin/dai-ly/doi-trang-thai", value, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.layDataDaiLy();
                    } else {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.error(thong_bao);
                    }
                })
        },
        xuatExcelDsDaiLy()
        {
            axios
                .get('http://127.0.0.1:8000/api/admin/dai-ly/xuat-excel-dai-ly', {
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
                    link.setAttribute('download', 'dai_ly.xlsx');
                    document.body.appendChild(link);
                    link.click();
                });
        },
        changeVip(value) {
            axios
                .post("http://127.0.0.1:8000/api/admin/dai-ly/doi-trang-thai-vip", value, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("token_nhan_vien")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        var thong_bao = '<b>Thông báo</b><span style="margin-top: 5px">' + res.data.message + '<span>';
                        this.$toast.success(thong_bao);
                        this.layDataDaiLy();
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