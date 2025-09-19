<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::orderBy('id', 'asc')->paginate(6);
        return view('note.index', compact('notes'));
    }

    public function create()
    {
        return view('note.create');
    }

    public function store(Request $request)
    {

        $note = new Note;
        $note->title = $request->title;
        $note->content = $request->content;
        $note->status = $request->status;
        if ($note->save()) {
            return redirect()->route('note-index')->with('flash_success', 'Notes Created Successfully');
        } else {
            return back()->withInput()->with('flash_error', 'Notes not Stored');
        }
    }

    public function edit(Request $request)
    {
        $id = request('id');
        $note = Note::find($id);
        return view('note.edit', compact('note'));
    }

    public function update(Request $request)
    {
        $validate = $request->validate([]);
        $id = $request->id;
        $note = Note::find($id);
        $note->title = $request->title;
        $note->content = $request->content;
        $note->status = $request->status;
        $note->save();
        return redirect()->route('note-index')->with('flash_success', 'Notes updated successfully');
    }


    public function destroy($id)
    {
        $note = Note::findOrFail($id);
        $note->delete();

        return back()->with('flash_success', 'Note Deleted Successfully!');
    }
}
