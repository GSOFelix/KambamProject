<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Column;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index()
    {
        return Board::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:1|max:80',
            'description' => 'nullable|string',
        ]);

        $user = $request->user();

        $board = Board::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'owner_id' => $user->id,
        ]);

        $defaultColumns = [
            ['name' => 'To Do', 'order' => 1, 'wip_limit' => 999],
            ['name' => 'Doing', 'order' => 2, 'wip_limit' => 999],
            ['name' => 'Done', 'order' => 3, 'wip_limit' => 999],
        ];

        foreach ($defaultColumns as $col) {
            Column::create(array_merge($col, ['board_id' => $board->id]));
        }

        $board->load('columns');

        return response()->json($board, 201);
    }

    public function show($id)
    {
        return Board::findOrFail($id);
    }


    public function update(Request $request, $id)
    {
        $board = Board::findOrFail($id);
        $user = $request->user();

        if ($board->owner_id !== $user->id) {
            return response()->json(['error' => 'Ação restrita ao owner'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|min:1|max:80',
            'description' => 'nullable|string',
        ]);

        $board->update($validated);

        return response()->json($board);
    }


    public function destroy(Request $request, $id)
    {
        $board = Board::findOrFail($id);
        $user = $request->user();

        if ($board->owner_id !== $user->id) {
            return response()->json(['error' => 'Ação restrita ao owner'], 403);
        }

        $board->delete();

        return response()->json(null, 204);
    }
}
