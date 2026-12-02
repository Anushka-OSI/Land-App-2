<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SocialLinks;
use Illuminate\Http\Request;

/** Admin → Social Media: the Facebook / WhatsApp / Instagram / X links behind the footer icons. */
class SocialLinksController extends Controller
{
    public function edit()
    {
        return view('admin.social-links', ['links' => SocialLinks::all()]);
    }

    public function update(Request $request)
    {
        $networks = array_keys(SocialLinks::NETWORKS);

        // "facebook.com/landtitle" → "https://facebook.com/landtitle"; WhatsApp number → wa.me link
        $request->merge(collect($networks)->mapWithKeys(
            fn ($n) => [$n => SocialLinks::normalize($n, $request->input($n))]
        )->all());

        $data = $request->validate(
            collect($networks)->mapWithKeys(fn ($n) => [$n => 'nullable|url:http,https|max:500'])->all(),
            ['url' => 'Enter a full address, e.g. https://www.facebook.com/yourpage'],
            SocialLinks::NETWORKS,
        );

        SocialLinks::save($data);

        return redirect()->route('admin.social-links.edit')->with('success', 'Social media links saved.');
    }
}
