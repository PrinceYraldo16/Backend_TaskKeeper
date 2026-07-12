<?php
namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Services\DashboardService;


class DashboardController extends Controller
{


    public function __construct(
        private DashboardService $dashboard
    ) {
    }



    public function index()
    {


        return response()->json(

            $this->dashboard
                ->getStatistics(
                    auth()->id()
                )

        );


    }


}