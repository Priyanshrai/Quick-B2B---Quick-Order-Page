<?php

if (!function_exists('shop_route')) {
    /**
     * Generate a URL with shop handle parameter
     *
     * @param string $name Route name
     * @param array $parameters Additional parameters
     * @param bool $absolute Generate absolute URL
     * @return string
     */
    function shop_route(string $name, array $parameters = [], bool $absolute = true): string
    {
        $shop = request()->attributes->get('shop') ?? request()->get('currentShop');

        if ($shop) {
            $parameters['handle'] = $shop->handle;
        } elseif (request()->has('handle')) {
            $parameters['handle'] = request()->get('handle');
        }

        return route($name, $parameters, $absolute);
    }
}

if (!function_exists('current_shop')) {
    /**
     * Get the currently authenticated shop
     *
     * @return \App\Models\Shop|null
     */
    function current_shop(): ?\App\Models\Shop
    {
        return request()->attributes->get('shop') ?? request()->get('currentShop');
    }
}

if (!function_exists('shop_url')) {
    /**
     * Generate a URL with shop handle parameter
     *
     * @param string $path URL path
     * @param array $parameters Additional parameters
     * @return string
     */
    function shop_url(string $path, array $parameters = []): string
    {
        $shop = request()->attributes->get('shop') ?? request()->get('currentShop');

        if ($shop) {
            $parameters['handle'] = $shop->handle;
        } elseif (request()->has('handle')) {
            $parameters['handle'] = request()->get('handle');
        }

        return url($path, $parameters);
    }
}
