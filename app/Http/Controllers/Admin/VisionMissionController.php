<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\RequiresAllLanguages;
use App\Http\Controllers\Controller;
use App\Support\Languages;
use App\Support\VisionMission;
use Illuminate\Http\Request;

/** Admin → Vision, Mission & Values → Vision & Mission (About Us → Overview). */
class VisionMissionController extends Controller
{
    use RequiresAllLanguages;

    public function edit()
    {
        return view('admin.values.vision-mission', ['values' => VisionMission::forForm()]);
    }

    public function update(Request $request)
    {
        $rules = [];
        $names = [];
        foreach (Languages::ALL as $lang => $info) {
            $rules += [
                "vision_{$lang}" => 'nullable|string|max:255',
                "vision_text_{$lang}" => 'nullable|string|max:2000',
                "mission_{$lang}" => 'nullable|string|max:2000',
                "mission_points_{$lang}" => 'nullable|string|max:2000',
            ];
            $names += [
                "vision_{$lang}" => "{$info['label']} vision",
                "vision_text_{$lang}" => "{$info['label']} vision description",
                "mission_{$lang}" => "{$info['label']} mission",
                "mission_points_{$lang}" => "{$info['label']} mission key points",
            ];
        }

        $data = $request->validate($rules, [], $names);

        $this->checkAllLanguages($data, [
            'Vision' => self::suffixedColumns('vision'),
            'Mission' => self::suffixedColumns('mission'),
        ], [
            'Vision description' => self::suffixedColumns('vision_text'),
            'Mission key points' => self::suffixedColumns('mission_points'),
        ]);

        VisionMission::save($data);

        return redirect()->route('admin.values.index')->with('success', 'Vision and mission saved.');
    }
}
