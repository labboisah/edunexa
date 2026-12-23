@extends('layouts.app')
@section('content')
<div class="container-fluid py-4">
  <h1 class="h3 mb-3">{{ config('app.installation') === 'client' ? 'School welcome page' : 'Welcome page template' }}</h1>
  <p>{{ config('app.installation') === 'client' ? 'Edit your school identity and the public welcome page.' : 'Edit the public landing page. Use the checkboxes to show or hide sections.' }}</p>
  @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
  <form method="POST" action="{{ route('welcome.update') }}" enctype="multipart/form-data" class="card p-4">@csrf
    <h2 class="h5">School identity</h2>
    <div class="form-group"><label>School name</label><input class="form-control" name="school_name" value="{{ old('school_name', $content['school_name']) }}" required maxlength="180"></div>
    <div class="form-row"><div class="form-group col-md-6"><label>Motto</label><input class="form-control" name="school_motto" value="{{ old('school_motto', $content['school_motto']) }}"></div><div class="form-group col-md-6"><label>School logo</label><input class="form-control-file" type="file" name="school_logo" accept="image/*">@if($content['school_logo'])<small>Current: {{ $content['school_logo'] }}</small>@endif</div></div>
    <div class="form-group"><label>Address</label><textarea class="form-control" name="school_address" rows="2">{{ old('school_address', $content['school_address']) }}</textarea></div>
    <div class="form-row"><div class="form-group col-md-6"><label>School email</label><input class="form-control" type="email" name="school_email" value="{{ old('school_email', $content['school_email']) }}"></div><div class="form-group col-md-6"><label>School phone</label><input class="form-control" name="school_phone" value="{{ old('school_phone', $content['school_phone']) }}"></div></div>
    <h2 class="h5 mt-3">Mission, vision and core values</h2>
    <div class="form-group"><label>Mission</label><textarea class="form-control" name="mission" rows="3" required>{{ old('mission', $content['mission']) }}</textarea></div>
    <div class="form-group"><label>Vision</label><textarea class="form-control" name="vision" rows="3" required>{{ old('vision', $content['vision']) }}</textarea></div>
    <div class="form-group"><label>Core values</label><textarea class="form-control" name="core_values" rows="3" required>{{ old('core_values', $content['core_values']) }}</textarea></div>
    <h2 class="h5">Hero</h2>
    <div class="form-row"><div class="form-group col-md-6"><label>Eyebrow</label><input class="form-control" name="eyebrow" value="{{ old('eyebrow', $content['eyebrow']) }}" required></div><div class="form-group col-md-6"><label>Hero title</label><input class="form-control" name="hero_title" value="{{ old('hero_title', $content['hero_title']) }}" required></div></div>
    <div class="form-group"><label>Hero subtitle</label><input class="form-control" name="hero_subtitle" value="{{ old('hero_subtitle', $content['hero_subtitle']) }}"></div>
    <div class="form-group"><label>Hero message</label><textarea class="form-control" name="hero_body" rows="3" required>{{ old('hero_body', $content['hero_body']) }}</textarea></div>
    <div class="form-row"><div class="form-group col-md-6"><label>Primary button text</label><input class="form-control" name="primary_button" value="{{ old('primary_button', $content['primary_button']) }}" required></div><div class="form-group col-md-6"><label>Background image (JPG, PNG or WebP; max 5 MB)</label><input class="form-control-file" type="file" name="hero_image" accept="image/*">@if($content['hero_image'])<small>Current: {{ $content['hero_image'] }}</small>@endif</div></div>
    <h2 class="h5 mt-3">Application colors and page sections</h2>
    <p class="text-muted">Brand and accent colors apply across the application, including navigation, buttons, forms, tables, dropdowns, icons, and cards.</p>
    <div class="form-row">
      @foreach(['brand_color'=>'Brand','accent_color'=>'Accent','success_color'=>'Success','info_color'=>'Information','warning_color'=>'Warning','danger_color'=>'Danger'] as $field=>$label)
        <div class="form-group col-sm-6 col-lg-2"><label>{{ $label }}</label><input type="color" class="form-control" name="{{ $field }}" value="{{ old($field, $content[$field] ?? '#176b55') }}" required></div>
      @endforeach
    </div>
    <div class="form-group">@foreach(['about'=>'About','features'=>'Features','modules'=>'Modules','admission'=>'Admission','contact'=>'Contact'] as $key=>$label)<label class="mr-3"><input type="checkbox" name="sections[]" value="{{ $key }}" {{ in_array($key, old('sections', $content['sections'])) ? 'checked' : '' }}> {{ $label }}</label>@endforeach</div>
    <h2 class="h5 mt-3">Page sections</h2>
    @foreach(['about_title'=>'About title','about_body'=>'About message','admission_title'=>'Admission title','admission_body'=>'Admission message'] as $field=>$label)<div class="form-group"><label>{{ $label }}</label><textarea class="form-control" name="{{ $field }}" rows="2" required>{{ old($field, $content[$field]) }}</textarea></div>@endforeach
    <div class="form-row"><div class="form-group col-md-6"><label>Contact email</label><input class="form-control" type="email" name="contact_email" value="{{ old('contact_email', $content['contact_email']) }}" required></div><div class="form-group col-md-6"><label>Contact phone</label><input class="form-control" name="contact_phone" value="{{ old('contact_phone', $content['contact_phone']) }}" required></div></div>
    <button class="btn btn-primary align-self-start">Save welcome page</button> <a class="btn btn-link" href="{{ route('welcome') }}" target="_blank">Preview page</a>
  </form>
</div>
@endsection
