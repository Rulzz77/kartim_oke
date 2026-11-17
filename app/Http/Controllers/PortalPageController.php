<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PortalPageController extends Controller
{
    /**
     * Show a configured public service detail page.
     */
    public function serviceDetail(string $slug): View
    {
        $service = config("kelurahan.services.{$slug}");

        abort_if(!$service, 404);

        return view('pages.layanan.detail', compact('service'));
    }

    /**
     * Return the authenticated API user.
     */
    public function authenticatedUser(Request $request)
    {
        return $request->user();
    }
}
