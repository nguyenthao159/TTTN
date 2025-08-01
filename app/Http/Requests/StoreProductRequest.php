<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Xác định quyền truy cập cho yêu cầu này.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // Cho phép tất cả người dùng (hoặc thay đổi theo quyền)
    }

    /**
     * Lấy các quy tắc xác thực cho yêu cầu.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:category,id',
            'brand_id' => 'required|exists:brand,id',
            'price' => 'required|numeric|min:0',
            'price_sale' => 'nullable|numeric|min:0|lt:price',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'description' => 'nullable|string',
            'detail' => 'required|string',
            'qty' => 'required|integer|min:0',
            'status' => 'required|in:0,1',
        ];
    }

    /**
     * Các thông báo lỗi tuỳ chỉnh.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'Tên sản phẩm là bắt buộc',
            'name.max' => 'Tên sản phẩm không được vượt quá 255 ký tự',
            'category_id.required' => 'Danh mục là bắt buộc',
            'category_id.exists' => 'Danh mục không tồn tại',
            'brand_id.required' => 'Thương hiệu là bắt buộc',
            'brand_id.exists' => 'Thương hiệu không tồn tại',
            'price.required' => 'Giá là bắt buộc',
            'price.numeric' => 'Giá phải là số',
            'price.min' => 'Giá không được âm',
            'price_sale.numeric' => 'Giá khuyến mãi phải là số',
            'price_sale.min' => 'Giá khuyến mãi không được âm',
            'price_sale.lt' => 'Giá khuyến mãi phải nhỏ hơn giá gốc',
            'thumbnail.required' => 'Hình ảnh là bắt buộc',
            'thumbnail.image' => 'File phải là hình ảnh',
            'thumbnail.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif, svg',
            'thumbnail.max' => 'Kích thước hình ảnh không được vượt quá 2MB',
            'detail.required' => 'Chi tiết sản phẩm là bắt buộc',
            'qty.required' => 'Số lượng là bắt buộc',
            'qty.integer' => 'Số lượng phải là số nguyên',
            'qty.min' => 'Số lượng không được âm',
            'status.required' => 'Trạng thái là bắt buộc',
            'status.in' => 'Trạng thái không hợp lệ',
        ];
    }
}
