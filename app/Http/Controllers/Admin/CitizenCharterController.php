<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CitizenCharter;
use Illuminate\Http\Request;

class CitizenCharterController extends Controller
{
    public function edit()
    {
        return view('admin.citizen-charter.edit', [
            'fileUrl' => CitizenCharter::url(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf|max:' . CitizenCharter::MAX_KB,
        ], [
            'file.required' => 'Please choose a PDF file to upload.',
            'file.mimes' => 'The file must be a PDF.',
            'file.max' => 'The PDF must be 10 MB or smaller.',
            'file.uploaded' => 'The PDF failed to upload. It must be 10 MB or smaller.',
        ]);

        CitizenCharter::save($request->file('file'));

        return redirect()->route('admin.citizen-charter.edit')->with('success', 'Citizen Charter saved.');
    }

    public function destroy()
    {
        CitizenCharter::remove();

        return redirect()->route('admin.citizen-charter.edit')->with('success', 'Citizen Charter removed.');
    }
}
