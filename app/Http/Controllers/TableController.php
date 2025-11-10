<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        try {
            $table = Table::all();
            return $table;
        } catch (\Exception $e) {
            return response()->json(
                [
                    'message' => $e->getMessage(),
                    'status' => 500,
                ],
                500,
            );
        }
    }

    public function store(Request $request)
    {
        try {
            $table = Table::create([
                'name' => $request->tableName,
            ]);
            return response()->json([
                'name' => $table->name,
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'message' => $e->getMessage(),
                    'status' => 500,
                ],
                500,
            );
        }
    }

    public function delete($id)
    {
        try {
            $table = Table::find($id);
            $table->delete();
            return response()->json(
                [
                    'message' => 'Table Delete Successfully',
                    'status' => 200,
                ],
                200,
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    'message' => $e->getMessage(),
                    'status' => 500,
                ],
                500,
            );
        }
    }
}
