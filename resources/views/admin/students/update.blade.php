@extends('layout.app')
@section('title')
    update student
@endsection
@section('content')
    <div class="w-full h-[88%] bg-gray-200 flex items-center justify-center">
        <div class="w-[90%] h-5/6 bg-white rounded-xl pt-3 flex flex-col items-center">
            <div class="w-[90%] h-1/5 flex justify-end items-center border-b">
                <h2 class="text-xl">update student</h2>
            </div>
            <div class="flex w-full h-4/5">
                <form action="{{route('students.update',compact('student'))}}" method="post" class="w-full h-full flex flex-row-reverse">
                    @csrf
                    @method('put')
                    <div class="w-[45%] h-full flex flex-col items-end pr-20 relative">
                        <div class="w-5/6 h-auto flex flex-row-reverse justify-between pt-4 mb-6">
                            <label for="firstName" class="font-semibold ml-5">: firstName</label>
                            <input type="text" name="firstName" value="{{$student->firstName}}" id="firstName" class="w-2/5 h-8 rounded outline-0 p-2 border border-gray-400">
                            @error('firstName')
                                <p class="text-red-700">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="w-5/6 h-auto flex flex-row-reverse justify-between pt-4 mb-6">
                            <label for="lastName" class="font-semibold ml-5">: lastName</label>
                            <input type="text" name="lastName" value="{{$student->lastName}}" id="lastName" class="w-2/5 h-8 rounded outline-0 p-2 border border-gray-400">
                            @error('lastName')
                                <p class="text-red-700">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="w-5/6 h-auto flex flex-row-reverse justify-between pt-4 mb-6">
                            <label for="age" class="font-semibold ml-5">: age</label>
                            <input type="number" name="age" value="{{$student->age}}" id="age" class="w-2/5 h-8 rounded outline-0 p-2 border border-gray-400">
                            @error('age')
                            <p class="text-red-700">{{$message}}</p>
                            @enderror
                        </div>
                        <input type="submit" value="Update" class="absolute bottom-2 -left-10 text-white bg-gray-700 py-3 px-7 cursor-pointer rounded">
                    </div>
                    <div class="w-[55%] h-full flex flex-col items-end pr-10">
                        <div class="w-5/6 h-auto flex flex-row-reverse justify-between pt-4 mb-6">
                            <label for="gender" class="font-semibold ml-5">: gender</label>
                            <select name="gender" id="gender" class="w-2/5 h-8 rounded outline-0 px-2 border border-gray-400">
                                <option value="male" {{$student->gender=='male'?'selected':''}}>male</option>
                                <option value="female" {{$student->gender=='female'?'selected':''}}>female</option>
                            </select>
                            @error('gender')
                            <p class="text-red-700">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
        </div>
@endsection
