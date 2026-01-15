<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Данс устгах
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Та дансаа устгавал бүх мэдээлэл болон нөөц нь устах болно. Устгахын өмнө хадгаламж шаардсан өгөгдлөө татаж аваарай.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Данс устгах</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                Та дансаа устгахдаа итгэлтэй байна уу?
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Та дансаа устгаснаар бүх мэдээлэл болон нөөц нь мөнхрөн устна. Үүнийг хийхийг баталгаажуулахын тулд нууц үг оруулна уу.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Нууц үг" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="Нууц үг"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Цуцлах
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    Данс устгах
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
