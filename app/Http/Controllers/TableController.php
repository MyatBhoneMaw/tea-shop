<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function store(Request $request)
    {
        return 'this is controller';
    //    $table= Table::create(
    //         [
    //             'name' => $request
    //         ]
    //     );
    //     return $table;
    }
}
