<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Gestión de Estudiantes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Botón de Crear --}}
            <div class="flex justify-end mb-4">
                <x-primary-button wire:click="create" wire:loading.attr="disabled">
                    {{ __('Nuevo') }}
                </x-primary-button>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="border-b border-gray-200 dark:border-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">
                                    Nombre Completo
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">
                                    DNI
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">
                                    Email
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">
                                    Universidad
                                </th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">
                                    Estado
                                </th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($students as $student)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150 ease-in-out">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $student->full_name }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        {{ $student->dni }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        {{ $student->email }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        {{ $student->university }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $student->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                            {{ $student->is_active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <x-secondary-button wire:click="edit({{ $student->id }})" wire:loading.attr="disabled">
                                            Editar
                                        </x-secondary-button>
                                        
                                        <x-danger-button wire:click="delete({{ $student->id }})" wire:confirm="¿Estás seguro de eliminar a este estudiante?">
                                            Eliminar
                                        </x-danger-button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                        <span class="text-lg">No hay estudiantes registrados.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    </div>

    @if($showModal)
        <x-modal name="student-modal" :show="true" focusable>
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                    {{ $isEditing ? 'Editar Estudiante' : 'Nuevo Estudiante' }}
                </h2>

                <div wire:loading wire:target="save" class="mb-4 text-indigo-600 font-bold">
                    Procesando...
                </div>

                <form wire:submit="save">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Nombre --}}
                        <div>
                            <x-input-label for="first_name" :value="__('Nombre')" />
                            <x-text-input wire:model="first_name" id="first_name" class="block mt-1 w-full" type="text" required />
                            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                        </div>

                        {{-- Apellido --}}
                        <div>
                            <x-input-label for="last_name" :value="__('Apellido')" />
                            <x-text-input wire:model="last_name" id="last_name" class="block mt-1 w-full" type="text" required />
                            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                        </div>

                        {{-- DNI --}}
                        <div>
                            <x-input-label for="dni" :value="__('DNI')" />
                            <x-text-input wire:model="dni" id="dni" class="block mt-1 w-full" type="text" required />
                            <x-input-error :messages="$errors->get('dni')" class="mt-2" />
                        </div>

                        {{-- Email --}}
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        {{-- Universidad --}}
                        <div class="col-span-1 md:col-span-2">
                            <x-input-label for="university" :value="__('Universidad')" />
                            
                            {{-- Mensaje de carga mientras busca las universidades --}}
                            <div wire:loading wire:target="create, edit" class="text-xs text-gray-500 mb-1">
                                Cargando lista de universidades...
                            </div>

                            <select wire:model="university" id="university" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm block mt-1 w-full">
                                <option value="">-- Seleccionar Universidad --</option>
                                @foreach($universities as $uniName)
                                    <option value="{{ $uniName }}">{{ $uniName }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('university')" class="mt-2" />
                        </div>

                        {{-- Activo --}}
                        <div class="col-span-1 md:col-span-2 flex items-center mt-2">
                            <label for="is_active" class="inline-flex items-center cursor-pointer">
                                <input wire:model="is_active" id="is_active" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600">
                                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400 select-none">{{ __('Usuario Activo') }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <x-secondary-button wire:click="$set('showModal', false)" type="button">
                            {{ __('Cancelar') }}
                        </x-secondary-button>

                        <x-primary-button class="ms-3" wire:loading.attr="disabled">
                            {{ $isEditing ? 'Actualizar' : 'Guardar' }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </x-modal>
    @endif
</div>