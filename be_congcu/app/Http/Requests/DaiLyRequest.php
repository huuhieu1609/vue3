<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DaiLyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ho_va_ten' => ['required', 'string', 'min:3'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:dai_lys,email'],
            'so_dien_thoai' => ['required', 'string', 'min:10'],
            'ngay_sinh' => ['required', 'date'],
            'ten_doanh_nghiep' => ['required', 'string', 'min:3'],
            'ma_so_thue' => ['required', 'string', 'min:10', 'max:13'],
            'dia_chi_kinh_doanh' => ['required', 'string'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ho_va_ten.required' => 'Họ và tên không được để trống',
            'ho_va_ten.min' => 'Họ và tên phải có ít nhất 3 ký tự',

            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
            'email.unique' => 'Email đã tồn tại',

            'email.max' => 'Email không được vượt quá 255 ký tự',

            'so_dien_thoai.required' => 'Số điện thoại không được để trống',
            'so_dien_thoai.min' => 'Số điện thoại không được ít hơn 10 ký tự',

            'ngay_sinh.required' => 'Không được để trống ngày tháng',

            'ten_doanh_nghiep.required' => 'Không được để trống tên doanh nghiệp',
            'ten_doanh_nghiep.min' => 'Tên doanh nghiệp phải có ít nhất 3 ký tự',

            'ma_so_thue.required' => 'Không được để trống mã số thuế',
            'ma_so_thue.min' => 'Mã số thuế phải có ít nhất 10 ký tự',
            'ma_so_thue.max' => 'Mã số thuế phải có ít hơn 14 ký tự',

            'dia_chi_kinh_doanh.required' => 'Không được để trống địa chỉ kinh doanh',
        ];
    }
}
