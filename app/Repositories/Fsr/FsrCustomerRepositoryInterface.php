<?php

namespace App\Repositories\Fsr;

use Illuminate\Http\Request;
interface FsrCustomerRepositoryInterface
{

    public function store(Request $request);
   
}