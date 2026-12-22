<x-app-layout>
    @section('title')
        Dashboard
    @endsection

    @section('breadcrumb')
       {{Breadcrumbs::render('dashboard')}}
    @endsection
    @section('content')
        @if(Auth::user()->isSuperAdmin())
            @include('dashboard.superadmin')
        @elseif(Auth::user()->hasPermission('manage-users') && Auth::user()->hasPermission('manage-roles'))
            @include('dashboard.admin')
        @elseif(Auth::user()->hasPermission('manage-school-results') || Auth::user()->hasPermission('manage-school-administration'))
            @include('dashboard.head')
        @elseif(Auth::user()->hasPermission('manage-examinations'))
            @include('dashboard.exam_officer')
        @elseif(Auth::user()->hasPermission('manage-admissions'))
            @include('dashboard.admission_officer')
        @elseif(Auth::user()->hasPermission('manage-payments') || Auth::user()->hasPermission('manage-fees'))
            @include('dashboard.finance_officer')
        @elseif(Auth::user()->hasPermission('view-school-analytics'))
            @include('dashboard.patron')
        @elseif(Auth::user()->hasPermission('manage-assigned-classes') && Auth::user()->teacher)
            @include('dashboard.teacher')
        @else
            @include('dashboard.account')
        @endif
    @endsection
    
</x-app-layout>
