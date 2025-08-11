@extends('layout')

@section('content')
<div class="flex min-h-screen items-center justify-center px-6 py-12 lg:px-8">

  <div class="w-full flex justify-center" x-data="login">

    <!-- Formulário -->
    <div
      x-cloak
      x-show="!authenticated"
      class="w-full max-w-sm mx-auto"
    >
      <div class="text-center">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Your Company" class="mx-auto h-20 w-auto" />
        <h2 class="mt-5 text-2xl font-bold tracking-tight text-white">
          Logar na sua Conta
        </h2>

       {{-- Mostrar erro ao não logar com sucesso. 401 --}}
      </div>

      <form @submit.prevent="login" class="space-y-6 mt-6" >
        <!-- email -->
        <div>
          <label for="email" class="block text-sm font-medium text-gray-100">Email address</label>
          <input id="email" type="text" name="email" autocomplete="email"
                 class="mt-2 block w-full rounded-md bg-white/5 px-3 py-1.5 text-white placeholder-gray-500 focus:outline-indigo-500 sm:text-sm" />
                 {{-- Mostrar erro validação 422 --}}
        </div>

        <!-- password -->
        <div>
          <label for="email" class="block text-sm font-medium text-gray-100">Password</label>
          <input id="password" type="password" name="password" autocomplete="current-password"
                 class="mt-2 block w-full rounded-md bg-white/5 px-3 py-1.5 text-white placeholder-gray-500 focus:outline-indigo-500 sm:text-sm" />
          {{-- Mostrar erro validação 422 --}}
        </div>

        <!-- botão -->
        <button type="submit"
                class="w-full rounded-md bg-indigo-500 px-3 py-1.5 text-sm font-semibold text-white hover:bg-indigo-400 focus-visible:outline-indigo-500 cursor-pointer">
          {{-- Fazer loading --}}
          Login
        </button>
      </form>
    </div>

    <!-- Mensagem de boas-vindas -->
    <div
      x-cloak
      x-show="authenticated"
      class="flex flex-col items-center justify-center bg-green-500 text-white p-8 rounded-lg shadow-md max-w-md text-center"
    >
    Mensagem de boas vindas
    </div>

  </div>
</div>


@endsection