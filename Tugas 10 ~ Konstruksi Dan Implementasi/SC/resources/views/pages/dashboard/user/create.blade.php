<x-dashboard.layout :title="$title">


    <x-dashboard.box>
        <h2>{{$title}}</h2>


        <form action="{{ route('dashboard.user.store') }}" method="POST" class="grid! grid-cols-1 sm:grid-cols-2 gap-5">
            @method('POST') @csrf

            <div class="">
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="col-span-full">
                <label>Password</label>
                <input placeholder="*********" type="password" name="password">
            </div>

            <div class="">
                <button class="button mt-3" type="submit">
                    Submit
                </button>
            </div>
        </form>


    </x-dashboard.box>



</x-dashboard.layout>
