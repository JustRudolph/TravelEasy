@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-white">Medewerker Bewerken</h2>
            @php
                $isEmployee = in_array($user->role, ['tandarts', 'mondhygienist', 'assistent']);
                $backRoute = $isEmployee ? 'admin.medewerkers' : 'admin.index';
            @endphp
            <a href="{{ route($backRoute) }}" class="text-white hover:text-gray-800 underline text-sm flex items-center gap-1">
                <span>←</span> Terug
            </a>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-6 sm:p-8">
            <form method="POST" action="{{ route('admin.user.update', $user->id) }}" class="space-y-6">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Volledige Naam <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        value="{{ old('name', $user->name) }}" 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        required
                        autofocus
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        E-mailadres <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        value="{{ old('email', $user->email) }}" 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        required
                    >
                </div>

                @php
                    $isEmployee = in_array($user->role, ['tandarts', 'mondhygienist', 'assistent']);
                @endphp

                @if($isEmployee)
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                            Rol <span class="text-red-500">*</span>
                        </label>
                        <select 
                            name="role" 
                            id="role" 
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            required
                        >
                            <option value="tandarts" {{ old('role', $user->role) === 'tandarts' ? 'selected' : '' }}>Tandarts</option>
                            <option value="mondhygienist" {{ old('role', $user->role) === 'mondhygienist' ? 'selected' : '' }}>Mondhygiënist</option>
                            <option value="assistent" {{ old('role', $user->role) === 'assistent' ? 'selected' : '' }}>Assistent</option>
                        </select>
                        <p class="mt-1 text-sm text-gray-500">Selecteer de functie van de medewerker.</p>
                    </div>
                @else
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
                        <div class="text-gray-600 px-4 py-2 bg-gray-50 rounded-md">
                            @php
                                $roleLabels = [
                                    'patient' => 'Patiënt',
                                    'tandarts' => 'Tandarts',
                                    'mondhygienist' => 'Mondhygiënist',
                                    'assistent' => 'Assistent',
                                    'management' => 'Management'
                                ];
                            @endphp
                            {{ $roleLabels[$user->role] ?? ucfirst($user->role) }}
                        </div>
                        <p class="mt-1 text-sm text-gray-500">De rol kan worden gewijzigd op de gebruikersbeheer pagina.</p>
                    </div>
                @endif

                <div>
                    <label for="is_active" class="block text-sm font-medium text-gray-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="is_active" 
                        id="is_active" 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        required
                    >
                        <option value="1" {{ old('is_active', $user->is_active) == 1 ? 'selected' : '' }}>Actief</option>
                        <option value="0" {{ old('is_active', $user->is_active) == 0 ? 'selected' : '' }}>Inactief</option>
                    </select>
                    <p class="mt-1 text-sm text-gray-500">Actieve medewerkers kunnen niet worden verwijderd.</p>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Nieuw Wachtwoord
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Laat leeg om niet te wijzigen"
                        minlength="8"
                    >
                    <p class="mt-1 text-sm text-gray-500">Laat leeg om het huidige wachtwoord te behouden. Minimaal 8 karakters als je het wachtwoord wijzigt.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Bevestig Wachtwoord
                    </label>
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        id="password_confirmation" 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Bevestig nieuw wachtwoord"
                        minlength="8"
                    >
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-200">
                    <button 
                        type="submit" 
                        class="flex-1 sm:flex-none bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-md transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Opslaan
                    </button>
                    <a 
                        href="{{ route($backRoute) }}" 
                        class="flex-1 sm:flex-none bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-6 py-2.5 rounded-md text-center transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                    >
                        Annuleren
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
