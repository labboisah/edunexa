<x-app-layout>
    @section('title')
        {{$sectionClass->name}} subjects
    @endsection
    @section('breadcrumb')
       
    @endsection
    @section('content')
    <h4>{{$sectionClass->name}}, Registered Subjects</h4>
        <table class="table">
        <thead>
            <tr>
                <th>S/N</th>
                <th>SUBJECTS</th>
                <th>TEACHER</th>
                <th><a class="btn btn-outline-info" href="{{route('section.class.subject.deleted',[$sectionClass->id])}}">{{ $sectionClass->sectionClassSubjects->where('status', 'Inactive')->count() }} View Deleted Subjects</a></th>
                <th><button data-toggle="modal" data-target="#addSubject" class="btn btn-outline-primary">Add Subject</button></th>
                @include('section.class.subject.create')
            </tr>
        </thead>
        <tbody>
            @foreach($sectionClass->sectionClassSubjects->where('status', 'Active') as $sectionClassSubject)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$sectionClassSubject->subject->name}}</td>
                    <td>{{$sectionClassSubject->activeSectionClassSubjectTeacher()->teacher->user->name ?? 'Not Available'}}</td>
                    <td>
                    
                    <a href="{{route('section.class.subject.allocation.edit',[$sectionClassSubject->id])}}"><button class="btn btn-outline-secondary">Edit Teacher Allocation</button></a>
                    
                    </td>
                    <td>
                    <form action="{{route('section.class.subject.delete',[$sectionClassSubject->id])}}" method="post" class="d-inline" onsubmit="return confirm('are sure, you want to delete this subject')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Delete</button></form>

                    </td>
                </tr>
                
            @endforeach
        </tbody>
        </table>
    @endsection
    
</x-app-layout>
