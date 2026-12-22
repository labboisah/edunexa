<?php

namespace App\Http\Controllers;

use App\Models\WelcomePageSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class WelcomePageController extends Controller
{
    public function edit()
    {
        return view('welcome-editor', ['content' => $this->content()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'eyebrow' => ['required', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:180'],
            'hero_subtitle' => ['nullable', 'string', 'max:180'],
            'hero_body' => ['required', 'string', 'max:1000'],
            'primary_button' => ['required', 'string', 'max:60'],
            'about_title' => ['required', 'string', 'max:180'],
            'about_body' => ['required', 'string', 'max:1000'],
            'admission_title' => ['required', 'string', 'max:180'],
            'admission_body' => ['required', 'string', 'max:1000'],
            'brand_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'contact_email' => ['required', 'email', 'max:180'],
            'contact_phone' => ['required', 'string', 'max:60'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['in:about,features,modules,admission,contact'],
            'hero_image' => ['nullable', 'image', 'max:5120'],
        ]);

        $content = array_merge($this->content(), $data);
        unset($content['sections']);
        $content['sections'] = $request->input('sections', []);

        if ($request->hasFile('hero_image')) {
            $directory = public_path('uploads/welcome');
            File::ensureDirectoryExists($directory);
            $name = Str::uuid().'.'.$request->file('hero_image')->extension();
            $request->file('hero_image')->move($directory, $name);
            if (!empty($content['hero_image'])) {
                File::delete(public_path($content['hero_image']));
            }
            $content['hero_image'] = 'uploads/welcome/'.$name;
        }

        WelcomePageSetting::query()->updateOrCreate(['id' => 1], ['content' => $content]);
        return redirect()->route('welcome.edit')->with('status', 'Welcome page saved.');
    }

    public function content(): array
    {
        return array_merge([
            'eyebrow' => 'Built for modern education teams',
            'hero_title' => 'Run your school smarter.',
            'hero_subtitle' => 'From admission to graduation.',
            'hero_body' => 'Edunexa is the all-in-one school management software built to simplify administration, strengthen communication, and drive better academic outcomes across your institution.',
            'primary_button' => 'Request a demo', 'hero_image' => 'images/hero.png',
            'brand_color' => '#176b55', 'accent_color' => '#e3ad43',
            'about_title' => 'Powering every part of the learning journey.',
            'about_body' => 'From admissions and class management to finance, assessments, and parent communication, Edunexa helps education leaders operate with clarity, consistency, and confidence.',
            'admission_title' => 'Bring your school management into the digital age.',
            'admission_body' => 'Whether you are growing a new institution or modernizing an established one, Edunexa gives your teams the tools to work faster, smarter, and with greater visibility.',
            'contact_email' => 'hello@edunexa.com', 'contact_phone' => '+234 800 000 0000',
            'sections' => ['about', 'features', 'modules', 'admission', 'contact'],
        ], WelcomePageSetting::query()->find(1)?->content ?? []);
    }
}
