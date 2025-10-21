<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class TableFormatter
{
    public static function formatArrayValue($value, $type, $options = [])
    {
        if (is_array($value)) {
            switch ($type) {
                case 'array_list':
                case 'benefits_list':
                    return self::formatBenefitsList($value, $options);
                case 'array_truncate':
                    return self::formatArrayTruncate($value, $options);
                default:
                    return '<span class="text-sm text-gray-900">' . e(implode(', ', $value)) . '</span>';
            }
        }
        return e($value ?? '');
    }

    public static function formatBenefitsList($value, $options = [])
    {
        $limit = $options['limit'] ?? 3;
        $items = array_slice($value, 0, $limit);
        $hasMore = count($value) > $limit;

        $html = '<div class="space-y-1">';
        foreach ($items as $item) {
            $html .= '<span class="flex flex-col px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-1 mb-1">';
            $html .= '• ' . e($item);
            $html .= '</span>';
        }
        if ($hasMore) {
            $remaining = count($value) - $limit;
            $html .= '<span class="text-xs text-gray-500 italic">+' . $remaining . ' lainnya</span>';
        }
        $html .= '</div>';
        return $html;
    }

    public static function formatArrayTruncate($value, $options = [])
    {
        $limit = $options['limit'] ?? 50;
        $text = implode(', ', $value);
        return '<div class="text-sm text-gray-900 max-w-xs">
                    <p class="leading-relaxed">' . e(Str::limit($text, $limit)) . '</p>
                </div>';
    }

    public static function processTableData($rawTableData, $tableColumns)
    {
        $processedTableData = [];

        foreach ($rawTableData as $item) {
            $row = [];
            foreach ($tableColumns as $column) {
                $value = data_get($item, $column['key']);
                $formattedValue = self::formatValue($value, $column, $item);
                $row[] = $formattedValue;
            }
            $processedTableData[] = $row;
        }

        return $processedTableData;
    }

    private static function formatValue($value, $column, $item)
    {
        return match ($column['type'] ?? 'text') {
            'user' => self::formatUser($value, $column, $item),
            'currency' => self::formatCurrency($value, $column, $item),
            'status' => self::formatStatus($value, $column),
            'date' => self::formatDate($value),
            'product_with_image' => self::formatProductWithImage($value, $column, $item),
            'news_with_image' => self::formatNewsWithImage($value, $column, $item),
            'stock_status' => self::formatStockStatus($value),
            'badge' => self::formatBadge($value, $column),
            'array_list', 'benefits_list' => self::formatArrayValue($value, $column['type'], ['limit' => $column['limit'] ?? 3]),
            'truncated_text' => self::formatTruncatedText($value, $column),
            'news_description' => self::formatNewsDescription($value, $column),

            // ✅ NEW: Transaksi-specific types
            'order_number' => self::formatOrderNumber($value),
            'product_with_qty' => self::formatProductWithQty($value, $column, $item),
            'transaction_status' => self::formatTransactionStatus($value),
            'number' => self::formatNumber($value),

            default => '<span class="text-sm text-gray-900">' . e($value ?? '') . '</span>'
        };
    }

    private static function formatUser($value, $column, $item)
    {
        $subtitleValue = isset($column['subtitle_key']) ? data_get($item, $column['subtitle_key']) : null;
        $initial = strtoupper(substr($value ?? 'U', 0, 1));

        return '<div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                            <span class="text-sm font-medium text-gray-600">' . $initial . '</span>
                        </div>
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">' . e($value ?? 'Unknown') . '</div>
                        ' . ($subtitleValue ? '<div class="text-sm text-gray-500">' . e($subtitleValue) . '</div>' : '') . '
                    </div>
                </div>';
    }

    private static function formatCurrency($value, $column = null, $item = null)
    {
        // Handle case where we need to calculate total from item data
        if ($item && !$value) {
            $harga = data_get($item, 'harga', 0);
            $jumlah = data_get($item, 'jumlah', 0);
            $value = $harga * $jumlah;
        }

        return '<div class="text-sm font-medium text-gray-900">Rp ' . number_format($value ?? 0, 0, ',', '.') . '</div>';
    }

    private static function formatStatus($value, $column)
    {
        return '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium ' .
            ($column['status_colors'][$value] ?? 'bg-gray-100 text-gray-800') . '">
                   <div class="w-2 h-2 ' . ($column['status_dots'][$value] ?? 'bg-gray-400') . ' rounded-full mr-2"></div>
                   ' . ($column['status_labels'][$value] ?? $value) . '
               </span>';
    }

    private static function formatDate($value)
    {
        if (!$value) {
            return '<div class="text-sm text-gray-900">-</div>';
        }

        $date = new \DateTime($value);
        return '<div class="text-sm text-gray-900">' . $date->format('d M Y') . '</div>';
    }

    private static function formatProductWithImage($value, $column, $item)
    {
        return '<div class="flex items-center">
                    <div class="flex-shrink-0 h-12 w-12">
                        <img class="h-12 w-12 rounded-lg object-cover border border-gray-200"
                             src="' . (data_get($item, $column['image_key']) ?: asset('images/nilam.jpg')) . '"
                             alt="' . e($value ?? 'Produk') . '">
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">' . e($value ?? 'Nama tidak tersedia') . '</div>
                        ' . (isset($column['subtitle_key']) ? '<div class="text-sm text-gray-500">' . e(Str::limit(data_get($item, $column['subtitle_key']) ?? 'Deskripsi tidak tersedia', 60)) . '</div>' : '') . '
                    </div>
                </div>';
    }

    private static function formatStockStatus($value)
    {
        return '<div class="flex items-center">
                    <span class="text-sm font-medium text-gray-900">' . ($value ?? 0) . '</span>
                </div>';
    }

    private static function formatBadge($value, $column)
    {
        return '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium ' .
            ($column['badge_color'] ?? 'bg-blue-100 text-blue-800') . '">' . e($value ?: 'Tanpa Kategori') . '</span>';
    }

    private static function formatTruncatedText($value, $column)
    {
        return '<div class="text-sm text-gray-900 max-w-xs truncate">' . e(Str::limit($value ?? '', $column['limit'] ?? 50)) . '</div>';
    }

    private static function formatNewsDescription($value, $column)
    {
        return '<div class="text-sm text-gray-900 max-w-xs">
                    <p class="leading-relaxed">' . e(Str::limit(strip_tags($value ?? 'Deskripsi tidak tersedia'), $column['limit'] ?? 100)) . '</p>
                </div>';
    }

    private static function formatNewsWithImage($value, $column, $item)
    {
        return '<div class="flex items-center">
                    <div class="flex-shrink-0 h-12 w-12">
                        <img class="h-12 w-12 rounded-lg object-cover border border-gray-200"
                             src="' . (data_get($item, $column['image_key']) ?: asset('images/news1.jpg')) . '"
                             alt="' . e($value ?? 'Berita') . '">
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">' . e($value ?? 'Judul tidak tersedia') . '</div>
                    </div>
                </div>';
    }

    // ✅ NEW METHODS untuk Transaksi

    private static function formatOrderNumber($value)
    {
        return '<div class="text-sm text-gray-900">TRX-' . str_pad($value ?? '0', 6, '0', STR_PAD_LEFT) . '</div>';
    }

    private static function formatProductWithQty($value, $column, $item)
    {
        $qtyKey = $column['qty_key'] ?? 'jumlah';
        $qty = data_get($item, $qtyKey, 0);

        return '<div>
                    <div class="text-sm font-medium text-gray-900">' . e($value ?? 'Produk tidak tersedia') . '</div>
                </div>';
    }

    private static function formatTransactionStatus($value)
    {
        $statusMap = [
            'lunas' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800',
            'paid' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800',
            'pending' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800',
            'canceled' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800'
        ];

        $statusLabels = [
            'lunas' => 'Lunas',
            'paid' => 'Dibayar',
            'pending' => 'Menunggu',
            'canceled' => 'Dibatalkan'
        ];

        $class = $statusMap[$value] ?? 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800';
        $label = $statusLabels[$value] ?? ucfirst($value ?? 'Unknown');

        return '<span class="' . $class . '">' . $label . '</span>';
    }

    private static function formatNumber($value)
    {
        return '<div class="text-sm text-gray-900 text-center">' . ($value ?? 0) . '</div>';
    }
}
