<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Xác định xem người dùng có quyền gửi yêu cầu này không.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Xác thực các trường yêu cầu.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'parent_id' => 'nullable|numeric',
            'description' => 'nullable|string|max:5000',
            'sort_order' => 'required|integer|min:0',
            'status' => 'required|in:0,1',
        ];
    }

    /**
     * Tùy chỉnh thông báo lỗi xác thực.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'Tên danh mục là bắt buộc.',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
            'parent_id.numeric' => 'Danh mục cha không hợp lệ.',
            'thumbnail.image' => 'File phải là hình ảnh.',
            'thumbnail.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif.',
            'thumbnail.max' => 'Kích thước hình ảnh tối đa là 2MB.',
            'description.max' => 'Mô tả không được vượt quá 5000 ký tự.',
            'sort_order.required' => 'Thứ tự sắp xếp là bắt buộc.',
            'sort_order.integer' => 'Thứ tự sắp xếp phải là số nguyên.',
            'sort_order.min' => 'Thứ tự sắp xếp không được nhỏ hơn 0.',
            'status.required' => 'Trạng thái là bắt buộc.',
            'status.in' => 'Trạng thái không hợp lệ. Chỉ có thể là 0 (Không kích hoạt) hoặc 1 (Kích hoạt).'
        ];
    }

    /**
     * Xác định các thuộc tính được hiển thị trong báo cáo lỗi.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'name' => 'Tên danh mục',
            'parent_id' => 'Danh mục cha',
            'sort_order' => 'Sắp xếp',
            'thumbnail' => 'Hình ảnh',
            'description' => 'Mô tả',
            'status' => 'Trạng thái'
        ];
    }
}
