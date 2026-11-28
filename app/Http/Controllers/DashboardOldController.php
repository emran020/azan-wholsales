<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ProductOrder;
use App\Models\Purchase;
use App\Models\Quotation;
use App\Models\Supplier;
use App\Models\Transfer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $sales = ProductOrder::with('customer')->orderBy('id','DESC')->take(10)->get();
        $quotations = Quotation::with('customer')->orderBy('id','DESC')->take(10)->get();
        $purchases = Purchase::with('supplier')->orderBy('id','DESC')->take(10)->get();
        $transfers = Transfer::with('warehouse','toWarehouse')->orderBy('id','DESC')->take(10)->get();
        $customers = Customer::with('customer_address')->orderBy('id','DESC')->take(10)->get();
        $suppliers = Supplier::orderBy('id','DESC')->take(10)->get();

        return view('admin.pages.dashboard',compact(
            'sales',
            'quotations',
            'purchases',
            'transfers',
            'customers',
            'suppliers',
        ));
    }
	
	function solution($s){
		$total_number=strlen($s);
		$new_letter_array=array($s);
		$n=0;
		for($i=0;$i<=$total_number;$i++){
			if($i%2==0){
				$arr[$i]=$new_letter_array[$i];
				
			}else{
				$n=$total_number-$i;
				$arr[$i]=$new_letter_array[$n];
			}
			if($i>=$n){
				exit;
			}
		}
		print_r($arr);
		//echo implode(" ",$arr);
	}
}
