<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    /** @use HasFactory<\Database\Factories\InvoiceFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_number',
        'buyer_nip',
        'seller_nip',
        'product_name',
        'net_amount',
        'issue_date',
        'sale_date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'net_amount' => 'decimal:2',
        'issue_date' => 'date',
        'sale_date' => 'date',
    ];

    /**
     * Scope for searching invoices
     */
    public function scopeSearch($query, $search)
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('invoice_number', 'like', "%{$search}%")
              ->orWhere('buyer_nip', 'like', "%{$search}%")
              ->orWhere('seller_nip', 'like', "%{$search}%")
              ->orWhere('product_name', 'like', "%{$search}%");
        });
    }

    /**
     * Scope for ordering by latest
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
