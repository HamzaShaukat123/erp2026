<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\dash_sub_head;
use App\Models\dash_month_sale;
use App\Models\bal_pdc;
use App\Models\dash_month_purchase;
use App\Models\dash_acc_group;
use App\Models\users;
use App\Models\dash_pur_2_summary_monthly_companywise;
use App\Models\AC;

use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
        return view('home');
        
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if(session('user_role')==1 || session('user_role')==2){
            $receivables = dash_sub_head::where('sub',1)->first();
            $payables  = dash_sub_head::where('sub',7)->first();
            $short_term_loan = dash_sub_head::where('sub',23)->first();
            $long_term_loan = dash_sub_head::where('sub',24)->first();
    
            $pdc = dash_acc_group::where('group_cod',1)->first();
            $bal_pdc = bal_pdc::first();
            $banks = dash_acc_group::where('group_cod',2)->first();
            $cash = dash_acc_group::where('group_cod',3)->first();
            $foreign = dash_acc_group::where('group_cod',4)->first();
    
            // Active users: heartbeat (last_activity) within the last 3 minutes
            $login_users = users::where('users.last_activity', '>=', now()->subMinutes(3))
            ->join('user_roles','user_roles.user_id','=','users.id')
            ->join('roles','roles.id','=','user_roles.role_id')
            ->select('users.name as user_name','roles.name as user_role')
            ->orderBy('users.name')
            ->get();
    
            $currentDate = Carbon::now();
            $previousMonth = $currentDate->subMonth();
            $previousMonthAndYear = $previousMonth->format('Y-m');
            
            $last_month_purchase = dash_month_purchase::where('month_year',$previousMonthAndYear)->first();
            $last_month_sale = dash_month_sale::where('month_year',$previousMonthAndYear)->first();
            $dash_pur_2_summary_monthly_companywise = dash_pur_2_summary_monthly_companywise::get();
    
            $coa = AC::where('status', 1)->get();

            $emply = users::where('status', 1)->get();

           $activeUserId = auth()->id();
    
            return view('home', compact('receivables','payables','short_term_loan','long_term_loan','pdc','bal_pdc','banks','cash','foreign','login_users','last_month_purchase','last_month_sale','dash_pur_2_summary_monthly_companywise','coa','emply','activeUserId'));
        }
        else{
            $coa = AC::where('status', 1)->get();
            $emply = users::where('status', 1)->get();
            $activeUserId = auth()->id();
            return view('home', compact('coa','emply','activeUserId'));
        }
       
    }

}