<x-app-layout>
    @section('title')
        {{config('app.name')}} Teachers
    @endsection
    @section('breadcrumb')
    
    @endsection
    @section('content')
        <table class="table">
        <thead>
            <tr>
                <th>S/N</th>
                <th>NAME</th>
                <th>EMAIL</th>
                <th>PHONE</th>
                <th>ADDRESS</th>
                <th>CLASSES</th>
                <th>SUBJECTS</th>
                
                <th><a href="{{route('administration.teacher.create')}}">
                <button class="btn btn-primary">New Teacher</button></a></th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachers as $teacher)
            @include('school.teacher.edit')
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$teacher->user->name}}</td>
                    <td>{{$teacher->user->email}}</td>
                    <td>{{$teacher->phone}}</td>
                    <td>
                        {{$teacher->address}}
                    </td>
                    <td>{{count($teacher->sectionClassTeachers)}}</td>
                    <td>{{$teacher->allocated()}} <a href="{{route('administration.teacher.subject.index',[$teacher->id])}}">View</a></td>
                    <td><button data-toggle="modal" data-target="#teacher_{{$teacher->id}}" class="btn btn-secondary">Edit</button>
                    <form action="{{route('administration.teacher.delete',[$teacher->id])}}" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want delete this teacher from teachers records')">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form></td>
                </tr>
            @endforeach
        </tbody>
        </table>
    @endsection
    
</x-app-layout>
