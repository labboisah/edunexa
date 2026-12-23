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
            'school_name' => ['required', 'string', 'max:180'],
            'school_motto' => ['nullable', 'string', 'max:255'],
            'school_address' => ['nullable', 'string', 'max:500'],
            'school_email' => ['nullable', 'email', 'max:180'],
            'school_phone' => ['nullable', 'string', 'max:60'],
            'school_logo' => ['nullable', 'image', 'max:5120'],
            'mission' => ['required', 'string', 'max:1500'],
            'vision' => ['required', 'string', 'max:1500'],
            'core_values' => ['required', 'string', 'max:1500'],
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
            'success_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'info_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'warning_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'danger_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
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

        if ($request->hasFile('school_logo')) {
            $directory = public_path('uploads/welcome');
            File::ensureDirectoryExists($directory);
            $name = Str::uuid().'.'.$request->file('school_logo')->extension();
            $request->file('school_logo')->move($directory, $name);
            if (! empty($content['school_logo']) && str_starts_with($content['school_logo'], 'uploads/welcome/')) {
                File::delete(public_path($content['school_logo']));
            }
            $content['school_logo'] = 'uploads/welcome/'.$name;
        }

        WelcomePageSetting::query()->updateOrCreate(['id' => 1], ['content' => $content]);
        return redirect()->route('welcome.edit')->with('status', 'Welcome page saved.');
    }

    public function content(): array
    {
        $clientInstallation = config('app.installation') === 'client';
        $defaults = [
            'school_name' => config('app.name'),
            'school_motto' => config('app.motto'),
            'school_address' => config('app.address'),
            'school_email' => config('app.email'),
            'school_phone' => config('app.contact') ?: '',
            'school_logo' => ltrim((string) config('app.logo'), '/'),
            'mission' => 'To provide every student with a supportive, engaging education that builds knowledge, confidence, and character.',
            'vision' => 'To be a trusted school community where learners are prepared to contribute and thrive in a changing world.',
            'core_values' => 'Respect, integrity, curiosity, responsibility, inclusion, and a commitment to lifelong learning.',
            'eyebrow' => $clientInstallation ? 'Learning and growing together' : 'Built for modern education teams',
            'hero_title' => 'Run your school smarter.',
            'hero_subtitle' => 'From admission to graduation.',
            'hero_body' => $clientInstallation
                ? 'Welcome to '.config('app.name').'. We are committed to helping every student learn, grow, and build a strong future.'
                : 'Edunexa is the all-in-one school management software built to simplify administration, strengthen communication, and drive better academic outcomes across your institution.',
            'primary_button' => $clientInstallation ? 'Discover our school' : 'Request a demo', 'hero_image' => 'images/hero.png',
            'brand_color' => '#176b55', 'accent_color' => '#e3ad43',
            'success_color' => '#218838', 'info_color' => '#117a8b',
            'warning_color' => '#c58b00', 'danger_color' => '#c82333',
            'about_title' => $clientInstallation ? 'A welcoming place to learn and thrive.' : 'Powering every part of the learning journey.',
            'about_body' => $clientInstallation
                ? 'Our school brings students, families, and educators together around a supportive learning experience and high expectations for every learner.'
                : 'From admissions and class management to finance, assessments, and parent communication, Edunexa helps education leaders operate with clarity, consistency, and confidence.',
            'admission_title' => $clientInstallation ? 'We look forward to welcoming your family.' : 'Bring your school management into the digital age.',
            'admission_body' => $clientInstallation
                ? 'Contact our school to learn about enrolment, meet our team, and find out how we support students through every stage of their education.'
                : 'Whether you are growing a new institution or modernizing an established one, Edunexa gives your teams the tools to work faster, smarter, and with greater visibility.',
            'contact_email' => 'hello@edunexa.com', 'contact_phone' => '+234 800 000 0000',
            'sections' => ['about', 'features', 'modules', 'admission', 'contact'],
        ];

        return array_merge($defaults, WelcomePageSetting::query()->find(1)?->content ?? []);
    }

    public function theme(): array
    {
        $content = WelcomePageSetting::query()->find(1)?->content ?? [];
        $brand = $content['brand_color'] ?? '#176b55';
        $accent = $content['accent_color'] ?? '#e3ad43';
        $success = $content['success_color'] ?? '#218838';
        $info = $content['info_color'] ?? '#117a8b';
        $warning = $content['warning_color'] ?? '#c58b00';
        $danger = $content['danger_color'] ?? '#c82333';
        $brand = is_string($brand) && preg_match('/^#[0-9a-fA-F]{6}$/', $brand) ? $brand : '#176b55';
        $accent = is_string($accent) && preg_match('/^#[0-9a-fA-F]{6}$/', $accent) ? $accent : '#e3ad43';
        $success = is_string($success) && preg_match('/^#[0-9a-fA-F]{6}$/', $success) ? $success : '#218838';
        $info = is_string($info) && preg_match('/^#[0-9a-fA-F]{6}$/', $info) ? $info : '#117a8b';
        $warning = is_string($warning) && preg_match('/^#[0-9a-fA-F]{6}$/', $warning) ? $warning : '#c58b00';
        $danger = is_string($danger) && preg_match('/^#[0-9a-fA-F]{6}$/', $danger) ? $danger : '#c82333';
        $channels = sscanf($brand, '#%02x%02x%02x');
        $luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
        $contrastFor = function (string $color): string {
            $channels = sscanf($color, '#%02x%02x%02x');

            return (0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2]) < 150 ? '#ffffff' : '#17212b';
        };

        return [
            'brand' => $brand,
            'accent' => $accent,
            'success' => $success,
            'info' => $info,
            'warning' => $warning,
            'danger' => $danger,
            'brand_contrast' => $luminance < 150 ? '#ffffff' : '#17212b',
            'accent_contrast' => $contrastFor($accent),
            'success_contrast' => $contrastFor($success),
            'info_contrast' => $contrastFor($info),
            'warning_contrast' => $contrastFor($warning),
            'danger_contrast' => $contrastFor($danger),
        ];
    }
}
