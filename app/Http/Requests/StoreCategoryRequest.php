<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'parent_id' => 'nullable|numeric|exists:category,id,deleted_at,NULL',
            'description' => 'nullable|string|max:5000',
            'sort_order' => 'required|integer|min:0',
            'status' => 'required|in:0,1',
            'created_by' => 'nullable|numeric',
            'updated_by' => 'nullable|numeric'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên danh mục là bắt buộc',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự',
            'thumbnail.required' => 'Vui lòng chọn hình ảnh',
            'thumbnail.image' => 'File phải là hình ảnh',
            'thumbnail.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif',
            'thumbnail.max' => 'Kích thước hình ảnh tối đa là 2MB',
            'parent_id.numeric' => 'Danh mục cha không hợp lệ',
            'parent_id.exists' => 'Danh mục cha không tồn tại hoặc đã bị xóa',
            'description.max' => 'Mô tả không được vượt quá 5000 ký tự',
            'sort_order.required' => 'Thứ tự sắp xếp là bắt buộc',
            'sort_order.integer' => 'Thứ tự sắp xếp phải là số nguyên',
            'sort_order.min' => 'Thứ tự sắp xếp không được nhỏ hơn 0',
            'status.required' => 'Trạng thái là bắt buộc',
            'status.in' => 'Trạng thái không hợp lệ'
        ];
    }
}
