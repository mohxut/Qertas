<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address' => 'required|string|max:255',
            'payment_method' => 'required|string|max:50',
            'books' => 'required|array|min:1',
            'books.*.book_id' => 'required|integer|distinct|exists:books,id',
            'books.*.quantity' => 'required|integer|min:1',
            'books.*.return_date' => 'required|date_format:Y-m-d|after:today',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                foreach ($this->input('books') as $i => $item) {
                    if ($item['quantity'] > Book::find($item['book_id'])->quantity) {
                        $validator->errors()->add("books.$i.quantity", 'Not enough copies available.');
                    }
                }
            },
        ];
    }
}
