<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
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
        $invoiceId = $this->route('invoice')?->id;
        $uniqueRule = $invoiceId ? 'unique:invoices,invoice_number,' . $invoiceId : 'unique:invoices,invoice_number';

        return [
            'invoice_number' => 'required|string|' . $uniqueRule . '|max:50',
            'buyer_nip' => 'required|string|size:10|regex:/^[0-9]{10}$/',
            'seller_nip' => 'required|string|size:10|regex:/^[0-9]{10}$/',
            'product_name' => 'required|string|max:255',
            'net_amount' => 'required|numeric|min:0.01|max:999999.99',
            'issue_date' => 'required|date',
            'sale_date' => 'required|date|after_or_equal:issue_date',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'invoice_number.required' => 'Numer faktury jest wymagany.',
            'invoice_number.unique' => 'Faktura o tym numerze już istnieje.',
            'invoice_number.max' => 'Numer faktury nie może być dłuższy niż 50 znaków.',

            'buyer_nip.required' => 'NIP kupującego jest wymagany.',
            'buyer_nip.size' => 'NIP kupującego musi mieć dokładnie 10 cyfr.',
            'buyer_nip.regex' => 'NIP kupującego może zawierać tylko cyfry.',

            'seller_nip.required' => 'NIP sprzedającego jest wymagany.',
            'seller_nip.size' => 'NIP sprzedającego musi mieć dokładnie 10 cyfr.',
            'seller_nip.regex' => 'NIP sprzedającego może zawierać tylko cyfry.',

            'product_name.required' => 'Nazwa produktu jest wymagana.',
            'product_name.max' => 'Nazwa produktu nie może być dłuższa niż 255 znaków.',

            'net_amount.required' => 'Kwota netto jest wymagana.',
            'net_amount.numeric' => 'Kwota netto musi być liczbą.',
            'net_amount.min' => 'Kwota netto musi być większa niż 0.',
            'net_amount.max' => 'Kwota netto nie może przekraczać 999,999.99 PLN.',

            'issue_date.required' => 'Data wystawienia jest wymagana.',
            'issue_date.date' => 'Data wystawienia musi być prawidłową datą.',

            'sale_date.required' => 'Data sprzedaży jest wymagana.',
            'sale_date.date' => 'Data sprzedaży musi być prawidłową datą.',
            'sale_date.after_or_equal' => 'Data sprzedaży nie może być wcześniejsza niż data wystawienia.',
        ];
    }
}
