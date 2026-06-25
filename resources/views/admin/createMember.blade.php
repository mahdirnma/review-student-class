@extends('layout.app')
@section('title')
    add student to class
@endsection
@section('content')
    <div class="w-full h-[88%] bg-gray-200 flex items-center justify-center">
        <div class="w-[90%] h-5/6 bg-white rounded-xl pt-3 flex flex-col items-center">
            <div class="w-[90%] h-1/5 flex justify-end items-center border-b">
                <h2 class="text-xl">add student to class</h2>
            </div>
            <div class="flex w-full h-4/5">
                <form action="{{route('memberStore')}}" method="post" class="w-full h-full flex flex-row-reverse">
                    @csrf
                    <div class="w-[45%] h-full flex flex-col items-end pr-20 relative">
                        <div class="w-5/6 h-auto flex flex-row-reverse justify-between pt-4 mb-6">
                            <label for="class" class="font-semibold ml-5">: class</label>
                            <select name="class" id="class" class="w-2/5 h-8 rounded outline-0 px-2 border border-gray-400">
                                @foreach($classrooms as $class)
                                    <option value="{{$class->id}}">{{$class->name}}</option>
                                @endforeach
                            </select>
                            @error('class')
                            <p class="text-red-700">{{$message}}</p>
                            @enderror
                        </div>
                        <input type="submit" value="Add" class="absolute bottom-2 -left-10 text-white bg-gray-700 py-3 px-7 cursor-pointer rounded">
                    </div>
                    <div class="w-[55%] h-full flex flex-col items-end pr-10">
                        <div class="w-5/6 h-auto flex flex-row-reverse justify-between pt-4 mb-6">
                            <label for="student" class="font-semibold ml-5">: student</label>
                            <select name="student" id="student" class="w-2/5 h-8 rounded outline-0 px-2 border border-gray-400">
                                @foreach($students as $student)
                                    <option value="{{$student->id}}">{{$student->firstName}} {{$student->lastName}}</option>
                                @endforeach
                            </select>
                            @error('student')
                            <p class="text-red-700">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
        </div>
@endsection
