<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\RequiresAllLanguages;
use App\Http\Controllers\Controller;
use App\Models\Minister;
use Illuminate\Http\Request;

/** Admin → Ministers: the people shown in "Our Ministers" on the homepage (first 4 by display order). */
class MinisterController extends Controller
{
    use RequiresAllLanguages;

    public function index()
    {
        $ministers = Minister::ordered()->get();

        return view('admin.ministers.index', compact('ministers'));
    }

    public function create()
    {
        return view('admin.ministers.form', ['item' => new Minister([
            'sort_order' => (int) Minister::max('sort_order') + 10,
            'is_published' => true,
        ])]);
    }

    public function store(Request $request)
    {
        $minister = new Minister($this->validated($request));
        $this->savePhoto($request, $minister);
        $minister->save();

        return redirect()->route('admin.ministers.index')->with('success', 'Minister added.');
    }

    public function edit(Minister $minister)
    {
        return view('admin.ministers.form', ['item' => $minister]);
    }

    public function update(Request $request, Minister $minister)
    {
        $minister->fill($this->validated($request));
        $this->savePhoto($request, $minister);
        $minister->save();

        return redirect()->route('admin.ministers.index')->with('success', 'Minister updated.');
    }

    public function destroy(Minister $minister)
    {
        $minister->delete(); // also deletes the photo file

        return redirect()->route('admin.ministers.index')->with('success', 'Minister deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'           => 'nullable|string|max:255',
            'name_si'        => 'nullable|string|max:255',
            'name_ta'        => 'nullable|string|max:255',
            'designation'    => 'nullable|string|max:255',
            'designation_si' => 'nullable|string|max:255',
            'designation_ta' => 'nullable|string|max:255',
            'photo'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:' . Minister::MAX_PHOTO_KB,
            'remove_photo'   => 'nullable|boolean',
            'sort_order'     => 'required|integer|min:0|max:100000',
        ], [
            'photo.image' => 'The photo must be an image.',
            'photo.mimes' => 'The photo must be a JPG, PNG or WEBP file.',
            'photo.max' => 'The photo must be 5 MB or smaller.',
            'photo.uploaded' => 'The photo failed to upload. It must be 5 MB or smaller.',
        ], [
            'sort_order' => 'display order',
        ]);

        $this->checkAllLanguages($data, [
            'Name' => self::englishBaseColumns('name'),
            'Post' => self::englishBaseColumns('designation'),
        ]);

        unset($data['photo'], $data['remove_photo']);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    /** New photo replaces the old one; "Remove photo" deletes it. */
    private function savePhoto(Request $request, Minister $minister): void
    {
        if ($request->hasFile('photo')) {
            $minister->deletePhoto();
            $minister->photo = $request->file('photo')->store('ministers', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $minister->deletePhoto();
            $minister->photo = null;
        }
    }
}
