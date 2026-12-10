<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IndexController extends Controller
{
    public function index()
    {

        $auth = Auth::user();
        $isAdmin = $auth->role === 'admin';


        return view('pages.dashboard.index', [
            'title' => 'Dashboard',
            'count' => [
                'user' => User::count(),
                'product' => Product::when(
                    !$isAdmin,
                    fn($query) => $query->where('user_id', $auth->id)
                )->count(),
                'invoice' => Invoice::when(
                    !$isAdmin,
                    fn($query) => $query->where('user_id', $auth->id)
                )->count(),
            ],
            'user' => User::select('name', 'role', 'phone', 'company')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),

            'invoice' => Invoice::select('invoice_number', 'user_id', 'client_company', 'status', 'grand_total')
                ->with('user:id,company')
                ->when($auth->role !== 'admin', function ($query) use ($auth) {
                    $query->where('user_id', $auth->id);
                })
                ->orderByDesc('id')
                ->limit(5)
                ->get(),

        ]);
    }
}
