<?php

namespace App\Http\Controllers;

use App\Models\AccountInformation;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use App\Models\Order;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::paginate(10);
        return view("admin.customer.index", compact("customers"));
    }
    public function show(AccountInformation $customer)
    {
        $customer->load('user');
        return view('admin.customer.show', compact('customer'));
    }
}
