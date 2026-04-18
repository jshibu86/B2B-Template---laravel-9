<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class PortalAccessController extends Controller
{
    public function home(): RedirectResponse
    {
        return redirect()->to(PortalAccess::redirectPath(Auth::user()));
    }
}
