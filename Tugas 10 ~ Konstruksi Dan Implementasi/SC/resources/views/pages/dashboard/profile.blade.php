<x-dashboard.layout :title="$title">


    <x-dashboard.box>
        <h2>{{ $title }}</h2>


        <form action="{{ route('dashboard.user.update', $profile) }}" method="POST"
            class="grid! grid-cols-1 sm:grid-cols-2 gap-5">
            @method('PUT') @csrf

            <div class="">
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name', $profile->name) }}" required>
            </div>

            <div class="">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $profile->email) }}" required>
            </div>

            <div class="">
                <label>Perusahaan</label>
                <input type="text" name="company" value="{{ old('company', $profile->company) }}">
            </div>

            <div class="">
                <label>Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}">
            </div>

            <div class="">
                <label>Password</label>
                <input placeholder="*********" type="password" name="password">
            </div>

            <div class="">
                <label>Nama Pemilik Rekening</label>
                <input type="text" name="payment_account_name"
                    value="{{ old('payment_account_name', $profile->payment_account_name) }}">
            </div>

            <div class="">
                <label>Bank</label>
                <input type="text" name="payment_account_holder"
                    value="{{ old('payment_account_holder', $profile->payment_account_holder) }}">
            </div>

            <div class="">
                <label>Nomor Rekening</label>
                <input type="text" name="payment_account_number"
                    value="{{ old('payment_account_number', $profile->payment_account_number) }}">
            </div>

            <div class="">
                <button class="button mt-3" type="submit">
                    Submit
                </button>
            </div>
        </form>


    </x-dashboard.box>



</x-dashboard.layout>
