<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('order_number'),
                TextEntry::make('customer_id')
                    ->numeric(),
                TextEntry::make('coupon_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('subtotal')
                    ->numeric(),
                TextEntry::make('discount_amount')
                    ->numeric(),
                TextEntry::make('shipping_cost')
                    ->money(),
                TextEntry::make('tax_amount')
                    ->numeric(),
                TextEntry::make('total')
                    ->numeric(),
                TextEntry::make('shipping_full_name'),
                TextEntry::make('shipping_phone'),
                TextEntry::make('shipping_address_line_1'),
                TextEntry::make('shipping_address_line_2')
                    ->placeholder('-'),
                TextEntry::make('shipping_city'),
                TextEntry::make('shipping_state')
                    ->placeholder('-'),
                TextEntry::make('shipping_postal_code'),
                TextEntry::make('shipping_country'),
                TextEntry::make('payment_method')
                    ->badge(),
                TextEntry::make('payment_status'),
                TextEntry::make('transaction_id')
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('tracking_number')
                    ->placeholder('-'),
                TextEntry::make('customer_notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('admin_notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Order $record): bool => $record->trashed()),
            ]);
    }
}
