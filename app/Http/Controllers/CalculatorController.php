<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Termwind\Components\Dd;

class CalculatorController extends Controller
{
    // public function index()
    // {
    //     return view('index');
    // }

    // public function add(Request $request)
    // {
    //     $num1 = $request->input('num1');
    //     $num2 = $request->input('num2');
    //     $result = $num1 + $num2;
    //     return view('index', [
    //         'result' => $result]);
    // }
    // public function subtract(Request $request)
    // {
    //     $num1 = $request->input('num1');
    //     $num2 = $request->input('num2');
    //     $result = $num1 - $num2;
    //     return view('index', [
    //         'result' => $result]);
    // }
    //     public function multiply(Request $request)
    // {
    //     $num1 = $request->input('num1');
    //     $num2 = $request->input('num2');
    //     $result = $num1 * $num2;
    //     return view('index', [

    //         'result' => $result]);
    // }
    // public function divide(Request $request)
    // {
    //     $num1 = $request->input('num1');
    //     $num2 = $request->input('num2');
    //     if ($num2 == 0) {
    //         return redirect()->back()->withInput(['error']);
    //     } else {
    //         $result = $num1 / $num2;
    //         return view('index', [
    //             'result' => $result]);
    //     }
    // }
    // public function result(){


    // }


    // public function calculator(Request $request)
    // {
        //     $expression=$request->input('expression');
        //     $result=null;

        //     if($expression){
//         $expression=str_replace(' ','',$expression);

//         // if(preg_match('/^([-+]?[0-9]*\.?[0-9]+)([+\-*\/])([-+]?[0-9]*\.?[0-9]+)$/', $expression, $matches)){

//         //             $num1=$matches[1];
//         //             $operator=$matches[2];
//         //             $num2=$matches[3];

//                     switch($operator){
//                         case '+':
    //                             $result= $num1+$num2;
    //                             break;
//                         case '-':
//                             $result= $num1-$num2;
//                             break;
//                         case '*':
    //                             $result= $num1*$num2;
    //                             break;
    //                         case '/':
        //                             $result=$num2 !=0 ? $num1/$num2 : null;
        //                             break;
        //                             default:
        //                                 $result=null;
        //                         }
        //                         $expression=$result;
        //                     }else{
//                             $result='invalid expression';
//                         }
//                     }

//         return view('calculator',[
//             'expression'=>$expression,
//             'result'=>$result,
//         ]);
//     }
// }

public function index() {
    return view('calculator', [
        'display' => '',
        'newCalc' => false,
        'error'=>null
    ]);
}
public function calculator(Request $request) {
    $display = $request->input('display', '');
    $input = $request->input('input', '');
    $newCalc = filter_var($request->input('newCalc', false), FILTER_VALIDATE_BOOLEAN);
    $error=null;

    if ($input === 'C') {
        return view('calculator', [
            'display' => '',
            'newCalc' => false,
        ]);
    }
// if click on equal button



    if ($input === '=') {
        $error = null;
        // replace comma with dot for decimal numbers
             // $display= str_replace(',', '.', $display);
// check if display contains only valid characters and operators
        try {
            if (!preg_match('#^[0-9+\-*/.()]+$#', $display))
                {
                throw new \Exception("Invalid characters in the input.");
            }

            if (preg_match('#/0(?![0-9])#', $display)) {
        throw new \Exception("Error Division by zero.");
    }
            $result= eval("return($display);");

            if ($result === INF || $result === -INF ||is_nan($result)) //check for infinity or NaN values
            {

               throw new \Exception("Error numrical Request");

            }


            $display=$result;

        } catch (\Throwable $th) {
            $error="Error: ".$th->getMessage();
        }

        return view('calculator', [
            'display' => $display,
            'newCalc' => true,
            'error'=> $error,
        ]);
    }
// if click on number or operator aftre equal button clicked
    if ($newCalc && is_numeric($input)) {
        $display = '';
        $newCalc = false;
    }

    $display .= $input;
//
    return view('calculator', [
        'display' => $display,
        'newCalc' => $newCalc,
    ]
    );
}
}
