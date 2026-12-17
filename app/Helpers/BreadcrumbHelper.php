<?php

namespace App\Helpers;

class BreadcrumbHelper
{
    public static function get()
    {
        return session('breadcrumbs', []);
    }
}