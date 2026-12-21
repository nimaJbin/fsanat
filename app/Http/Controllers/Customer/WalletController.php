<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Queries\Customer\GetCustomerWallet;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(Request $request, GetCustomerWallet $getCustomerWallet): View
    {
        $result = $getCustomerWallet($request->user());

        return view('customer.wallet.index', [
            'balance' => $result['balance'],
            'balance_rial' => $result['balance'],
            'transactions' => $result['transactions'],
        ]);
    }
}
