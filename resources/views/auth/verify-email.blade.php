<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Бүртгүүлсэнд баярлалаа! Эхлэхийн өмнө бид имэйлээр илгээсэн холбоос дээр дарж имэйл хаягаа баталгаажуулна уу. Хэрэв имэйл ирээгүй бол бид дахин илгээх болно.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            Бүртгүүлсэн имэйл хаяг руу шинэ баталгаажуулах холбоос илгээгдлээ.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

                <div>
                <x-primary-button>
                    Баталгаажуулах имэйл дахин илгээх
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Гарах
            </button>
        </form>
    </div>
</x-guest-layout>
