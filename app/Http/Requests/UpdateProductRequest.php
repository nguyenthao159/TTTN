<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Xác định quyền truy cập cho yêu cầu này.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // Cho phép tất cả người dùng (hoặc có thể thay đổi theo quyền người dùng)
    }

    /**
     * Lấy các quy tắc xác thực cho yêu cầu.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'category_id'   => 'required|integer|exists:category,id',
            'brand_id'      => 'required|integer|exists:brand,id',
            'name'          => 'required|string|max:1000',
            'content'       => 'required|string',
            'description'   => 'required|string',
            'price_buy'     => 'required|numeric|min:1',
            'price_sale'    => 'nullable|numeric|min:0|lte:price_buy',
            'qty'           => 'required|integer|min:0',
            'thumbnail'     => 'nullable|image|mimes:jpg,jpeg,png,gif,avif,webp|max:2048',
            'status'        => 'required|integer|in:0,1',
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
            'category_id.required' => 'Danh mục sản phẩm là bắt buộc.',
            'category_id.exists'   => 'Danh mục sản phẩm không tồn tại.',
            'brand_id.required'    => 'Thương hiệu sản phẩm là bắt buộc.',
            'brand_id.exists'      => 'Thương hiệu sản phẩm không tồn tại.',
            'name.required'        => 'Tên sản phẩm là bắt buộc.',
            'name.max'            => 'Tên sản phẩm không được vượt quá 1000 ký tự.',
            'content.required'     => 'Nội dung chi tiết sản phẩm là bắt buộc.',
            'description.required' => 'Mô tả sản phẩm là bắt buộc.',
            'price_buy.required'   => 'Giá bán sản phẩm là bắt buộc.',
            'price_buy.min'        => 'Giá bán phải lớn hơn 0.',
            'price_sale.min'       => 'Giá khuyến mãi phải lớn hơn hoặc bằng 0.',
            'price_sale.lte'       => 'Giá khuyến mãi phải nhỏ hơn hoặc bằng giá bán.',
            'qty.required'         => 'Số lượng sản phẩm là bắt buộc.',
            'qty.min'             => 'Số lượng phải lớn hơn hoặc bằng 0.',
            'thumbnail.image'      => 'File phải là hình ảnh.',
            'thumbnail.mimes'      => 'Hình ảnh phải có định dạng: jpg, jpeg, png, gif, avif, webp.',
            'thumbnail.max'        => 'Kích thước hình ảnh không được vượt quá 2MB.',
            'status.required'      => 'Trạng thái sản phẩm là bắt buộc.',
            'status.in'           => 'Trạng thái không hợp lệ.',
        ];
    }
}
