<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $products = ['SKP', 'FEX', 'SAM', 'DEV', 'WEB', 'API', 'CRM', 'ERP', 'APP', 'SYS'];
        $amounts = [69.90, 254.55, 1023.99, 450.00, 750.50, 1200.00, 89.99, 199.99, 350.00, 500.00];

        $buyerNips = [
            '7999412438', '7591468915', '5342758116', '1222442897', '9876543210',
            '1234567890', '5555666777', '9999888777', '1111222333', '4444555666',
            '7777888999', '2222333444', '6666777888', '3333444555', '8888999000'
        ];

        $issueDate = $this->faker->dateTimeBetween('-2 years', 'now');
        $saleDate = $this->faker->dateTimeBetween($issueDate, 'now');

        return [
            'invoice_number' => 'F/' . $this->faker->unique()->numberBetween(1, 9999),
            'buyer_nip' => $this->faker->randomElement($buyerNips),
            'seller_nip' => '7582058098', // Domyślny NIP sprzedającego
            'product_name' => $this->faker->randomElement($products),
            'net_amount' => $this->faker->randomElement($amounts),
            'issue_date' => $issueDate,
            'sale_date' => $saleDate,
        ];
    }
}
