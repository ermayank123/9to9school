<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OurProgram;

class OurProgramController extends Controller
{
    public function ourPrograms()
    {
        $programs = OurProgram::where('status', '1')->get();

        return response()->json([
            'status' => true,
            'data' => $programs
        ]);
    }
    
    
    public function ourProgramsdetails($id)
    {
        $program = OurProgram::where('id', $id)->where('status', '1')->first();

       
        return response()->json([
            'status' => true,
            'data' => $program
        ]);
    } 
}
