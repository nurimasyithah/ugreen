<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

trait ResourceFormatter
{
    /**
     * Format data untuk view dengan object access
     */
    public function formatCollectionForView($data, string $resourceClass, string $lang = null, Request $request = null): array
    {
        $request = $request ?: request();

        // Jika data kosong
        if (empty($data)) {
            return [];
        }

        // Jika data adalah collection atau array (banyak item)
        if (is_iterable($data) && !($data instanceof JsonResource)) {
            return collect($data)->map(function ($item) use ($resourceClass, $lang, $request) {
                // ✅ Single resource creation
                $resource = new $resourceClass($item, $lang);
                $array = $resource->toArray($request);

                // ✅ Convert to object untuk object access (->)
                return $this->arrayToObject($array);
            })->toArray();
        }

        // Jika data adalah single item
        $resource = new $resourceClass($data, $lang);
        $array = $resource->toArray($request);

        // ✅ Convert to object
        return $this->arrayToObject($array);
    }

    /**
     * Convert array ke object secara recursive
     */
    private function arrayToObject($array)
    {
        if (is_array($array)) {
            $obj = new \stdClass();
            foreach ($array as $key => $value) {
                if (is_array($value)) {
                    // ✅ Recursive convert untuk nested arrays
                    $obj->$key = collect($value)->map(function($item) {
                        return $this->arrayToObject($item);
                    })->toArray();
                } else {
                    $obj->$key = $value;
                }
            }
            return $obj;
        }
        return $array;
    }

    /**
     * Alternative: Format untuk array access
     */
    public function formatCollectionForViewAsArray($data, string $resourceClass, string $lang = null, Request $request = null): array
    {
        $request = $request ?: request();

        if (empty($data)) {
            return [];
        }

        if (is_iterable($data) && !($data instanceof JsonResource)) {
            return collect($data)->map(function ($item) use ($resourceClass, $lang, $request) {
                $resource = new $resourceClass($item, $lang);
                return $resource->toArray($request);
            })->toArray();
        }

        $resource = new $resourceClass($data, $lang);
        return $resource->toArray($request);
    }
}
