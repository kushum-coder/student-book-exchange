<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    /**
     * Anyone who reaches this page is logged in (checked by the route).
     * Owner checks happen in the BookPolicy.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:20', 'regex:/^[0-9Xx-]+$/'],
            'condition' => ['required', Rule::in(array_keys(Book::CONDITIONS))],
            'listing_type' => ['required', Rule::in(array_keys(Book::LISTING_TYPES))],
            'price' => ['nullable', 'required_if:listing_type,sell', 'numeric', 'min:0', 'max:100000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Friendlier error messages.
     */
    public function messages(): array
    {
        return [
            'price.required_if' => 'Please enter a price for books you are selling.',
            'isbn.regex' => 'ISBN can only contain numbers, X and dashes.',
            'image.max' => 'The photo must be smaller than 2 MB.',
        ];
    }
}