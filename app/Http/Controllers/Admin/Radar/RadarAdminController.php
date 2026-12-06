<?php

namespace App\Http\Controllers\Admin\Radar;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RadarAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * @return \Illuminate\Http\RedirectResponse|null
     */
    protected function recusarSeNaoAdmin()
    {
        if (Auth::guest() || trim(Auth::user()->id_role) !== 'ADMIN') {
            return redirect('login');
        }

        return null;
    }
}
