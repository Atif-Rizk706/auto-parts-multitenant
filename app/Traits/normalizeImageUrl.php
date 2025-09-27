<?php

namespace App\Traits;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

trait normalizeImageUrl
{


    function normalizeImageUrl($url)
    {
        $baseUrl1 = 'http://demo.fleetcart.envaysoft.com';
        $baseUrl2 = 'https://demo.fleetcart.envaysoft.com';

        if (strpos($url, $baseUrl1) === 0 || strpos($url, $baseUrl2) === 0) {
            return $url;
        }

        return asset($url);
    }

}