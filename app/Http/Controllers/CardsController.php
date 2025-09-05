<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Card;
use App\Models\Column;
use Illuminate\Http\Request;

class CardsController extends Controller
{

    public function index()
    {
        //
    }


    public function store(Request $request, $id)
    {
        $board = Board::findOrFail($id);
        $user = $request->user();

        $validated = $request->validate([
            'title' => 'required|string|min:1|max:120',
            'description' => 'nullable|string',
            'column_id' => 'required|exists:columns,id',
        ]);

        $column = Column::findOrFail($validated['column_id']);

        if ($column->board_id != $board->id) {
            return response()->json(['error' => 'Coluna não pertence ao board'], 400);
        }

        // verificar limite
        if ($column->wip_limit > 0 && $column->cards()->count() >= $column->wip_limit) {
            return response()->json(['error' => 'WIP_LIMIT_REACHED'], 422);
        }

        $position = $column->cards()->max('position') + 1 ?? 1;

        $card = Card::create(array_merge($validated, [
            'board_id' => $board->id,
            'created_by' => $user->id,
            'position' => $position
        ]));

        return response()->json($card, 201);
    }


    public function show($id)
    {
        return Card::findOrFail($id);
    }


    public function update(Request $request, $id)
    {
        $card = Card::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|min:1|max:120',
            'column_id' => 'sometimes|required|exists:columns,id',
            'description' => 'sometimes|nullable|string',
            'position' => 'sometimes|required|integer|min:1',
        ]);

        if (isset($validated['column_id'])) {
            $newColumn = Column::findOrFail($validated['column_id']);
            if ($newColumn->wip_limit > 0 && $newColumn->cards()->count() >= $newColumn->wip_limit) {
                return response()->json(['error' => 'WIP_LIMIT_REACHED'], 422);
            }
        }

        $card->update($validated);

        return response()->json($card);
    }


    public function destroy($id)
    {
        $card = Card::findOrFail($id);
        $card->delete();

        return response()->json(null, 204);
    }
}
