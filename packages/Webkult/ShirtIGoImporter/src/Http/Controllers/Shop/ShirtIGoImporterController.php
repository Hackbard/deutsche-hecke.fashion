<?php

namespace Webkult\ShirtIGoImporter\Http\Controllers\Shop;

use Illuminate\View\View;
use Webkul\Shop\Http\Controllers\Controller;

class ShirtIGoImporterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('shirtigoimporter::shop.index');
    }
}
