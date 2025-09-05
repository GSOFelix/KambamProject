<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Column;
use Illuminate\Http\Request;

class ColumnsController extends Controller
{
    
    public function index()
    {
        
    }

    
    public function store(Request $request,$id)
    {
        $board = Board::findOrFail($id);
        $user = $request->user();

        if($board->owner_id !== $user->id){
            return response()->json(['error'=> 'Ação restrita ao proprietario'],403);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:1|max:40',
            'wip_limit' => 'required|integer|min:0',
        ]);

        $column = Column::create(array_merge($validated, ['board_id' => $id]));

        return response()->json($column, 201);
    }

    
    public function show($id)
    {
        //
    }

    
    public function update(Request $request, $id)
    {
        $column = Column::findOrFail($id);
        $user = $request->user();

        if ($column->board->owner_id !== $user->id) {
            return response()->json(['error' => 'Ação restrita ao owner'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|min:1|max:40',
            'wip_limit' => 'sometimes|required|integer|min:0',
        ]);

        $column->update($validated);

        return response()->json($column);
    }

    
    public function destroy(Request $request, $id)
    {
        $column = Column::findOrFail($id);
        $user = $request->user();

        if ($column->board->owner_id !== $user->id) {
            return response()->json(['error' => 'Ação restrita ao owner'], 403);
        }

        $column->delete();

        return response()->json(null, 204);
    }
}
